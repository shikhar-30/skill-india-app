<?php
class Database {
    private $connection;

    // Define database credentials properly as strings
    private $db_host = "localhost";  // Replace with your actual database host
    private $db_user = "root";       // Your MySQL username (default in XAMPP is "root")
    private $db_pass = "";           // Your MySQL password (default in XAMPP is empty)
    private $db_name = "e_learning"; // Replace with your actual database name

    public function __construct() {
        $this->open_connection();
    }

    public function open_connection() {
        $this->connection = new mysqli($this->db_host, $this->db_user, $this->db_pass, $this->db_name);

        if ($this->connection->connect_error) {
            die("Database connection failed: " . $this->connection->connect_error);
        }
    }

    public function close_connection() {
        if (isset($this->connection)) {
            $this->connection->close();
        }
    }
}

// Create a global database instance
$database = new Database();
?>
