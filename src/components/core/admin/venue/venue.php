<?php

declare(strict_types=1);

// Create venue name.
function createVenue(object $pdo, string $venue, string $price): bool {
    try {
        $insert_query = 'INSERT INTO venues (venue_name, price) VALUES (:venue_name, :price);';

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create venue failed. Error: ' . $e->getMessage());
    }
}

// Update venue name.
function updateVenueName(object $pdo, string $venue_name, string $price, int $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE venues 
            SET venue_name = :name, price = :price 
            WHERE venue_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update venue name failed. Error: ' . $e->getMessage());
    }
}

// Fetch venue names.
function displayVenueNames(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM venues;';

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch venue data failed. Error: ' . $e->getMessage());
    }
}

// Delete venue name.
function deleteVenueName(object $pdo, int $id): bool {
    try {
        $get_query = 'DELETE FROM venues WHERE venue_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete venue name failed. Error: ' . $e->getMessage());
    }
}

// Fetch venue price row from the database.
function getVenuePriceRow(object $pdo, string $venue_name): string {
    try {
        $get_query = 'SELECT price FROM venues WHERE venue_name = :venue_name;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return $row['price'];
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch venue price data failed. Error: ' . $e->getMessage());
    }
}

// Fetch venue row from the database.
function getVenueRow(object $pdo, int $id): string {
    try {
        $get_query = 'SELECT * FROM venues WHERE venue_id = :id';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch venue row data failed. Error: ' . $e->getMessage());
    }
}

// Display a venue option.
function displayVenueOptions(object $pdo): void {
    foreach (displayVenueNames($pdo) as $venue) {
        echo '<option value="' . 
            htmlspecialchars(ucfirst($venue['venue_name'])) . '" data-price="' . 
            htmlspecialchars($venue['price']) . '">' . 
            htmlspecialchars(ucfirst($venue['venue_name'])) . 
        '</option>';
    }
}

// Displays an HTML table of venue information.
function displayVenuesTable(object $pdo): void {
    foreach (displayVenueNames($pdo) as $venue) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($venue['venue_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($venue['venue_name']) . '</p></td>';
            echo '<td><p class="small">₱' . htmlspecialchars(number_format((float)$venue['price'], 2, '.', ',')) . '</p></td>';
            echo '<td>
                <button class="btn btn-primary btn-sm editVenuebtn" data-id="' . $venue['venue_id'] . '" title="Edit"><i class="bi bi-pen-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteVenuebtn" data-id="' . $venue['venue_id'] .'" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}