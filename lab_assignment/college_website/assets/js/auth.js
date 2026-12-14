function getStudents() {
  var defaultStudents = [
    {
      name: "Pranjal Slathia",
      rollNumber: "2022CSE014",
      email: "temp@example.com",
      course: "B.Tech CSE",
      phone: "9876543210",
      dob: "2003-03-14",
      address: "42 MG Road, Jammu, J&K 180001",
      batch: "2022-2026",
      status: "Active",
      password: "password123"
    }
  ];

  var data = localStorage.getItem("gcet_students");
  if (!data) {
    localStorage.setItem("gcet_students", JSON.stringify(defaultStudents));
    return defaultStudents;
  }

  try {
    var parsed = JSON.parse(data);
    return Array.isArray(parsed) ? parsed : defaultStudents;
  } catch (e) {
    localStorage.setItem("gcet_students", JSON.stringify(defaultStudents));
    return defaultStudents;
  }
}

function saveStudents(students) {
  localStorage.setItem("gcet_students", JSON.stringify(students));
}

function showMessage(elementId, text, isError) {
  var box = document.getElementById(elementId);
  if (!box) return;
  box.textContent = text;
  box.className = isError ? "msg-error" : "msg-success";
  box.style.display = "block";
}

function setFieldHint(hintId, text, isValid) {
  var hint = document.getElementById(hintId);
  if (!hint) return;
  hint.textContent = text;
  hint.className = isValid ? "field-ok" : "field-error";
}

function clearFieldHints(ids) {
  for (var i = 0; i < ids.length; i++) {
    var el = document.getElementById(ids[i]);
    if (el) {
      el.textContent = "";
    }
  }
}

