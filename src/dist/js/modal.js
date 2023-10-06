// Jquery //

$(function() {
    // Edit Modal //
    $(document).on('click', '.edit', function(e) {
        e.preventDefault();
        $('#edit').modal('show');
        const id = $(this).data('id');
        getRow(id);
        
    });
    
    // Delete Modal //
    $(document).on('click', '.delete', function(e) {
        e.preventDefault();
        $('#delete').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Details Modal //
    $(document).on('click', '.details', function(e) {
        e.preventDefault();
        $('#details').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Admin Logout Modal //
    $(document).on('click', '.logout', function(e) {
        e.preventDefault();
        $('#logout').modal('show');
        
    });
 // Edit Customers //
    $(document) .on('click', '.editbtn', function(e) {
        e.preventDefault();
        $('#editmodal').modal('show');
            $tr = $(this).closest('tr');
            var data = $tr.children("td").map(function () {
                return $(this).text();
            }).get();
            console.log(data);
            $('#update_id').val(data[0]);
            $('#fname').val(data[1]);
            $('#lname').val(data[2]);
            $('#email').val(data[3]);
            $('#contact').val(data[4]);
            $('#password').val(data[6]);
    }); 

    // Add Venue //
    $(document).on('click', '#addVenueModal', function () {
        $('#addmodal').modal('show');
    });
    // Edit Venue //
    $(document) .on('click', '.editVenuebtn', function(e) {
        e.preventDefault();
        $('#editmodal').modal('show');
            $tr = $(this).closest('tr');
            var data = $tr.children("td").map(function () {
                return $(this).text();
            }).get();
            console.log(data);
            $('#venue_id').val(data[0]);
            $('#venue_name').val(data[1]);
    }); 

    // Request Modal //
    $(document).on('click', '.request', function(e) {
        e.preventDefault();
        $('#request').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Book Modal //
    $(document).on('click', '.book', function(e) {
        e.preventDefault();
        $('#book').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });
});

    // Update Profile //
    $(document).on('click', '.update_profile', function(e) {
        e.preventDefault();
        $('#update_profile').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Approved //
    $(document).on('click', '.approve', function(e) {
        e.preventDefault();
        $('#approve').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Disapproved //
    $(document).on('click', '.disapprove', function(e) {
        e.preventDefault();
        $('#disapprove').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });
});