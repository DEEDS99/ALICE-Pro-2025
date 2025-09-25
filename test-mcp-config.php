<?php

// Load Laravel environment
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illine\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test MCP Configuration
echo "=== MCP Configuration Test ===\n\n";

// Get MCP configuration
$mcpConfig = config('mcp');
$registryPath = config('mcp.registry_path', config_path('mcp-registry.json'));

// Display basic configuration
echo "Default MCP Server: " . ($mcpConfig['default'] ?? 'not set') . "\n";
echo "Registry Path: $registryPath\n\n";

// List configured servers
echo "=== Configured MCP Servers ===\n";
if (isset($mcpConfig['servers']) && is_array($mcpConfig['servers'])) {
    foreach ($mcpConfig['servers'] as $id => $server) {
        echo "- $id: " . ($server['name'] ?? 'Unnamed') . "\n";
        echo "  URL: " . ($server['url'] ?? 'not set') . "\n";
        echo "  API Key: " . (empty($server['api_key']) ? 'not set' : '***') . "\n";
        echo "  Description: " . ($server['description'] ?? 'No description') . "\n\n";
    }
} else {
    echo "No MCP servers configured.\n\n";
}

// Test registry file
echo "=== MCP Registry Test ===\n";
if (file_exists($registryPath)) {
    $registryData = json_decode(file_get_contents($registryPath), true);
    if (json_last_error() === JSON_ERROR_NONE) {
        $serviceCount = count($registryData['services'] ?? []);
        echo "Registry loaded successfully with $serviceCount services.\n";
        
        // List first 5 services
        echo "\nFirst 5 services in registry:\n";
        $count = 0;
        foreach (($registryData['services'] ?? []) as $service) {
            if ($count >= 5) break;
            echo "- " . ($service['id'] ?? 'unknown') . ": " . ($service['name'] ?? 'Unnamed') . "\n";
            echo "  Endpoint: " . ($service['endpoint'] ?? 'not set') . "\n";
            $count++;
        }
        if ($serviceCount > 5) {
            echo "... and " . ($serviceCount - 5) . " more services.\n";
        }
    } else {
        echo "Error parsing registry JSON: " . json_last_error_msg() . "\n";
    }
} else {
    echo "Registry file not found at: $registryPath\n";
}

echo "\n=== Test Complete ===\n";
