const bookform = document.getElementById('book-now');
const eventname = document.getElementById('event');
const desc = document.getElementById('description');
const type = document.getElementById('event_type');
const venue = document.getElementById('request_venue');
const attendess = document.getElementById('number_of_attendees');
const startDate = document.getElementById('date-start');
const endDate = document.getElementById('date-end');
const startTime = document.getElementById('start_time');
const endTime = document.getElementById('end_time');

eventname.addEventListener('input', () => {
    customerEvent();
});
desc.addEventListener('input', () => {
    customerDesc();
});
type.addEventListener('input', () => {
    customerType();
});

venue.addEventListener('input', () => {
    customerVenue();
});

attendess.addEventListener('input', () => {
    customerAttendess();
});

startDate.addEventListener('input', () => {
    customerStartDate();
});

endDate.addEventListener('input', () => {
    customerEndDate();
});

startTime.addEventListener('input', () => {
    customerStartTime();
});

endTime.addEventListener('input', () => {
    customerEndTime();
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

const customerEvent = () => {
    const eventValue = eventname.value.trim();

    if (eventValue === '') {
        setError(eventname, 'Event name is required');
    } else {
        setSuccess(eventname);
    }
};

const customerDesc = () => {
    const descValue = desc.value.trim();

    if (descValue === '') {
        setError(desc, 'Description is required');
    } else {
        setSuccess(desc);
    }
};

const customerType = () => {
    const typeValue = type.value.trim();

    if (typeValue === '' || typeValue === 'Event type') {
        setError(type, 'Please select an event type');
    } else {
        setSuccess(type);
    }
};

const customerVenue = () => {
    const venueValue = venue.value.trim();
    if (venueValue === '' || venueValue === 'Choose Venue') {
        setError(venue, 'Please select a venue');
    } else {
        setSuccess(venue);
    }
};

const customerAttendess = () => {
    const attendessValue = attendess.value.trim();

    if (attendessValue === '') {
        setError(attendess, 'No of Attendess is required');
    } else {
        setSuccess(attendess);
    }
}; 

const customerStartDate = () => {
    const startDateValue = startDate.value.trim();

    if (startDateValue === '') {
        setError(startDate, 'Start Date is required');
    } else {
        setSuccess(startDate);
    }
};
    
const customerEndDate = () => {
    const endDateValue = endDate.value.trim();

    if (endDateValue === '') {
        setError(endDate, 'End date is required');
    } else {
        setSuccess(endDate);
    }
};

const customerStartTime = () => {
    const startTimeValue = startTime.value.trim();

    if (startTimeValue === '') {
        setError(startTime, 'Start Time is required');
    } else {
        setSuccess(startTime);
    }
};

const customerEndTime = () => {
    const endTimeValue = endTime.value.trim();

    if (endTimeValue === '') {
        setError(endTime, 'End Time is required');
    } else {
        setSuccess(endTime);
    }
};

    bookform.addEventListener('submit', (e) => {
        e.preventDefault();
        customerEvent();
        customerDesc();
        customerType();
        customerVenue();
        customerAttendess();
        customerStartDate();
        customerEndDate();
        customerStartTime();
        customerEndTime();

    if (
        eventname.parentElement.classList.contains('success') &&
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
