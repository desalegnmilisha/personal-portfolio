
const menuToggle = document.getElementById("menuToggle");
const adminSidebar = document.getElementById("adminSidebar");

if (menuToggle && adminSidebar) {
    menuToggle.addEventListener("click", function () {
        adminSidebar.classList.toggle("open");
    });
}
