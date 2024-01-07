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


/* Backup Code in Case 
const passwordField = document.querySelector("#password"),
    togglePassword = () => {
        const e = document.querySelector("#password");
        e.type = "password" === e.type ? "text" : "password";
    },
    toggleOldPassword = () => {
        const e = document.querySelector("#old-password");
        e.type = "password" === e.type ? "text" : "password";
    },
    toggleNewPassword = () => {
        const e = document.querySelector("#new-password");
        e.type = "password" === e.type ? "text" : "password";
    };
passwordField.addEventListener("input", function (e) {
    const t = e.target.value,
        s = new RegExp("^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*])(?=.{8,})");
    s.test(t) ? passwordField.setCustomValidity("") : passwordField.setCustomValidity("Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, one digit, and one special character.");
});

*/