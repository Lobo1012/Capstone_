function togglePasswordVisibility(s, e) {
    const o = "password" === s.type ? "text" : "password";
    (s.type = o), (e.className = "password" === o ? "bi bi-eye-fill" : "bi bi-eye-slash-fill");
}
const passwordInput = document.getElementById("current-pass"),
    showPasswordIcon = document.getElementById("show-password"),
    newPasswordInput = document.getElementById("new-pass"),
    showNewPasswordIcon = document.getElementById("show-new-password"),
    retypeNewPasswordInput = document.getElementById("retype-new-pass"),
    showRetypeNewPasswordIcon = document.getElementById("show-retype-new-password");
showPasswordIcon.addEventListener("click", () => {
    togglePasswordVisibility(passwordInput, showPasswordIcon);
}),
    showNewPasswordIcon.addEventListener("click", () => {
        togglePasswordVisibility(newPasswordInput, showNewPasswordIcon);
    }),
    showRetypeNewPasswordIcon.addEventListener("click", () => {
        togglePasswordVisibility(retypeNewPasswordInput, showRetypeNewPasswordIcon);
    });
