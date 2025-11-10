<?php
session_start();

// Check if user is logged in and determine which navigation to show
$nav_file = 'visuals/nav.php'; // Default guest navigation

if (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true) {
    $nav_file = 'visuals/nav_user.php'; // Customer navigation
} elseif (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    $nav_file = 'visuals/nav_admin.php'; // Admin navigation
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kokobap - Authentic Korean Kimbap</title>
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body>

<?php include $nav_file; ?>

<main>
    
    <section class="hero-section">
        <img src="WEB_KOKOBAP/pics/HOMEPAGE PIC.png" alt="Kokobap Main" class="hero-image">
        <div class="hero-content">
            <h1>Welcome to Kokobap</h1>
            <p>Authentic Korean Kimbap Made Fresh Daily</p>
            <a href="shop.php" class="cta-button">Order Now</a>
        </div>
    </section>

     
    <section class="features-section">
        <div class="container">
            <h2>Why Choose Kokobap?</h2>
            <div class="features-grid">
                <div class="feature">
                    <img src="WEB_KOKOBAP/pics/KANI.jpg" alt="Fresh Ingredients" class="feature-image">
                    <h3>Fresh Ingredients</h3>
                    <p>We use only the freshest ingredients to make our delicious kimbap rolls.</p>
                </div>
                <div class="feature">
                    <img src="WEB_KOKOBAP/pics/BULGOGI.jpg" alt="Authentic Taste" class="feature-image">
                    <h3>Authentic Korean Taste</h3>
                    <p>Traditional recipes passed down through generations for authentic flavors.</p>
                </div>
                <div class="feature">
                    <img src="WEB_KOKOBAP/pics/SPAM.jpg" alt="Fast Service" class="feature-image">
                    <h3>Quick & Convenient</h3>
                    <p>Perfect for busy students and professionals who want quality food fast.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'visuals/footer.php'; ?>

</body>
</html>
