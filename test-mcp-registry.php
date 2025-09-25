<?php

require __DIR__.'/vendor/autoload.php';

use App\Services\MCP\MCPRegistry;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(ConsoleKernel::class);
$kernel->bootstrap();

try {
    echo "Testing MCP Registry...\n";
    
    // Initialize registry
    $registry = new MCPRegistry();
    
    // Test getting all services
    $services = $registry->getAllServices();
    echo "Found " . count($services) . " services in registry.\n";
    
    // Test getting version
    echo "Registry version: " . $registry->getVersion() . "\n";
    
    // Test getting by category
    $categories = $registry->getCategories();
    echo "Available categories: " . implode(', ', $categories) . "\n";
    
    echo "MCP Registry test completed successfully.\n";
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
