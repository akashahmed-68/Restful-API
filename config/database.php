<?php
class Database 
{
    private string $host;
    private string $dbName;
    private string $username;
    private string $password;

    public function __construct()
    {
        $this->host = $_ENV['DB_HOST'] ?? "localhost";
        $this->dbName = $_ENV['DB_NAME'] ?? "rest_apidb";
        $this->username = $_ENV['DB_USERNAME'] ?? "root";
        $this->password = $_ENV['DB_PASS'] ?? "";
    }

    public function connection(): PDO
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $pdo->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

                return $pdo;

        } catch (PDOException $e) {
            error_log("Database Connection Error : " . $e->getMessage());
            throw new Exception("Could not connect to the database. Please try again later.");
        }
    }

}