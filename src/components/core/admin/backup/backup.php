<?php

backup_tables('localhost', 'root', '', 'evsu_venue_reservation');

/* Function to backup the database or specific tables */
function backup_tables($host, $user, $pass, $dbName, $tables = '*')
{
    $mysqli = new mysqli($host, $user, $pass, $dbName);

    if ($mysqli->connect_error) {
        die('Connection failed: ' . $mysqli->connect_error);
    }

    // Get all tables if no specific tables are provided
    if ($tables === '*') {
        $tables = [];
        $result = $mysqli->query('SHOW TABLES');

        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }

        $result->close();
    }

    $backup = '';

    // Cycle through each table
    foreach ($tables as $table) {
        $query = "SELECT * FROM `$table`";
        $result = $mysqli->query($query);
        $numFields = $mysqli->field_count;

        // Drop table if it exists
        $backup .= "DROP TABLE IF EXISTS `$table`;\n\n";

        // Get table creation query
        $createTableQuery = $mysqli->query("SHOW CREATE TABLE `$table`");
        $row = $createTableQuery->fetch_row();
        $backup .= $row[1] . ";\n\n";

        // Insert table data
        $backup .= "INSERT INTO `$table` VALUES\n";

        while ($row = $result->fetch_assoc()) {
            $backup .= "(";

            for ($i = 0; $i < $numFields; $i++) {
                // Check if the index exists in the $row array
                $data = isset($row[$i]) ? $mysqli->real_escape_string($row[$i]) : 'NULL';
                $backup .= '"' . $data . '"';

                if ($i < ($numFields - 1)) {
                    $backup .= ', ';
                }
            }

            $backup .= ");\n";
        }

        $backup .= "\n";

        $result->close();
    }

    // Save backup file
    $fileName = 'db-backup-' . time() . '-' . md5(implode(',', $tables)) . '.sql';
    $handle = fopen($fileName, 'w+');
    fwrite($handle, $backup);
    fclose($handle);

    // Send appropriate headers for download
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($fileName) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($fileName));
    readfile($fileName);

    // Delete the temporary backup file
    unlink($fileName);

    $mysqli->close();
}
