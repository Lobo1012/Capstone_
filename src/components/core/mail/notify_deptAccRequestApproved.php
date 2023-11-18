<?php 
use PHPMailer\PHPMailer\PHPMailer; 
// require '../../../../../phpmailer/phpmailer/src/PHPMailer.php';
// require '../../../../../phpmailer/phpmailer/src/SMTP.php';
// require '../../../../../phpmailer/phpmailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';


$developmentMode = false;
$mail = new PHPMailer($developmentMode);

$mail->IsSMTP();
$mail->Host = 'smtp.gmail.com';             // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                   // Enable SMTP authentication
$mail->Username = 'projectqr00@gmail.com';          // SMTP username
$mail->Password = 'jalrejeyeajpvzge'; // SMTP password
$mail->Debug = 1;
// Enable TLS encryption, ssl also accepted

//$mail->addCC('kramcortes7@gmail.com');

//SENDING OTP CODE WITH THIS PRESET INFORMATION
$mail->SMTPSecure = 'tls';
$mail->Port = 587;                        // TCP port to connect t					
$mail->setFrom('projectqr00@gmail.com', 'QRProject');
$mail->From = 'projectqr00@gmail.com';
$mail->FromName = 'EVSU - EVRS TEAM';
$mail->addAddress('projectqr00@gmail.com');   // Add a recipient
$mail->AddCC($email, $user);


$mail->isHTML(true);  // Set email format to HTML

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
$bodyContent .= "Your department account request has been approved.";
$bodyContent .= "<br>";
$bodyContent .= "<p>Please login to the system at:</p>";
$bodyContent .= "<a href='https://everdevthesis.tech/'>everdevthesis.tech</a>";
$bodyContent .= "<p>to start using your department account.</p>";
$bodyContent .= "<br>";
$bodyContent .= "<h4>Thank you for your interest in our system.</h4>";
$bodyContent .= "<br>";
$bodyContent .= "<p>Regards,</p>";
$bodyContent .= "<p>EVRS TEAM</p>";
$bodyContent .= "</body>";
$bodyContent .= "</html>";


$mail->Subject = "Account Request Approved - Everdevthesis.tech";
$mail->Body    = $bodyContent;
$mail->AltBody = "This is the plain text version of the email content";

if (!$mail->send()) {
	header('location: ../index.php');
}