<?php
class Database {
    // Bisa diganti lewat environment variable, bawaannya cocok untuk Laragon atau XAMPP.
    public function getConnection() {
        $host = getenv('DB_HOST') ?: 'localhost';
        $port = getenv('DB_PORT') ?: '3306';
        $nama = getenv('DB_NAME') ?: 'car_care';

        return new PDO(
            "mysql:host=$host;port=$port;dbname=$nama;charset=utf8mb4",
            getenv('DB_USER') ?: 'root',
            getenv('DB_PASS') ?: '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
}
