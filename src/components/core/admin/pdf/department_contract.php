<?php
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

require_once('../../../../../vendor/tcpdf/tcpdf.php');

if (isset($_GET["booking_id"]) && isset($_GET["department_id"]) && isset($_GET["request_id"])) {

    $booking_id = $_GET['booking_id'];
    $department_id = $_GET['department_id'];
    $request_id = $_GET['request_id'];

    $sql = "SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.email, department_users.phone, department_users.department_name, department_requests.*
            FROM bookings
            INNER JOIN department_users ON bookings.department_id = department_users.department_id
            INNER JOIN department_requests ON bookings.deptRequest_id = department_requests.request_id
            WHERE bookings.booking_id = :booking_id and bookings.department_id = :department_id and bookings.deptRequest_id= :request_id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':booking_id', $booking_id);
    $stmt->bindParam(':department_id', $department_id);
    $stmt->bindParam(':request_id', $request_id);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // Create new PDF document
    $pdf = new TCPDF();

    // Set document information
    $pdf->SetCreator('TCPDF');
    $pdf->SetAuthor('Event Organizer');
    $pdf->SetTitle('Event Contract');
    $pdf->SetSubject('Event Contract');
    $pdf->SetKeywords('Event Contract, TCPDF, example, PHP');

    // Add a page
    $pdf->AddPage();

    // Set font
    $pdf->SetFont('helvetica', '', 12);

    // Get the current date
    $currentDate = date("F j, Y");
    // Format event start and event end values
    $eventStart = date("F j, g:i A", strtotime($row['event_started']));
    $eventEnd = date("F j, g:i A", strtotime($row['event_ended']));

    // Content
    $content = "
    <h3 style=\"text-align: center;\">EVENT CONTRACT</h3>

    <p>Date: $currentDate</p>

    <p>This contract is entered into by and between {$row['first_name']} {$row['last_name']} (hereinafter referred to as the 'Client') and the Event Organizer (hereinafter referred to as the 'Organizer') for the use of the {$row['venue_name']} on the following terms and conditions:</p>

    <p><strong>Event Details:</strong></p>
    <p>Event Name: {$row['event_name']}</p>
    <p>Venue: {$row['venue_name']}</p>
    <p>Event Start: {$eventStart}</p>
    <p>Event End: {$eventEnd}</p>

    <p><strong>Terms and Conditions:</strong></p>
    <ul>
        <li>The Department Head is responsible for any damage caused to the venue or its facilities during the event.</li>
        <li>The Department Head shall adhere to all applicable laws and regulations during the event.</li>
        <li>The contract is not transferable without the written consent of the Organizer.</li>
        <!-- Add more terms and conditions as needed -->
    </ul>

    <p><strong>Department Head Information:</strong></p>
    <p>Department Name: {$row['department_name']}</p>
    <p>Name: {$row['first_name']} {$row['last_name']}</p>
    <p>Email: {$row['email']}</p>
    <p>Phone: {$row['phone']}</p>
    

    <p><strong>Organizer Information:</strong></p>
    <p>Name: Event Organizer</p>
    <p>Contact: info@eventorganizer.com</p>

    <p>Department Head's Signature: _______________________</p>
    
    <hr>
    <p>Organizer's Representative:</p>
    <p style=\"text-decoration: underline;\">John Doe</p>
    <p>Contact: john.doe@eventorganizer.com</p>
    ";

    $pdf->writeHTML($content, true, 0, true, 0);

    // Output the PDF to the browser or save to a file
    $pdf->Output('event_contract.pdf', 'I');
}
?>
