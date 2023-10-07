$(document).ready(function () {

    $('.deletebtn').on('click', function () {

        $('#deletemodal').modal('show');

        $tr = $(this).closest('tr');

        var data = $tr.children("td").map(function () {
            return $(this).text();
        }).get();

        console.log(data);

        $('#delete_id').val(data[0]);
        $('#fname').val(data[1]);
        $('#lname').val(data[2]);
        $('#email').val(data[3]);
        $('#contact').val(data[4]);
        $('#password').val(data[6]);
    });
});


$(document).ready(function () {
    $('.deleteVenuebtn').on('click', function () {
        $('#deletemodal').modal('show');
        $tr = $(this).closest('tr');
        var data = $tr.children("td").map(function () {
            return $(this).text();
        }).get();
        console.log(data);
        $('#delete_id').val(data[0]);
    });
});