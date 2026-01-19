<?php
require_once 'init.php';

$userId = current_user_id();
if (!$userId) {
    http_response_code(403);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

// Since we're using one-time payments (not subscriptions), 
// "unsubscribe" means deactivating the user's access
try {
    // Update user status to 0 (inactive)
    $stmt = $conn->prepare("UPDATE users SET status = 0 WHERE id = ?");
    $stmt->bind_param("i", $userId);
    
    if ($stmt->execute()) {
        // Return success - the frontend will redirect
        echo json_encode([
            'success' => true,
            'message' => 'Subscription cancelled successfully'
        ]);
    } else {
        throw new Exception('Failed to update user status');
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
