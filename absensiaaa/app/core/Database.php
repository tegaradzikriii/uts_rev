<?php
/**
 * Database Class
 * Menangani semua operasi database
 */

class Database
{
    private $conn;

    public function __construct()
    {
        global $conn;
        
        if (!$conn) {
            require_once __DIR__ . '/../../config/database.php';
        }
        
        $this->conn = $conn;
    }

    /**
     * Jalankan query SELECT
     */
    public function query($sql)
    {
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Query Error: " . $this->conn->error);
        }
        return $result;
    }

    /**
     * Jalankan query dengan prepared statement
     */
    public function prepare($sql)
    {
        return $this->conn->prepare($sql);
    }

    /**
     * Ambil satu baris
     */
    public function fetch($result)
    {
        return $result->fetch_assoc();
    }

    /**
     * Ambil semua baris
     */
    public function fetchAll($result)
    {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    /**
     * Ambil jumlah baris
     */
    public function rowCount($result)
    {
        return $result->num_rows;
    }

    /**
     * Ambil connection
     */
    public function getConnection()
    {
        return $this->conn;
    }

    /**
     * Escape string
     */
    public function escape($value)
    {
        return $this->conn->real_escape_string($value);
    }
}
