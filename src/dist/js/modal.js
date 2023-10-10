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
            $('#update_id').val(data[0]);
            $('#fname').val(data[1]);
            $('#lname').val(data[2]);
            $('#email').val(data[3]);
            $('#contact').val(data[4]);
    });

    // Delete Customer Modal //
    $(document).on('click', '.deleteCustomer_acc', function(e) {
        e.preventDefault();
        $('#deletemodal').modal('show');
            $tr = $(this).closest('tr');
            var data = $tr.children("td").map(function () {
                return $(this).text();
            }).get();
            console.log(data);
            $('#delete_id').val(data[0]);
            $('#delete_fname').val(data[1]);
            $('#delete_lname').val(data[2]);
            $('#delete_email').val(data[3]);
            $('#delete_contact').val(data[4]);
    });
    
    //Customer Data display//
    $(document).on('click', '.customer_details', function(e) {
        e.preventDefault();
        $('#displayCustomer').modal('show');
            $tr = $(this).closest('tr');
            var data = $tr.children("td").map(function () {
                return $(this).text();
            }).get();
            console.log(data);
            $('#display_id').val(data[0]);
            $('#display_fname').val(data[1]);
            $('#display_lname').val(data[2]);
            $('#display_email').val(data[3]);
            $('#display_contact').val(data[4]);
            $('#display_role').val(data[6]);
            $('#display_status').val(data[7]);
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