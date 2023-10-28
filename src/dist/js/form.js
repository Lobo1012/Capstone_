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
    } else {
        oldPasswordInput.type = 'password';
    }
}

// Add an input event listener for phone number validation.
// const input = document.querySelector('#phone');
// input.addEventListener('input', (e) => {
//     let value = input.value.replace(/\D/g, '');
//     if (value.length > 11) {
//         value = value.slice(0, 11);
//     }
//     input.value = value;
// });

// Add a paste event listener for phone number validation during paste.
// input.addEventListener('paste', (e) => {
//     const clipboardData = e.clipboardData || window.clipboardData;
//     let data = clipboardData.getData('text').replace(/\D/g, '');
//     if (data.length > 11) {
//         e.preventDefault();
//         data = data.slice(0, 11);
//     }
//     input.value = data;
// });