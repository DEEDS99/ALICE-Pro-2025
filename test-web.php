<?php
// Simple web interface test

// Check if web server is running
function checkWebServer($url) {
    echo "Testing web server at $url...\n";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        echo "❌ Error: $error\n";
        return false;
    } else {
        echo "✅ Web server responded with HTTP $httpCode\n";
        return $httpCode === 200;
    }
}

// Test the main page
echo "=== Web Interface Test ===\n\n";

$urls = [
    'Homepage' => 'http://localhost/ALICE/ALICE-Pro/public/',
    'Login Page' => 'http://localhost/ALICE/ALICE-Pro/public/login',
    'Dashboard' => 'http://localhost/ALICE/ALICE-Pro/public/dashboard',
    'MCP Services' => 'http://localhost/ALICE/ALICE-Pro/public/mcp/services'
];

$allPassed = true;

foreach ($urls as $name => $url) {
    echo "Testing $name ($url)...\n";
    if (!checkWebServer($url)) {
        $allPassed = false;
    }
    echo "\n";
}

if ($allPassed) {
    echo "✅ All web interface tests passed!\n";
} else {
    echo "❌ Some web interface tests failed. Please check the web server configuration.\n";
}

echo "\n=== Test Complete ===\n";
