const loginform = document.getElementById('login-form');
const loginemail = document.getElementById('email');
const loginpassword = document.getElementById('password');

loginemail.addEventListener('input', () => {
    customerEmail();
});

loginpassword.addEventListener('input', () => {
    customerPassword();
});

const setInvalid = (element, message) => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = message;
    inputControl.classList.add('error');
    inputControl.classList.remove('success');
};

const setValid = element => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = '';
    inputControl.classList.add('success');
    inputControl.classList.remove('error');
};

const validEmail = email => {
    const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase());
};

const validPassword = password => {
    const passwordRegex = /^(?=.*[A-Z])(?=.*[!@#$%^&*])(?=.*[0-9])(?=.*[a-z]).{8,}$/;
    return passwordRegex.test(password);
};

const customerEmail = () => {
    const loginemailValue = email.value.trim();

    if (loginemailValue === '') {
        setInvalid(loginemail, 'Email is required');
    } else if (!validEmail(loginemailValue)) {
        setInvalid(loginemail, 'Provide a valid email address');
    } else {
        setValid(loginemail);
    }
};

const customerPassword = () => {
    const loginpasswordValue = password.value.trim();

    if (loginpasswordValue === '') {
        setInvalid(loginpassword, 'Password is required');
    } else if (loginpasswordValue.length < 8) {
        setInvalid(loginpassword, 'Password must be at least 8 characters');
    } else if (!validPassword(loginpasswordValue)) {
        setInvalid(loginpassword, 'Uppercase & Special characters required');
    } else {
        setValid(loginpassword);
    }
};

loginform.addEventListener('submit', (e) => {
    e.preventDefault();
    customerEmail();
    customerPassword();

    if (
        loginemail.parentElement.classList.contains('success') &&
        loginpassword.parentElement.classList.contains('success')
    ) {
        loginform.submit();
    }
});

