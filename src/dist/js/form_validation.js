
// Function to validate booking duration
function validateBookingDuration() {
    // Get start and end time values
    var startTime = document.getElementById('start_time').valueAsDate;
    var endTime = document.getElementById('end_time').valueAsDate;

    // Calculate time difference in milliseconds
    var timeDiff = endTime - startTime;

    // Convert time difference to hours
    var hoursDiff = timeDiff / (1000 * 3600);

    // Check if the duration is less than 1 hour
    if (hoursDiff < 1) {
        // Set custom validity message
        document.getElementById('end_time').setCustomValidity('Minimum booking duration is 1 hour.');
    } else {
        // Clear custom validity message
        document.getElementById('end_time').setCustomValidity('');
    }
}

/* Cancelled Bootstrap form validation, you cant modify the message to dynamic unless we are using pure css
(() => {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }

            form.classList.add('was-validated')
        }, false)
    })
})() */