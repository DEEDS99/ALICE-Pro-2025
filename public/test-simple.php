<?php
// Simple test page
echo "<h1>ALICE Pro Test Page</h1>";
echo "<p>PHP is working!</p>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";
echo "<pre>";
print_r([
    'PHP Version' => phpversion(),
    'Server IP' => $_SERVER['SERVER_ADDR'] ?? 'N/A',
    'Server Port' => $_SERVER['SERVER_PORT'] ?? 'N/A',
    'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'N/A',
    'Request URI' => $_SERVER['REQUEST_URI'] ?? 'N/A'
]);
echo "</pre>";
