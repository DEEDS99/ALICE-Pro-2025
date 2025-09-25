<?php
// Simple route tester

// Include the Composer autoloader
require __DIR__.'/../vendor/autoload.php';

// Create the application
$app = require_once __DIR__.'/../bootstrap/app.php';

// Get the router
$router = $app->make('router');

// Get all registered routes
$routes = $router->getRoutes()->getRoutes();

// Output the routes
echo "<h1>Available Routes</h1>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Method</th><th>URI</th><th>Name</th><th>Action</th></tr>";

foreach ($routes as $route) {
    echo "<tr>";
    echo "<td>" . implode('|', $route->methods()) . "</td>";
    echo "<td>" . $route->uri() . "</td>";
    echo "<td>" . ($route->getName() ?: '-') . "</td>";
    echo "<td>" . $route->getActionName() . "</td>";
    echo "</tr>\n";
}

echo "</table>";

// Add some basic styling
echo "
<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    table { border-collapse: collapse; width: 100%; }
    th { background-color: #f2f2f2; text-align: left; }
    td, th { padding: 8px; border: 1px solid #ddd; }
    tr:nth-child(even) { background-color: #f9f9f9; }
</style>";
