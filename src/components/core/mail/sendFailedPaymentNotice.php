<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require '../../../../../../../vendor/autoload.php';

$developmentMode = false;
$mail = new PHPMailer($developmentMode);

$mail->IsSMTP();
$mail->Host = 'smtp.gmail.com'; // Specify main and backup SMTP servers
$mail->SMTPAuth = true; // Enable SMTP authentication
$mail->Username = 'projectqr00@gmail.com';// SMTP username
$mail->Password = 'jalrejeyeajpvzge'; // SMTP password
$mail->Debug = 1;
// Enable TLS encryption, ssl also accepted

//$mail->addCC('kramcortes7@gmail.com');

//SENDING OTP CODE WITH THIS PRESET INFORMATION
$mail->SMTPSecure = 'tls';
$mail->Port = 587;// TCP port to connect t
$mail->setFrom('projectqr00@gmail.com', 'QRProject');
$mail->From = 'projectqr00@gmail.com';
$mail->FromName = 'EVSU - EVRS TEAM';
$mail->addAddress('projectqr00@gmail.com'); // Add a recipient
$mail->AddCC($email, $user);


$mail->isHTML(true);// Set email format to HTML

$bodyContent = "<!DOCTYPE html>";
$bodyContent .= "<html>";
$bodyContent .= "<head>";
$bodyContent .= "<meta charset='utf-8'>";
$bodyContent .= "<style>";
$bodyContent .= "body { background-color: black; color: white; }";
$bodyContent .= "</style>";
$bodyContent .= "</head>";
$bodyContent .= "<body>";
$bodyContent .= "<br>";
$bodyContent .= "<p>Dear $user,</p>";
$bodyContent .= "<br>";
$bodyContent .= "We regret to inform you that your booking payment for the event '$event_name' has failed.";
$bodyContent .= "<br>";
$bodyContent .= "We understand that this inconvenience may cause disruption, and we apologize for any inconvenience.";
$bodyContent .= "<br>";
$bodyContent .= "<p>Please review the payment details and ensure that there are sufficient funds or use an alternative payment method to complete the booking.</p>";
$bodyContent .= "<br>";
$bodyContent .= "<p>If you have any questions or need assistance, feel free to reach out to us. We appreciate your understanding.</p>";
$bodyContent .= "<br>";
$bodyContent .= "<p>Regards,</p>";
$bodyContent .= "<p>EverdevTeam</p>";
$bodyContent .= "</body>";
$bodyContent .= "</html>";

$mail->Subject = "Booking Payment Failure - EverdevTeam";
$mail->Body = $bodyContent;
$mail->AltBody = "This is the plain text version of the email content";


if (!$mail->send()) { header('location: ../index.php');
}
