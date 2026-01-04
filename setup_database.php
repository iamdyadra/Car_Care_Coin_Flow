<?php
$host = "localhost";
$root_username = "root";
$root_password = "";

try {
    // 1. Connect to MySQL Server (without DB)
    $pdo = new PDO("mysql:host=$host", $root_username, $root_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Create Database
    echo "Creating database 'car_care'...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS car_care");
    $pdo->exec("USE car_care");

    // 3. Create Users Table
    echo "Creating 'users' table...\n";
    $sqlUsers = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sqlUsers);

    // 4. Create Default Admin User
    // Default: admin / password123
    $username = 'admin';
    $password = password_hash('password123', PASSWORD_DEFAULT);
    
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() == 0) {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        echo "Default admin user created (admin/password123).\n";
    }

    // 5. Create Reservations Table
    echo "Creating 'reservations' table...\n";
    $sqlReservations = "CREATE TABLE IF NOT EXISTS reservations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        reservation_code VARCHAR(20) NOT NULL UNIQUE,
        customer_name VARCHAR(100) NOT NULL,
        customer_phone VARCHAR(20) NOT NULL,
        customer_email VARCHAR(100),
        vehicle_brand VARCHAR(50) NOT NULL,
        vehicle_model VARCHAR(50) NOT NULL,
        vehicle_year INT NOT NULL,
        license_plate VARCHAR(20) NOT NULL,
        service_type VARCHAR(50) NOT NULL,
        service_price DECIMAL(10,2) NOT NULL,
        schedule_date DATE NOT NULL,
        schedule_time TIME NOT NULL,
        payment_method VARCHAR(50) NOT NULL,
        crypto_amount VARCHAR(50),
        wallet_address VARCHAR(100),
        notes TEXT,
        status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sqlReservations);

    echo "Database setup completed successfully!\n";

} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}
?>
