const phoneInput = document.querySelector('#phone');

phoneInput.addEventListener('input', (e) => {
const value = phoneInput.value;

    // Limit the input to 11 digits
    if (value.length > 11) {
        phoneInput.value = value.slice(0, 11);
    }
});