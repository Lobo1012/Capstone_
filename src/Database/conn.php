<?php
declare(strict_types=1);

namespace Conn;

use PDOException;
use PDO;

class Database
{
    // Database informations
    private string $host = 'localhost';
    private string $db_name = 'schedule_db';
    private string $username = 'root';
    private string $password = '';

    private PDO $pdo;

    /**
     * Establish a PDO connection
     * 
     * @return PDO It is the database connection.
     * @throws PDOException If there was an error connecting the database.
     */
    public function connect(): PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->db_name}";

        try {
            $this->pdo = new PDO($dsn, $this->username, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->pdo;
        } catch(PDOException $e) {
            throw new PDOException('Database Connection Failed (Admin): ' . $e->getMessage());
        }
    }
}