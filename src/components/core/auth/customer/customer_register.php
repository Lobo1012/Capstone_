<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/customer_validate.php';
require_once __DIR__ . '/customer.php';

// Get the ID of the selected venue.
if (isset($_SESSION['selected_venue'])) {
    $selected_venue = $_SESSION['selected_venue'];
}

// Customer register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['register-first-name'];
    $last_name = $_POST['register-last-name'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $address = $_POST['register-address'];
    $password = $_POST['register-password'];
    $reenter_password = $_POST['reenter-password'];
    $otp = generateOTP();
    $user = $first_name . ' ' . $last_name;

    $error = customerRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $address, $password, $reenter_password);

    if ($error > 0) {
        redirectWithMessage('register-error', strval($error), '../../../../customer/register.php');
    } else {
        $success = customerRegister($pdo, $first_name, $last_name, $email, $phone, $address, $password, $otp);

        if ($success === true) {
            // Notification.
            $notif_type = "customer account";
            $notif_message = "New customer account has been registered.";
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Customer';
            $message = 'Customer account by '. $first_name .' '. $last_name .' has been registered.';
            insertHistory($pdo, $role, $message);
            
            include_once '../../mail/register-otp.php';
            $_SESSION['verify_email'] = $email;
            $_SESSION['verify_user'] = $first_name . ' ' . $last_name;

            if (empty($selected_venue)) {
                redirectWithMessage('register-success', 'OTP has been Sent to your Email!', '../../../../customer/register-otp.php');
            } else {
                redirectWithMessage('register-success', 'OTP has been Sent to your Email!', '../../../../customer/register-otp.php?selected_venue=' . $selected_venue);
            }
        } else {
            redirectWithMessage('register-error', 'Register failed.', '../../../../customer/register.php');
        }
    }

}

// Close the database connection.
$pdo = null;