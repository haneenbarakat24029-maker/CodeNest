const html = document.documentElement;
const btn = document.getElementById("themeBtn");

let theme = localStorage.getItem("theme") || "light";
function setTheme(newTheme) {
  theme = newTheme;

  html.setAttribute("data-bs-theme", theme);

  if (btn) {
    btn.innerHTML =
      theme === "light"
        ? '<i class="bi bi-moon-stars-fill"></i>'
        : '<i class="bi bi-sun-fill"></i>';
  }

  localStorage.setItem("theme", theme);
}

setTheme(theme);

if (btn) {
  btn.addEventListener("click", () => {
    setTheme(theme === "light" ? "dark" : "light");
  });
}


    const postStatus = document.getElementById('postStatus');
    const statusText = document.getElementById('statusText');

    function updateStatus() {

        if (postStatus.value === 'published') {

            statusText.textContent =
                'This post will be published immediately.';

        } else {

            statusText.textContent =
                'This post will be saved as a draft.';

        }

    }
    postStatus.addEventListener('change', updateStatus);
    updateStatus();

