<?php
session_start();
include_once 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();

    $username = $_POST['username'] ?? '';
    // $password = $_POST['password'] ?? ''; // Plain text password input
    
    // Sanitize
    $username = htmlspecialchars(strip_tags($username));
    
    // Prepare query
    $query = "SELECT id, username, password FROM users WHERE username = :username LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":username", $username);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $hashed_password = $row['password'];
        
        if (password_verify($_POST['password'], $hashed_password)) {
            // Success
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: admin.php");
        } else {
            // Invalid Pass
            header("Location: login.php?error=1");
        }
    } else {
        // Invalid User
        header("Location: login.php?error=1");
    }
} else {
    header("Location: login.php");
}
?>
