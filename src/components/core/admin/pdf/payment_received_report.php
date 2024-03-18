<?php
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';

require_once('../../../../../vendor/tecnickcom/tcpdf/tcpdf.php');

$cashier_name = strtoupper($_SESSION['cashier_name']);
if (isset($_GET["date_from"]) && isset($_GET["date_to"]) && isset($_GET["paymentMethod"])) {
    $date_from = $_GET['date_from'];
    $date_to = $_GET['date_to'];
    $selectedPaymentMethod = $_GET['paymentMethod'];

    $sql = "SELECT bookings.*, customers.first_name, customers.last_name, customers.email, customers.phone, customers.address
            FROM bookings
            INNER JOIN customers ON bookings.customer_id = customers.customer_id
            WHERE bookings.role = 'outsider-renter' AND bookings.paymentStatus = 'paid'";

    $params = [];

    if (!empty($date_from) && !empty($date_to)) {
        $sql .= ' AND CONCAT(start_date, " ", start_time) >= :date_from AND CONCAT(end_date, " ", end_time) <= :date_to';
        $params[':date_from'] = $date_from;
        $params[':date_to'] = $date_to;
    }

    if (!empty($selectedPaymentMethod)) {
        $sql .= ' AND paymentType = :paymentType';
        $params[':paymentType'] = $selectedPaymentMethod;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {
    //Page header
    public function Header() {
        // Logo
        $image_file = '../../../../assets/image/evsu-2.png';
        $this->Image($image_file, 43, 8, 18, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);

        // Set font
        $this->SetFont('helvetica', 'B', 10);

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
$pdf->SetTitle('Payment Received');
$pdf->SetSubject('Payment Received');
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
$pdf->SetFont('helvetica', '', 9);

// add a page
$pdf->AddPage();

// set cell padding
// $pdf->setCellPaddings(1, 1, 1, 1);

// set cell margins
// $pdf->setCellMargins(1, 1, 1, 1);

// set color for background
$pdf->SetFillColor(255, 255, 127);


$currentDate = date("F j, Y g:i A"); // Get the current date and time

$pdf->Cell(155, 10, '', 0, 1);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(0, 10, 'PAYMENT RECEIVED REPORT', 0, 1, 'C');

// set font
$pdf->SetFont('helvetica', 'B', 9);
$pdf->Cell(0, 10, 'Date: ' . $currentDate, 0, 1, 'R'); // Display the current date
$pdf->Cell(25,6,"Reference No.",1,0,'C');
$pdf->Cell(36,6,"Renter name",1,0,'C');
$pdf->Cell(45,6,"Event Name",1,0,'C');
$pdf->Cell(25, 6, 'Amount Paid', 1, 0, 'C');
$pdf->Cell(25,6,"Paid Via.",1,0,'C');
$pdf->Cell(25,6,"Date Paid",1,1,'C');

$rowCount = 0; // Initialize row count
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Check if row count exceeds the limit
    if ($rowCount >= 35) {
        // Add a new page
        $pdf->AddPage();
        
        // Print the table header again
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->Cell(0, 10, '', 0, 1, 'R'); // Display the current date
        $pdf->Cell(25,6,"Reference No.",1,0,'C');
        $pdf->Cell(36,6,"Renter name",1,0,'C');
        $pdf->Cell(45,6,"Event Name",1,0,'C');
        $pdf->Cell(25, 6, 'Amount Paid', 1, 0, 'C');
        $pdf->Cell(25,6,"Paid Via.",1,0,'C');
        $pdf->Cell(25,6,"Date Paid",1,1,'C');
        
        // Reset row count
        $rowCount = 0;
    }
    
    $stime = date('h:i A', strtotime($row['start_time']));
    $etime = date('h:i A', strtotime($row['end_time']));
    $time = $stime . ' - ' . $etime;

    $start_date = strtotime($row['start_date']);
    $end_date = strtotime($row['end_date']);
    // $date = $start_date . ' - ' . $end_date;

    $payment_date = date('M d, Y', $start_date);
    $date = date('M d', $start_date);

    if ($start_date === $end_date) {
        // If start date and end date are the same
        $date .= ', ' . date('Y', $start_date);
    } elseif (date('M Y', $start_date) === date('M Y', $end_date)) {
        // If start date and end date are in the same month
        $date .= ' - ' . date('d, Y', $end_date);
    } else {
        // If start date and end date are in different months
        $date .= ' - ' . date('M d, Y', $end_date);
    }

    $eventName = strlen($row['event_name']) > 20 ? substr($row['event_name'], 0, 20) . '...' : $row['event_name'];

    // set font
    $pdf->SetFont('helvetica', '', 9);

    // $pdf->SetFont("Arial","B",10);
    $pdf->Cell(25,5,$row['book_ref_number'],1,0,'C');
    $pdf->Cell(36,5,$row['first_name'] . ' ' . $row['last_name'],1,0,'C');
    $pdf->Cell(45,5,$eventName,1,0,'C');
    $pdf->Cell(25, 5, $row['totalPaymentFee'],1,0,'C');  
    $pdf->Cell(25,5,$row['paymentType'],1,0,'C');  
    $pdf->Cell(25,5,$payment_date,1,1,'C'); 

    $rowCount++; // Increment row count
}
$pdf->Cell(35, 5, '', 0, 0);
$pdf->Cell(155, 5, '', 0, 1);
$pdf->SetFont('helvetica', '', 10);
$content = "
    <p style=\"line-height: 3.5; \">Prepared by:</p>
    <p style=\"line-height: 0.5; text-decoration: underline; \"><strong>$cashier_name</strong></p>
    <p style=\"line-height: 0.5; \">Cashier</p>
";


$pdf->writeHTML($content, true, 0, true, 0);

$pdf->Output('Payment-Received-Report-'.$currentDate.'.pdf', 'D');
exit;  // Ensure no further output after download
}
?>
