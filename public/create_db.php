<?php
$dbFile = __DIR__ . '/../../database/database.sqlite';
touch($dbFile);
echo "SQLite database created successfully at: " . realpath($dbFile);
?>
