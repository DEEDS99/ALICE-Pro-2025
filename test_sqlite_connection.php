<?php
// Test SQLite connection
try {
    // Try to connect to SQLite database
    $db = new SQLite3(__DIR__ . '/database/database.sqlite');
    
    // Test creating a table
    $db->exec('CREATE TABLE IF NOT EXISTS test (id INTEGER PRIMARY KEY, name TEXT)');
    
    // Test inserting data
    $db->exec("INSERT INTO test (name) VALUES ('test')");
    
    // Test reading data
    $result = $db->query('SELECT * FROM test');
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        print_r($row);
    }
    
    echo "SQLite connection and operations successful!\n";
    
} catch (Exception $e) {
    echo "SQLite Error: " . $e->getMessage() . "\n";
    
    // Check if SQLite3 class exists
    if (!class_exists('SQLite3')) {
        echo "SQLite3 class is not available.\n";
        echo "Loaded extensions: " . implode(", ", get_loaded_extensions()) . "\n";
    } else {
        echo "SQLite3 class is available but there was an error.\n";
    }
}
