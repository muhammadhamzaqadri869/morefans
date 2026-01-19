<?php
session_start();

require_once __DIR__ . '/config.php';

/**
 * Get current logged-in user's ID
 */
function current_user_id(): ?int
{
    return $_SESSION['id'] ?? null;
}

/**
 * Get current logged-in user's name or null.
 */
function current_user_name(): ?string
{
    return $_SESSION['name'] ?? null;
}

/**
 * Retrieve the latest payment record for a user.
 *
 * @param mysqli $conn Database connection instance
 * @param int $userId User ID
 * @return array|null Payment record associative array or null if none
 */
function get_latest_payment(mysqli $conn, int $userId): ?array
{
    $stmt = $conn->prepare('SELECT * FROM payments WHERE user_id = ? AND status = "succeeded" ORDER BY id DESC LIMIT 1');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $payment = $result->fetch_assoc();
    $stmt->close();

    return $payment ?: null;
}

/**
 * Check if the user has an active paid subscription.
 *
 * @param mysqli $conn Database connection instance
 * @param int $userId User ID
 * @return bool True if user has a successful payment, false otherwise
 */
function user_has_active_payment(mysqli $conn, int $userId): bool
{
    $payment = get_latest_payment($conn, $userId);
    return $payment !== null; // user has succeeded payment
}
?>
