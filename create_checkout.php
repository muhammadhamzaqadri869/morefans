<?php
require_once 'init.php';

$userId = current_user_id();
if (!$userId) {
    http_response_code(403);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

try {
    // Build base URL properly - more reliable method
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    
    // Get the script directory from the current file location
    $scriptPath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    
    // Normalize path - ensure it starts with / and doesn't end with /
    $scriptPath = '/' . trim($scriptPath, '/');
    if ($scriptPath === '/') {
        $scriptPath = '';
    }
    
    // Build full absolute URLs (required by Stripe)
    $baseUrl = $protocol . '://' . $host . $scriptPath;
    $successUrl = $baseUrl . '/index.php?success=1';
    $cancelUrl = $baseUrl . '/index.php';
    
    // Validate URLs are absolute (required by Stripe)
    if (!filter_var($successUrl, FILTER_VALIDATE_URL)) {
        throw new Exception('Invalid success URL: ' . $successUrl);
    }
    if (!filter_var($cancelUrl, FILTER_VALIDATE_URL)) {
        throw new Exception('Invalid cancel URL: ' . $cancelUrl);
    }
    
    // Create checkout session
    $checkout_session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price' => 'price_1Rhe7pQ2DbmLVAspOa6LRNRX', // Make sure this is a recurring price ID if using subscription mode
            'quantity' => 1,
        ]],
        'mode' => 'payment', // Change to 'subscription' for recurring payments
        'success_url' => $successUrl,
        'cancel_url' => $cancelUrl,
        'metadata' => [
            'user_id' => $userId,
        ],
    ]);

    if (!isset($checkout_session->url) || empty($checkout_session->url)) {
        throw new Exception('Checkout session created but no URL returned');
    }
    
    echo json_encode(['url' => $checkout_session->url]);
} catch (\Stripe\Exception\ApiErrorException $e) {
    http_response_code(500);
    $errorMsg = $e->getMessage();
    // Log full error details for debugging
    error_log('Stripe API Error: ' . $errorMsg);
    echo json_encode(['error' => $errorMsg]);
} catch (Exception $e) {
    http_response_code(500);
    $errorMsg = $e->getMessage();
    error_log('Checkout Error: ' . $errorMsg);
    echo json_encode(['error' => $errorMsg]);
}
?>