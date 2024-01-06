// Toggle password inputs
const togglePasswordCheckbox = document.querySelector('.toggle-password');

togglePasswordCheckbox.addEventListener('change', (event) => {
    const passwordInputs = document.querySelectorAll('.password');
    passwordInputs.forEach((input) => {
      input.type = event.target.checked ? 'text' : 'password';
    });
});  