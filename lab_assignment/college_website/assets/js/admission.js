document.addEventListener("DOMContentLoaded", function () {
  var nameInput = document.getElementById("name");
  var rollInput = document.getElementById("roll_number");
  var emailInput = document.getElementById("email");
  var mobileInput = document.getElementById("mobile");
  var addressInput = document.getElementById("address");
  var addressCount = document.getElementById("address-char-count");

  function setHint(id, message, isValid) {
    var el = document.getElementById(id);
    if (!el) return;
    el.textContent = message;
    el.className = isValid ? "field-ok" : "field-error";
  }

  if (nameInput) {
    nameInput.addEventListener("input", function () {
      if (this.value.trim().length < 3) {
        setHint("hint-adm-name", "Name should be at least 3 characters.", false);
      } else {
        setHint("hint-adm-name", "Looks good.", true);
      }
    });
  }

  if (rollInput) {
    rollInput.addEventListener("input", function () {
      if (this.value.trim().length < 4) {
        setHint("hint-adm-roll", "Enter a valid roll number.", false);
      } else {
        setHint("hint-adm-roll", "Looks good.", true);
      }
    });
  }

  if (emailInput) {
    emailInput.addEventListener("input", function () {
      var valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value.trim());
      setHint("hint-adm-email", valid ? "Valid email." : "Enter a valid email address.", valid);
    });
  }

  if (mobileInput) {
    mobileInput.addEventListener("input", function () {
      var valid = /^[0-9]{10}$/.test(this.value.trim());
      setHint("hint-adm-mobile", valid ? "Valid 10-digit mobile number." : "Enter a 10-digit mobile number.", valid);
    });
  }

  if (addressInput && addressCount) {
    function updateCount() {
      addressCount.textContent = addressInput.value.length + " / 200 characters";
    }
    updateCount();
    addressInput.addEventListener("input", updateCount);
  }
});
