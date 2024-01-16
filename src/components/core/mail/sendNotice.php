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
    $bodyContent .= "<p>This is to inform you that your booking for the <b>{$venue_name}</b> venue on <b>{$original_date}</b> may be affected due to an upcoming school event.</p>";
    $bodyContent .= "<br>";
    $bodyContent .= "<p>While we haven't finalized the new schedule yet, we are proactively reaching out to inform you of the potential change.</p>";
    $bodyContent .= "<br>";
    $bodyContent .= "<p>We understand that this may cause some uncertainty, and we apologize for any inconvenience it may bring.</p>";
    $bodyContent .= "<br>";
    $bodyContent .= "<p>We are diligently working to secure an alternative date and time for your booking. We will prioritize finding a suitable option and ensure you are informed as soon as the new schedule is confirmed.</p>";
    $bodyContent .= "<br>";
    $bodyContent .= "<p>In the meantime, if you have any questions or concerns, please do not hesitate to contact us.</p>";
    $bodyContent .= "<br>";
    $bodyContent .= "<p>We appreciate your understanding and patience.</p>";
    $bodyContent .= "<br>";
    $bodyContent .= "<p>Regards,</p>";
    $bodyContent .= "<p>EverdevTeam</p>";
    $bodyContent .= "</body>";
    $bodyContent .= "</html>";

    $mail->Subject = "Notice for Reschedule - EverdevTeam";
    $mail->Body = $bodyContent;
    $mail->AltBody = "This is the plain text version of the email content";


if (!$mail->send()) { header('location: ../index.php');
}
