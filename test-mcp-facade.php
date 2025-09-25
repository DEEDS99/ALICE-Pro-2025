<?php

require __DIR__.'/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Facade;

// Create the application
$app = new Application(__DIR__);

// Bootstrap the application
$app->bootstrapWith([
    'Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables',
    'Illuminate\Foundation\Bootstrap\LoadConfiguration',
    'Illuminate\Foundation\Bootstrap\RegisterFacades',
    'Illuminate\Foundation\Bootstrap\SetRequestForConsole',
    'Illuminate\Foundation\Bootstrap\RegisterProviders',
    'Illuminate\Foundation\Bootstrap\BootProviders',
]);

// Test MCP facade
try {
    echo "Testing MCP facade...\n";
    
    if (!class_exists('App\Facades\MCP')) {
        throw new \RuntimeException("MCP facade class not found");
    }
    
    echo "MCP facade class exists.\n";
    
    // Try to get the MCP manager
    $mcpManager = app('mcp.manager');
    echo "MCP manager resolved successfully.\n";
    
    // Test getting available servers
    if (method_exists($mcpManager, 'getAvailableServers')) {
        $servers = $mcpManager->getAvailableServers();
        echo "Available MCP servers: " . implode(', ', $servers) . "\n";
    } else {
        echo "getAvailableServers method not found in MCP manager.\n";
    }
    
    // Test getting default client
    if (method_exists($mcpManager, 'getDefaultClient')) {
        $defaultClient = $mcpManager->getDefaultClient();
        echo "Default MCP client: " . ($defaultClient ?? 'None') . "\n";
    }
    
    // Test getting a specific client
    if (method_exists($mcpManager, 'client')) {
        try {
            $gitClient = $mcpManager->client('git-mcp');
            echo "Successfully created Git MCP client.\n";
            
            // Try to list repositories if the method exists
            if (method_exists($gitClient, 'listRepositories')) {
                echo "Listing repositories...\n";
                $repos = $gitClient->listRepositories();
                echo "Found " . count($repos) . " repositories.\n";
            }
            
        } catch (\Exception $e) {
            echo "Error creating Git MCP client: " . $e->getMessage() . "\n";
            echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
            echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
        }
    }
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
