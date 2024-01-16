const bookform = document.getElementById('book-now');
const eventname = document.getElementById('event');
const org = document.getElementById('organization');
const desc = document.getElementById('description');
const type = document.getElementById('event_type');
const venue = document.getElementById('request_venue');
const attendess = document.getElementById('number_of_attendees');
const startDate = document.getElementById('date-start');
const endDate = document.getElementById('date-end');
const startTime = document.getElementById('start_time');
const endTime = document.getElementById('end_time');

eventname.addEventListener('input', () => {
    departmentEvent();
});

org.addEventListener('input', () => {
    departmentOrganization();
});

desc.addEventListener('input', () => {
    departmentDesc();
});
type.addEventListener('input', () => {
    departmentType();
});

venue.addEventListener('input', () => {
    departmentVenue();
});

attendess.addEventListener('input', () => {
    departmentAttendess();
});

startDate.addEventListener('input', () => {
    departmentStartDate();
});

endDate.addEventListener('input', () => {
    departmentEndDate();
});

startTime.addEventListener('input', () => {
    departmentStartTime();
});

endTime.addEventListener('input', () => {
    departmentEndTime();
});

const setError = (element, message) => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = message;
    inputControl.classList.add('error');
    inputControl.classList.remove('success');
};

const setSuccess = element => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = '';
    inputControl.classList.add('success');
    inputControl.classList.remove('error');
};

const departmentEvent = () => {
    const eventValue = eventname.value.trim();

    if (eventValue === '') {
        setError(eventname, 'Event name is required');
    } else {
        setSuccess(eventname);
    }
};

const departmentOrganization = () => {
    const orgValue = org.value.trim();

    if (orgValue === '') {
        setError(org, 'Organization is required');
    } else {
        setSuccess(org);
    }
};

const departmentDesc = () => {
    const descValue = desc.value.trim();

    if (descValue === '') {
        setError(desc, 'Description is required');
    } else {
        setSuccess(desc);
    }
};

const departmentType = () => {
    const typeValue = type.value.trim();

    if (typeValue === '' || typeValue === 'Event type') {
        setError(type, 'Please select an event type');
    } else {
        setSuccess(type);
    }
};

const departmentVenue = () => {
    const venueValue = venue.value.trim();
    if (venueValue === '' || venueValue === 'Choose Venue') {
        setError(venue, 'Please select a venue');
    } else {
        setSuccess(venue);
    }
};

const departmentAttendess = () => {
    const attendessValue = attendess.value.trim();

    if (attendessValue === '') {
        setError(attendess, 'No of attendess is required');
    } else {
        setSuccess(attendess);
    }
}; 

const departmentStartDate = () => {
    const startDateValue = startDate.value.trim();

    if (startDateValue === '') {
        setError(startDate, 'Start Date is required');
    } else {
        setSuccess(startDate);
    }
};
    
const departmentEndDate = () => {
    const endDateValue = endDate.value.trim();

    if (endDateValue === '') {
        setError(endDate, 'End date is required');
    } else {
        setSuccess(endDate);
    }
};

const departmentStartTime = () => {
    const startTimeValue = startTime.value.trim();

    if (startTimeValue === '') {
        setError(startTime, 'Start Time is required');
    } else {
        setSuccess(startTime);
    }
};

const departmentEndTime = () => {
    const endTimeValue = endTime.value.trim();

    if (endTimeValue === '') {
        setError(endTime, 'End Time is required');
    } else {
        setSuccess(endTime);
    }
};

    bookform.addEventListener('submit', (e) => {
        e.preventDefault();
        departmentEvent();
        departmentOrganization();
        departmentDesc();
        departmentType();
        departmentVenue();
        departmentAttendess();
        departmentStartDate();
        departmentEndDate();
        departmentStartTime();
        departmentEndTime();

    if (
        eventname.parentElement.classList.contains('success') &&
        org.parentElement.classList.contains('success') &&
        desc.parentElement.classList.contains('success') &&
        type.parentElement.classList.contains('success') &&
        venue.parentElement.classList.contains('success') &&
        attendess.parentElement.classList.contains('success') &&
        startDate.parentElement.classList.contains('success') &&
        endDate.parentElement.classList.contains('success') &&
        startTime.parentElement.classList.contains('success') &&
        endTime.parentElement.classList.contains('success')
    ) {
        bookform.submit();
    }
});
