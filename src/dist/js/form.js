const pwShowHide = document.querySelectorAll(".show"),
links = document.querySelectorAll(".link");

pwShowHide.forEach(eyeIcon => {
eyeIcon.addEventListener("click", () => {
    let pwFields = eyeIcon.parentElement.parentElement.querySelectorAll(".password");
    pwFields.forEach(password => {
        if(password.type === "password"){
            password.type = "text";
            return;
        }
        password.type = "password";
    })
})
})

pwShowHide.addEventListener("input", function (e) {
    const t = e.target.value,
        s = new RegExp("^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*])(?=.{8,})");
    s.test(t) ? pwShowHide.setCustomValidity("") : pwShowHide.setCustomValidity("Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, one digit, and one special character.");
});


// Toggle Password and re-enter password.
const passwordInputs = document.querySelectorAll('.password');
const togglePasswords = document.querySelectorAll('.toggle-password');

togglePasswords.addEventListener('change', (event) => {
    passwordInputs.forEach((input) => {
    input.type = event.target.checked ? 'text' : 'password';
    });
});