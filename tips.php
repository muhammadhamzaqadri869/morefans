<?php
require_once 'init.php';

// Redirect to login if not authenticated
if (!isset($_SESSION["id"]) || !isset($_SESSION["name"]) || !isset($_SESSION["email"])) {
    header("Location: login.php");
    exit;
}

$userId = current_user_id();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send a Tip</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        .tips-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
        }
        .tip-amounts {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        .tip-button {
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }
        .tip-button:hover {
            border-color: #00aff0;
            background: #f0f9ff;
        }
        .tip-button.selected {
            border-color: #00aff0;
            background: #00aff0;
            color: white;
        }
        .custom-amount {
            margin: 20px 0;
        }
        .custom-amount input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        .send-tip-btn {
            width: 100%;
            padding: 15px;
            background: #00aff0;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }
        .send-tip-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #00aff0;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="tips-container">
        <a href="index.php" class="back-link">← Back to Profile</a>
        <h1>Send a Tip</h1>
        <p>Show your appreciation with a tip!</p>
        
        <div class="tip-amounts">
            <div class="tip-button" data-amount="5">$5</div>
            <div class="tip-button" data-amount="10">$10</div>
            <div class="tip-button" data-amount="20">$20</div>
            <div class="tip-button" data-amount="50">$50</div>
            <div class="tip-button" data-amount="100">$100</div>
            <div class="tip-button" data-amount="200">$200</div>
        </div>
        
        <div class="custom-amount">
            <label>Or enter custom amount:</label>
            <input type="number" id="customAmount" placeholder="Enter amount" min="1" step="0.01">
        </div>
        
        <button class="send-tip-btn" id="sendTipBtn" disabled>Send Tip</button>
        
        <div id="errorMsg" style="color: red; margin-top: 10px; display: none;"></div>
    </div>

    <script>
        const stripe = Stripe('<?php echo STRIPE_PUBLISHABLE_KEY; ?>');
        let selectedAmount = null;
        
        document.querySelectorAll('.tip-button').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.tip-button').forEach(b => b.classList.remove('selected'));
                this.classList.add('selected');
                selectedAmount = parseFloat(this.dataset.amount);
                document.getElementById('customAmount').value = '';
                document.getElementById('sendTipBtn').disabled = false;
            });
        });
        
        document.getElementById('customAmount').addEventListener('input', function() {
            const value = parseFloat(this.value);
            if (value > 0) {
                selectedAmount = value;
                document.querySelectorAll('.tip-button').forEach(b => b.classList.remove('selected'));
                document.getElementById('sendTipBtn').disabled = false;
            } else {
                selectedAmount = null;
                document.getElementById('sendTipBtn').disabled = true;
            }
        });
        
        document.getElementById('sendTipBtn').addEventListener('click', async function() {
            if (!selectedAmount) return;
            
            this.disabled = true;
            this.textContent = 'Processing...';
            document.getElementById('errorMsg').style.display = 'none';
            
            try {
                const response = await fetch('_components/tip_payment_handler.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'create_tip_intent',
                        amount: selectedAmount
                    })
                });
                
                const data = await response.json();
                
                if (data.error) {
                    throw new Error(data.error);
                }
                
                const result = await stripe.confirmCardPayment(data.clientSecret, {
                    payment_method: {
                        card: await stripe.createPaymentMethod('card').then(pm => pm.paymentMethod)
                    }
                });
                
                if (result.error) {
                    throw new Error(result.error.message);
                }
                
                // Save tip
                await fetch('_components/tip_payment_handler.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'save_tip',
                        payment_intent_id: result.paymentIntent.id,
                        amount: selectedAmount
                    })
                });
                
                alert('Tip sent successfully!');
                window.location.href = 'index.php';
                
            } catch (error) {
                document.getElementById('errorMsg').textContent = error.message;
                document.getElementById('errorMsg').style.display = 'block';
                this.disabled = false;
                this.textContent = 'Send Tip';
            }
        });
    </script>
</body>
</html>
