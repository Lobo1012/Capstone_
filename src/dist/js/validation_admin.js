const adminform = document.getElementById('admin-form');
const adminusername = document.getElementById('username');
const adminpassword = document.getElementById('password');

adminusername.addEventListener('input', () => {
    checkUsername();
});

adminpassword.addEventListener('input', () => {
    checkPassword();
});

const errormessage = (element, message) => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = message;
    inputControl.classList.add('error');
    inputControl.classList.remove('success');
};

const successmessage = (element) => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = '';
    inputControl.classList.add('success');
    inputControl.classList.remove('error');
};

const adminPassword = (password) => {
    const passwordRegex = /^(?=.*[A-Z])(?=.*[!@#$%^&*])(?=.*[0-9])(?=.*[a-z]).{8,}$/;
    return passwordRegex.test(password);
};

const checkUsername = () => {
    const usernameValue = adminusername.value.trim();

    if (usernameValue === '') {
        errormessage(adminusername, 'Username is required');
    } else {
        successmessage(adminusername);
    }
};

const checkPassword = () => {
    const loginpasswordValue = adminpassword.value.trim();

    if (loginpasswordValue === '') {
        errormessage(adminpassword, 'Password is required');
    } else if (loginpasswordValue.length < 8) {
        errormessage(adminpassword, 'Password must be at least 8 characters');
    } else if (!adminPassword(loginpasswordValue)) {
        errormessage(adminpassword, 'Uppercase & Special characters required');
    } else {
        successmessage(adminpassword);
    }
};

adminform.addEventListener('submit', (e) => {
    e.preventDefault();
    checkUsername();
    checkPassword();

    if (
        adminusername.parentElement.classList.contains('success') &&
        adminpassword.parentElement.classList.contains('success')
    ) {
        adminform.submit();
    }
});
