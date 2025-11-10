<?php
session_start();

// Check if user just registered
if (!isset($_SESSION['registered']) || $_SESSION['registered'] !== true) {
    header("Location: register.php");
    exit();
}

// UPDATE REGISTRATION TIME TO CURRENT MOMENT (for demonstration purposes)
$_SESSION['reg_time'] = date('F j, Y g:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Success - Kokobap</title>
    <link rel="stylesheet" href="assets/css/custom.css">
    <style>
        html, body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        body > main {
            flex: 1;
        }
        
        .success-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px 20px 60px 20px;
        }
        
        .success-header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .success-header h1 {
            margin: 0 0 10px 0;
            font-size: 2rem;
        }
        
        .success-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .info-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .info-section h2 {
            color: #28a745;
            margin-top: 0;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .info-grid:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
        }
        
        .info-value {
            color: #333;
        }
        
        .method-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 0.9em;
            font-weight: 600;
        }
        
        .method-post {
            background: #28a745;
            color: white;
        }
        
        .method-get {
            background: #ffc107;
            color: #333;
        }
        
        .info-box {
            background: #e7f5ff;
            border-left: 4px solid #28a745;
            padding: 15px;
            margin-top: 20px;
            border-radius: 4px;
        }
        
        .btn-primary {
            display: inline-block;
            background: #d44521;
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            margin: 10px;
        }
        
        .btn-primary:hover {
            background: #a83218;
        }
        
        .time-note {
            background: #e7f5ff;
            border-left: 4px solid #0066cc;
            padding: 10px 15px;
            margin-top: 10px;
            border-radius: 4px;
            font-size: 0.9em;
            color: #004080;
        }
        
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 5px;
            }
        }
    </style>
</head>
<body>

<header class="site-header">
  <div class="tape-top"></div>
  <div class="nav-bar">
    <div class="nav-logo">
      <a href="index.php"><img src="WEB_KOKOBAP/pics/LOGO.png" alt="Kokobap Logo"></a>
    </div>
  </div>
</header>

<main class="success-container">
    <div class="success-header">
        <div class="success-icon">✅</div>
        <h1>Registration Successful!</h1>
        <p>Your account has been created. Here's your registration information.</p>
    </div>
    
    <div class="info-section">
        <h2>Your Registration Details</h2>
        
        <div class="info-grid">
            <div class="info-label">Full Name:</div>
            <div class="info-value"><?php echo htmlspecialchars($_SESSION['reg_fname'] . ' ' . $_SESSION['reg_lname']); ?></div>
        </div>
        
        <div class="info-grid">
            <div class="info-label">First Name:</div>
            <div class="info-value"><?php echo htmlspecialchars($_SESSION['reg_fname']); ?></div>
        </div>
        
        <div class="info-grid">
            <div class="info-label">Last Name:</div>
            <div class="info-value"><?php echo htmlspecialchars($_SESSION['reg_lname']); ?></div>
        </div>
        
        <div class="info-grid">
            <div class="info-label">Email:</div>
            <div class="info-value"><?php echo htmlspecialchars($_SESSION['reg_email']); ?></div>
        </div>
        
        <div class="info-grid">
            <div class="info-label">Phone:</div>
            <div class="info-value"><?php echo !empty($_SESSION['reg_phone']) ? htmlspecialchars($_SESSION['reg_phone']) : 'Not provided'; ?></div>
        </div>
        
        <div class="info-grid">
            <div class="info-label">Date of Birth:</div>
            <div class="info-value"><?php echo !empty($_SESSION['reg_dob']) ? htmlspecialchars($_SESSION['reg_dob']) : 'Not provided'; ?></div>
        </div>
        
        <div class="info-grid">
            <div class="info-label">Referral Code:</div>
            <div class="info-value"><?php echo !empty($_SESSION['reg_referral']) ? htmlspecialchars($_SESSION['reg_referral']) : 'None'; ?></div>
        </div>
        
        <div class="info-grid">
            <div class="info-label">Password:</div>
            <div class="info-value"><?php echo htmlspecialchars($_SESSION['reg_password']); ?></div>
        </div>
        
        <div class="info-grid">
            <div class="info-label">Current Access Time:</div>
            <div class="info-value">
                <?php echo htmlspecialchars($_SESSION['reg_time']); ?>
                <div class="time-note">
                    ⏰ This time updates every time you visit this page (for demonstration purposes)
                </div>
            </div>
        </div>
        
        <div class="info-grid">
            <div class="info-label">Form Method Used:</div>
            <div class="info-value">
                <span class="method-badge <?php echo $_SESSION['reg_method'] == 'POST' ? 'method-post' : 'method-get'; ?>">
                    <?php echo htmlspecialchars($_SESSION['reg_method']); ?>
                </span>
            </div>
        </div>
    </div>
    
    <div class="info-section">
        <h2>Understanding Form Submission</h2>
        
        <div class="info-box">
            <h3>📝 Registration Form Method: <?php echo $_SESSION['reg_method']; ?></h3>
            <p>The registration form uses <code>$_REQUEST</code> in <code>register_process.php</code> to accept form data from both POST and GET methods.</p>
            <p><strong>PHP Code Used:</strong></p>
            <pre style="background: #2d2d2d; color: #f8f8f2; padding: 10px; border-radius: 5px; overflow-x: auto;">$fname = $_REQUEST['fname'];
$lname = $_REQUEST['lname'];
$email = $_REQUEST['email'];
// ... etc</pre>
            <p style="margin-top: 15px;">
                <strong>What happened:</strong><br>
                • You submitted the registration form using <strong><?php echo $_SESSION['reg_method']; ?></strong> method<br>
                • PHP received your data through <code>$_REQUEST</code> superglobal<br>
                • All your information was stored in PHP session variables<br>
                • This page reads from session to display your data
            </p>
        </div>
        
        <div class="info-box">
            <h3>🎓 Learning Points</h3>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li><strong>POST Method:</strong> Data sent in request body (secure, not visible in URL)</li>
                <li><strong>GET Method:</strong> Data sent in URL parameters (visible, less secure)</li>
                <li><strong>$_REQUEST:</strong> Accepts data from both POST and GET methods</li>
                <li><strong>Sessions:</strong> Store user data across multiple pages</li>
            </ul>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 30px;">
        <a href="customer_login.php" class="btn-primary">Login to Your Account</a>
        <a href="index.php" class="btn-primary">Go to Homepage</a>
    </div>
</main>

<?php include 'visuals/footer.php'; ?>

</body>
</html>
