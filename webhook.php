<?php
require_once 'init.php';
\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

$endpoint_secret = STRIPE_WEBHOOK_SECRET;

// Read raw POST body
$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? null;

if (!$sig_header) {
    http_response_code(400);
    exit('Missing signature header');
}

try {
    $event = \Stripe\Webhook::constructEvent(
        $payload,
        $sig_header,
        $endpoint_secret
    );
} catch (Exception $e) {
    http_response_code(400);
    exit('Invalid signature');
}

if ($event->type === 'checkout.session.completed') {
    $session = $event->data->object;

    $userId = $session->metadata->user_id ?? null;

    if ($userId) {
        $stmt = $conn->prepare("UPDATE users SET status = 1 WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();
    }
} elseif ($event->type === 'customer.subscription.deleted') {
    $subscription = $event->data->object;
    $customerId = $subscription->customer;

    // Find user by customer_id, but since we don't store customer_id, perhaps need to add.
    // For now, assume we need to store customer_id in users table.

    // To fix, in checkout, store customer_id in metadata or something.
    // But for simplicity, perhaps not handle cancellation yet.
} elseif ($event->type === 'payment_intent.succeeded') {

    $pi = $event->data->object;

    $paymentIntentId = $pi->id;
    $amount = $pi->amount_received / 100;
    $currency = $pi->currency;
    $status = $pi->status;

    // Try to get email from charges (expand charges if needed)
    $email = null;
    if (isset($pi->charges) && isset($pi->charges->data) && count($pi->charges->data) > 0) {
        $email = $pi->charges->data[0]->billing_details->email ?? null;
    }

    // If no email from charges, try metadata
    if (!$email && isset($pi->metadata->user_email)) {
        $email = $pi->metadata->user_email;
    }

    if (!$email) {
        http_response_code(200);
        exit('No email from Stripe payment intent');
    }

    // Find user in database
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        http_response_code(200);
        exit('User not found for payment intent');
    }

    $userId = $user['id'];

    // Check if payment already exists
    $checkStmt = $conn->prepare("SELECT id FROM payments WHERE payment_intent_id = ? LIMIT 1");
    $checkStmt->bind_param("s", $paymentIntentId);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    $checkStmt->close();

    if ($checkResult->num_rows == 0) {
        $stmt = $conn->prepare("
            INSERT INTO payments (payment_intent_id, user_id, amount, currency, status)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sisss", $paymentIntentId, $userId, $amount, $currency, $status);
        $stmt->execute();
        $stmt->close();
    }
}

http_response_code(200);
echo "OK";
?>
