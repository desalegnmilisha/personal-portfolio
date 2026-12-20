const themeToggle = document.getElementById("theme-toggle");
const menuButton = document.querySelector(".menu-button");
const navLinks = document.querySelector(".nav-links");

if (themeToggle) {
    const savedTheme = localStorage.getItem("portfolio-theme");
    if (savedTheme === "light") {
        document.body.classList.add("light-mode");
        themeToggle.textContent = "Dark Mode";
        themeToggle.setAttribute("aria-pressed", "true");
    }

    themeToggle.addEventListener("click", () => {
        document.body.classList.toggle("light-mode");

        const isLightMode = document.body.classList.contains("light-mode");
        themeToggle.textContent = isLightMode ? "Dark Mode" : "Light Mode";
        themeToggle.setAttribute("aria-pressed", String(isLightMode));
        localStorage.setItem("portfolio-theme", isLightMode ? "light" : "dark");
    });
}

if (menuButton && navLinks) {
    menuButton.addEventListener("click", () => {
        const isOpen = navLinks.classList.toggle("menu-open");
        menuButton.setAttribute("aria-expanded", String(isOpen));
    });

    navLinks.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
            navLinks.classList.remove("menu-open");
            menuButton.setAttribute("aria-expanded", "false");
        });
    });
}

const sections = document.querySelectorAll("section");

if ("IntersectionObserver" in window) {
    const sectionObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("show");
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    sections.forEach((section) => sectionObserver.observe(section));
} else {
    sections.forEach((section) => section.classList.add("show"));
}
