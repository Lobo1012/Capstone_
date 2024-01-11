<?php

declare(strict_types=1);

// Update system page.
function updatePage(object $pdo, string $brand, string $title, string $hero, string $about, array $photo, array $photo_a, array $photo_b): bool {
    $page_id = 1;

    try {
        $pdo->beginTransaction();

        // Update the page information
        $update_query = <<<'SQL'
            UPDATE page
            SET brand = :brand, title = :title, hero = :hero, about = :about
            WHERE page_id = :id;
        SQL;

        $stmt_update = $pdo->prepare($update_query);
        $stmt_update->bindParam(':brand', $brand, PDO::PARAM_STR);
        $stmt_update->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt_update->bindParam(':hero', $hero, PDO::PARAM_STR);
        $stmt_update->bindParam(':about', $about, PDO::PARAM_STR);
        $stmt_update->bindParam(':id', $page_id, PDO::PARAM_INT);
        $stmt_update->execute();

        // Check if the brand photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/brand';
            $pages_folder = $upload_folder . '/' . $page_id;

            if (!file_exists($pages_folder)) {
                mkdir($pages_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $pages_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the pages photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE page
                    SET brand_photo = :photo
                    WHERE page_id = :id;
                SQL;

                $stmt_photo = $pdo->prepare($update_photo_query);
                $stmt_photo->bindValue(':id', $page_id, PDO::PARAM_INT);
                $stmt_photo->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt_photo->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        // Check if the about photo A was uploaded successfully
        if (!empty($photo_a['tmp_name']) && is_uploaded_file($photo_a['tmp_name'])) {
            $upload_folder = '../../../../uploads/about_a';
            $pages_folder = $upload_folder . '/' . $page_id;

            if (!file_exists($pages_folder)) {
                mkdir($pages_folder, 0755, true);
            }

            $file_extension = pathinfo($photo_a['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $pages_folder . '/' . $unique_name;

            if (move_uploaded_file($photo_a['tmp_name'], $image_path)) {
                // Update the pages photo file name in the database
                $update_photo_query_a = <<<'SQL'
                    UPDATE page
                    SET about_photo_a = :photo_a
                    WHERE page_id = :id;
                SQL;

                $stmt_photo_a = $pdo->prepare($update_photo_query_a);
                $stmt_photo_a->bindValue(':id', $page_id, PDO::PARAM_INT);
                $stmt_photo_a->bindValue(':photo_a', $unique_name, PDO::PARAM_STR);
                $stmt_photo_a->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        // Check if the about photo B was uploaded successfully
        if (!empty($photo_b['tmp_name']) && is_uploaded_file($photo_b['tmp_name'])) {
            $upload_folder = '../../../../uploads/about_b';
            $pages_folder = $upload_folder . '/' . $page_id;

            if (!file_exists($pages_folder)) {
                mkdir($pages_folder, 0755, true);
            }

            $file_extension = pathinfo($photo_b['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $pages_folder . '/' . $unique_name;

            if (move_uploaded_file($photo_b['tmp_name'], $image_path)) {
                // Update the pages photo file name in the database
                $update_photo_query_b = <<<'SQL'
                    UPDATE page
                    SET about_photo_b = :photo_b
                    WHERE page_id = :id;
                SQL;

                $stmt_photo_b = $pdo->prepare($update_photo_query_b);
                $stmt_photo_b->bindValue(':id', $page_id, PDO::PARAM_INT);
                $stmt_photo_b->bindValue(':photo_b', $unique_name, PDO::PARAM_STR);
                $stmt_photo_b->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update system pages failed. Error: ' . $e->getMessage());
    }
}

// Fetch page data.
function fetchPageData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM page;';

        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch page data failed. Error: ' . $e->getMessage());
    }
}

// Fetch schedules data.
function fetchScheduleData(object $pdo): array {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $currentTime = $date_time->format('Y-m-d H:i:s');

    try {
        $get_query = <<<'SQL'
            SELECT *
            FROM schedule
            WHERE CONCAT(start_date, ' ', start_time) >= :currentTime 
            AND status IN ('ongoing', 'scheduled')
            ORDER BY CONCAT(start_date, ' ', start_time) ASC
            LIMIT 10;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':currentTime', $currentTime);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch schedules data failed. Error: ' . $e->getMessage());
    }
}

function fetchCustomerScheduleData(object $pdo): array {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $currentTime = $date_time->format('Y-m-d H:i:s');
    $customer_id = $_SESSION['customer_id'];

    try {
        $get_query = <<<'SQL'
            SELECT *
            FROM bookings
            WHERE CONCAT(start_date, ' ', start_time) >= :currentTime
            AND customer_id = :customer_id 
            AND status IN ('ongoing', 'scheduled')
            ORDER BY CONCAT(start_date, ' ', start_time) ASC
            LIMIT 10;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':currentTime', $currentTime);
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch schedules data failed. Error: ' . $e->getMessage());
    }
}

function fetchDepartmentScheduleData(object $pdo): array {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $currentTime = $date_time->format('Y-m-d H:i:s');
    $department_id = $_SESSION['department_id'];

    try {
        $get_query = <<<'SQL'
            SELECT *
            FROM bookings
            WHERE CONCAT(start_date, ' ', start_time) >= :currentTime
            AND department_id = :department_id 
            AND status IN ('ongoing', 'scheduled')
            ORDER BY CONCAT(start_date, ' ', start_time) ASC
            LIMIT 10;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':currentTime', $currentTime);
        $stmt->bindParam(':department_id', $department_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch schedules data failed. Error: ' . $e->getMessage());
    }
}

// Fetch the count venues data.
function isVenueEmpty(object $pdo): bool {
    try {
        $get_query = 'SELECT * FROM venues;';

        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        return $stmt->rowCount() === 0;
    } catch (Exception $e) {
        throw new Exception('Count schedules data failed. Error: ' . $e->getMessage());
    }
}

// Fetch the count schedules data.
function isScheduleEmpty(object $pdo): bool {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $currentTime = $date_time->format('Y-m-d H:i:s');

    try {
        $get_query = "SELECT *
        FROM schedule
        WHERE CONCAT(start_date, ' ', start_time) >= :currentTime 
        AND status IN ('ongoing', 'scheduled');";

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':currentTime', $currentTime);
        $stmt->execute();

        return $stmt->rowCount() === 0;
    } catch (Exception $e) {
        throw new Exception('Count schedules data failed. Error: ' . $e->getMessage());
    }
}