function setupPasswordToggles() {
  var buttons = document.querySelectorAll(".toggle-pw");
  for (var i = 0; i < buttons.length; i++) {
    buttons[i].addEventListener("click", function () {
      var targetId = this.getAttribute("data-target");
      var input = document.getElementById(targetId);
      if (!input) return;
      if (input.type === "password") {
        input.type = "text";
        this.textContent = "Hide";
      } else {
        input.type = "password";
        this.textContent = "Show";
      }
    });
  }
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhone(phone) {
  return /^[0-9]{10}$/.test(phone);
}

document.addEventListener("DOMContentLoaded", function () {
  setupPasswordToggles();

  var registerForm = document.getElementById("register-form");
  if (registerForm) {
    var regName = document.getElementById("reg-name");
    var regRoll = document.getElementById("reg-roll");
    var regEmail = document.getElementById("reg-email");
    var regPhone = document.getElementById("reg-phone");
    var regPassword = document.getElementById("reg-password");
    var regConfirm = document.getElementById("reg-confirm");

    regName.addEventListener("input", function () {
      if (this.value.trim().length < 3) {
        setFieldHint("hint-name", "Name must be at least 3 characters.", false);
      } else {
        setFieldHint("hint-name", "Looks good.", true);
      }
    });

    regRoll.addEventListener("input", function () {
      if (this.value.trim().length < 4) {
        setFieldHint("hint-roll", "Enter a valid roll number.", false);
      } else {
        setFieldHint("hint-roll", "Looks good.", true);
      }
    });

    regEmail.addEventListener("input", function () {
      if (!isValidEmail(this.value.trim())) {
        setFieldHint("hint-email", "Enter a valid email address.", false);
      } else {
        setFieldHint("hint-email", "Valid email.", true);
      }
    });

    regPhone.addEventListener("input", function () {
      if (!isValidPhone(this.value.trim())) {
        setFieldHint("hint-phone", "Phone must be 10 digits.", false);
      } else {
        setFieldHint("hint-phone", "Valid phone number.", true);
      }
    });

    regPassword.addEventListener("input", function () {
      if (this.value.length < 6) {
        setFieldHint("hint-password", "Password must be at least 6 characters.", false);
      } else {
        setFieldHint("hint-password", "Strong enough.", true);
      }
    });

    regConfirm.addEventListener("input", function () {
      if (this.value !== regPassword.value) {
        setFieldHint("hint-confirm", "Passwords do not match.", false);
      } else {
        setFieldHint("hint-confirm", "Passwords match.", true);
      }
    });

    registerForm.addEventListener("submit", function (event) {
      event.preventDefault();

      var name = regName.value.trim();
      var rollNumber = regRoll.value.trim();
      var email = regEmail.value.trim().toLowerCase();
      var course = document.getElementById("reg-course").value;
      var phone = regPhone.value.trim();
      var password = regPassword.value;
      var confirm = regConfirm.value;

      if (name.length < 3 || rollNumber.length < 4 || !isValidEmail(email) || !isValidPhone(phone) || !course) {
        showMessage("reg-message", "Please fill all required fields with valid details.", true);
        return;
      }

      if (password.length < 6) {
        showMessage("reg-message", "Password must be at least 6 characters long.", true);
        return;
      }

      if (password !== confirm) {
        showMessage("reg-message", "Passwords do not match.", true);
        return;
      }

      var students = getStudents();
      for (var i = 0; i < students.length; i++) {
        if (students[i].email.toLowerCase() === email) {
          showMessage("reg-message", "An account with this email already exists.", true);
          return;
        }
        if (students[i].rollNumber.toLowerCase() === rollNumber.toLowerCase()) {
          showMessage("reg-message", "An account with this roll number already exists.", true);
          return;
        }
      }

      var newStudent = {
        name: name,
        rollNumber: rollNumber,
        email: email,
        course: course,
        phone: phone,
        dob: "",
        address: "",
        batch: "2022-2026",
        status: "Active",
        password: password
      };

      students.push(newStudent);
      saveStudents(students);

      showMessage("reg-message", "Registration successful! You can now log in.", false);
      registerForm.reset();
      clearFieldHints(["hint-name", "hint-roll", "hint-email", "hint-phone", "hint-password", "hint-confirm"]);
    });
  }

  var loginForm = document.getElementById("login-form");
  if (loginForm) {
    var loginId = document.getElementById("login-identifier");
    var loginPw = document.getElementById("login-password");

    loginId.addEventListener("input", function () {
      if (this.value.trim() === "") {
        setFieldHint("hint-login-id", "Email or Roll Number is required.", false);
      } else {
        setFieldHint("hint-login-id", "", true);
      }
    });

    loginPw.addEventListener("input", function () {
      if (this.value === "") {
        setFieldHint("hint-login-pw", "Password is required.", false);
      } else {
        setFieldHint("hint-login-pw", "", true);
      }
    });

    loginForm.addEventListener("submit", function (event) {
      event.preventDefault();

      var identifier = loginId.value.trim().toLowerCase();
      var password = loginPw.value;

      if (!identifier || !password) {
        showMessage("login-message", "Please enter both Email/Roll Number and Password.", true);
        return;
      }

      var students = getStudents();
      var matchedStudent = null;

      for (var i = 0; i < students.length; i++) {
        var s = students[i];
        if (s.email.toLowerCase() === identifier || s.rollNumber.toLowerCase() === identifier) {
          if (s.password === password) {
            matchedStudent = s;
          }
          break;
        }
      }

      if (!matchedStudent) {
        showMessage("login-message", "Invalid Email/Roll Number or Password.", true);
        return;
      }

      sessionStorage.setItem("gcet_logged_in_student", JSON.stringify(matchedStudent));
      window.location.href = "dashboard.html";
    });
  }

  var forgotForm = document.getElementById("forgot-form");
  if (forgotForm) {
    var forgotEmail = document.getElementById("forgot-email");
    var forgotRoll = document.getElementById("forgot-roll");
    var forgotNewPw = document.getElementById("forgot-new-password");
    var forgotConfirmPw = document.getElementById("forgot-confirm-password");

    forgotNewPw.addEventListener("input", function () {
      if (this.value.length < 6) {
        setFieldHint("hint-forgot-pw", "Password must be at least 6 characters.", false);
      } else {
        setFieldHint("hint-forgot-pw", "Looks good.", true);
      }
    });

    forgotConfirmPw.addEventListener("input", function () {
      if (this.value !== forgotNewPw.value) {
        setFieldHint("hint-forgot-confirm", "Passwords do not match.", false);
      } else {
        setFieldHint("hint-forgot-confirm", "Passwords match.", true);
      }
    });

    forgotForm.addEventListener("submit", function (event) {
      event.preventDefault();

      var email = forgotEmail.value.trim().toLowerCase();
      var roll = forgotRoll.value.trim().toLowerCase();
      var newPw = forgotNewPw.value;
      var confirmPw = forgotConfirmPw.value;

      if (newPw.length < 6) {
        showMessage("forgot-message", "New password must be at least 6 characters.", true);
        return;
      }

      if (newPw !== confirmPw) {
        showMessage("forgot-message", "Passwords do not match.", true);
        return;
      }

      var students = getStudents();
      var foundIndex = -1;

      for (var i = 0; i < students.length; i++) {
        if (students[i].email.toLowerCase() === email && students[i].rollNumber.toLowerCase() === roll) {
          foundIndex = i;
          break;
        }
      }

      if (foundIndex === -1) {
        showMessage("forgot-message", "No student found matching that Email and Roll Number.", true);
        return;
      }

      students[foundIndex].password = newPw;
      saveStudents(students);

      showMessage("forgot-message", "Password updated successfully! You can now log in.", false);
      forgotForm.reset();
      clearFieldHints(["hint-forgot-pw", "hint-forgot-confirm"]);
    });
  }
});
