<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    try {
        $get_query = <<<'SQL'
            SELECT department_requests.*, department_users.first_name, department_users.last_name
            FROM department_requests
            INNER JOIN department_users
            ON department_requests.department_id = department_users.department_id
            WHERE request_id = :request_id
        SQL;
        
        $stmt = $pdo->prepare($get_query); // Use the correct variable name here
        $stmt->bindParam(':request_id', $id, PDO::PARAM_INT); // Correct usage of bindParam
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Departments not found.');
        }

        echo json_encode($row);
    } catch (Exception $e) {
        echo json_encode([
            'error' => $e->getMessage()
        ]);
    }

    // Close the database connection.
    $pdo = null;
}
