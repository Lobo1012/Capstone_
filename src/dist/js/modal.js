// Jquery //

$(function() {
    // Edit Modal //
    $(document).on('click', '.edit', function(e) {
        e.preventDefault();
        $('#edit').modal('show');
        const id = $(this).data('id');
        getRow(id);
        
    });

    // Edit Customer Modal //
    $(document).on('click', '.editCustomerbtn', function(e) {
        e.preventDefault();
        $('#editCustomer').modal('show');
            $tr = $(this).closest('tr');
            var data = $tr.children("td").map(function () {
                return $(this).text();
            }).get();
            console.log(data);
            $('#editCustomer_id').val(data[0]);
            $('#editCustomer_fname').val(data[1]);
            $('#editCustomer_lname').val(data[2]);
            $('#editCustomer_email').val(data[3]);
            $('#editCustomer_contact').val(data[4]);
    });

    // // Delete Customer Modal //
    // $(document).on('click', '.deleteCustomer_acc', function(e) {
    //     e.preventDefault();
    //     $('#deletemodal').modal('show');
    //         $tr = $(this).closest('tr');
    //         var data = $tr.children("td").map(function () {
    //             return $(this).text();
    //         }).get();
    //         console.log(data);
    //         $('#delete_id').val(data[0]);
            
    // });
    
    //Customer Data display//
    $(document).on('click', '.customer_details', function(e) {
        e.preventDefault();
        $('#displayCustomer').modal('show');
            $tr = $(this).closest('tr');
            var data = $tr.children("td").map(function () {
                return $(this).text();
            }).get();
            console.log(data);
            $('#display_fname').text(data[1]);
            $('#display_lname').text(data[2]);
            $('#display_email').text(data[3]);
            $('#display_contact').text(data[4]);
            $('#display_role').text(data[6]);
            $('#display_status').text(data[7]);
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

    // Update Profile //
    $(document).on('click', '.update_profile', function(e) {
        e.preventDefault();
        $('#update_profile').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Approved //
    $(document).on('click', '.approveBtn', function(e) {
        e.preventDefault();
        $('#approveModal').modal('show');
            $tr = $(this).closest('tr');
            var data = $tr.children("td").map(function () {
                return $(this).text();
            }).get();
            console.log(data);
            $('#approve_id').val(data[0]);
    });

    // Disapproved //
    $(document).on('click', '.disapproveBtn', function(e) {
        e.preventDefault();
        $('#disapproveModal').modal('show');
            $tr = $(this).closest('tr');
            var data = $tr.children("td").map(function () {
                return $(this).text();
            }).get();
            console.log(data);
            $('#disapprove_id').val(data[0]);
    });
    


    // Add Venue //
    $(document).on('click', '#addVenueBtn', function () {
        $('#addVenuemodal').modal('show');
    });
    // Edit Venue //
    $(document) .on('click', '.editVenuebtn', function(e) {
        e.preventDefault();
        $('#editVenuemodal').modal('show');
            $tr = $(this).closest('tr');
            var data = $tr.children("td").map(function () {
                return $(this).text();
            }).get();
            console.log(data);
            $('#editVenue_id').val(data[0]);
            $('#editVenue_name').val(data[1]);
    }); 
    // Delete Venue //
    $(document) .on('click', '.deleteVenuebtn', function(e) {
        e.preventDefault();
        $('#deleteVenuemodal').modal('show');
            $tr = $(this).closest('tr');
            var data = $tr.children("td").map(function () {
                return $(this).text();
            }).get();
            console.log(data);
            $('#deleteVenue_id').val(data[0]);
    }); 


});