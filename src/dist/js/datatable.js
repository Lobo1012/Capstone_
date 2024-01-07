$(document).ready(function () {
    var e = $("#example").DataTable({ responsive: !0, lengthChange: !0, autoWidth: !1 });
    e.buttons().container().appendTo($("#example_wrapper .col-md-6:eq(0)"));
});
