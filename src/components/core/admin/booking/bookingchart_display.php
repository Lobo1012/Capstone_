<?php
// Initialize arrays for all months with zero counts
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
$customerData = array_fill_keys($months, 0);
$departmentData = array_fill_keys($months, 0);

try {
    // Fetch data for customers
    $customerQuery = 'SELECT DATE_FORMAT(transaction_date, "%b") AS month, COUNT(*) AS customer_count FROM bookings WHERE customer_id IS NOT NULL GROUP BY DATE_FORMAT(transaction_date, "%b")';
    $customerStmt = $pdo->query($customerQuery);
    $customerDataFetched = $customerStmt->fetchAll(PDO::FETCH_ASSOC);

    // Update the counts for customerData based on fetched data
    foreach ($customerDataFetched as $row) {
        $customerData[$row['month']] = (int)$row['customer_count'];
    }

    // Fetch data for departments
    $departmentQuery = 'SELECT DATE_FORMAT(transaction_date, "%b") AS month, COUNT(*) AS department_count FROM bookings WHERE department_id IS NOT NULL GROUP BY DATE_FORMAT(transaction_date, "%b")';
    $departmentStmt = $pdo->query($departmentQuery);
    $departmentDataFetched = $departmentStmt->fetchAll(PDO::FETCH_ASSOC);

    // Update the counts for departmentData based on fetched data
    foreach ($departmentDataFetched as $row) {
        $departmentData[$row['month']] = (int)$row['department_count'];
    }
} catch (Exception $e) {
    throw new Exception('Data retrieval failed. Error: ' . $e->getMessage());
} finally {
    $pdo = null;
}
?>

<script>
    const customerData = <?php echo json_encode(array_values($customerData)); ?>;
    const departmentData = <?php echo json_encode(array_values($departmentData)); ?>;
</script>

<!-- Rest of your JavaScript code for ApexCharts -->
