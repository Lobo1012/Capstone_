$(document).ready(function() {
    var table = $('#example').DataTable({
        responsive: true,
        lengthChange: true,
        autoWidth: false,
        buttons: [
            {
                extend: 'csv',
                className: 'btn btn-light btn-sm btn-flat',
                text: 'CSV'
            },
            {
                extend: 'excel',
                className: 'ml-2 btn btn-light btn-sm btn-flat',
                text: 'Excel'
            },
            {
                extend: 'pdf',
                className: 'ml-2 btn btn-light btn-sm btn-flat',
                text: 'PDF'
            },
            {
                extend: 'print',
                className: 'ml-2 btn btn-light btn-sm btn-flat',
                text: 'Print'
            }
        ]
    });
    table.buttons().container().appendTo($('#example_wrapper .col-md-6:eq(0)'));
});
