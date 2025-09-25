<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__.'/vendor/autoload.php';

// Include necessary files
require_once __DIR__.'/app/Services/MCP/MCPRegistry.php';

use App\Services\MCP\MCPRegistry;

// Define paths
$registryPath = __DIR__ . '/config/mcp-registry.json';
$schemaPath = __DIR__ . '/config/schemas/mcp-service.schema.json';

// Check if files exist
if (!file_exists($registryPath)) {
    die("Error: Registry file not found at: $registryPath\n");
}

if (!file_exists($schemaPath)) {
    die("Error: Schema file not found at: $schemaPath\n");
}

echo "=== MCP Registry Test ===\n";
echo "Registry file: $registryPath\n";
echo "Schema file: $schemaPath\n\n";

try {
    // Create registry instance
    echo "Creating MCPRegistry instance...\n";
    $registry = new MCPRegistry($registryPath, $schemaPath);
    
    // Test getting all services
    echo "\n=== Listing All Services ===\n";
    $services = $registry->getAllServices();
    
    if (empty($services)) {
        echo "No services found in the registry.\n";
    } else {
        echo sprintf("Found %d services:\n", count($services));
        foreach ($services as $id => $service) {
            echo sprintf("- %s (%s)\n", $service['name'], $id);
            echo "  Endpoint: " . ($service['endpoint'] ?? 'N/A') . "\n";
            echo "  Category: " . ($service['category'] ?? 'N/A') . "\n";
            echo "  Capabilities: " . (isset($service['capabilities']) ? implode(', ', $service['capabilities']) : 'N/A') . "\n\n";
        }
    }
    
    // Test getting a specific service
    $testServiceId = 'git-mcp';
    echo "\n=== Testing Service: $testServiceId ===\n";
    $service = $registry->getService($testServiceId);
    
    if ($service) {
        echo "✓ Found service: {$service['name']}\n";
        echo "  Endpoint: " . ($service['endpoint'] ?? 'N/A') . "\n";
        echo "  Category: " . ($service['category'] ?? 'N/A') . "\n";
        echo "  Capabilities: " . (isset($service['capabilities']) ? implode(', ', $service['capabilities']) : 'N/A') . "\n";
        
        // Test getting services by category
        if (isset($service['category'])) {
            $category = $service['category'];
            echo "\n=== Testing Category: $category ===\n";
            $servicesInCategory = $registry->getServicesByCategory($category);
            echo sprintf("Found %d services in category '%s'\n", count($servicesInCategory), $category);
        }
        
    } else {
        echo "✗ Service '$testServiceId' not found!\n";
        $allServices = $registry->getAllServices();
        echo "Available services: " . implode(', ', array_keys($allServices)) . "\n";
    }
    
    // Test getting all categories
    echo "\n=== All Categories ===\n";
    $categories = $registry->getCategories();
    echo implode("\n- ", array_merge([''], $categories)) . "\n";
    
} catch (\Exception $e) {
    echo "\n=== ERROR ===\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}
