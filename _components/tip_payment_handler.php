<?php
ob_start();

require_once __DIR__ . "/../init.php";

header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);

// SECURITY — stop any accidental HTML
ob_clean();

if (!isset($input["action"])) {
    echo json_encode(["error" => "Action required"]);
    exit;
}

$userId = current_user_id();
if (!$userId) {
    echo json_encode(["error" => "User not logged in"]);
    exit;
}

try {

    switch ($input["action"]) {

        case "create_tip_intent":

            $amount = intval($input["amount"]);
            if ($amount < 1) {
                throw new Exception("Invalid amount");
            }

            $paymentIntent = \Stripe\PaymentIntent::create([
                "amount" => $amount * 100,
                "currency" => "usd",
                "payment_method_types" => ["card"]
            ]);

            echo json_encode(["clientSecret" => $paymentIntent->client_secret]);
            break;


        case "save_tip":

            $paymentIntentId = $input["payment_intent_id"];
            $amount = floatval($input["amount"]);

            $stmt = $conn->prepare("
                INSERT INTO tips (payment_intent_id, user_id, amount, status, created_at)
                VALUES (?, ?, ?, 'succeeded', NOW())
            ");
            $stmt->bind_param("sid", $paymentIntentId, $userId, $amount);
            $stmt->execute();
            $stmt->close();

            echo json_encode(["success" => true]);
            break;


        default:
            echo json_encode(["error" => "Invalid action"]);
    }

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}

exit;
?>