const registerform = document.getElementById('register-form');
const firstname = document.getElementById('firstname');
const lastname = document.getElementById('lastname');
const email = document.getElementById('email');
const phone = document.getElementById('phone');
const address = document.getElementById('address');
const password = document.getElementById('password');
const reenterPassword = document.getElementById('reenter-password');

firstname.addEventListener('input', () => {
    firstnameInputs();
});

lastname.addEventListener('input', () => {
    lastnameInputs();
});

phone.addEventListener('input', () => {
    phoneInputs();
});

address.addEventListener('input', () => {
    addressInputs();
});

email.addEventListener('input', () => {
    emailInputs();
});

password.addEventListener('input', () => {
    passwordInputs();
});

reenterPassword.addEventListener('input', () => {
    passwordInputs();
});


const setError = (element, message) => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = message;
    inputControl.classList.add('error');
    inputControl.classList.remove('success');
};

const setSuccess = (element) => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = '';
    inputControl.classList.add('success');
    inputControl.classList.remove('error');
};

const isValidEmail = (email) => {
    const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase());
};

const isPassword = (password) => {
    const passwordRegex = /^(?=.*[A-Z])(?=.*[!@#$%^&*])(?=.*[0-9])(?=.*[a-z]).{8,}$/;
    return passwordRegex.test(password);
};

const firstnameInputs = () => {
    const firstnameValue = firstname.value.trim();

    if (firstnameValue === '') {
        setError(firstname, 'First name is required');
    } else {
        setSuccess(firstname);
    }
};
const lastnameInputs = () => {
    const lastnameValue = lastname.value.trim();

    if (lastnameValue === '') {
        setError(lastname, 'Last name is required');
    } else {
        setSuccess(lastname);
    }
};

const phoneInputs = () => {
    const phoneValue = phone.value.trim();

    if (phoneValue === '') {
        setError(phone, 'Phone is required');
    } else if (phoneValue.length !== 11) {
        setError(phone, 'Phone number must be 11 digits');
    } else {
        setSuccess(phone);
    }
};

const addressInputs = () => {
    const addressValue = address.value.trim();
    if (addressValue === '') {
        setError(address, 'Address is required');
    } else {
        setSuccess(address);
    }
};

const emailInputs = () => {
    const emailValue = email.value.trim();

    if (emailValue === '') {
        setError(email, 'Email is required');
    } else if (!isValidEmail(emailValue)) {
        setError(email, 'Provide a valid email address');
    } else {
        setSuccess(email);
    }
};

const passwordInputs = () => {
    const passwordValue = password.value.trim();
    const reenterPasswordValue = reenterPassword.value.trim();

    if (passwordValue === '') {
        setError(password, 'Password is required');
    } else if (passwordValue.length < 8) {
        setError(password, 'Password must be at least 8 characters');
    } else if (!isPassword(passwordValue)) {
        setError(password, 'Uppercase & Special characters required');
    } else {
        setSuccess(password);
    }

    if (reenterPasswordValue === '') {
        setError(reenterPassword, 'Please confirm your password');
    } else if (reenterPasswordValue !== passwordValue) {
        setError(reenterPassword, 'Passwords do not match');
    } else {
        setSuccess(reenterPassword);
    }
};

    registerform.addEventListener('submit', (e) => {
        e.preventDefault();
        firstnameInputs();
        lastnameInputs();
        phoneInputs();
        addressInputs();
        emailInputs();
        passwordInputs();

    if (
        firstname.parentElement.classList.contains('success') &&
        lastname.parentElement.classList.contains('success') &&
        phone.parentElement.classList.contains('success') &&
        address.parentElement.classList.contains('success') &&
        email.parentElement.classList.contains('success') &&
        password.parentElement.classList.contains('success') &&
        reenterPassword.parentElement.classList.contains('success')
    ) {
        registerform.submit();
    }
});
