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