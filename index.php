<?php

require_once 'init.php';

// Redirect to login if not authenticated
if (!isset($_SESSION["id"]) || !isset($_SESSION["name"]) || !isset($_SESSION["email"])) {
    header("Location: login.php");
    exit;
}

$userId = current_user_id();
$isSubscribed = $userId ? user_has_active_payment($conn, $userId) : false;


/**
 * Get current logged-in user's email or null.
 */
function current_user_email(): ?string
{
    return $_SESSION['email'] ?? null;
}


$user_id = current_user_id();
if ($user_id === null) {
    $isSubscribed = false;
} else {
    $stmt = $conn->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($status);
    $stmt->fetch();
    $stmt->close();

    $isSubscribed = ($status == 1);
}

// Check for payment success message
$paymentSuccess = isset($_GET['success']) && $_GET['success'] == '1';
if ($paymentSuccess) {
    // Refresh subscription status after payment
    $stmt = $conn->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($status);
    $stmt->fetch();
    $stmt->close();
    $isSubscribed = ($status == 1);
}
 
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Profile Page</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"
        crossorigin="anonymous"></script>
    <!-- Supabase JS CDN -->
    <!-- Supabase Client Setup -->

</head>

<body>
    <?php if ($paymentSuccess): ?>
    <div style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); background: #4CAF50; color: white; padding: 15px 25px; border-radius: 8px; z-index: 10000; box-shadow: 0 4px 6px rgba(0,0,0,0.1); animation: slideDown 0.3s ease;">
        ✓ Payment successful! Your subscription is now active.
    </div>
    <script>
        setTimeout(function() {
            document.querySelector('div[style*="position: fixed"]').style.display = 'none';
        }, 5000);
    </script>
    <?php endif; ?>
    <div class="page-container">
        <!-- Main content -->
        <div class="main-content">

            <!-- Profile header -->
            <div class="profile-header">
                <div class="back-button">
                    <i class="fa-solid fa-arrow-left"></i>
                </div>
                <div class="featured-image">
                    <img src="./Images/333.jpeg" alt="Featured background">
                </div>
                <div class="header-stats">
                    <div class="featured_usename">@annah reing</div>
                    <div class="header-stat-item">
                        <i class="fa-regular fa-image"></i>
                        <span>1.2k</span>
                    </div>
                    <div class="header-stat-item">
                        <i class="fa-solid fa-play"></i>
                        <span>35</span>
                    </div>
                    <div class="header-stat-item">
                        <i class="fa-regular fa-heart"></i>
                        <span>109K</span>
                    </div>
                </div>
                <div class="profile-header-content">
                    <div class="profile-pic-container">
                        <img src="./Images/5.jpeg" alt="Profile Picture" class="profile-pic">
                        <div class="status-dot"></div>
                    </div>
                    <div class="profile-info">
                        <div class="profile-name">
                            @annah reing| RATED #13 Finland ON OF ❤️💋
                        </div>

                        <div class="profile-bio">
                            💖 Rated #1 in Thicc & Spicy 🔥
                            💋 Exclusive content just for you 😘
                            💎 Daily uploads – DMs open for special requests 💦
                        </div>
                        <div class="profile-link">
                            <!-- <i class="fa-solid fa-link"></i> moreinfo -->
                        </div>
                    </div>
                </div>
            </div>
            <?php if (!$isSubscribed): ?>
                <!-- UnSubscription section -->
                <div class="subscription-section">
                    <div class="subscription-header">
                        <div class="subscription-title">Moreforfans subscription</div>
                    </div>
                    <div class="btn-all">
                        <button class="subscription-button" onclick="createCheckout()">
                            <span>SUBSCRIBE</span>
                            <span class="subscription-price">3.99€</span>
                        </button>
                    </div>

                </div>

                <!-- Content stats -->
                <div class="content-stats">
                    <div class="stat-tab active">143 POSTS</div>
                    <!-- <div class="stat-tab">160 MEDIA</div> -->
                </div>

                <!-- Content section -->
                <div class="content-section">
                    <div class="content-filter">
                        <div class="filter-text">RECENT</div>
                        <div class="filter-icons">
                            <div class="filter-icon">
                                <!-- <i class="fa-solid fa-search"></i> -->
                            </div>
                            <div class="filter-icon active">
                                <!-- <i class="fa-solid fa-table-cells"></i> -->
                            </div>
                            <div class="filter-icon">
                                <!-- <i class="fa-solid fa-list"></i> -->
                            </div>
                        </div>
                    </div>
<style>/* Outer wrapper just to make sure it never overflows */
.content-grid-wrapper {
    width: 100%;
    overflow: hidden;
}

