<?php
$host = "localhost";
$dbname = "mywebsite";
$dbUser = "root";
$dbPass = ""; // Change this if you set a MySQL password.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit("Cannot connect to database. Start MySQL in XAMPP and run setup.php.");
}
