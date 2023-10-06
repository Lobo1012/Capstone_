<?php
declare(strict_types=1);

namespace Schedule;

use Conn\Database;
use Exception;
use PDO;

class ScheduleCrud extends Database
{
    private string $id;
    private string $event_name;
    private string $description;
    private string $venue;
    private string $start_datetime;
    private string $end_datetime;

    public function __construct(
        string $id,
        string $event_name,
        string $description,
        string $venue,
        string $start_datetime,
        string $end_datetime
    ) {
        $this->id = $id;
        $this->event_name = $event_name;
        $this->description = $description;
        $this->venue = $venue;
        $this->start_datetime = $start_datetime;
        $this->end_datetime = $end_datetime;
    }

    /**
     * Create a schedule.
     *
     * @return bool Returns true if the schedule creation was successful, otherwise false.
     * @throws Exception If there was an error while creating the schedule.
     */
    public function createSchedule(): bool
    {
        try {
            // Heredoc syntax
            $insert_query = <<<'SQL'
                INSERT INTO schedule_list (event_name, description, venue, start_datetime, end_datetime)
                VALUES (:event_name, :description, :venue, :start_datetime, :end_datetime);
            SQL;

            $stmt = $this->connect()->prepare($insert_query);
            $stmt->bindParam(':event_name', $this->event_name, PDO::PARAM_STR);
            $stmt->bindParam(':description', $this->description, PDO::PARAM_STR);
            $stmt->bindParam(':venue', $this->venue, PDO::PARAM_STR);
            $stmt->bindParam(':start_datetime', $this->start_datetime, PDO::PARAM_STR);
            $stmt->bindParam(':end_datetime', $this->end_datetime, PDO::PARAM_STR);

            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception('Create Schedule Failed' . ' : ' . $e->getMessage());
        }
    }

    /**
     * Update details from schedule.
     *
     * @return bool Returns true if the schedule was updated successful, otherwise false.
     * @throws Exception If there was an error while updating the schedule.
     */
    public function updateSchedule(): bool
    {
        try {
            // Heredoc syntax
            $update_query = <<<'SQL'
                UPDATE schedule_list
                SET event_name = :event_name,
                    description = :description,
                    venue = :venue,
                    start_datetime = :start_datetime,
                    end_datetime = :end_datetime
                WHERE id = :id
            SQL;

            $stmt = $this->connect()->prepare($update_query);
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            $stmt->bindParam(':event_name', $this->event_name, PDO::PARAM_STR);
            $stmt->bindParam(':description', $this->description, PDO::PARAM_STR);
            $stmt->bindParam(':venue', $this->venue, PDO::PARAM_STR);
            $stmt->bindParam(':start_datetime', $this->start_datetime, PDO::PARAM_STR);
            $stmt->bindParam(':end_datetime', $this->end_datetime, PDO::PARAM_STR);
    
            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception('Update Schedule Failed' . ' : ' . $e->getMessage());
        }
    }

    /**
     * Delete a schedule.
     *
     * @return bool Returns true if the schedule was deleted successful, otherwise false.
     * @throws Exception If there was an error while deleting the schedule.
     */
    public function deleteSchedule(): bool
    {
        try {
            $delete_query = 'DELETE FROM schedule_list WHERE id = :id';
            $stmt = $this->connect()->prepare($delete_query);
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception('Delete Schedule Failed' . ' : ' . $e->getMessage());
        }
    }    
}