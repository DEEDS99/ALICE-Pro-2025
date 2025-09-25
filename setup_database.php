<?php
// Verify PHP version and extensions
$requiredExtensions = ['pdo_sqlite', 'sqlite3'];
$missingExtensions = [];

foreach ($requiredExtensions as $ext) {
    if (!extension_loaded($ext)) {
        $missingExtensions[] = $ext;
    }
}

if (!empty($missingExtensions)) {
    die("Error: The following required PHP extensions are missing: " . implode(', ', $missingExtensions) . "\n");
}

// Set up database directory and file
$dbDir = __DIR__ . '/database';
$dbFile = $dbDir . '/database.sqlite';

// Create database directory if it doesn't exist
if (!is_dir($dbDir)) {
    if (!mkdir($dbDir, 0755, true)) {
        die("Error: Failed to create database directory: $dbDir\n");
    }
    echo "Created database directory: $dbDir\n";
}

// Create SQLite database file if it doesn't exist
if (!file_exists($dbFile)) {
    if (!touch($dbFile)) {
        die("Error: Failed to create database file: $dbFile\n");
    }
    chmod($dbFile, 0666);
    echo "Created SQLite database file: $dbFile\n";
}

// Test database connection
try {
    $pdo = new PDO("sqlite:$dbFile");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Successfully connected to SQLite database.\n";
    
    // Test creating a table
    $pdo->exec("CREATE TABLE IF NOT EXISTS test (id INTEGER PRIMARY KEY, name TEXT)");
    $pdo->exec("INSERT INTO test (name) VALUES ('test')");
    
    $stmt = $pdo->query("SELECT * FROM test");
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($result) > 0) {
        echo "Database test successful! Found " . count($result) . " test records.\n";
    } else {
        echo "Warning: Database test query returned no results.\n";
    }
    
    // Update .env file to use SQLite
    $envFile = __DIR__ . '/.env';
    if (file_exists($envFile)) {
        $envContent = file_get_contents($envFile);
        $envContent = preg_replace(
            '/DB_CONNECTION=.*/m', 
            'DB_CONNECTION=sqlite', 
            $envContent
        );
        $dbPath = str_replace('\\', '/', $dbFile);
        $envContent = preg_replace(
            '/DB_DATABASE=.*/m', 
            "DB_DATABASE=$dbPath", 
            $envContent
        );
        file_put_contents($envFile, $envContent);
        echo "Updated .env file to use SQLite database.\n";
    }
    
    echo "\nDatabase setup completed successfully!\n";
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage() . "\n");
}
