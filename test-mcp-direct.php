<?php

require __DIR__.'/vendor/autoload.php';

use App\Services\MCP\MCPRegistry;

// Simple test function
function testMCP() {
    try {
        echo "=== Testing MCP Registry ===\n";
        
        // Initialize registry with direct paths
        $registryPath = __DIR__ . '/config/mcp-registry.json';
        $registry = new MCPRegistry($registryPath);
        
        // List all services
        $services = $registry->getAllServices();
        echo "Found " . count($services) . " MCP services.\n\n";
        
        // Show Git MCP service details
        $gitMcp = $registry->getService('git-mcp');
        if ($gitMcp) {
            echo "=== Git MCP Service ===\n";
            echo "Name: " . ($gitMcp['name'] ?? 'N/A') . "\n";
            echo "Endpoint: " . ($gitMcp['endpoint'] ?? 'N/A') . "\n";
            echo "Category: " . ($gitMcp['category'] ?? 'N/A') . "\n";
            echo "Capabilities: " . (isset($gitMcp['capabilities']) ? implode(', ', $gitMcp['capabilities']) : 'N/A') . "\n\n";
            
            // Test HTTP connection to the service
            testHttpConnection($gitMcp['endpoint']);
        } else {
            echo "Git MCP service not found in registry.\n";
        }
        
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
        echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
        echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    }
}

// Test HTTP connection to a service
function testHttpConnection($url) {
    echo "=== Testing Connection to $url ===\n";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_HEADER, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($response === false) {
        echo "Connection failed: $error\n";
    } else {
        echo "HTTP Status: $httpCode\n";
        
        // Show response headers
        $headers = [];
        $headerText = substr($response, 0, strpos($response, "\r\n\r\n"));
        
        foreach (explode("\r\n", $headerText) as $i => $line) {
            if ($i === 0) {
                $headers['http_code'] = $line;
            } else {
                $parts = explode(': ', $line, 2);
                if (count($parts) === 2) {
                    $headers[strtolower($parts[0])] = $parts[1];
                }
            }
        }
        
        echo "Server: " . ($headers['server'] ?? 'N/A') . "\n";
        echo "Content-Type: " . ($headers['content-type'] ?? 'N/A') . "\n";
    }
    
    echo "\n";
}

// Run the test
testMCP();
