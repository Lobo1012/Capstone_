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
    $bodyContent .= "We would like to inform you that your event '$event_name' has been rescheduled.";
    $bodyContent .= "<br>";
    $bodyContent .= "<br>";
    $bodyContent .= "New Event Details:";
    $bodyContent .= "<br>";
    $bodyContent .= "Start Date: $formattedStartDate";
    $bodyContent .= "<br>";
    $bodyContent .= "End Date: $formattedEndDate";
    $bodyContent .= "<br>";
    $bodyContent .= "Start Time: $formattedStartTime";
    $bodyContent .= "<br>";
    $bodyContent .= "End Time: $formattedEndTime";
    $bodyContent .= "<br>";
    $bodyContent .= "<p>We apologize for any inconvenience caused by this change.</p>";
    $bodyContent .= "<br>";
    $bodyContent .= "<p>If this new date and time are not convenient for you, please feel free to contact us to discuss alternative options. We are committed to working with you to find a suitable solution.</p>";
    $bodyContent .= "<br>";
    $bodyContent .= "<p>Thank you for your patience and understanding.</p>";
    $bodyContent .= "<br>";
    $bodyContent .= "<p><strong>Responsibilities and Conditions:</strong></p>";
    $bodyContent .= "<p><strong>Booking Party Responsibilities:</strong> The requesting party is responsible for:</p>";
    $bodyContent .= "<ul>";
    $bodyContent .= "<li>Ensuring compliance with all university policies and regulations.</li>";
    $bodyContent .= "<li>Maintaining the cleanliness and orderliness of the venue during and after the event.</li>";
    $bodyContent .= "</ul>";
    $bodyContent .= "<p><strong>Security and Safety:</strong> The requesting party is responsible for ensuring the safety and security of attendees during the event.</p>";
    $bodyContent .= "<br>";
    $bodyContent .= "<p>Regards,</p>";
    $bodyContent .= "<p>EverdevTeam</p>";
    $bodyContent .= "</body>";
    $bodyContent .= "</html>";

    $mail->Subject = "Event Rescheduled - EverdevTeam";
    $mail->Body = $bodyContent;
    $mail->AltBody = "This is the plain text version of the email content";


if (!$mail->send()) { header('location: ../index.php');
}
