<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Git MCP endpoint from the registry
$gitMcpUrl = 'http://localhost:8080/api/repositories';

echo "Testing Git MCP at: $gitMcpUrl\n\n";

// Initialize cURL
$ch = curl_init($gitMcpUrl);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

// Add any required headers
$headers = [
    'Accept: application/json',
    'Content-Type: application/json',
    // Add any required authentication headers if needed
    // 'Authorization: Bearer YOUR_API_KEY',
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

// Execute the request
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

// Output the results
echo "HTTP Status Code: $httpCode\n";

if ($response === false) {
    echo "cURL Error: $error\n";
} else {
    echo "Response:\n";
    echo $response . "\n";
}

// Try to connect to the service directly
$host = 'localhost';
$port = 8080;
$timeout = 5;

echo "\nAttempting to connect to $host:$port...\n";

$socket = @fsockopen($host, $port, $errno, $errstr, $timeout);

if ($socket) {
    echo "Successfully connected to $host:$port\n";
    fclose($socket);
} else {
    echo "Failed to connect to $host:$port - $errstr (Error $errno)\n";
    echo "\nTroubleshooting steps:\n";
    echo "1. Make sure the Git MCP service is running locally\n";
    echo "2. Check if the service is running on a different port\n";
    echo "3. Verify that any required Docker containers are running\n";
    echo "4. Check the service logs for any errors\n";
}
