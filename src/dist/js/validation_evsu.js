const evsuform = document.getElementById('evsu-form');
const evsuemail = document.getElementById('evsu_email');
const evsupassword = document.getElementById('evsu_password');

evsuemail.addEventListener('input', () => {
    evsuEm();
});

evsupassword.addEventListener('input', () => {
    evsuPass();
});

const error = (element, message) => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = message;
    inputControl.classList.add('error');
    inputControl.classList.remove('success');
};

const success = element => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = '';
    inputControl.classList.add('success');
    inputControl.classList.remove('error');
};

const evsuEmail = email => {
    const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase()) && email.endsWith('@evsu.edu.ph');
};

const evsuPassword = password => {
    const passwordRegex = /^(?=.*[A-Z])(?=.*[!@#$%^&*])(?=.*[0-9])(?=.*[a-z]).{8,}$/;
    return passwordRegex.test(password);
};

const evsuEm = () => {
    const evsuemailValue = evsuemail.value.trim();

    if (evsuemailValue === '') {
        error(evsuemail, 'Evsu email is required');
    } else if (!evsuEmail(evsuemailValue)) {
        error(evsuemail, 'Provide a valid email address ending with @evsu.edu.ph');
    } else {
        success(evsuemail);
    }
};


const evsuPass = () => {
    const evsupasswordValue = evsupassword.value.trim();

    if (evsupasswordValue === '') {
        error(evsupassword, 'Password is required');
    } else if (evsupasswordValue.length < 8) {
        error(evsupassword, 'Password must be at least 8 characters');
    } else if (!evsuPassword(evsupasswordValue)) {
        error(evsupassword, 'Uppercase & Special characters required');
    } else {
        success(evsupassword);
    }
};

evsuform.addEventListener('submit', e => {
    e.preventDefault();
    evsuEm();
    evsuPass();

    if (
        evsuemail.parentElement.classList.contains('success') &&
        evsupassword.parentElement.classList.contains('success')
    ) {
        evsuform.submit();
    }
});
