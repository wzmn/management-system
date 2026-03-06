<?php
require 'vendor/autoload.php';

// 1. Load Environment Variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();


// 2. Database Configuration
$host    = $_ENV['DB_HOST'];
$db      = $_ENV['DB_NAME'];
$user    = $_ENV['DB_USER'];
$pass    = $_ENV['DB_PASS'];
$charset = 'utf8mb4';

// 3. Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// 4. PDO Options for Security and Error Handling
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throws exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Returns data as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Uses real prepared statements
];

try {
    // Establish Connection
    $pdo = new PDO($dsn, $user, $pass, $options);


} catch (PDOException $e) {
    // In production, log this error instead of echoing it
    if ($e->getCode() == 1049 || str_contains($e->getMessage(), 'Unknown database')) {
        // die("Error: The database does not exist.");
    }
    // die("Database Connection Failed: " . $e->getMessage());
}

