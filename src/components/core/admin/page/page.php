<?php

declare(strict_types=1);

// Update system page.
function updatePage(object $pdo, string $brand, string $title, string $hero, string $about, array $photo): bool {
    $page_id = 1;

    try {
        $pdo->beginTransaction();

        // Update the page information
        $update_query = <<<'SQL'
            UPDATE page
            SET brand = :brand, title = :title, hero = :hero, about = :about
            WHERE page_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':brand', $brand, PDO::PARAM_STR);
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':hero', $hero, PDO::PARAM_STR);
        $stmt->bindParam(':about', $about, PDO::PARAM_STR);
        $stmt->bindParam(':id', $page_id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/page';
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
                    SET photo = :photo
                    WHERE page_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $page_id, PDO::PARAM_INT);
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

function fetchScheduleData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM schedule WHERE status = "scheduled" AND event_started >= CURRENT_TIMESTAMP ORDER BY event_started ASC;';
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

