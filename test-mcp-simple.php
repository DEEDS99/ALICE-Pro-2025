<?php

require __DIR__.'/vendor/autoload.php';

class SimpleMCPRegistry {
    protected $services = [];
    
    public function __construct($registryPath) {
        if (!file_exists($registryPath)) {
            throw new \RuntimeException("Registry file not found: $registryPath");
        }
        
        $data = json_decode(file_get_contents($registryPath), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException("Invalid JSON in registry: " . json_last_error_msg());
        }
        
        // Index services by ID
        foreach ($data['services'] as $service) {
            $this->services[$service['id']] = $service;
        }
    }
    
    public function getService($id) {
        return $this->services[$id] ?? null;
    }
    
    public function getAllServices() {
        return $this->services;
    }
}

// Simple HTTP client for testing
function testHttpConnection($url) {
    echo "=== Testing Connection to $url ===\n";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    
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
        
        // Show first 200 chars of response body
        $body = substr($response, strpos($response, "\r\n\r\n") + 4);
        echo "Response (first 200 chars): " . substr($body, 0, 200) . "\n";
    }
    
    echo "\n";
}

try {
    echo "=== Simple MCP Registry Test ===\n";
    
    // Initialize registry
    $registryPath = __DIR__ . '/config/mcp-registry.json';
    $registry = new SimpleMCPRegistry($registryPath);
    
    // List all services
    $services = $registry->getAllServices();
    echo "Found " . count($services) . " MCP services.\n\n";
    
    // Test Git MCP service
    $gitMcp = $registry->getService('git-mcp');
    if ($gitMcp) {
        echo "=== Git MCP Service ===\n";
        echo "Name: " . ($gitMcp['name'] ?? 'N/A') . "\n";
        echo "Endpoint: " . ($gitMcp['endpoint'] ?? 'N/A') . "\n";
        echo "Category: " . ($gitMcp['category'] ?? 'N/A') . "\n";
        echo "Capabilities: " . (isset($gitMcp['capabilities']) ? implode(', ', $gitMcp['capabilities']) : 'N/A') . "\n\n";
        
        // Test HTTP connection
        if (isset($gitMcp['endpoint'])) {
            testHttpConnection($gitMcp['endpoint']);
        }
    } else {
        echo "Git MCP service not found in registry.\n";
    }
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
