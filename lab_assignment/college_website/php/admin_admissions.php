<?php
session_start();
require_once "config/database.php";

$admin_user = "admin";
$admin_pass = "admin123";

function is_valid_date($date) {
    $d = DateTime::createFromFormat("Y-m-d", $date);
    return $d && $d->format("Y-m-d") === $date;
}

if (isset($_GET["logout"])) {
    unset($_SESSION["admin_logged_in"]);
    header("Location: admin_admissions.php");
    exit;
}

$loginError = "";
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && ($_POST["action"] ?? "") === "login") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION["admin_logged_in"] = true;
        header("Location: admin_admissions.php");
        exit;
    } else {
        $loginError = "Invalid username or password.";
    }
}

$isLoggedIn = !empty($_SESSION["admin_logged_in"]);
$message = $_SESSION["admin_message"] ?? "";
$isError = $_SESSION["admin_is_error"] ?? false;
unset($_SESSION["admin_message"], $_SESSION["admin_is_error"]);

$editRecord = null;
$records = array();

if ($isLoggedIn) {
    if (!$conn) {
        $message = $db_error !== "" ? $db_error : "Database is not connected.";
        $isError = true;
    } else {
        if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
            $action = $_POST["action"] ?? "create";

            if ($action === "delete") {
                $deleteId = (int) ($_POST["id"] ?? 0);
                if ($deleteId > 0) {
                    $stmt = mysqli_prepare($conn, "DELETE FROM admissions WHERE id = ?");
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, "i", $deleteId);
                        if (mysqli_stmt_execute($stmt)) {
                            $_SESSION["admin_message"] = "Admission record #$deleteId deleted successfully.";
                            $_SESSION["admin_is_error"] = false;
                        } else {
                            $_SESSION["admin_message"] = "Failed to delete record.";
                            $_SESSION["admin_is_error"] = true;
                        }
                        mysqli_stmt_close($stmt);
                    }
                }
                mysqli_close($conn);
                header("Location: admin_admissions.php");
                exit;
            }

            $id = (int) ($_POST["id"] ?? 0);
            $name = trim($_POST["name"] ?? "");
            $roll_number = trim($_POST["roll_number"] ?? "");
            $dob = trim($_POST["dob"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $course = trim($_POST["course"] ?? "");
            $mobile = trim($_POST["mobile"] ?? "");
            $hobbies = trim($_POST["hobbies"] ?? "");
            $gender = trim($_POST["gender"] ?? "");
            $address = trim($_POST["address"] ?? "");

            $valid = true;
            if (
                $name === "" || strlen($name) > 100 ||
                $roll_number === "" || strlen($roll_number) > 30 ||
                $dob === "" || !is_valid_date($dob) ||
                $email === "" || strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                $course === "" || strlen($course) > 50 ||
                !preg_match("/^[0-9]{10}$/", $mobile) ||
                strlen($hobbies) > 150 ||
                $gender === "" || strlen($gender) > 20 ||
                $address === "" || strlen($address) > 200
            ) {
                $_SESSION["admin_message"] = "Please fill all required fields with valid data.";
                $_SESSION["admin_is_error"] = true;
                $valid = false;
            }

            if ($valid) {
                $checkSql = ($action === "update" && $id > 0)
                    ? "SELECT id FROM admissions WHERE (roll_number = ? OR email = ?) AND id != ? LIMIT 1"
                    : "SELECT id FROM admissions WHERE roll_number = ? OR email = ? LIMIT 1";
                $check = mysqli_prepare($conn, $checkSql);
                if ($check) {
                    if ($action === "update" && $id > 0) {
                        mysqli_stmt_bind_param($check, "ssi", $roll_number, $email, $id);
                    } else {
                        mysqli_stmt_bind_param($check, "ss", $roll_number, $email);
                    }
                    mysqli_stmt_execute($check);
                    $res = mysqli_stmt_get_result($check);
                    if ($res && mysqli_fetch_assoc($res)) {
                        $_SESSION["admin_message"] = "Another record with this Roll Number or Email already exists.";
                        $_SESSION["admin_is_error"] = true;
                        $valid = false;
                    }
                    mysqli_stmt_close($check);
                }
            }

            if ($valid) {
                if ($action === "update" && $id > 0) {
                    $sql = "UPDATE admissions SET full_name = ?, roll_number = ?, dob = ?, email = ?, course = ?, mobile = ?, hobbies = ?, gender = ?, address = ? WHERE id = ?";
                    $stmt = mysqli_prepare($conn, $sql);
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, "sssssssssi", $name, $roll_number, $dob, $email, $course, $mobile, $hobbies, $gender, $address, $id);
                        if (mysqli_stmt_execute($stmt)) {
                            $_SESSION["admin_message"] = "Record #$id updated successfully.";
                            $_SESSION["admin_is_error"] = false;
                        } else {
                            $_SESSION["admin_message"] = "Failed to update record.";
                            $_SESSION["admin_is_error"] = true;
                        }
                        mysqli_stmt_close($stmt);
                    }
                } else {
                    $sql = "INSERT INTO admissions (full_name, roll_number, dob, email, course, mobile, hobbies, gender, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = mysqli_prepare($conn, $sql);
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, "sssssssss", $name, $roll_number, $dob, $email, $course, $mobile, $hobbies, $gender, $address);
                        if (mysqli_stmt_execute($stmt)) {
                            $_SESSION["admin_message"] = "New admission record added successfully.";
                            $_SESSION["admin_is_error"] = false;
                        } else {
                            $_SESSION["admin_message"] = "Failed to add record.";
                            $_SESSION["admin_is_error"] = true;
                        }
                        mysqli_stmt_close($stmt);
                    }
                }
            }

            mysqli_close($conn);
            header("Location: admin_admissions.php");
            exit;
        }

        if (isset($_GET["edit"])) {
            $editId = (int) $_GET["edit"];
            if ($editId > 0) {
                $stmt = mysqli_prepare($conn, "SELECT * FROM admissions WHERE id = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "i", $editId);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    if ($result) {
                        $editRecord = mysqli_fetch_assoc($result);
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        }

        $result = mysqli_query($conn, "SELECT * FROM admissions ORDER BY id DESC");
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $records[] = $row;
            }
        }

        mysqli_close($conn);
    }
} else {
    if ($conn) {
        mysqli_close($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Admissions | GCET Jammu</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
  <header class="site-header">
    <div class="container header-main">
      <a href="../index.html">
        <img class="logo" src="../assets/images/college_images/college_logo.jpeg" alt="GCET Jammu logo">
      </a>
      <div class="brand">
        <h1>Govt. College of Engineering and Technology, Jammu</h1>
        <p>(Autonomous College)</p>
      </div>
    </div>

    <nav class="navbar">
      <div class="container nav">
        <a href="../index.html">Home</a>
        <a href="../pages/about.html">About</a>
        <a href="../pages/faculty.html">Faculty</a>
        <a href="../pages/students.html">Students</a>
        <a href="../pages/gallery.html">Gallery</a>
        <a href="../pages/admission.html">Admission</a>
        <?php if ($isLoggedIn): ?>
          <a href="admin_admissions.php?logout=1" class="nav-right">Logout</a>
        <?php else: ?>
          <a href="../pages/login.html" class="nav-right">Login</a>
        <?php endif; ?>
        <button id="theme-btn" class="theme-btn" type="button">Dark Mode</button>
      </div>
    </nav>
  </header>

  <div class="page-banner">
    <div class="container">
      <h2>Admissions Management</h2>
      <p>Create, view, update, and delete student admission records.</p>
    </div>
  </div>

  <main>
    <div class="container">
      <?php if (!$isLoggedIn): ?>
        <div class="card login-box">
          <h2 class="section-title">Admin Login</h2>
          <?php if ($loginError !== ""): ?>
            <div class="msg-error"><?php echo htmlspecialchars($loginError); ?></div>
          <?php endif; ?>

          <form method="POST" action="admin_admissions.php">
            <input type="hidden" name="action" value="login">
            <div class="form-group">
              <label for="username">Username *</label>
              <input id="username" name="username" type="text" required placeholder="Enter admin username">
            </div>
            <div class="form-group">
              <label for="password">Password *</label>
              <input id="password" name="password" type="password" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn">Login</button>
          </form>
        </div>
      <?php else: ?>
        <?php if ($message !== ""): ?>
          <div class="<?php echo $isError ? 'msg-error' : 'msg-success'; ?>">
            <?php echo htmlspecialchars($message); ?>
          </div>
        <?php endif; ?>

        <section class="card">
          <h2 class="section-title">
            <?php echo $editRecord ? "Edit Admission #" . htmlspecialchars((string) $editRecord["id"]) : "Add New Admission"; ?>
          </h2>

          <form method="POST" action="admin_admissions.php">
            <input type="hidden" name="action" value="<?php echo $editRecord ? 'update' : 'create'; ?>">
            <?php if ($editRecord): ?>
              <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $editRecord["id"]); ?>">
            <?php endif; ?>

            <div class="grid-2">
              <div class="form-group">
                <label for="name">Full Name *</label>
                <input id="name" name="name" type="text" maxlength="100" required value="<?php echo htmlspecialchars($editRecord["full_name"] ?? ""); ?>">
              </div>

              <div class="form-group">
                <label for="roll_number">Roll Number *</label>
                <input id="roll_number" name="roll_number" type="text" maxlength="30" required value="<?php echo htmlspecialchars($editRecord["roll_number"] ?? ""); ?>">
              </div>

              <div class="form-group">
                <label for="dob">Date of Birth *</label>
                <input id="dob" name="dob" type="date" required value="<?php echo htmlspecialchars($editRecord["dob"] ?? ""); ?>">
              </div>

              <div class="form-group">
                <label for="email">Email *</label>
                <input id="email" name="email" type="email" maxlength="100" required value="<?php echo htmlspecialchars($editRecord["email"] ?? ""); ?>">
              </div>

              <div class="form-group">
                <label for="course">Course *</label>
                <select id="course" name="course" required>
                  <?php
                  $courses = array("B.Tech CSE", "B.Tech ECE", "B.Tech Mechanical", "B.Tech Civil", "B.Tech Electrical");
                  $selectedCourse = $editRecord["course"] ?? "";
                  ?>
                  <option value="">-- Select Course --</option>
                  <?php foreach ($courses as $c): ?>
                    <option value="<?php echo $c; ?>" <?php echo ($selectedCourse === $c) ? "selected" : ""; ?>>
                      <?php echo $c; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group">
                <label for="mobile">Mobile Number *</label>
                <input id="mobile" name="mobile" type="tel" maxlength="10" required value="<?php echo htmlspecialchars($editRecord["mobile"] ?? ""); ?>">
              </div>

              <div class="form-group">
                <label for="hobbies">Hobbies</label>
                <input id="hobbies" name="hobbies" type="text" maxlength="150" value="<?php echo htmlspecialchars($editRecord["hobbies"] ?? ""); ?>">
              </div>

              <div class="form-group">
                <label for="gender">Gender *</label>
                <select id="gender" name="gender" required>
                  <?php
                  $genders = array("Male", "Female", "Other");
                  $selectedGender = $editRecord["gender"] ?? "";
                  ?>
                  <option value="">-- Select Gender --</option>
                  <?php foreach ($genders as $g): ?>
                    <option value="<?php echo $g; ?>" <?php echo ($selectedGender === $g) ? "selected" : ""; ?>>
                      <?php echo $g; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label for="address">Address *</label>
              <textarea id="address" name="address" maxlength="200" required><?php echo htmlspecialchars($editRecord["address"] ?? ""); ?></textarea>
            </div>

            <button type="submit" class="btn">
              <?php echo $editRecord ? "Update Record" : "Add Record"; ?>
            </button>
            <?php if ($editRecord): ?>
              <a href="admin_admissions.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
          </form>
        </section>

        <section class="card">
          <h2 class="section-title">All Admissions (<?php echo count($records); ?>)</h2>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Roll No</th>
                  <th>Course</th>
                  <th>Email</th>
                  <th>Mobile</th>
                  <th>Gender</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($records) === 0): ?>
                  <tr>
                    <td colspan="8">No admission records found.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($records as $row): ?>
                    <tr>
                      <td><?php echo htmlspecialchars((string) $row["id"]); ?></td>
                      <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                      <td><?php echo htmlspecialchars($row["roll_number"]); ?></td>
                      <td><?php echo htmlspecialchars($row["course"]); ?></td>
                      <td><?php echo htmlspecialchars($row["email"]); ?></td>
                      <td><?php echo htmlspecialchars($row["mobile"]); ?></td>
                      <td><?php echo htmlspecialchars($row["gender"]); ?></td>
                      <td>
                        <a class="action-link" href="admin_admissions.php?edit=<?php echo htmlspecialchars((string) $row["id"]); ?>">Edit</a>
                        <form method="POST" action="admin_admissions.php" style="display:inline;" onsubmit="return confirm('Delete this record?');">
                          <input type="hidden" name="action" value="delete">
                          <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $row["id"]); ?>">
                          <button type="submit" class="action-link action-delete" style="background:none;border:none;padding:0;cursor:pointer;font:inherit;">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>
      <?php endif; ?>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>© 2026 GCET Jammu. All Rights Reserved.</p>
      <p>Government College of Engineering and Technology, Jammu</p>
    </div>
  </footer>

  <script src="../assets/js/theme.js"></script>
</body>

</html>
