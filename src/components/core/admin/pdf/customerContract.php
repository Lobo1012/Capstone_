<?php
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';

require_once('../../../../../vendor/tecnickcom/tcpdf/tcpdf.php');

if (isset($_GET["booking_id"]) && isset($_GET["customer_id"]) && isset($_GET["request_id"])) {

    $booking_id = $_GET['booking_id'];
    $customer_id = $_GET['customer_id'];
    $request_id = $_GET['request_id'];

    $sql = "SELECT bookings.*, 
            customers.first_name, 
            customers.last_name, 
            customers.email, 
            customers.phone, 
            customers.address, 
            customer_requests.*, 
            officials.*
            FROM bookings
            INNER JOIN customers ON bookings.customer_id = customers.customer_id
            INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id
            INNER JOIN officials ON bookings.official_id = officials.official_id  -- Join with officials table
            WHERE bookings.booking_id = :booking_id
            AND bookings.customer_id = :customer_id 
            AND bookings.customerRequest_id = :request_id";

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
    $pdf->SetTitle('PERMIT & CONTRACT');
    $pdf->SetSubject('PERMIT & CONTRACT');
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

    // Get the current date
    $currentDate = date("F j, Y");
    // Format event start and event end values
    $firstname = strtoupper($row['first_name']);
    $lastname = strtoupper($row['last_name']);
    $igp = strtoupper($row['igp']);
    $campus_director = strtoupper($row['campus_director']);
    $recommending_approval = strtoupper($row['recommending_approval']);
    $role = strtoupper($row['role']);
    $amount = number_format($row['totalPaymentFee'], 2);

    $eventStart = date("F j, g:i A", strtotime($row['event_started']));
    $eventEnd = date("F j, g:i A", strtotime($row['event_ended']));
    $eventStartedTime = strtotime($row['event_started']);
    $eventEndedTime = strtotime($row['event_ended']);
    // Calculate the duration in seconds
    $durationInSeconds = $eventEndedTime - $eventStartedTime;
    // Calculate the number of hours
    $numberOfHours = floor($durationInSeconds / 3600);
    // Calculate the remaining minutes
    $remainingMinutes = ($durationInSeconds % 3600) / 60;
    // Format the duration as hours and minutes
    $eventDuration = "$numberOfHours hours, $remainingMinutes minutes";

    if ($eventDuration == "24 hours, 0 minutes") {
        $durationDisplay = "1 day";
    } elseif ($numberOfHours > 24) {
        $durationInDays = floor($numberOfHours / 24);
        $remainingHours = $numberOfHours % 24;
    
        if ($remainingHours == 0) {
            $durationDisplay = $durationInDays . " days";
        } else {
            $durationDisplay = $durationInDays . " days, " . $remainingHours . " hours";
        }
    } elseif ($numberOfHours == 1) {
        $durationDisplay = "1 hour";
    } else {
        $durationDisplay = $eventDuration;
    }
    $pdf->Cell(35, 10, '', 0, 0);
    $pdf->Cell(155, 10, '', 0, 1);
    // Content
    $content = "
    <h3 style=\"text-align: center;\"><b>IGP OFFICE</b></h3>

    <p style=\"text-align: right;\">Date: $currentDate</p>

    <p style=\"line-height: 0.5;\">Booking No: <span style=\"text-decoration: underline;\">{$row['booking_id']}</span></p>
    <p style=\"line-height: 0.5;\">Organization: <span style=\"text-decoration: underline;\">{$row['organization']}</span></p>
    <p style=\"line-height: 0.5;\">Venue: <span style=\"text-decoration: underline;\">{$row['venue_name']}</span></p>

    <p style=\"line-height: 0.5;\">Schedule Date:</p>
    <p style=\"line-height: 0.5; text-indent: 50px;\">From: <span  style=\"text-decoration: underline;\">{$eventStart}</span></p>
    <p style=\"line-height: 0.5; text-indent: 66px;\">To: <span  style=\"text-decoration: underline;\">{$eventEnd}</span></p>
    <p style=\"line-height: 0.5; text-indent: 50px;\">Event Duration: <span  style=\"text-decoration: underline;\">{$durationDisplay}</span></p>

    <p style=\"line-height: 0.5;\"><STRONG>WITH RENTAL</STRONG></p>
    <p style=\"line-height: 0.5; text-indent: 50px;\">Amount: <span  style=\"text-decoration: underline;\">PHP{$amount}</span></p>
    <p style=\"line-height: 0.5; text-indent: 50px;\">Date of Payment: <span  style=\"text-decoration: underline;\">{$row['transaction_date']}</span></p>

    <p style=\"line-height: 0.5;\">Purpose: <span style=\"text-decoration: underline;\">{$row['description']}</span></p>
    
    <div style=\"text-align: justify; border: 1px solid black;line-height: 1.5; text-indent: 50px;\">
        The booking of the above venue shall be made one week before 
        the said scheduled date and subject to CHANGE/CANCELLATION in case there will be an urgent activity of the university. 
        The requesting personnel/officials are hereby responsible for the cleanliness and orderliness after the conduct of the said activity.
    </div>
    
    <p style=\"line-height: 1;\">Requested by:</p>
    <p style=\"line-height: 0.5; text-decoration: underline; text-indent: 70px;\"><strong>$firstname $lastname</strong></p>
    <p style=\"line-height: 0.5;\">Position: <span style=\"text-decoration: underline;\">$role</span></p>
    <p style=\"line-height: 0.5;\">Contact No.: <span style=\"text-decoration: underline;\">{$row['phone']}</span></p>

    
    <p style=\"line-height: 1; text-indent: 350px;\">Booked by:</p>
    <p style=\"line-height: 0.5; text-decoration: underline; text-indent: 350px;\"><strong>$igp</strong></p>
    <p style=\"line-height: 0.5; text-indent: 370px;\">Head, Income Generating Project</p>

    <p style=\"line-height: 1;\">Recommending Approval:</p>
    <p style=\"line-height: 0.5; text-decoration: underline; text-indent: 70px;\"><strong>$recommending_approval</strong></p>
    <p style=\"line-height: 0.5;\">Head, Administrative and Finance Services Department</p>
    <br>
    <p style=\"line-height: 1;\">Approved:</p>
    <p style=\"line-height: 0.5; text-decoration: underline;  text-indent: 70px;\"><strong>$campus_director</strong></p>
    <p style=\"line-height: 0.5; text-indent: 75px;\">Director, EVSU-Ormoc</p>

    <p style=\"line-height: 0.5; text-indent: 420px;\">Reference Number: <b>{$row['book_ref_number']}</b></p>
";


    $pdf->writeHTML($content, true, 0, true, 0);

    // ---------------------------------------------------------

    //Close and output PDF document
    $pdf->Output('permit&contract.pdf', 'D');

    //============================================================+
    // END OF FILE
    //============================================================+
}
?>
