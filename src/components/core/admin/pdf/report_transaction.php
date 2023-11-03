<?php
// require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

require_once('../../../../../vendor/tcpdf/tcpdf.php');

$pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Customers Transaction Report');

$pdf->AddPage();

$pdf->SetFont('helvetica', '', 11);

$pdf->Cell(0, 10, 'Customers Transaction Report', 0, 1, 'C');

$sql = "SELECT * FROM bookings ORDER BY transaction_date ASC";
$query = $pdo->query($sql);

$rows = $query->fetchAll(PDO::FETCH_ASSOC);

$table = '<table>
<tr>
<th>Booking ID</th>
<th>Customer ID</th>
<th>Department ID</th>
<th>Total Payment Fee</th>
<th>Payment Type</th>
<th>Payment Status</th>
<th>Status</th>
<th>Transaction Date</th>
</tr>';

foreach ($rows as $row) {
    $table .= '<tr>
<td>' . $row['booking_id'] . '</td>
<td>' . $row['customer_id'] . '</td>
<td>' . $row['department_id'] . '</td>
<td>' . $row['totalPaymetFee'] . '</td>
<td>' . $row['paymentType'] . '</td>
<td>' . $row['paymentStatus'] . '</td>
<td>' . $row['status'] . '</td>
<td>' . $row['transaction_date'] . '</td>
</tr>';
}

$table .= '</table>';

$pdf->writeHTML($table);

$pdf->Output('Customers_Transaction_Report.pdf', 'I');