/* Responsive grid */
.content-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
    gap: 15px;
    justify-items: center;
}

/* Each card fills its grid cell but never overflows */
.content-item {
    position: relative;
    width: 100%;
    max-width: 120px;        /* keeps nice size on desktop */
    aspect-ratio: 1 / 1;     /* always square */
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Image scales inside the card */
.content-image {
    width: 20%;
    height: 100%;
    object-fit: contain;
    border-radius: 8px;
}

/* Overlay stays inside the card */
.content-overlay {
    position: absolute;
    bottom: 5px;
    left: 5px;
    right: 5px;
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #fff;
}

/* Optional: tweak for very small phones */
@media (max-width: 480px) {
    .content-grid {
        grid-template-columns: repeat(auto-fit, minmax(90px, 1fr));
    }
}
</style>
                    <!-- /*IF HE IS NOT LOGIN AND PAID*/ -->
                    <div class="content-grid">
                        <!-- Grid items with actual image examples -->
                       <div class="content-grid-wrapper">
    <div class="content-grid">
        <div class="content-item">
            <img src="./Images/img1st.PNG" alt="Fashion" class="content-image">
            <div class="content-overlay">
                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>
        <div class="content-item">
            <img src="./Images/img1st.PNG" alt="Fashion" class="content-image">
            <div class="content-overlay">
                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>
        <div class="content-item">
            <img src="./Images/img1st.PNG" alt="Fashion" class="content-image">
            <div class="content-overlay">
                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>
        <div class="content-item">
            <img src="./Images/img1st.PNG" alt="Fashion" class="content-image">
            <div class="content-overlay">
                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>
        <div class="content-item">
            <img src="./Images/img1st.PNG" alt="Fashion" class="content-image">
            <div class="content-overlay">
                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>
        <div class="content-item">
            <img src="./Images/img1st.PNG" alt="Fashion" class="content-image">
            <div class="content-overlay">
                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>
        <div class="content-item">
            <img src="./Images/img1st.PNG" alt="Fashion" class="content-image">
            <div class="content-overlay">
                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>
        <div class="content-item">
            <img src="./Images/img1st.PNG" alt="Fashion" class="content-image">
            <div class="content-overlay">
                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>
        <div class="content-item">
            <img src="./Images/img1st.PNG" alt="Fashion" class="content-image">
            <div class="content-overlay">
                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>

        <!-- repeat .content-item as many times as you want -->
    </div>
</div>


                    
                    </div>

                    <!-- /*IF HE IS LOGIN AND PAID*/ -->


                </div>

            <?php else: ?>







                <!-- Subscribed Section -->
                <!-- Subscribed Section -->
                <!-- Subscription section -->
                <div class="subscription-section">
                    <div class="subscription-header">
                        <div class="subscription-title">SUBSCRIPTION</div>
                    </div>

                    <button class="subscription-button" onclick="createUnsubscribe()">
                        <span>UNSUBSCRIBE</span>
                        <span class="subscription-price"></span>
                    </button>
                    <a href="tips.php" style="text-decoration: none;">
                        <button class="subscription-button">
                            <span><i class="fas fa-gift"></i> Tips</span>
                            <span class="subscription-price"></span>
                        </button>
                    </a>

                </div>



                <!-- Content stats -->
                <div class="content-stats">
                    <div class="stat-tab active">143 POSTS</div>
                </div>

                <!-- Content section -->
                <div class="content-section">
                    <div class="content-filter">
                        <div class="filter-text-container">
                            <div class="filter-text">RECENT</div>
                        </div>
                        <div class="filter-icons">
                            <div class="filter-icon">
                                <!-- <i class="fa-solid fa-search"></i> -->
                            </div>
                            <div class="filter-icon active">
                                <!-- <i class="fa-solid fa-table-cells"></i> -->
                            </div>
                            <div class="filter-icon">
                                <!-- <i class="fa-solid fa-list"></i> -->
                            </div>
                        </div>
                    </div>
                    <div class="content-grid">
                        <!-- Grid items with actual images -->
                        <div class="content-item" onclick="openModal('./Images/1.jpeg')">
                            <img src="./Images/1.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/2.jpeg')">
                            <img src="./Images/2.jpeg" alt="Model" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 892</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/3.jpeg')">
                            <img src="./Images/3.jpeg" alt="Portrait" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 1.5K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/4.jpeg')">
                            <img src="./Images/4.jpeg" alt="Beach" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 756</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/5.jpeg')">
                            <img src="./Images/5.jpeg" alt="Lingerie" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 2.3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/6.jpeg')">
                            <img src="./Images/6.jpeg" alt="Bikini" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 1.8K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/7.jpeg')">
                            <img src="./Images/7.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/8.jpeg')">
                            <img src="./Images/8.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/9.jpeg')">
                            <img src="./Images/9.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 1.2K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/10.jpeg')">
                            <img src="./Images/10.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 1.9K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/11.jpeg')">
                            <img src="./Images/11.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 2.9K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/11 (2).jpeg')">
                            <img src="./Images/11 (2).jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 2.9K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/12.jpeg')">
                            <img src="./Images/12.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/13.jpeg')">
                            <img src="./Images/13.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/14.jpeg')">
                            <img src="./Images/14.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/15.jpeg')">
                            <img src="./Images/15.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/16.jpeg')">
                            <img src="./Images/16.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/17.jpeg')">
                            <img src="./Images/17.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/18.jpeg')">
                            <img src="./Images/18.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/19.jpeg')">
                            <img src="./Images/19.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/20.jpeg')">
                            <img src="./Images/20.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/21.jpeg')">
                            <img src="./Images/21.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/22 (2).jpeg')">
                            <img src="./Images/22 (2).jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/22.jpeg')">
                            <img src="./Images/22.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/23.jpeg')">
                            <img src="./Images/23.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/24.jpeg')">
                            <img src="./Images/24.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/25.jpeg')">
                            <img src="./Images/25.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/26.jpeg')">
                            <img src="./Images/26.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/27.jpeg')">
                            <img src="./Images/27.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/28.jpeg')">
                            <img src="./Images/28.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/29.jpeg')">
                            <img src="./Images/29.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/30.jpeg')">
                            <img src="./Images/30.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/31.jpeg')">
                            <img src="./Images/31.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/32.jpeg')">
                            <img src="./Images/32.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/33.jpeg')">
                            <img src="./Images/33.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/33 (2).jpeg')">
                            <img src="./Images/33 (2).jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/34.jpeg')">
                            <img src="./Images/34.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/11.jpeg')">
                            <img src="./Images/11.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/22.jpeg')">
                            <img src="./Images/22.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/33.jpeg')">
                            <img src="./Images/33.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/44.jpeg')">
                            <img src="./Images/44.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/55.jpeg')">
                            <img src="./Images/55.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/66.jpeg')">
                            <img src="./Images/66.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/77.jpeg')">
                            <img src="./Images/77.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/88.jpeg')">
                            <img src="./Images/88.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/99.jpeg')">
                            <img src="./Images/99.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/1010.jpeg')">
                            <img src="./Images/1010.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/1111.jpeg')">
                            <img src="./Images/1111.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/1212.jpeg')">
                            <img src="./Images/1212.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/1313.jpeg')">
                            <img src="./Images/1313.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/1414.jpeg')">
                            <img src="./Images/1414.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                        <div class="content-item" onclick="openModal('./Images/1515.jpeg')">
                            <img src="./Images/1515.jpeg" alt="Fashion" class="content-image">
                            <div class="content-overlay">
                                <span><i class="fa-solid fa-heart"></i> 3K</span>
                                <div class="unlock-icon">
                                    <i class="fa-solid fa-unlock"></i>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
        </div>

        <!-- Right sidebar -->

    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <span class="close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="modalImage">
    </div>
<script src="//code.tidio.co/epdcoextkxgbmq6wxxfvcrwihzo7sauw.js" async></script>

    <script>
        function openModal(imageSrc) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById("modalImage");
            modal.style.display = "block";
            modalImg.src = imageSrc;
        }

        function closeModal() {
            document.getElementById('imageModal').style.display = "none";
        }

        window.onclick = function(event) {
            const modal = document.getElementById('imageModal');
            if (event.target === modal) {
                modal.style.display = "none";
            }
        }
    </script>
<?php endif; ?>


</div>
</div>


<script>
async function createCheckout() {
    try {
        const response = await fetch('create_checkout.php');
        const data = await response.json();
        if (data.error) {
            alert('Error: ' + data.error);
        } else {
            window.location.href = data.url;
        }
    } catch (error) {
        alert('Error creating checkout session');
    }
}

async function createUnsubscribe() {
    if (!confirm('Are you sure you want to cancel your subscription? You will lose access to all premium content.')) {
        return;
    }
    
    try {
        const response = await fetch('create_unsubscribe.php');
        const data = await response.json();
        if (data.error) {
            alert('Error: ' + data.error);
        } else if (data.success) {
            alert('Subscription cancelled successfully. You will be logged out.');
            window.location.href = 'logout.php';
        } else {
            alert('Unexpected response from server');
        }
    } catch (error) {
        alert('Error cancelling subscription: ' + error.message);
    }
}
</script>

</body>

</html>