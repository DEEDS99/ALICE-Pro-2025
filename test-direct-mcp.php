<?php

require __DIR__.'/vendor/autoload.php';

// Include necessary files
require_once __DIR__.'/app/Services/MCP/MCPRegistry.php';

use App\Services\MCP\MCPRegistry;

// Initialize the registry
try {
    $registry = new MCPRegistry();
    
    // Test getting all services
    echo "=== All MCP Services ===\n";
    $services = $registry->getAllServices();
    foreach ($services as $id => $service) {
        echo "- {$service['name']} ($id)\n";
        echo "  Endpoint: {$service['endpoint']}\n";
        echo "  Category: {$service['category']}\n";
        echo "  Capabilities: " . implode(', ', $service['capabilities']) . "\n\n";
    }
    
    // Test getting a specific service
    $serviceId = 'git-mcp';
    echo "\n=== Testing Service: $serviceId ===\n";
    $service = $registry->getService($serviceId);
    
    if ($service) {
        echo "Found service: {$service['name']}\n";
        echo "Endpoint: {$service['endpoint']}\n";
        echo "Capabilities: " . implode(', ', $service['capabilities']) . "\n";
        
        // Test creating a client
        if (class_exists('App\Services\MCP\MCPClient')) {
            require_once __DIR__.'/app/Services/MCP/MCPClient.php';
            
            $client = new App\Services\MCP\MCPClient(
                $service['endpoint'],
                getenv('MCP_GIT_API_KEY') // Make sure to set this in your .env file
            );
            
            echo "\nClient created successfully!\n";
            
            // Test a method if it exists
            if (method_exists($client, 'listRepositories')) {
                echo "Calling listRepositories()...\n";
                $repos = $client->listRepositories();
                echo "Response: " . print_r($repos, true) . "\n";
            } else {
                echo "listRepositories() method not found in client\n";
            }
        } else {
            echo "MCPClient class not found!\n";
        }
    } else {
        echo "Service '$serviceId' not found!\n";
    }
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
