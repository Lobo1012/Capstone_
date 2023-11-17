document.addEventListener("DOMContentLoaded", function () {
    const showNewPassword = document.getElementById("show-new-password");
    const showRetypeNewPassword = document.getElementById("show-retype-new-password");
    const newPasswordInput = document.getElementById("new-pass");
    const retypeNewPasswordInput = document.getElementById("retype-new-pass");

    showNewPassword.addEventListener("click", function () {
        togglePasswordVisibility(newPasswordInput);
    });

    showRetypeNewPassword.addEventListener("click", function () {
        togglePasswordVisibility(retypeNewPasswordInput);
    });

    function togglePasswordVisibility(inputField) {
        const type = inputField.getAttribute("type");
        if (type === "password") {
            inputField.setAttribute("type", "text");
        } else {
            inputField.setAttribute("type", "password");
        }
    }
});