<?php
include('init.php');

$error = '';
$success = '';

if(isset($_POST["btnSignUp"])){
    $name = mysqli_real_escape_string($conn, trim($_POST["name"]));
    $email = mysqli_real_escape_string($conn, trim($_POST["email"]));
    $password = $_POST["password"];

    // Validation
    if(empty($name) || empty($email) || empty($password)){
        $error = "All fields are required.";
    } 
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Please enter a valid email address.";
    }
    elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters long.";
    }
    else {
        // Check if email already exists
        $checkEmailQuery = "SELECT id FROM users WHERE email = ?";
        $stmt = $conn->prepare($checkEmailQuery);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0){
            $error = "This email is already registered. Please use a different email or <a href='login.php'>login here</a>.";
            $stmt->close();
        } else {
            $stmt->close();
            
            // Check if username already exists
            $checkNameQuery = "SELECT id FROM users WHERE name = ?";
            $stmtName = $conn->prepare($checkNameQuery);
            $stmtName->bind_param("s", $name);
            $stmtName->execute();
            $resultName = $stmtName->get_result();
            
            if($resultName->num_rows > 0){
                $error = "This username is already taken. Please choose a different username.";
                $stmtName->close();
            } else {
                $stmtName->close();
                
                // Hash password and insert user
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                
                $insertQuery = "INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, current_timestamp())";
                $insertStmt = $conn->prepare($insertQuery);
                $insertStmt->bind_param("sss", $name, $email, $passwordHash);
                
                if($insertStmt->execute()){
                    $success = "Account created successfully! Redirecting to login...";
                    $insertStmt->close();
                    // Redirect after 2 seconds
                    header("refresh:2;url=login.php");
                } else {
                    $error = "Account creation failed. Please try again. Error: " . $conn->error;
                    $insertStmt->close();
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OnlyFans Signup</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.6;
            animation: slideDown 0.3s ease;
        }

        .alert-error {
            background-color: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-success {
            background-color: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }

        .alert a {
            color: inherit;
            text-decoration: underline;
            font-weight: bold;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .input-field.error {
            border-color: #c33;
            background-color: #fff5f5;
        }

        .input-field:focus {
            outline: none;
            border-color: #00aff0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="back-arrow">←</span>
            CREATE YOUR ACCOUNT  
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
                        <div class="handle">@siirisofia</div>
                    </div>
                </div>
                <div class="benefits">
                    <div>SUBSCRIBE AND GET THESE BENEFITS:</div>
                    <div class="benefit-item">
                        <span class="check-icon">✓</span>
                        <span>Full access to this user's content</span>
                    </div>
                    <div class="benefit-item">
                        <span class="check-icon">✓</span>
                        <span>Direct message with this user</span>
                    </div>
                    <div class="benefit-item">
                        <span class="check-icon">✓</span>
                        <span>Cancel your subscription at any time</span>
                    </div>
                </div>
            </div>
            <div class="form-section">
                <form class="login-form" method="post" id="signupForm">
                    
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-error">
                            ⚠️ <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(!empty($success)): ?>
                        <div class="alert alert-success">
                            ✓ <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <input type="text" id="name" name="name" class="input-field <?php echo (!empty($error) && strpos($error, 'username') !== false) ? 'error' : ''; ?>" placeholder="User Name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                    
                    <input type="email" id="email" name="email" class="input-field <?php echo (!empty($error) && strpos($error, 'email') !== false) ? 'error' : ''; ?>" placeholder="Email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    
                    <div class="password-field">
                        <input type="password" id="password" name="password" class="input-field" placeholder="Password (min 6 characters)" required>
                        <span class="eye-icon" onclick="togglePassword()">
                            <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" name="btnSignUp">Sign Up</button>
                    
                    <div class="terms">
                        By logging in and using OnlyFans, you agree to our 
                        <a href="#">Terms of Service</a> and 
                        <a href="#">Privacy Policy</a>, and confirm that you are at least 18 years old.
                    </div>
                    <div class="links">
                        <span class="divider">·</span>
                        <a href="login.php">Already have an account? Login</a>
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

        // Auto-hide success message and redirect
        <?php if(!empty($success)): ?>
            setTimeout(function() {
                window.location.href = 'login.php';
            }, 2000);
        <?php endif; ?>
    </script>

</body>
</html>