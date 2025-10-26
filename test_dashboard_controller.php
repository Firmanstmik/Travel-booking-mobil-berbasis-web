<?php
// Test dashboard controller
require_once 'vendor/autoload.php';

use App\Http\Controllers\AdminDashboardController;

try {
    echo "Testing AdminDashboardController...\n";
    
    $controller = new AdminDashboardController();
    
    // Test getOverviewStats method
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('getOverviewStats');
    $method->setAccessible(true);
    
    $stats = $method->invoke($controller);
    
    echo "Stats data:\n";
    print_r($stats);
    
    // Check if required keys exist
    $requiredKeys = ['totalCars', 'availableCars', 'usedCars', 'totalDrivers', 'todayRevenue', 'todayBookings'];
    
    foreach ($requiredKeys as $key) {
        if (isset($stats[$key])) {
            echo "✅ Key '$key' exists: " . $stats[$key] . "\n";
        } else {
            echo "❌ Key '$key' missing\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
