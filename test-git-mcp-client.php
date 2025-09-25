<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__.'/vendor/autoload.php';

use App\Services\MCP\SimpleMCPRegistry;
use App\Services\MCP\SimpleMCPClient;

// Define paths
$registryPath = __DIR__ . '/config/mcp-registry.json';

// Check if registry exists
if (!file_exists($registryPath)) {
    die("Error: Registry file not found at: $registryPath\n");
}

try {
    // Create registry instance
    echo "=== Loading MCP Registry ===\n";
    $registry = new SimpleMCPRegistry($registryPath);
    
    // Get Git MCP service
    $gitMCP = $registry->getService('git-mcp');
    if (!$gitMCP) {
        die("Error: Git MCP service not found in registry\n");
    }
    
    echo "Found Git MCP service at: " . $gitMCP['endpoint'] . "\n\n";
    
    // Create MCP client
    $client = new SimpleMCPClient(
        $gitMCP['endpoint'],
        getenv('MCP_GIT_API_KEY') // Set this in your environment
    );
    
    // Test listing repositories
    echo "=== Listing Repositories ===\n";
    try {
        $repositories = $client->listRepositories();
        echo "Found " . count($repositories) . " repositories:\n";
        foreach ($repositories as $repo) {
            echo "- " . ($repo['name'] ?? 'Unknown') . " (" . ($repo['url'] ?? 'no URL') . ")\n";
        }
    } catch (\Exception $e) {
        echo "Error listing repositories: " . $e->getMessage() . "\n";
        echo "Make sure the Git MCP service is running and accessible.\n";
    }
    
    // Example: List branches for a specific repository
    $testRepo = 'ALICE/ALICE-Pro'; // Change this to a valid repository name
    echo "\n=== Listing Branches for $testRepo ===\n";
    try {
        $branches = $client->listBranches($testRepo);
        echo "Found " . count($branches) . " branches in $testRepo:\n";
        foreach ($branches as $branch) {
            echo "- " . ($branch['name'] ?? 'Unknown') . "\n";
        }
    } catch (\Exception $e) {
        echo "Error listing branches: " . $e->getMessage() . "\n";
    }
    
} catch (\Exception $e) {
    echo "\n=== ERROR ===\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}
