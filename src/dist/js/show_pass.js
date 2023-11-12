const passwordInput = document.getElementById('current-pass');
const showPasswordIcon = document.getElementById('show-password');
const newPasswordInput = document.getElementById('new-pass');
const showNewPasswordIcon = document.getElementById('show-new-password');
const retypeNewPasswordInput = document.getElementById('retype-new-pass');
const showRetypeNewPasswordIcon = document.getElementById('show-retype-new-password');

showPasswordIcon.addEventListener('click', () => {
    const type = passwordInput.type === 'password' ? 'text' : 'password';
    passwordInput.type = type;
    showPasswordIcon.className = type === 'password' ? 'fa fa-eye' : 'fa fa-eye-slash';
});

showNewPasswordIcon.addEventListener('click', togglePasswordVisibility.bind(null, newPasswordInput, showNewPasswordIcon));
showRetypeNewPasswordIcon.addEventListener('click', togglePasswordVisibility.bind(null, retypeNewPasswordInput, showRetypeNewPasswordIcon));

function togglePasswordVisibility(inputElement, iconElement) {
    const type = inputElement.type === 'password' ? 'text' : 'password';
    inputElement.type = type;
    iconElement.className = type === 'password' ? 'fa fa-eye' : 'fa fa-eye-slash';
}