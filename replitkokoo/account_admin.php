<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

date_default_timezone_set('Asia/Manila');
$_SESSION['admin_login_time'] = date('F j, Y g:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Account - Kokobap</title>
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
        
        .account-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px 20px 60px 20px;
        }
        
        .account-header {
            background: linear-gradient(135deg, #4a1b18, #d44521);
            color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .account-header h1 {
            margin: 0 0 10px 0;
            font-size: 2rem;
        }
        
        .admin-badge {
            background: #ffc107;
            color: #333;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
        }
        
        .info-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .info-section h2 {
            color: #d44521;
            margin-top: 0;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        
        .info-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
            width: 180px;
            flex-shrink: 0;
        }
        
        .info-value {
            color: #333;
            flex-grow: 1;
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
            background: #f8f9fa;
            border-left: 4px solid #d44521;
            padding: 15px;
            margin-top: 20px;
            border-radius: 4px;
        }
        
        .info-box h3 {
            margin-top: 0;
            color: #d44521;
            font-size: 1.1rem;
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
            .info-row {
                flex-direction: column;
            }
            
            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>

<?php include 'visuals/nav_admin.php'; ?>

<main class="account-container">
    <div class="account-header">
        <h1> Admin Account</h1>
        <p><span class="admin-badge">ADMINISTRATOR ACCESS</span></p>
    </div>
    
    <div class="info-section">
        <h2>Admin Login Information</h2>
        
        <div class="info-row">
            <div class="info-label">Admin Username:</div>
            <div class="info-value"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Password:</div>
            <div class="info-value"><?php echo htmlspecialchars($_SESSION['admin_password']); ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Current Access Time:</div>
            <div class="info-value">
                <?php echo htmlspecialchars($_SESSION['admin_login_time']); ?>
               
            </div>
        </div>
        
        <div class="info-row">
           
               
                </span>
            </div>
        </div>
    </div>
    
        
</main>

<?php include 'visuals/footer.php'; ?>

</body>
</html>
