<?php

// Set PHP timezone to Philippines
date_default_timezone_set('Asia/Manila');

// Initialize arrays for all months with zero counts
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
$customerData = array_fill_keys($months, 0);
$departmentData = array_fill_keys($months, 0);
$officesData = array_fill_keys($months, 0);
$revenueData = array_fill_keys($months, 0);

// Get the current year
$currentYear = date('Y');

// Check if $_GET['year'] is empty, and if so, set it to the current year
$year = !empty($_GET['year']) ? $_GET['year'] : $currentYear;

try {
    // Fetch data for customers
    // Use the variable $year to filter the bookings
    $customerQuery = 'SELECT DATE_FORMAT(CONCAT(start_date," ", start_time), "%b") AS month, COUNT(*) AS customer_count FROM bookings WHERE customer_id IS NOT NULL AND YEAR(start_date) = :year GROUP BY DATE_FORMAT(CONCAT(start_date," ", start_time), "%b")';
    // Prepare the statement
    $customerStmt = $pdo->prepare($customerQuery);
    // Bind the value of $year to the prepared statement
    $customerStmt->bindParam(':year', $year, PDO::PARAM_INT);
    // Execute the query
    $customerStmt->execute();
    $customerDataFetched = $customerStmt->fetchAll(PDO::FETCH_ASSOC);

    // Update the counts for customerData based on fetched data
    foreach ($customerDataFetched as $row) {
        $customerData[$row['month']] = (int)$row['customer_count'];
    }

    // Fetch data for departments
    // Use the variable $year to filter the bookings
    $departmentQuery = 'SELECT DATE_FORMAT(CONCAT(start_date," ", start_time), "%b") AS month, COUNT(*) AS department_count FROM bookings WHERE department_id IS NOT NULL AND YEAR(start_date) = :year GROUP BY DATE_FORMAT(CONCAT(start_date," ", start_time), "%b")';
    // Prepare the statement
    $departmentStmt = $pdo->prepare($departmentQuery);
    // Bind the value of $year to the prepared statement
    $departmentStmt->bindParam(':year', $year, PDO::PARAM_INT);
    // Execute the query
    $departmentStmt->execute();
    $departmentDataFetched = $departmentStmt->fetchAll(PDO::FETCH_ASSOC);

    // Update the counts for departmentData based on fetched data
    foreach ($departmentDataFetched as $row) {
        $departmentData[$row['month']] = (int)$row['department_count'];
    }

    // Fetch data for offices
    // Use the variable $year to filter the bookings
    $officesQuery = 'SELECT DATE_FORMAT(CONCAT(start_date," ", start_time), "%b") AS month, COUNT(*) AS offices_count FROM bookings WHERE office_id IS NOT NULL AND YEAR(start_date) = :year GROUP BY DATE_FORMAT(CONCAT(start_date," ", start_time), "%b")';
    // Prepare the statement
    $officesStmt = $pdo->prepare($officesQuery);
    // Bind the value of $year to the prepared statement
    $officesStmt->bindParam(':year', $year, PDO::PARAM_INT);
    // Execute the query
    $officesStmt->execute();
    $officesDataFetched = $officesStmt->fetchAll(PDO::FETCH_ASSOC);

    // Update the counts for officesData based on fetched data
    foreach ($officesDataFetched as $row) {
        $officesData[$row['month']] = (int)$row['offices_count'];
    }

    // Fetch revenue data
    // Use the variable $year to filter the bookings
    $revenueQuery = 'SELECT SUM(totalPaymentFee) AS total_revenue, DATE_FORMAT(transaction_date, "%b") AS month FROM bookings WHERE paymentStatus = "Paid" AND YEAR(transaction_date) = :year GROUP BY DATE_FORMAT(transaction_date, "%b")';
    // Prepare the statement
    $revenueStmt = $pdo->prepare($revenueQuery);
    // Bind the value of $year to the prepared statement
    $revenueStmt->bindParam(':year', $year, PDO::PARAM_INT);
    // Execute the query
    $revenueStmt->execute();
    $revenueDataFetched = $revenueStmt->fetchAll(PDO::FETCH_ASSOC);

    // Update the revenueData based on fetched data
    foreach ($revenueDataFetched as $row) {
        $revenueData[$row['month']] = (float)$row['total_revenue'];
    }
} catch (Exception $e) {
    throw new Exception('Data retrieval failed. Error: ' . $e->getMessage());
} finally {
    $pdo = null;
}
?>
<script>
    // Encode data for JavaScript
    const customerData = <?php echo  json_encode(array_values($customerData))?>;
    const departmentData = <?php echo  json_encode(array_values($departmentData))?>;
    const officesData = <?php echo  json_encode(array_values($officesData))?>;
    const revenueData = <?php echo  json_encode(array_values($revenueData))?>;
</script>

<!-- Rest of the JavaScript code for ApexCharts -->