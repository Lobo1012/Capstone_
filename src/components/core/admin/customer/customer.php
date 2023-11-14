<?php

declare(strict_types=1);

// Retrieves a list of customer data from the database.
function gerCustomers(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM customers;';

        $stmt = $pdo->prepare($get_query);
        
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch customer data failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer row from the database.
function getCustomerRow(object $pdo, int $customer_id): string {
    try {
        $get_query = 'SELECT * FROM customers WHERE customer_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch customer row data failed. Error: ' . $e->getMessage());
    }
}

// Update customer data from the database.
function updateCustomer(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $address,
    int $customer_id
): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE customers
            SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone, address = :address
            WHERE customer_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':first_name', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update customer account failed. Error: ' . $e->getMessage());
    }
}

// Delete customer data from the database.
function deleteCustomer(object $pdo, int $customer_id): bool {
    try {
        // Remove the Foreign Key Constraint Temporarily
        $remove_query = <<<'SQL'
            ALTER TABLE `customer_requests`
            DROP FOREIGN KEY FK_CustomerRequests;
        SQL;

        $stmt = $pdo->prepare($remove_query);
        $stmt->execute();

        // Delete the Customer Row
        $delete_query = <<<'SQL'
            DELETE FROM customers
            WHERE customer_id = :id;
        SQL;

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            // Recreate the Foreign Key Constraint
            $recreate_query = <<<'SQL'
                ALTER TABLE `customer_requests`
                ADD CONSTRAINT FK_CustomerRequests
                FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`);
            SQL;
            
            $stmt = $pdo->prepare($recreate_query);
            $stmt->execute();
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete customer account failed. Error: ' . $e->getMessage());
    }
}

// Displays an HTML table of customer information.
function displayCustomersTable(object $pdo): void {
    foreach (gerCustomers($pdo) as $customer) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($customer['customer_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($customer['first_name']) . ' ' . htmlspecialchars($customer['last_name']) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($customer['email']) . '</p></td>';

            if ($customer['photo'] !== 'N/A') {
                echo '<td><img src="../../src/uploads/customer/' . htmlspecialchars(strval($customer['customer_id'])) . '/' . htmlspecialchars($customer['photo']) . '" class="manage-account-img shadow" style="cursor:pointer" height="30" width="30" alt="Customer"></td>';
            } else {
                echo '<td><img src="../assets/image/4.png" class="manage-account-img shadow" style="cursor:pointer" height="30" width="30" alt="Customer"></td>';
            }

            if ($customer['status'] === 'active') {
                echo '<td><p class="small"><span class="badge badge-success">' . htmlspecialchars(ucfirst($customer['status'])) . '</span></p></td>';
            } elseif ($customer['status'] === 'inactive') {
                echo '<td><p class="small"><span class="badge badge-danger">' . htmlspecialchars(ucfirst($customer['status'])) . '</span></p></td>';
            }
            
            echo '<td>
                <button class="btn btn-secondary btn-sm customer_details" data-id="' . $customer['customer_id'] . '" title="Details"><i class="bi bi-search"></i></button>
                <button class="btn btn-primary btn-sm editCustomerbtn" data-id="' . $customer['customer_id'] . '" title="Edit"><i class="bi bi-pen-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteCustomer_acc" data-id="' . $customer['customer_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}