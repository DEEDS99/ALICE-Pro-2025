<?php
require __DIR__.'/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;

$capsule->addConnection([
    'driver' => 'sqlite',
    'database' => __DIR__.'/database/database.sqlite',
    'prefix' => '',
]);

// Make this Capsule instance available globally via static methods... (optional)
$capsule->setAsGlobal();

// Setup the Eloquent ORM... (optional; unless you've used setEventDispatcher())
$capsule->bootEloquent();

try {
    // Test connection
    $capsule->getConnection()->getPdo();
    echo "Successfully connected to the database!\n";
    
    // Run migrations
    $migrator = new Illuminate\Database\Migrations\Migrator(
        new Illuminate\Database\Migrations\MigrationRepository(
            $capsule->getDatabaseManager(),
            'migrations'
        ),
        $capsule->getDatabaseManager(),
        new Illuminate\Filesystem\Filesystem(),
        []
    );
    
    $migrator->run([__DIR__.'/database/migrations']);
    echo "Migrations completed successfully!\n";
    
} catch (Exception $e) {
    die("Could not connect to the database. Error: " . $e->getMessage() . "\n");
}
