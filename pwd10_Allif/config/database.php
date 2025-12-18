<?php
class Database {
    protected $conn;

    public function __construct() {
        // Nama database diubah menjadi db_tugas10
        $this->conn = new mysqli("localhost", "root", "", "db_tugas10");

        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }
    }
}
