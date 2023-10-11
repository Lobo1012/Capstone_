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
// function getCustomerRow(id) {
//     $.ajax({
//       type: 'POST',
//       url: 'voters_row.php',
//       data: {
//         id: id
//       },
//       dataType: 'json',
//       success: function(response) {
//         $('.id').val(response.id);
//         $('#edit_firstname').val(response.firstname);
//         $('#edit_lastname').val(response.lastname);
//         $('#edit_email').val(response.email);
//         $('#edit_password').val(response.password);
//         $('.fullname').html(response.firstname + ' ' + response.lastname);
//       }
//     });
//   }