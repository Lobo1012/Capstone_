<?php
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';

require_once('../../../../../vendor/tecnickcom/tcpdf/tcpdf.php');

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
    $pdf->SetAuthor('EVRS TEAM');
    $pdf->SetTitle('Event Permit');
    $pdf->SetSubject('Event Permit');
    $pdf->SetKeywords('Event Permit, TCPDF, example, PHP');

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
    <h3 style=\"text-align: center;\">EVENT PERMIT</h3>

    <p>Date: $currentDate</p>

    <p>This permit is granted to {$row['first_name']} {$row['last_name']} the dean of {$row['department_name']} to use the {$row['venue_name']} from {$eventStart} to {$eventEnd} for the purpose of hosting {$row['event_name']}.</p>

    <p>The permit holder is responsible for ensuring that the event is conducted in a safe and orderly manner, and that all applicable laws and regulations are complied with.</p>

    <p>The permit holder is also responsible for any damage caused to the venue or its facilities during the event.</p>

    <p>This permit is not transferable.</p>

    <p><strong>Department Head Information:</strong></p>
    <p>Department Name: {$row['department_name']}</p>
    <p>Name: {$row['first_name']} {$row['last_name']}</p>
    <p>Email: {$row['email']}</p>
    <p>Phone: {$row['phone']}</p>

    <p>Department's Head Signature: _______________________</p>
    <br>
    <hr>
    <p><strong>Campus Director:</strong></p>
    <p style=\"text-decoration: underline;\">CAMPUS DIRECTOR NAME</p>
    <p>Campus Director's Signature: _______________________</p>

    <p><strong>Director, Income Generating Projects:</strong></p>
    <p style=\"text-decoration: underline;\">IGP DIRECTOR NAME</p>
    <p>IGP's Signature: _______________________</p>
    ";

    $pdf->writeHTML($content, true, 0, true, 0);

    // Output the PDF to the browser or save to a file
    $pdf->Output('event_permit.pdf', 'D');
}
?>
    <!-- <p>Department's Head Signature: _______________________</p>
    <br>
    <hr>
    <p><strong>Campus Director:</strong></p>
    <p style=\"text-decoration: underline;\">JEFFRY V. OCAY Ph.D.</p>
    <p>Campus Director's Signature: _______________________</p>

    <p><strong>Director, Income Generating Projects:</strong></p>
    <p style=\"text-decoration: underline;\">Prof. ROGELIO D. BASAS</p>
    <p>IGP's Signature: _______________________</p> -->