<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require '../../../../../../vendor/autoload.php';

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
$bodyContent .= "<p>Congratulations! Your booking for the event '$event_name' has been successfully paid.</p>";
$bodyContent .= "<br>";
$bodyContent .= "<p>Payment Information:</p>";
$bodyContent .= "<ul>";
$bodyContent .= "<li>Reference No: $reference</li>";
$bodyContent .= "<li>Payment Method: $payment_method</li>";
$bodyContent .= "<li>Event duration (Hr/s): $duration</li>";
$bodyContent .= "<li>Venue rate per hour: $venueprice</li>";
$bodyContent .= "<li>Amount Paid: $amount</li>";
$bodyContent .= "</ul>";
$bodyContent .= "<br>";
$bodyContent .= "<p><strong>Cancellation Policy:</strong> University activities may take priority and necessitate the cancellation or reschedule of booked events with immediate notice. The Venue Management Office (IGP) will provide alternative options where feasible.</p>";
$bodyContent .= "<br>";
$bodyContent .= "<p><strong>Responsibilities and Conditions:</strong></p>";
$bodyContent .= "<p><strong>Booking Party Responsibilities:</strong> The requesting party is responsible for:</p>";
$bodyContent .= "<ul>";
$bodyContent .= "<li>Ensuring compliance with all university policies and regulations.</li>";
$bodyContent .= "<li>Maintaining the cleanliness and orderliness of the venue during and after the event.</li>";
$bodyContent .= "</ul>";
$bodyContent .= "<p><strong>Security and Safety:</strong> The requesting party is responsible for ensuring the safety and security of attendees during the event.</p>";
$bodyContent .= "<br>";
$bodyContent .= "<p>Thank you for choosing our service. We look forward to hosting you at the event.</p>";
$bodyContent .= "<br>";
$bodyContent .= "<p>If you have any questions or need assistance, feel free to reach out to us. We appreciate your support.</p>";
$bodyContent .= "<br>";
$bodyContent .= "<p>Regards,</p>";
$bodyContent .= "<p>EverdevTeam</p>";
$bodyContent .= "</body>";
$bodyContent .= "</html>";

$mail->Subject = "Payment Successful - EverdevTeam";
$mail->Body = $bodyContent;
$mail->AltBody = "This is the plain text version of the email content";



if (!$mail->send()) { header('location: ../index.php');
}
