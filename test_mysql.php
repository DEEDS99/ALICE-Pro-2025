<?php
// Database configuration
$host = '127.0.0.1';
$port = 3306;
$username = 'root';
$password = '';
$database = 'alice_pro';

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$host;port=$port", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Successfully connected to MySQL server.\n";
    
    // Check if database exists
    $stmt = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$database'");
    
    if ($stmt->rowCount() > 0) {
        echo "Database '$database' already exists.\n";
    } else {
        // Create database
        $pdo->exec("CREATE DATABASE `$database`");
        echo "Database '$database' created successfully.\n";
    }
    
    // Test connection to the database
    $pdo->exec("USE `$database`");
    echo "Successfully connected to database '$database'.\n";
    
    // Test creating a table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `test` (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255))");
    echo "Test table created successfully.\n";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}

echo "MySQL setup check completed successfully!\n";
