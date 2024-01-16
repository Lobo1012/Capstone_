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
$bodyContent .= "We regret to inform you that your $type booking was cancelled due to:";
$bodyContent .= "<br>";
$bodyContent .= "$reason";
$bodyContent .= "<br>";
$bodyContent .= "<br>";
$bodyContent .= "<p><strong>Cancellation Policy:</strong> University activities may take priority and necessitate the cancellation or reschedule of booked events with immediate notice. The Venue Management Office (IGP) will provide alternative options where feasible.</p>";
$bodyContent .= "<br>";
$bodyContent .= "We understand that cancellations can be inconvenient, and we apologize for any disruption this may cause.";
$bodyContent .= "<br>";
$bodyContent .= "<p>Please feel free to reach out if you have any questions or if you would like to reschedule.</p>";
$bodyContent .= "<br>";
$bodyContent .= "<p>Regards,</p>";
$bodyContent .= "<p>EverdevTeam</p>";
$bodyContent .= "</body>";
$bodyContent .= "</html>";

$mail->Subject = "Booking Cancellation - EverdevTeam";
$mail->Body = $bodyContent;
$mail->AltBody = "This is the plain text version of the email content";

if (!$mail->send()) { header('location: ../index.php');
}
