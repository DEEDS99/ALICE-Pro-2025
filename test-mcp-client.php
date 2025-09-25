<?php

require __DIR__.'/vendor/autoload.php';

use App\Services\MCP\MCPRegistry;

// Create the application
$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

// Bootstrap the application
$app->bootstrapWith([
    'Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables',
    'Illuminate\Foundation\Bootstrap\LoadConfiguration',
    'Illuminate\Foundation\Bootstrap\HandleExceptions',
    'Illuminate\Foundation\Bootstrap\RegisterFacades',
    'Illuminate\Foundation\Bootstrap\RegisterProviders',
    'Illuminate\Foundation\Bootstrap\BootProviders',
]);

// Test MCP functionality
try {
    echo "Testing MCP functionality...\n";
    
    // Get the MCP registry
    $registry = $app->make(\App\Services\MCP\MCPRegistry::class);
    echo "MCP Registry initialized.\n";
    
    // List all services
    $services = $registry->getAllServices();
    echo "Found " . count($services) . " MCP services.\n";
    
    // Try to get the Git MCP service
    $gitMcp = $registry->getService('git-mcp');
    
    if ($gitMcp) {
        echo "Found Git MCP service.\n";
        echo "Name: " . ($gitMcp['name'] ?? 'N/A') . "\n";
        echo "Endpoint: " . ($gitMcp['endpoint'] ?? 'N/A') . "\n";
        echo "Capabilities: " . (isset($gitMcp['capabilities']) ? implode(', ', $gitMcp['capabilities']) : 'N/A') . "\n";
        
        // Test connecting to the Git MCP service
        $client = new \App\Services\MCP\MCPClient(
            $gitMcp['endpoint'],
            getenv('MCP_GIT_API_KEY')
        );
        
        echo "\nTesting Git MCP service at: " . $gitMcp['endpoint'] . "\n";
        
        try {
            $repos = $client->listRepositories();
            echo "Found " . count($repos) . " repositories.\n";
        } catch (\Exception $e) {
            echo "Error listing repositories: " . $e->getMessage() . "\n";
            echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
        }
    } else {
        echo "Git MCP service not found in registry.\n";
    }
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
