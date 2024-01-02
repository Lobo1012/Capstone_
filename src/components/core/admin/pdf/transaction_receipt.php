<?php
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';

require_once('../../../../../vendor/tecnickcom/tcpdf/tcpdf.php');

if (isset($_GET["booking_id"]) && isset($_GET["customer_id"]) && isset($_GET["request_id"])) {

    $booking_id = $_GET['booking_id'];
    $customer_id = $_GET['customer_id'];
    $request_id = $_GET['request_id'];

    $sql = "SELECT bookings.*, customers.first_name, customers.last_name, customers.email, customers.phone,customers.address, customer_requests.*
            FROM bookings
            INNER JOIN customers ON bookings.customer_id = customers.customer_id
            INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id
            WHERE bookings.booking_id = :booking_id and bookings.customer_id = :customer_id and bookings.customerRequest_id= :request_id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':booking_id', $booking_id);
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':request_id', $request_id);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Extend the TCPDF class to create custom Header and Footer
    class MYPDF extends TCPDF {

        //Page header
        public function Header() {
            // Logo
            $image_file = '../../../../assets/image/evsu-2.png';
            $this->Image($image_file, 39, 10, 20, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);

            // Set font
            $this->SetFont('helvetica', 'B', 12);

            // Title
            $this->MultiCell(90, 9, "REPUBLIC OF THE PHILIPPINES\nEASTERN VISAYAS STATE UNIVERSITY\nOrmoc Campus", 0, 'C');
        }

        // Page footer
        public function Footer() {
            // Position at 15 mm from bottom
            $this->SetY(-15);
            // Set font
            $this->SetFont('helvetica', 'I', 8);
            // Page number
            $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        }
    }

    // create new PDF document
    $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('EVERDEV');
    $pdf->SetTitle('Transaction-Report');
    $pdf->SetSubject('Transaction-Report');
    $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

    // set default header data
    $pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

    // set header and footer fonts
    $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
    $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

    // set default monospaced font
    $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

    // set margins
    $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
    $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
    $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

    // set auto page breaks
    $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    // set image scale factor
    $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

    // ---------------------------------------------------------

    // set font
    $pdf->SetFont('helvetica', '', 11);

    // add a page
    $pdf->AddPage();

    $eventStart = date("F j, g:i A", strtotime($row['event_started']));
    $eventEnd = date("F j, g:i A", strtotime($row['event_ended']));

    $currentDate = date("Y-m-d H:i:s"); // Get the current date and time
    $pdf->Cell(35, 10, '', 0, 0);
    $pdf->Cell(155, 10, '', 0, 1);

    $pdf->Cell(0, 10, 'TRANSACTION REPORT', 0, 1, 'C');

    $pdf->Cell(0, 10, 'Date: ' . $currentDate, 0, 1, 'R'); // Display the current date
    $pdf->Cell(35, 10, '', 0, 0);
    $pdf->Cell(155, 10, '', 0, 1);

    $pdf->Cell(0, 10, 'RENTER INFORMATION', 1, 1, 'C');
    $pdf->Cell(35, 10, 'Customer Name:', 1, 0);
    $pdf->Cell(50, 10, $row['first_name'] . ' ' . $row['last_name'], 1, 0);

    $pdf->Cell(40, 10, 'Email:', 1, 0);
    $pdf->Cell(55, 10, $row['email'], 1, 1);

    $pdf->Cell(35, 10, 'Phone Number:', 1, 0);
    $pdf->Cell(50, 10, $row['phone'], 1, 0);

    $pdf->Cell(40, 10, 'Address:', 1, 0);
    $pdf->Cell(55, 10, $row['address'], 1, 1);

    $pdf->Cell(35, 10, '', 0, 0);
    $pdf->Cell(155, 10, '', 0, 1);

    $pdf->Cell(0, 10, 'BOOKING INFORMATION', 1, 1, 'C');

    $pdf->Cell(35, 10, 'Event Name:', 1, 0);
    $pdf->Cell(50, 10, $row['event_name'], 1, 0);

    $pdf->Cell(40, 10, 'Event Duration:', 1, 0);
    $pdf->Cell(55, 10, $row['event_duration'] . ' ' . "Hr/s", 1, 1);

    $pdf->Cell(35, 10, 'Event Start:', 1, 0);
    $pdf->Cell(50, 10, $eventStart, 1, 0);

    $pdf->Cell(40, 10, 'Event End:', 1, 0);
    $pdf->Cell(55, 10, $eventEnd, 1, 1);

    $pdf->Cell(35, 10, 'Payment Status:', 1, 0);
    $pdf->Cell(50, 10, $row['paymentStatus'], 1, 0);

    $pdf->Cell(40, 10, 'Payment Type:', 1, 0);
    $pdf->Cell(55, 10, $row['paymentType'], 1, 1);

    $pdf->Cell(35, 10, 'Venue Name:', 1, 0);
    $pdf->Cell(145, 10, $row['venue_name'], 1, 1);

    $pdf->Cell(35, 10, 'Equipments:', 1, 0);
    $pdf->Cell(145, 10, $row['equipments'], 1, 1);


    $pdf->Cell(35, 10, '', 0, 0);
    $pdf->Cell(155, 10, '', 0, 1);

    $pdf->Cell(50, 10, 'Total Venue Fee:', 0, 0);
    $pdf->Cell(100, 10, 'PHP' . ' ' .  number_format($row['venueTotal_fee'], 2), 0, 1);

    $pdf->Cell(50, 10, 'Total Equipment Fee:', 0, 0);
    $pdf->Cell(100, 10, 'PHP' . ' ' .  number_format($row['totalEquipmentFee'], 2), 0, 1);

    $pdf->Cell(50, 10, 'Total Payment:', 0, 0);
    $pdf->Cell(50, 10, 'PHP' . ' ' .  number_format($row['totalPaymentFee'], 2), 1, 0);

    $pdf->Cell(35, 10, '', 0, 0);
    $pdf->Cell(155, 10, '', 0, 1);

    
    $pdf->Cell(50, 10, '', 0, 0);
    $pdf->Cell(50, 50, '', 0, 1);

    $pdf->Cell(40, 10, 'Reference Number:', 0, 0);
    $pdf->Cell(50, 10, $row['book_ref_number'], 0, 1);

    $pdf->Output('transaction-Report' . $row['booking_id'] . '.pdf', 'D');
    exit;  // Ensure no further output after download
}
?>
