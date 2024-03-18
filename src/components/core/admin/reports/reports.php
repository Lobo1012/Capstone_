<?php

declare(strict_types=1);

// Function to get filtered bookings
    function getAllFilteredCustomerBookings(object $pdo, string $date_from = '', string $date_to = '', string $selectedPaymentMethod = ''): array {
        $role = 'outsider-renter'; // Adjust if needed based on your role logic
    
        try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customers.phone 
                        FROM bookings
                        INNER JOIN customers ON bookings.customer_id = customers.customer_id
                        WHERE bookings.role = :role';
    
        $params = [':role' => $role];
    
        // Add filters based on provided parameters
        if (!empty($date_from) && !empty($date_to)) {
            $get_query .= ' AND CONCAT(start_date, " ", start_time) >= :date_from AND CONCAT(end_date, " ", end_time) <= :date_to';
            $params[':date_from'] = $date_from;
            $params[':date_to'] = $date_to;
        }
    
        if (!empty($selectedPaymentMethod)) {
            $get_query .= ' AND paymentType = :paymentType';
            $params[':paymentType'] = $selectedPaymentMethod;
        }
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->execute($params);
    
        if ($get_stmt->rowCount() > 0) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    
        return [];
        } catch (Exception $e) {
        throw new Exception('Get filtered booking failed. Error: ' . $e->getMessage());
        }
    }

    function getAllFilteredDepartmentBookings(object $pdo, string $date_from = '', string $date_to = '', string $selectedStatus = ''): array {
        $role = 'department-head'; // Adjust if needed based on your role logic
    
        try {
        $get_query = 'SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.phone 
                        FROM bookings
                        INNER JOIN department_users ON bookings.department_id = department_users.department_id
                        WHERE bookings.role = :role';
    
        $params = [':role' => $role];
    
        // Add filters based on provided parameters
        if (!empty($date_from) && !empty($date_to)) {
            $get_query .= ' AND CONCAT(start_date, " ", start_time) >= :date_from AND CONCAT(end_date, " ", end_time) <= :date_to';
            $params[':date_from'] = $date_from;
            $params[':date_to'] = $date_to;
        }
    
        if (!empty($selectedStatus)) {
            $get_query .= ' AND status = :status';
            $params[':status'] = $selectedStatus;
        }
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->execute($params);
    
        if ($get_stmt->rowCount() > 0) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    
        return [];
        } catch (Exception $e) {
        throw new Exception('Get filtered booking failed. Error: ' . $e->getMessage());
        }
    }

    function getAllFilteredOfficeBookings(object $pdo, string $date_from = '', string $date_to = '', string $selectedStatus = ''): array {
        $role = 'office-head'; // Adjust if needed based on your role logic
    
        try {
        $get_query = 'SELECT bookings.*, office_users.first_name, office_users.last_name, office_users.phone 
                        FROM bookings
                        INNER JOIN office_users ON bookings.office_id = office_users.office_id
                        WHERE bookings.role = :role';
    
        $params = [':role' => $role];
    
        // Add filters based on provided parameters
        if (!empty($date_from) && !empty($date_to)) {
            $get_query .= ' AND CONCAT(start_date, " ", start_time) >= :date_from AND CONCAT(end_date, " ", end_time) <= :date_to';
            $params[':date_from'] = $date_from;
            $params[':date_to'] = $date_to;
        }
    
        if (!empty($selectedStatus)) {
            $get_query .= ' AND status = :status';
            $params[':status'] = $selectedStatus;
        }
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->execute($params);
    
        if ($get_stmt->rowCount() > 0) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    
        return [];
        } catch (Exception $e) {
        throw new Exception('Get filtered booking failed. Error: ' . $e->getMessage());
        }
    }

    function getAllFilteredCustomerPayments(object $pdo, string $date_from = '', string $date_to = '', string $selectedPaymentMethod = ''): array {
        $role = 'outsider-renter'; // Adjust if needed based on your role logic
        $paymentStatus = 'paid'; // Adjust if needed based on your role logic
        try {
            $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customers.phone 
                            FROM bookings
                            INNER JOIN customers ON bookings.customer_id = customers.customer_id
                            WHERE bookings.role = :role AND bookings.paymentStatus = :paymentStatus';
    
            $params = [':role' => $role, ':paymentStatus' => $paymentStatus];
    
            // Add filters based on provided parameters
            if (!empty($date_from) && !empty($date_to)) {
                $get_query .= ' AND CONCAT(start_date, " ", start_time) >= :date_from AND CONCAT(end_date, " ", end_time) <= :date_to';
                $params[':date_from'] = $date_from;
                $params[':date_to'] = $date_to;
            }
    
            if (!empty($selectedPaymentMethod)) {
                $get_query .= ' AND paymentType = :paymentType';
                $params[':paymentType'] = $selectedPaymentMethod;
            }
    
            $get_stmt = $pdo->prepare($get_query);
            $get_stmt->execute($params);
    
            if ($get_stmt->rowCount() > 0) {
                return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
            }
    
            return [];
        } catch (Exception $e) {
            throw new Exception('Get filtered booking failed. Error: ' . $e->getMessage());
        }
    }
    

?>