<?php

declare(strict_types=1);

// Updates the admin profile in the database and uploads the profile photo, if provided.
function adminProfileUpdate(
    object $pdo, 
    string $first_name, 
    string $middle_initial, 
    string $last_name, 
    string $username, 
    string $email, 
    string $phone, 
    array $photo, 
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        // Update the admin's information
        $update_query = <<<'SQL'
            UPDATE admin
            SET first_name = :first_name, 
                middle_initial = :middle_initial, 
                last_name = :last_name, 
                username = :username, 
                email = :email, 
                phone = :phone
            WHERE admin_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':middle_initial', $middle_initial, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/admin';
            $admin_folder = $upload_folder . '/' . $id;

            if (!file_exists($admin_folder)) {
                mkdir($admin_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $admin_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the admin's photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE admin
                    SET photo = :photo
                    WHERE admin_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update admin profile failed. Error: ' . $e->getMessage());
    }
}

// Update a customer's profile information in the database.
function customerProfileUpdate(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone, 
    string $address,
    array $photo,
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        // Update the admin's information
        $update_query = <<<'SQL'
            UPDATE customers
            SET first_name = :firstname, 
                last_name = :lastname, 
                email = :email, 
                phone = :phone, 
                address = :address
            WHERE customer_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/customer';
            $customer_folder = $upload_folder . '/' . $id;

            if (!file_exists($customer_folder)) {
                mkdir($customer_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $customer_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the customer's photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE customers
                    SET photo = :photo
                    WHERE customer_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update customer profile failed. Error: ' . $e->getMessage());
    }
}

// Update a department's profile information in the database.
function departmentProfileUpdate(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $department,
    array $photo,
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        // Update the department's information
        $update_query = <<<'SQL'
            UPDATE department_users
            SET first_name = :firstname, 
                last_name = :lastname, 
                email = :email, 
                phone = :phone, 
                department_name = :department
            WHERE department_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':department', $department, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/department';
            $department_folder = $upload_folder . '/' . $id;

            if (!file_exists($department_folder)) {
                mkdir($department_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $department_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the department's photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE department_users
                    SET photo = :photo
                    WHERE department_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update department profile failed. Error: ' . $e->getMessage());
    }
}

// Update a office's profile information in the database.
function officeProfileUpdate(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $office,
    array $photo,
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        // Update the office's information
        $update_query = <<<'SQL'
            UPDATE office_users
            SET first_name = :firstname, 
                last_name = :lastname, 
                email = :email, 
                phone = :phone, 
                office_name = :office
            WHERE office_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':office', $office, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/office';
            $office_folder = $upload_folder . '/' . $id;

            if (!file_exists($office_folder)) {
                mkdir($office_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $office_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the office's photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE office_users
                    SET photo = :photo
                    WHERE office_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update office profile failed. Error: ' . $e->getMessage());
    }
}

// Update cashier's profile information in the database.
function cashierProfileUpdate(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone, 
    array $photo,
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        // Update the cashier's information
        $update_query = <<<'SQL'
            UPDATE cashiers
            SET first_name = :firstname, 
                last_name = :lastname, 
                email = :email, 
                phone = :phone
            WHERE cashier_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/cashier';
            $cashier_folder = $upload_folder . '/' . $id;

            if (!file_exists($cashier_folder)) {
                mkdir($cashier_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $cashier_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the cashier's photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE cashiers
                    SET photo = :photo
                    WHERE cashier_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update cashier profile failed. Error: ' . $e->getMessage());
    }
}

// Function to return an associative array with admin IDs as keys
function fetchAdminData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM admin;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $adminData = [];

        while ($admin = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $adminData[$admin['admin_id']] = $admin;
        }

        return $adminData;
    } catch (Exception $e) {
        throw new Exception('Fetch admin data failed. Error: ' . $e->getMessage());
    }
}

// Function to return an associative array with customer IDs as keys
function fetchCustomerData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM customers;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $customerData = [];

        while ($customer = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $customerData[$customer['customer_id']] = $customer;
        }

        return $customerData;
    } catch (Exception $e) {
        throw new Exception('Fetch customer data failed. Error: ' . $e->getMessage());
    }
}

// Function to return an associative array with department IDs as keys
function fetchDepartmentData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM department_users;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $departmentData = [];

        while ($department = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $departmentData[$department['department_id']] = $department;
        }

        return $departmentData;
    } catch (Exception $e) {
        throw new Exception('Fetch department data failed. Error: ' . $e->getMessage());
    }
}

// Function to return an associative array with office IDs as keys
function fetchOfficeData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM office_users;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $officeData = [];

        while ($office = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $officeData[$office['office_id']] = $office;
        }

        return $officeData;
    } catch (Exception $e) {
        throw new Exception('Fetch office data failed. Error: ' . $e->getMessage());
    }
}

// Function to return an associative array with cashier IDs as keys
function fetchCashierData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM cashiers;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $cashierData = [];

        while ($cashier = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $cashierData[$cashier['cashier_id']] = $cashier;
        }

        return $cashierData;
    } catch (Exception $e) {
        throw new Exception('Fetch cashier data failed. Error: ' . $e->getMessage());
    }
}

// Customer fetch Notification.
function fetchCustomerNotification(object $pdo, int $customer_notif_id): array
{
    try {
        $get_query = 'SELECT * FROM notifications WHERE customer_id = ? ORDER BY created_at DESC LIMIT 3;';
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(1, $customer_notif_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch customer Notification failed. Error: ' . $e->getMessage());
    }
}

// department fetch Notification.
function fetchDeptNotification(object $pdo, int $dept_notif_id): array
{
    try {
        $get_query = 'SELECT * FROM notifications WHERE department_id = ? ORDER BY created_at DESC LIMIT 3;';
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(1, $dept_notif_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch department Notification failed. Error: ' . $e->getMessage());
    }
}

// Office fetch Notification.
function fetchOfficeNotification(object $pdo, int $dept_notif_id): array
{
    try {
        $get_query = 'SELECT * FROM notifications WHERE office_id = ? ORDER BY created_at DESC LIMIT 3;';
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(1, $dept_notif_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch office Notification failed. Error: ' . $e->getMessage());
    }
}