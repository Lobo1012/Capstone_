function triggerFileInput(modalClass) {
    // Trigger the click event of the file input in the specified modal
    document.querySelector(`.${modalClass} .photo-input`).click();
}

function displaySelectedImage(modalClass) {
    // Get the file input and the image element in the specified modal
    var input = document.querySelector(`.${modalClass} .photo-input`);
    var image = document.querySelector(`.${modalClass} .profile-image`);

    // Check if a file is selected
    if (input.files && input.files[0]) {
        // Create a FileReader to read the selected file
        var reader = new FileReader();

        // Set a callback function to execute when the file is loaded
        reader.onload = function (e) {
            // Update the source of the image element with the loaded file
            image.src = e.target.result;
        };

        // Read the selected file as a data URL
        reader.readAsDataURL(input.files[0]);
    }
}