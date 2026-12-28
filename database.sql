CREATE DATABASE IF NOT EXISTS mywebsite
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mywebsite;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Use setup.php to create the demo account with a PHP-generated password hash.
