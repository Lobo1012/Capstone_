<script>
    paypal.Button.render({
        env: 'sandbox', // change for production if app is live,
        client: {
            sandbox: 'ATxjwtJ8PfoiuH7yzMOP9MXeQeYV46yN9Ws53_HbVOT7bDyhSplgE5PtMThf1e-P0kQszXTPVLmS0hEI',
            //production: 'AaBHKJFEej4V6yaArjzSx9cuf-UYesQYKqynQVCdBlKuZKawDDzFyuQdidPOBSGEhWaNQnnvfzuFB9SM'
        },
        commit: true, // Show a 'Pay Now' button
        style: {
            // layout:  'vertical',
            size: 'large',
            color:   'gold',
            shape:   'rect',
            label:   'paypal'
        },
        payment: function (data, actions) {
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
        onAuthorize: function (data, actions) {
            return actions.payment.execute().then(function (payment) {
                // Get the booking ID (replace this with your actual logic to retrieve the ID)
                const bookingId = <?= $booking_id ?>; // Example ID		
                Swal.fire({
                    title: 'Thank you!',
                    text: 'Paypal purchase successful.',
                    icon: 'success',
                    confirmButtonText: 'OK',
                }).then(function () {
                    // Redirect to booking.php with the ID
                    window.location.href = '../components/core/admin/booking/customer_booking/paypal_success.php?booking_id=' + bookingId;
                });
            }).catch(function (error) {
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