<?php
// Run this file once in your browser: http://localhost/MyWebsite/setup.php
$host = "localhost";
$dbUser = "root";
$dbPass = ""; // Default XAMPP MySQL password is usually blank.

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS mywebsite CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE mywebsite");

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(190) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $email = "admin@gmail.com";
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if (!$check->fetch()) {
        $hash = password_hash("12345", PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $insert->execute(["Administrator", $email, $hash]);
    }

    echo "<h2>Database setup successful!</h2>";
    echo "<p>Database: mywebsite | Table: users</p>";
    echo "<p>Demo login: <b>admin@gmail.com</b> / <b>12345</b></p>";
    echo "<p><a href='index.php'>Open login page</a></p>";
    echo "<p>For safety, delete setup.php after setup is complete.</p>";
} catch (PDOException $e) {
    http_response_code(500);
    echo "Database setup failed. Check that MySQL is running and the database username/password in setup.php are correct.";
}
