<!-- Load jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>
<script src="../plugins/jquery/jquery.min.js"></script>
<!-- Load jQuery Migrate plugin -->  
<script src="https://code.jquery.com/jquery-migrate-3.4.1.min.js"></script>

<!-- Load FullCalendar -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<!-- Load jQuery UI -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<!-- Load OverlayScrollbars -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/overlayscrollbars/1.13.3/js/jquery.overlayScrollbars.min.js"></script>

<!-- Load DataTables --> 
<script src="https://cdn.datatables.net/v/bs4/jszip-3.10.1/dt-1.13.6/af-2.6.0/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/b-print-2.4.1/cr-1.7.0/fc-4.3.0/fh-3.4.0/kt-2.10.0/r-2.5.0/rg-1.4.0/rr-1.4.1/sc-2.2.0/sb-1.5.0/sp-2.2.0/sl-1.7.0/datatables.min.js"></script>

<!-- select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js" integrity="sha256-AFAYEOkzB6iIKnTYZOdUf9FFje6lOTYdwRJKwTN5mks=" crossorigin="anonymous"></script>

<!-- Bootstrap 4.6.2 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

<!-- Load sweetalert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>

<!-- Bootstrap file-->
<script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>


<!-- Load Custom Minified JS -->
<script>
paypal.Button.render({
  env: 'sandbox', // change for production if app is live,

	client: {
		sandbox: 'ATxjwtJ8PfoiuH7yzMOP9MXeQeYV46yN9Ws53_HbVOT7bDyhSplgE5PtMThf1e-P0kQszXTPVLmS0hEI',
		//production: 'AaBHKJFEej4V6yaArjzSx9cuf-UYesQYKqynQVCdBlKuZKawDDzFyuQdidPOBSGEhWaNQnnvfzuFB9SM'
	},

	commit: true, // Show a 'Pay Now' button

	style: {
		color: 'gold',
		size: 'large'
	},

	payment: function(data, actions) {
		return actions.payment.create({
		payment: {
			transactions: [
			{
				//total purchase
				amount: {
				total: '<?php echo $payment_details['totalPaymentFee']; ?>',
				currency: 'PHP'
				}
			}
			]
		}
		});
	},

	onAuthorize: function(data, actions) {
        return actions.payment.execute().then(function(payment) {
        // Get the booking ID (replace this with your actual logic to retrieve the ID)
        var bookingId = <?= $booking_id ?>; // Example ID
			
        Swal.fire({
            title: 'Thank you!',
            text: 'Paypal purchase successful.',
            icon: 'success',
            confirmButtonText: 'OK',
        }).then(function() {
            // Redirect to booking.php with the ID
            window.location.href = '../components/core/admin/booking/customer_booking/paypal_success.php?booking_id=' + bookingId;
        });
        }).catch(function(error) {
        // SweetAlert for failed transaction
        Swal.fire({
            title: 'Payment Failed',
            text: 'Please try again or contact support.',
            icon: 'error'
        });
        });
    },

}, '#paypal-button');

</script>
<!-- Load Custom Minified JS -->
<script src="../dist/js/modal.js"></script>
<script src="../dist/js/app.js"></script>
<script src="../dist/js/index.js"></script>
<script src="../dist/js/fileinput.js"></script>
<script src="../dist/js/custom_theme.js"></script>
<script src="../dist/js/datatable.js"></script>
<script src="../dist/js/schedule.js"></script>
<script src="../dist/js/select.js"></script>
<script src="../dist/js/toggle_password.js"></script>
<script src="../dist/js/form.js"></script>
<script src="../dist/js/show_pass.js"></script>
<script src="../dist/js/notifications/customer_notifications.js"></script>
<script src="../dist/js/customer_imagepreview.js"></script>