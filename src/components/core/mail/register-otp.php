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
$mail->Host = 'smtp.gmail.com'; // Specify main and backup SMTP servers
$mail->SMTPAuth = true; // Enable SMTP authentication
$mail->Username = 'projectqr00@gmail.com'; // SMTP username
$mail->Password = 'jalrejeyeajpvzge'; // SMTP password
$mail->SMTPDebug = 1;
// Enable TLS encryption, ssl also accepted

//$mail->addCC('kramcortes7@gmail.com');

//SENDING OTP CODE WITH THIS PRESET INFORMATION
$mail->SMTPSecure = 'tls';
$mail->Port = 587; // TCP port to connect t					
$mail->setFrom('projectqr00@gmail.com', 'QRProject');
$mail->From = 'projectqr00@gmail.com';
$mail->FromName = 'EVSU - EVRS TEAM';
$mail->addAddress('projectqr00@gmail.com');  // Add a recipient
$mail->AddCC($email, $user);


$mail->isHTML(true);  // Set email format to HTML

$bodyContent = "<!DOCTYPE html>";
$bodyContent .= "<html>";
$bodyContent .= "<head>";
$bodyContent .= "<meta charset='utf-8'>";
$bodyContent .= "</head>";
$bodyContent .= "<body>";
$bodyContent .= "<br>";
$bodyContent .= "Your account has been successfully registered!";
$bodyContent .= "<p>Your OTP is: <b>$otp</b></p>";
$bodyContent .= "<b>Do not share this OTP with anyone.</b>";
$bodyContent .= "</body>";
$bodyContent .= "</html>";

$mail->Subject = 'EVSU-OCC OTP';
$mail->Body    = $bodyContent;
$mail->AltBody = "This is the plain text version of the email content";

if (!$mail->send()) {
	header('location: ../index.php');
}