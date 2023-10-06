<?php
declare(strict_types=1);

namespace Schedule;

use Conn\Database;
use Exception;
use PDO;

class VenueCrud extends Database
{
    private string $venue_name;

    public function __construct(string $venue_name)
    {
        $this->venue_name = $venue_name;
    }

    /**
     * Create a Venue
     *
     * @return bool Returns true if the venue creation was successful, otherwise false.
     * @throws Exception If there was an error while creating the venue.
     */
    public function createVenueName(): bool
    {
        try {
            $create_query = 'INSERT INTO venue_list (venue_name) VALUES (:venue_name);';
            $stmt = $this->connect()->prepare($create_query);
            $stmt->bindParam(':venue_name', $this->venue_name, PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception('Create Venue Name Failed (Admin)' . ' : ' . $e->getMessage());
        }
    }

    /**
     * Fetch venue names
     *
     * @return array Returns the venue data if the venue fetch is successful, otherwise false.
     * @throws Exception If there was an error while fetching venue.
     */
    public function fetchVenueNames(): array
    {
        try {
            $query = 'SELECT venue_name FROM venue_list;';
            $stmt = $this->connect()->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception('Fetch Venue Names Failed (Admin)' . ' : ' . $e->getMessage());
        }
    }

    /**
     * Check venue name if exist
     *
     * @return bool Returns true if the venue is already exist, otherwise false.
     * @throws Exception If there was an error while checking the venue.
     */
    public function checkVenueExist(): bool
    {
        try {
            $create_query = 'SELECT venue_name FROM venue_list WHERE venue_name = :venue_name;';
            $stmt = $this->connect()->prepare($create_query);
            $stmt->bindParam(':venue_name', $this->venue_name, PDO::PARAM_STR);
            $stmt->execute();
    
            if ($stmt->fetch(PDO::FETCH_ASSOC)) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception('Check Venue Names Failed (Admin)' . ' : ' . $e->getMessage());
        }
    }
}