<?php

// Simple script to test MCP service connectivity

// Configuration
$services = [
    'git-mcp' => 'http://localhost:8080',
    'filesystem-mcp' => 'http://localhost:8081',
    'terminal-mcp' => 'http://localhost:8082',
];

// Test connection to a service
function testService($name, $url) {
    echo "Testing connection to $name ($url)...\n";
    
    $ch = curl_init($url . '/health');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    $status = $httpCode === 200 ? '✅' : '❌';
    echo "$status $name: ";
    
    if ($httpCode === 200) {
        echo "Connected successfully!\n";
        if ($response) {
            $data = json_decode($response, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                echo "  Status: " . ($data['status'] ?? 'unknown') . "\n";
                echo "  Version: " . ($data['version'] ?? 'unknown') . "\n";
            } else {
                echo "  Response: " . substr($response, 0, 100) . "...\n";
            }
        }
    } else {
        if ($error) {
            echo "Error: $error\n";
        } else {
            echo "HTTP $httpCode\n";
        }
    }
    
    echo "\n";
}

// Test all services
echo "=== MCP Service Connectivity Test ===\n\n";

foreach ($services as $name => $url) {
    testService($name, $url);
}

echo "=== Test Complete ===\n";
