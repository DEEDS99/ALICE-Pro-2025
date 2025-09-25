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
if (class_exists('App\Facades\MCP')) {
    echo "MCP Facade exists!\n";
    
    try {
        $client = App\Facades\MCP::client('git-mcp');
        echo "Successfully created MCP client\n";
        
        // Test a method (if available)
        if (method_exists($client, 'listRepositories')) {
            $repos = $client->listRepositories();
            echo "Repositories: " . print_r($repos, true) . "\n";
        } else {
            echo "listRepositories method not found in client\n";
        }
    } catch (\Exception $e) {
        echo "Error creating MCP client: " . $e->getMessage() . "\n";
        echo "Stack trace: " . $e->getTraceAsString() . "\n";
    }
} else {
    echo "MCP Facade not found!\n";
    
    // Try to find where the facade should be
    $facadePath = __DIR__ . '/app/Facades/MCP.php';
    if (file_exists($facadePath)) {
        echo "MCP Facade file exists at: $facadePath\n";
        echo "Contents of Facade file:\n";
        echo file_get_contents($facadePath) . "\n";
    } else {
        echo "MCP Facade file not found at: $facadePath\n";
    }
    
    // Check if the facade alias is registered
    $aliases = $app->make('config')->get('app.aliases', []);
    if (isset($aliases['MCP'])) {
        echo "MCP alias is registered to: " . $aliases['MCP'] . "\n";
    } else {
        echo "MCP alias is NOT registered in app.php\n";
        echo "Current aliases: " . print_r($aliases, true) . "\n";
    }
}
