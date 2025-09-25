<?php
// Simple connection test
header('Content-Type: text/plain');
echo "ALICE Pro Test Page\n";
echo "PHP Version: " . phpversion() . "\n";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "\n";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "\n";

// Test database connection
try {
    $db = new PDO('mysql:host=localhost;dbname=alice', 'root', '');
    echo "✅ Database connection successful\n";
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
}

// Test file permissions
$testFile = __DIR__ . '/test-write.txt';
if (file_put_contents($testFile, 'test') !== false) {
    unlink($testFile);
    echo "✅ File permissions OK\n";
} else {
    echo "❌ Cannot write to directory\n";
}

// List available routes
echo "\nAvailable routes:\n";
$routes = [
    '/test-gui.html' => 'GUI Test Page',
    '/test-routes.php' => 'List all routes',
    '/mcp/services' => 'MCP Services',
    '/api/status' => 'API Status'
];

foreach ($routes as $path => $desc) {
    echo "- $path: $desc\n";
}
