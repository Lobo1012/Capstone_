// Get all nav links
const navLinks = document.querySelectorAll('.nav-link');

  // Loop through the links 
    navLinks.forEach(link => {

  // If the link href matches the current URL
    if (link.href === window.location.href) {

    // Add active class
    link.classList.add('active');
    }
});

// uibutton //
$.widget.bridge('uibutton', $.ui.button)
