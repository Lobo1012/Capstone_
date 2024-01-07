const themeToggleDarkIcon = document.getElementById("theme-toggle-dark-icon"),
    themeToggleLightIcon = document.getElementById("theme-toggle-light-icon"),
    themeToggleBtn = document.getElementById("theme-toggle");
let storedTheme = localStorage.getItem("color-theme"),
    prefersDarkMode = window.matchMedia("(prefers-color-scheme: dark)").matches;
"dark" === storedTheme || (!storedTheme && prefersDarkMode)
    ? (themeToggleDarkIcon.classList.add("hidden"), themeToggleLightIcon.classList.remove("hidden"), document.documentElement.classList.add("dark"))
    : (themeToggleDarkIcon.classList.remove("hidden"), themeToggleLightIcon.classList.add("hidden"), document.documentElement.classList.remove("dark")),
    themeToggleBtn.addEventListener("click", () => {
        themeToggleDarkIcon.classList.toggle("hidden"),
            themeToggleLightIcon.classList.toggle("hidden"),
            document.documentElement.classList.contains("dark")
                ? (document.documentElement.classList.remove("dark"), localStorage.setItem("color-theme", "light"))
                : (document.documentElement.classList.add("dark"), localStorage.setItem("color-theme", "dark"));
    });
