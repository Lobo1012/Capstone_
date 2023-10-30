$(document).ready(function() {
    var table = $('#example').DataTable({
        responsive: true,
        lengthChange: true,
        autoWidth: false,
    });
    table.buttons().container().appendTo($('#example_wrapper .col-md-6:eq(0)'));
});

