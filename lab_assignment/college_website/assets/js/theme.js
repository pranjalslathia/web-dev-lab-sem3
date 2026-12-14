document.addEventListener("DOMContentLoaded", function () {
  var themeBtn = document.getElementById("theme-btn");
  var savedTheme = localStorage.getItem("gcet_theme");

  if (savedTheme === "dark") {
    document.body.classList.add("dark-mode");
  }

  function updateButtonText() {
    if (!themeBtn) return;
    if (document.body.classList.contains("dark-mode")) {
      themeBtn.textContent = "Light Mode";
    } else {
      themeBtn.textContent = "Dark Mode";
    }
  }

  updateButtonText();

  if (themeBtn) {
    themeBtn.addEventListener("click", function () {
      document.body.classList.toggle("dark-mode");
      if (document.body.classList.contains("dark-mode")) {
        localStorage.setItem("gcet_theme", "dark");
      } else {
        localStorage.setItem("gcet_theme", "light");
      }
      updateButtonText();
    });
  }
});
