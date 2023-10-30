<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';

if (isset($_GET['name'])) {
    $venue_name = $_GET['name'];

    // Prepare a SQL query to retrieve the price for the selected venue name
    $sql = 'SELECT price FROM venues WHERE venue_name = :venue_name';

    // Prepare and execute the query
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
    $stmt->execute();

    // Fetch the result
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $price = $row['price'];
        echo $price;
    } else {
        echo "Price not available";
    }
} else {
    echo "Price not available";
}

?>