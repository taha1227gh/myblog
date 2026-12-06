const menuButton = document.querySelector("#menuButton");
const mainNavigation = document.querySelector("#mainNavigation");

if (menuButton && mainNavigation) {
  menuButton.addEventListener("click", function () {
    mainNavigation.classList.toggle("is-open");
  });
}
