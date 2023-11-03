//show password
const showPassword = document.querySelector("#show-password");
const passwordField = document.querySelector("#password");

showPassword.addEventListener("click", function (){
    this.classList.toggle('bi-eye-slash-fill');
    const type = passwordField.getAttribute("type") === "password" ? "text" : "password";
    password.setAttribute("type", type);
})

password.addEventListener("input", function (e) {
    const enteredPassword = e.target.value;

    // validate password
    const regex =
        /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
    if (!regex.test(enteredPassword)) {
        password.setCustomValidity(
            "Password must be at least 8 characters long and contain at uppercase, lowercase, digit, and special characters."
        );
    } else {
        password.setCustomValidity("");
    }
});