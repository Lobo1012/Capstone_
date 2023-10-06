<?php
declare(strict_types=1);

namespace Schedule;

class ScheduleValidate
{
    private string $event_name;
    private string $description;
    private string $venue;
    private string $start_datetime;
    private string $end_datetime;

    public function __construct(
        string $event_name,
        string $description,
        string $venue,
        string $start_datetime,
        string $end_datetime
    ) {
        $this->event_name = $event_name;
        $this->description = $description;
        $this->venue = $venue;
        $this->start_datetime = $start_datetime;
        $this->end_datetime = $end_datetime;
    }

    /**
     * Validate all the input fields.
     *
     * @return string Returns an error messages if the logic is correct otherwise return an empty string.
     */
    
    public function validateSchedule(): string
    {
        if ($res = $this->validateEmptyFields()) {
            return $res;
        } elseif ($res = $this->validateEventName()) {
            return $res;
        } elseif ($res = $this->validateDescription()) {
            return $res;
        } elseif ($res = $this->validateDateTime()) {
            return $res;
        }
        return '';
    }

    /**
     * Check if all input fields are empty.
     *
     * @return string Returns an error message if any required field is empty, otherwise an empty string.
     */
    private function validateEmptyFields(): string
    {
        if (empty($this->event_name) ||
            empty($this->description) ||
            empty($this->venue) ||
            empty($this->start_datetime) ||
            empty($this->end_datetime)
        ) {
            return 'Please fill up all the required fields.';
        }
        return '';
    }

    /** 
     * Validate the event name.
     * 
     * @return string Returns an error message if the event name is invalid, otherwise an empty string.
     */
    private function validateEventName(): string
    {
        if (strlen($this->event_name) < 4) {
            return 'Event name is too short.';
        } elseif (strlen($this->event_name) > 50) {
            return 'Event name is too long.';
        }
        return '';
    }

    /**
     * Validate the description.
     * 
     * @return string Returns an error message if the description is invalid, otherwise an empty string.
     */
    private function validateDescription(): string
    {
        if (strlen($this->description) < 5) {
            return 'Description is too short.';
        } elseif (strlen($this->description) > 200) {
            return 'Description is too long.';
        }
        return '';
    }

    /**
     * Validate the start and end datetimes.
     *
     * @return string Returns an error message if the start or end datetime is invalid, otherwise an empty string.
     */
    private function validateDateTime(): string
    {
        $currentDatetime = date('Y-m-d H:i:s');
        
        if ($this->start_datetime <= $currentDatetime) {
            return 'The start date and time must be in the future.';
        } elseif ($this->end_datetime <= $this->start_datetime) {
            return 'The end date and time must be after the start date and time.';
        }
        return '';
    }
}