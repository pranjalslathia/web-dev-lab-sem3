<?php
session_start();
require_once "config/database.php";

$errors = array();
$success = false;
$submitted = null;

function is_valid_date($date) {
    $d = DateTime::createFromFormat("Y-m-d", $date);
    return $d && $d->format("Y-m-d") === $date;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $name = trim($_POST["name"] ?? "");
    $roll_number = trim($_POST["roll_number"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $hobbies = trim($_POST["hobbies"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if ($name === "" || strlen($name) > 100) {
        $errors[] = "Full Name is required (max 100 characters).";
    }
    if ($roll_number === "" || strlen($roll_number) > 30) {
        $errors[] = "Roll Number is required (max 30 characters).";
    }
    if ($dob === "" || !is_valid_date($dob)) {
        $errors[] = "A valid Date of Birth is required.";
    }
    if ($email === "" || strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid Email address is required (max 100 characters).";
    }
    if ($course === "" || strlen($course) > 50) {
        $errors[] = "Course Applied For is required.";
    }
    if ($mobile === "" || !preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors[] = "A valid 10-digit Mobile Number is required.";
    }
    if (strlen($hobbies) > 150) {
        $errors[] = "Hobbies must be 150 characters or fewer.";
    }
    if ($gender === "" || strlen($gender) > 20) {
        $errors[] = "Gender is required.";
    }
    if ($address === "" || strlen($address) > 200) {
        $errors[] = "Address is required (max 200 characters).";
    }

    if (count($errors) === 0) {
        if (!$conn) {
            $errors[] = $db_error !== "" ? $db_error : "Database is not connected.";
        } else {
            $check = mysqli_prepare($conn, "SELECT id FROM admissions WHERE roll_number = ? OR email = ? LIMIT 1");
            if ($check) {
                mysqli_stmt_bind_param($check, "ss", $roll_number, $email);
                mysqli_stmt_execute($check);
                $res = mysqli_stmt_get_result($check);
                if ($res && mysqli_fetch_assoc($res)) {
                    $errors[] = "An admission record with this Roll Number or Email already exists.";
                }
                mysqli_stmt_close($check);
            }
        }
    }

    if (count($errors) === 0 && $conn) {
        $sql = "INSERT INTO admissions (full_name, roll_number, dob, email, course, mobile, hobbies, gender, address)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "sssssssss",
                $name,
                $roll_number,
                $dob,
                $email,
                $course,
                $mobile,
                $hobbies,
                $gender,
                $address
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION["admission_result"] = array(
                    "name" => $name,
                    "roll_number" => $roll_number,
                    "dob" => $dob,
                    "email" => $email,
                    "course" => $course,
                    "mobile" => $mobile,
                    "hobbies" => $hobbies,
                    "gender" => $gender,
                    "address" => $address
                );
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header("Location: process_admission.php?submitted=1");
                exit;
            } else {
                $errors[] = "Database error: Could not save admission record.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Database error: Failed to prepare statement.";
        }
    }
} elseif (isset($_GET["submitted"]) && isset($_SESSION["admission_result"])) {
    $success = true;
    $submitted = $_SESSION["admission_result"];
} else {
    $errors[] = "Invalid request method. Please submit the admission form.";
}

if ($conn) {
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admission Status | GCET Jammu</title>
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
        <a href="../pages/admission.html" class="active">Admission</a>
        <a href="../pages/login.html" class="nav-right">Login</a>
        <button id="theme-btn" class="theme-btn" type="button">Dark Mode</button>
      </div>
    </nav>
  </header>

  <div class="page-banner">
    <div class="container">
      <h2>Admission Submission</h2>
    </div>
  </div>

  <main>
    <div class="container">
      <section class="card">
        <?php if (count($errors) > 0): ?>
          <h2 class="section-title">Submission Error</h2>
          <div class="msg-error">
            <ul>
              <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <a href="../pages/admission.html" class="btn">Go Back to Form</a>
        <?php elseif ($success && $submitted): ?>
          <h2 class="section-title">Application Submitted</h2>
          <div class="msg-success">
            Thank you, <strong><?php echo htmlspecialchars($submitted["name"]); ?></strong>! Your admission form has been saved.
          </div>

          <table>
            <tr><th>Field</th><th>Value</th></tr>
            <tr><td>Full Name</td><td><?php echo htmlspecialchars($submitted["name"]); ?></td></tr>
            <tr><td>Roll Number</td><td><?php echo htmlspecialchars($submitted["roll_number"]); ?></td></tr>
            <tr><td>Date of Birth</td><td><?php echo htmlspecialchars($submitted["dob"]); ?></td></tr>
            <tr><td>Email</td><td><?php echo htmlspecialchars($submitted["email"]); ?></td></tr>
            <tr><td>Course</td><td><?php echo htmlspecialchars($submitted["course"]); ?></td></tr>
            <tr><td>Mobile</td><td><?php echo htmlspecialchars($submitted["mobile"]); ?></td></tr>
            <tr><td>Hobbies</td><td><?php echo htmlspecialchars($submitted["hobbies"]); ?></td></tr>
            <tr><td>Gender</td><td><?php echo htmlspecialchars($submitted["gender"]); ?></td></tr>
            <tr><td>Address</td><td><?php echo htmlspecialchars($submitted["address"]); ?></td></tr>
          </table>
          <br>
          <a href="../pages/admission.html" class="btn">Submit Another</a>
          <a href="admin_admissions.php" class="btn btn-secondary">View All Admissions</a>
        <?php endif; ?>
      </section>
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
