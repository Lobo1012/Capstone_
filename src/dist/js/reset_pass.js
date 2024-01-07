function togglePasswordVisibility(e, s) {
    const o = "password" === e.type ? "text" : "password";
    (e.type = o), (s.className = "password" === o ? "bi bi-eye-fill" : "bi bi-eye-slash-fill");
}
const newPasswordInput = document.getElementById("new-pass"),
    showNewPasswordIcon = document.getElementById("show-new"),
    retypeNewPasswordInput = document.getElementById("retype-new-pass"),
    showRetypeNewPasswordIcon = document.getElementById("show-retype");
showNewPasswordIcon.addEventListener("click", () => {
    togglePasswordVisibility(newPasswordInput, showNewPasswordIcon);
}),
    showRetypeNewPasswordIcon.addEventListener("click", () => {
        togglePasswordVisibility(retypeNewPasswordInput, showRetypeNewPasswordIcon);
    });
