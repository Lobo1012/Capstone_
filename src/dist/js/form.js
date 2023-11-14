
// Function to toggle show and hide password
togglePassword = () => {
    const passwordInput = document.querySelector('#password');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
    } else {
        passwordInput.type = 'password';
    }
}
// Function Toggle Old Password
toggleOldPassword = () => {
    const newPasswordInput = document.querySelector('#old-password');
    if (newPasswordInput.type === 'password') {
        newPasswordInput.type = 'text';
    } else {
        newPasswordInput.type = 'password';
    }
}

// Function Toggle New Password
toggleNewPassword = () => {
    const oldPasswordInput = document.querySelector('#new-password');
    if (oldPasswordInput.type === 'password') {
        oldPasswordInput.type = 'text';
        oldPasswordInput.type = 'password';
    }
}

// Validate Characters //
password.addEventListener("input", function (e) {
    const enteredPassword = e.target.value;
    const regex = new RegExp("^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#\$%\^&\*])(?=.{8,})");
    // validate password
    // const regex =
    //     /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@!!%*?&.\s])[A-Za-z\d@$!%*?&]{8,}$/;
    if (!regex.test(enteredPassword)) {
        password.setCustomValidity(
            "Password must be at least 8 characters long and contain at uppercase, lowercase, digit, and special characters."
        );
    } else {
        password.setCustomValidity("");
    }
});
