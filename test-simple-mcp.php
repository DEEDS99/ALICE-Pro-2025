<?php

require __DIR__.'/vendor/autoload.php';

// Include necessary files
require_once __DIR__.'/app/Services/MCP/MCPRegistry.php';

use App\Services\MCP\MCPRegistry;

// Simple test function
function testMCP() {
    try {
        // Create a registry with explicit paths
        $registryPath = __DIR__ . '/config/mcp-registry.json';
        $schemaPath = __DIR__ . '/config/schemas/mcp-service.schema.json';
        
        echo "Using registry path: $registryPath\n";
        echo "Using schema path: $schemaPath\n\n";
        
        if (!file_exists($registryPath)) {
            throw new \RuntimeException("Registry file not found at: $registryPath");
        }
        
        $registry = new MCPRegistry($registryPath, $schemaPath);
        
        // Test getting all services
        echo "=== MCP Services ===\n";
        $services = $registry->getAllServices();
        
        if (empty($services)) {
            echo "No services found in the registry.\n";
            return;
        }
        
        foreach ($services as $id => $service) {
            echo "- {$service['name']} ($id)\n";
            echo "  Endpoint: {$service['endpoint']}\n";
            
            // Test getting service by ID
            $testService = $registry->getService($id);
            if ($testService) {
                echo "  ✓ Service retrieved by ID\n";
            } else {
                echo "  ✗ Failed to retrieve service by ID\n";
            }
            
            echo "\n";
        }
        
        // Test specific service
        $testServiceId = 'git-mcp';
        echo "\n=== Testing Service: $testServiceId ===\n";
        $service = $registry->getService($testServiceId);
        
        if ($service) {
            echo "✓ Found service: {$service['name']}\n";
            echo "  Endpoint: {$service['endpoint']}\n";
            echo "  Capabilities: " . implode(', ', $service['capabilities']) . "\n";
        } else {
            echo "✗ Service '$testServiceId' not found!\n";
            echo "Available services: " . implode(', ', array_keys($services)) . "\n";
        }
        
    } catch (\Exception $e) {
        echo "\nError: " . $e->getMessage() . "\n";
        echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
        echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    }
}

// Run the test
testMCP();
