<?php
// Simple test script
header('Content-Type: text/plain');
echo "=== ALICE Pro Test Script ===\n\n";

echo "[1] Basic PHP Test\n";
echo "PHP Version: " . phpversion() . "\n";
echo "Current Time: " . date('Y-m-d H:i:s') . "\n\n";

echo "[2] Server Information\n";
$serverVars = [
    'SERVER_SOFTWARE' => 'Server Software',
    'SERVER_NAME' => 'Server Name',
    'SERVER_ADDR' => 'Server IP',
    'SERVER_PORT' => 'Server Port',
    'DOCUMENT_ROOT' => 'Document Root',
    'REQUEST_URI' => 'Request URI'
];

foreach ($serverVars as $key => $label) {
    echo "$label: " . ($_SERVER[$key] ?? 'Not Set') . "\n";
}
echo "\n";

echo "[3] Directory Test\n";
$testDir = __DIR__;
$testFile = $testDir . '/test_write.txt';
$writeTest = @file_put_contents($testFile, 'test');
$readTest = $writeTest !== false ? file_get_contents($testFile) : false;
@unlink($testFile);

echo "Write Test: " . ($writeTest !== false ? 'PASSED' : 'FAILED') . "\n";
echo "Read Test: " . ($readTest !== false ? 'PASSED' : 'FAILED') . "\n\n";

echo "[4] PHP Extensions\n";
$requiredExtensions = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'json'];
foreach ($requiredExtensions as $ext) {
    echo "$ext: " . (extension_loaded($ext) ? '✓' : '✗') . "\n";
}

echo "\n=== End of Test ===\n";
