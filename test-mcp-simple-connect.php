<?php

// Simple MCP connectivity test without Laravel

// Configuration
$configDir = __DIR__ . '/config';
$registryFile = $configDir . '/mcp-registry.json';

// Load registry file
if (!file_exists($registryFile)) {
    die("Error: MCP registry file not found at $registryFile\n");
}

$registry = json_decode(file_get_contents($registryFile), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    die("Error parsing registry JSON: " . json_last_error_msg() . "\n");
}

// Simple HTTP test function
function testHttpConnection($url, $timeout = 5) {
    echo "Testing $url... ";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    
    $start = microtime(true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    $time = round((microtime(true) - $start) * 1000, 2);
    curl_close($ch);
    
    if ($error) {
        echo "❌ Error: $error\n";
        return false;
    } else {
        echo "HTTP $httpCode ({$time}ms)\n";
        return $httpCode === 200;
    }
}

// Test services
echo "=== MCP Service Connectivity Test ===\n\n";

if (empty($registry['services'])) {
    die("No services found in registry.\n");
}

$successCount = 0;
$totalServices = count($registry['services']);

foreach ($registry['services'] as $service) {
    $id = $service['id'] ?? 'unknown';
    $name = $service['name'] ?? 'Unnamed';
    $endpoint = $service['endpoint'] ?? '';
    
    echo "[{$id}] {$name}\n";
    echo "Endpoint: {$endpoint}\n";
    
    if (empty($endpoint)) {
        echo "⚠️ No endpoint configured\n\n";
        continue;
    }
    
    // Test connection
    $success = testHttpConnection($endpoint . '/health', 3);
    
    if ($success) {
        $successCount++;
    }
    
    echo "\n";
}

// Summary
echo "=== Test Results ===\n";
echo "Total services: $totalServices\n";
echo "Successfully connected: $successCount\n";
echo "Failed: " . ($totalServices - $successCount) . "\n";

if ($successCount === 0) {
    echo "\n❌ None of the MCP services are responding. Please check if the services are running.\n";
    echo "Common issues:\n";
    echo "1. MCP services might not be started\n";
    echo "2. Docker containers might not be running\n";
    echo "3. Network configuration might be incorrect\n";
    echo "\nCheck the documentation for instructions on how to start the MCP services.\n";
} else if ($successCount < $totalServices) {
    echo "\n⚠️ Some MCP services are not responding. Check the logs above for details.\n";
} else {
    echo "\n✅ All MCP services are responding correctly!\n";
}
