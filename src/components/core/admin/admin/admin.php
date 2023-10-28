<?php

/**
 * Fetch Admins.
 *
 * @param object $pdo The database connection.
 * 
 * @return array Returns the admin if the admin fetch is successful, otherwise empty array.
 * @throws Exception If there was an error querying the database.
 */
function displayAdmin(object $pdo): array {
    try {
        $fetch_query = 'SELECT * FROM admin;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch admin query failed. Error: ' . $e->getMessage());
    }
}