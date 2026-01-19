<?php
require_once __DIR__ . '/init.php';

if(isset($_SESSION["name"]) && isset($_SESSION["id"])  && isset($_SESSION["email"])) {
    header("Location: index.php");
    exit;
}

$errorMsg = '';

if(isset($_POST["btnLogin"])) {
    $email = mysqli_real_escape_string($conn, trim($_POST["email"]));
    $password = $_POST["password"];

    if(empty($email) || empty($password)) {
        $errorMsg = "Both email and password are required.";
    } else {
        $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if($result && mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            if(password_verify($password, $user['password_hash'])) {
                $_SESSION["id"] = $user["id"];
                $_SESSION["name"] = $user["name"];
                $_SESSION["email"] = $user["email"];

                session_regenerate_id(true);
                header("Location: index.php");
                exit;
            } else {
                $errorMsg = "Incorrect email or password.";
            }
        } else {
            $errorMsg = "Incorrect email or password.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>OnlyFans Login</title>

    <style>
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
            animation: slideDown 0.3s ease;
            text-align: center;
        }
        .alert-error {
            background-color: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .input-field.error {
            border-color: #c33 !important;
            background-color: #fff5f5 !important;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <span class="back-arrow">←</span>
            LOGIN TO SUBSCRIBE
        </div>

        <div class="main-content">
            <div class="profile-section">
                <div class="featured-image">
                    <img src="./Images/333.jpeg" alt="Featured background">
                </div>

                <div class="profile">
                    <div class="profile-img">
                        <img src="./Images/5.jpeg" alt="Profile photo">
                    </div>
                    <div class="profile-info">
                        <div class="username">
                            @annah reing
                            <svg class="username-check" fill="#00aff0" viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="benefits">
                    <div>SUBSCRIBE AND GET THESE BENEFITS:</div>
                    <div class="benefit-item"><span class="check-icon">✓</span> Full access to this user's content</div>
                    <div class="benefit-item"><span class="check-icon">✓</span> Direct message with this user</div>
                    <div class="benefit-item"><span class="check-icon">✓</span> Cancel your subscription any time</div>
                </div>
            </div>

            <div class="form-section">
                <form method="post" class="login-form">

                    <?php if(!empty($errorMsg)): ?>
                        <div class="alert alert-error">⚠️ <?= $errorMsg; ?></div>
                    <?php endif; ?>

                    <input type="email" 
                        id="email" 
                        class="input-field <?= !empty($errorMsg) ? 'error' : ''; ?>" 
                        name="email" 
                        placeholder="Email" 
                        value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                        required>

                    <div class="password-field">
                        <input type="password" 
                            id="password" 
                            name="password" 
                            class="input-field <?= !empty($errorMsg) ? 'error' : ''; ?>" 
                            placeholder="Password" 
                            required>
                        <span class="eye-icon" onclick="togglePassword()">
                            <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </span>
                    </div>

                    <button type="submit" class="btn btn-primary" name="btnLogin">Login</button>

                    <div class="terms">
                        By logging in and using OnlyFans, you agree to TOS & Privacy Policy.
                    </div>

                    <div class="links">
                        <span class="divider">·</span>
                        <a href="./signup.php" style="font-size: 15px;"><b>Signup</b></a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
            } else {
                passwordField.type = 'password';
                eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
            }
        }
    </script>

</body>
</html>
