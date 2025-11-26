<?php
namespace App\Config;

class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USERNAME;
    private $password = DB_PASSWORD;
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new \mysqli($this->host, $this->username, $this->password, $this->db_name);
        } catch (\Exception $e) {
            throw new \Exception("Connection error: " . $e->getMessage());
        }
        return $this->conn;
    }
}
?>