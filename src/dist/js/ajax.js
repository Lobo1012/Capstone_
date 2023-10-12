// Fetching Data Event-list //
function getRow(id) {
    $.ajax({
        type: 'POST',
        url: '../admin/event-list.php',
        data: {
            id: id
        },
        dataType: 'json',
        success: function(response) {
            $('.id').val(response.canid);
            $('#edit_event').val(response.event);
            $('#edit_description').val(response.description);
        }
    });
}

// Get Data Customer-list 
function getCustomerRow(id) {
    $.ajax({
        type: 'POST',
        url: '../components/core/admin/customer/customer.php',
        data: {
            id: id
        },
        dataType: 'json',
        success: function(response) {
            $('#update_id').val(response.id);
            $('#edit_firstname').val(response.first_name);
            $('#edit_lastname').val(response.last_name);
            $('#edit_email').val(response.email);
            $('#edit_contact').val(response.phone);
        }
    });
}