<?php

require_once __DIR__ . '/_components/vendor/autoload.php';  

// Stripe API Keys - Set these via environment variables in production
// Get your keys from: https://dashboard.stripe.com/apikeys
define('STRIPE_PUBLISHABLE_KEY', getenv('STRIPE_PUBLISHABLE_KEY') ?: 'YOUR_PUBLISHABLE_KEY_HERE'); 
define('STRIPE_SECRET_KEY', getenv('STRIPE_SECRET_KEY') ?: 'YOUR_SECRET_KEY_HERE'); 
define('STRIPE_WEBHOOK_SECRET', getenv('STRIPE_WEBHOOK_SECRET') ?: 'YOUR_WEBHOOK_SECRET_HERE');

// Database connection - Set these via environment variables in production
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'mffansdb';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Connection failed: " . $conn->connect_error);
}

?>
