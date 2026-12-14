function getLoggedInStudent() {
  var data = sessionStorage.getItem("gcet_logged_in_student");
  if (!data) return null;
  try {
    return JSON.parse(data);
  } catch (e) {
    sessionStorage.removeItem("gcet_logged_in_student");
    return null;
  }
}

function updateStudentRecord(updatedStudent) {
  var studentsData = localStorage.getItem("gcet_students");
  var students = [];
  if (studentsData) {
    try {
      var parsed = JSON.parse(studentsData);
      if (Array.isArray(parsed)) {
        students = parsed;
      }
    } catch (e) {
      students = [];
    }
  }

  for (var i = 0; i < students.length; i++) {
    if (students[i].rollNumber.toLowerCase() === updatedStudent.rollNumber.toLowerCase()) {
      students[i] = updatedStudent;
      break;
    }
  }

  localStorage.setItem("gcet_students", JSON.stringify(students));
  sessionStorage.setItem("gcet_logged_in_student", JSON.stringify(updatedStudent));
}

function showDashboardMessage(id, text, isError) {
  var el = document.getElementById(id);
  if (!el) return;
  el.textContent = text;
  el.className = isError ? "msg-error" : "msg-success";
  el.style.display = "block";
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

document.addEventListener("DOMContentLoaded", function () {
  var student = getLoggedInStudent();
  if (!student) {
    window.location.href = "login.html";
    return;
  }

  setupPasswordToggles();

  var logoutBtn = document.getElementById("logout-btn");
  if (logoutBtn) {
    logoutBtn.addEventListener("click", function (event) {
      event.preventDefault();
      sessionStorage.removeItem("gcet_logged_in_student");
      window.location.href = "login.html";
    });
  }

  function renderProfile(currentStudent) {
    var bannerWelcome = document.getElementById("banner-welcome");
    if (bannerWelcome) {
      bannerWelcome.textContent = "Welcome, " + currentStudent.name + " (Roll No: " + currentStudent.rollNumber + ")";
    }

    var fields = {
      "prof-name": currentStudent.name,
      "prof-roll": currentStudent.rollNumber,
      "prof-course": currentStudent.course,
      "prof-batch": currentStudent.batch || "2022-2026",
      "prof-email": currentStudent.email,
      "prof-phone": currentStudent.phone || "Not set",
      "prof-dob": currentStudent.dob || "Not set",
      "prof-address": currentStudent.address || "Not set",
      "prof-status": currentStudent.status || "Active"
    };

    for (var id in fields) {
      var el = document.getElementById(id);
      if (el) {
        el.textContent = fields[id];
      }
    }
  }

  renderProfile(student);

  var profileForm = document.getElementById("profile-form");
  if (profileForm) {
    var editPhone = document.getElementById("edit-phone");
    var editDob = document.getElementById("edit-dob");
    var editAddress = document.getElementById("edit-address");
    var charCount = document.getElementById("profile-char-count");

    editPhone.value = student.phone || "";
    editDob.value = student.dob || "";
    editAddress.value = student.address || "";

    function updateAddressCount() {
      var len = editAddress.value.length;
      charCount.textContent = len + " / 200 characters";
    }

    updateAddressCount();
    editAddress.addEventListener("input", updateAddressCount);

    profileForm.addEventListener("submit", function (event) {
      event.preventDefault();

      var phoneVal = editPhone.value.trim();
      var dobVal = editDob.value;
      var addressVal = editAddress.value.trim();

      if (!/^[0-9]{10}$/.test(phoneVal)) {
        showDashboardMessage("profile-message", "Phone number must be 10 digits.", true);
        return;
      }

      if (addressVal.length > 200) {
        showDashboardMessage("profile-message", "Address must be 200 characters or fewer.", true);
        return;
      }

      student.phone = phoneVal;
      student.dob = dobVal;
      student.address = addressVal;

      updateStudentRecord(student);
      renderProfile(student);
      showDashboardMessage("profile-message", "Profile updated successfully!", false);
    });
  }

  var changePwForm = document.getElementById("change-pw-form");
  if (changePwForm) {
    changePwForm.addEventListener("submit", function (event) {
      event.preventDefault();

      var currentPw = document.getElementById("current-password").value;
      var newPw = document.getElementById("new-password").value;
      var confirmPw = document.getElementById("confirm-new-password").value;

      if (currentPw !== student.password) {
        showDashboardMessage("pw-message", "Current password is incorrect.", true);
        return;
      }

      if (newPw.length < 6) {
        showDashboardMessage("pw-message", "New password must be at least 6 characters.", true);
        return;
      }

      if (newPw !== confirmPw) {
        showDashboardMessage("pw-message", "New passwords do not match.", true);
        return;
      }

      student.password = newPw;
      updateStudentRecord(student);
      changePwForm.reset();
      showDashboardMessage("pw-message", "Password changed successfully!", false);
    });
  }
});
