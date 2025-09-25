<?php

/**
 * Test MCP services locally
 * 
 * This script tests the local MCP services configured in docker-compose.yml
 */

// Configuration
$services = [
    'git-mcp' => [
        'url' => 'http://localhost:8080/git/health',
        'description' => 'Git MCP Service'
    ],
    'filesystem-mcp' => [
        'url' => 'http://localhost:8080/filesystem/health',
        'description' => 'Filesystem MCP Service'
    ],
    'terminal-mcp' => [
        'url' => 'http://localhost:8080/terminal/health',
        'description' => 'Terminal MCP Service'
    ],
    'docker-mcp' => [
        'url' => 'http://localhost:8080/docker/health',
        'description' => 'Docker MCP Service'
    ],
    'gateway' => [
        'url' => 'http://localhost:8080/health',
        'description' => 'MCP Gateway'
    ]
];

/**
 * Test HTTP connection to a service
 */
function testService($name, $config) {
    $url = $config['url'];
    $description = $config['description'];
    
    echo "[{$name}] {$description}\n";
    echo "URL: {$url}\n";
    
    $start = microtime(true);
    $ch = curl_init($url);
    
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_HEADER => true
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    $time = round((microtime(true) - $start) * 1000, 2);
    
    curl_close($ch);
    
    if ($error) {
        echo "❌ Error: {$error}\n";
        return false;
    } else {
        $status = $httpCode === 200 ? '✅' : '❌';
        echo "{$status} HTTP {$httpCode} ({$time}ms)\n";
        
        if ($httpCode === 200 && $response) {
            $body = substr($response, strpos($response, "\r\n\r\n") + 4);
            $data = json_decode($body, true);
            
            if (json_last_error() === JSON_ERROR_NONE) {
                if (isset($data['status'])) {
                    echo "  Status: {$data['status']}\n";
                }
                if (isset($data['version'])) {
                    echo "  Version: {$data['version']}\n";
                }
            }
        }
        
        return $httpCode === 200;
    }
}

// Run tests
echo "=== MCP Local Services Test ===\n\n";

$successCount = 0;
$totalServices = count($services);

foreach ($services as $name => $config) {
    echo "\n";
    $result = testService($name, $config);
    if ($result) {
        $successCount++;
    }
}

// Summary
echo "\n=== Test Results ===\n";
echo "Total services: {$totalServices}\n";
echo "Successfully connected: {$successCount}\n";
echo "Failed: " . ($totalServices - $successCount) . "\n\n";

if ($successCount === 0) {
    echo "❌ None of the MCP services are responding.\n";
    echo "Make sure Docker Desktop is running and the services are started with:\n";
    echo "  docker-compose up -d\n\n";
} else if ($successCount < $totalServices) {
    echo "⚠️ Some MCP services are not responding.\n";
    echo "Check the logs with: docker-compose logs\n\n";
} else {
    echo "✅ All MCP services are responding correctly!\n\n";
}

echo "To access the MCP Gateway: http://localhost:8080\n";
