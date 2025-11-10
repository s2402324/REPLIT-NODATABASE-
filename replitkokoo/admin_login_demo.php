<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login POST vs GET Demo - Kokobap</title>
  <link rel="stylesheet" href="assets/css/custom.css">
  <style>
    .demo-container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 20px;
    }
    
    .demo-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
      margin-top: 30px;
    }
    
    .demo-card {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .demo-card h2 {
      color: #d44521;
      margin-top: 0;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .method-badge {
      padding: 5px 12px;
      border-radius: 5px;
      font-size: 0.8em;
    }
    
    .post-badge {
      background: #28a745;
      color: white;
    }
    
    .get-badge {
      background: #ffc107;
      color: #333;
    }
    
    .demo-form {
      margin: 20px 0;
    }
    
    .demo-form input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ddd;
      border-radius: 5px;
      box-sizing: border-box;
    }
    
    .demo-form button {
      width: 100%;
      padding: 12px;
      background: #4a1b18;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 600;
      margin-top: 10px;
    }
    
    .demo-form button:hover {
      background: #d44521;
    }
    
    .info-box {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      margin: 15px 0;
      border-left: 4px solid #d44521;
    }
    
    .url-example {
      background: #e9ecef;
      padding: 10px;
      border-radius: 5px;
      font-family: monospace;
      font-size: 0.9em;
      word-break: break-all;
      margin: 10px 0;
    }
    
    .admin-header {
      background: linear-gradient(135deg, #4a1b18, #d44521);
      color: white;
      padding: 30px;
      border-radius: 10px;
      text-align: center;
      margin-bottom: 30px;
    }
    
    @media (max-width: 768px) {
      .demo-grid {
        grid-template-columns: 1fr;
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

<main class="demo-container">
  <div class="admin-header">
    <h1>🛡️ Admin Login: POST vs GET Demo</h1>
    <p>Try both methods to see the difference! The admin_auth.php uses <strong>$_REQUEST</strong> to accept both.</p>
  </div>
  
  <div class="demo-grid">
    <!-- POST Method Demo -->
    <div class="demo-card">
      <h2>
        <span class="method-badge post-badge">POST</span>
        Secure Admin Login
      </h2>
      
      <div class="info-box">
        <p><strong>✅ Recommended for Admin:</strong> Data is hidden</p>
        <p><strong>✅ Secure:</strong> Credentials not visible in URL</p>
        <p><strong>✅ Professional:</strong> Standard for admin panels</p>
      </div>
      
      <form method="POST" action="admin_auth.php" class="demo-form">
        <input type="text" name="username" placeholder="Enter any admin username" required>
        <input type="password" name="password" placeholder="Enter any password" required>
        <button type="submit">🔒 Login with POST</button>
      </form>
      
      <p style="font-size: 0.9em; color: #666;">
        The URL will look like this:
      </p>
      <div class="url-example">
        admin_auth.php
      </div>
      <p style="font-size: 0.85em; color: #999;">
        (Credentials are hidden in request body)
      </p>
    </div>
    
    <!-- GET Method Demo -->
    <div class="demo-card">
      <h2>
        <span class="method-badge get-badge">GET</span>
        Visible Admin Login
      </h2>
      
      <div class="info-box">
        <p><strong>⚠️ NOT Recommended:</strong> Credentials visible!</p>
        <p><strong>⚠️ Security Risk:</strong> Password shows in URL</p>
        <p><strong>⚠️ Browser History:</strong> Saves credentials</p>
      </div>
      
      <form method="GET" action="admin_auth.php" class="demo-form">
        <input type="text" name="username" placeholder="Enter any admin username" required>
        <input type="password" name="password" placeholder="Enter any password" required>
        <button type="submit">⚠️ Login with GET</button>
      </form>
      
      <p style="font-size: 0.9em; color: #666;">
        The URL will look like this:
      </p>
      <div class="url-example">
        admin_auth.php?username=admin&password=secret123
      </div>
      <p style="font-size: 0.85em; color: #dc3545; font-weight: 600;">
        (⚠️ DANGER: Admin credentials visible in URL!)
      </p>
    </div>
  </div>
  
  <div class="demo-card" style="margin-top: 30px;">
    <h2>Understanding the Admin Authentication Code</h2>
    
    <div class="info-box">
      <h3 style="margin-top: 0;">In admin_auth.php:</h3>
      <pre style="background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 5px; overflow-x: auto;">
<span style="color: #66d9ef;">// Using $_REQUEST to catch both POST and GET</span>
$username = $_REQUEST['username'];
$password = $_REQUEST['password'];

<span style="color: #66d9ef;">// Accept any credentials (for demo)</span>
<span style="color: #f92672;">if</span> (!empty($username) && !empty($password)) {
    $_SESSION['admin_logged_in'] = <span style="color: #ae81ff;">true</span>;
    $_SESSION['admin_username'] = $username;
    <span style="color: #75715e;">// ... store in session</span>
}
      </pre>
    </div>
    
    <div class="info-box">
      <h3 style="margin-top: 0;">Why POST is Critical for Admin Login:</h3>
      <ul style="margin: 10px 0; padding-left: 20px;">
        <li><strong>Security:</strong> Admin credentials should NEVER be visible in URLs</li>
        <li><strong>Logs:</strong> GET parameters are often logged by web servers</li>
        <li><strong>Browser History:</strong> GET requests save credentials in history</li>
        <li><strong>Sharing URLs:</strong> Someone might accidentally share a URL with credentials</li>
        <li><strong>Best Practice:</strong> All authentication should use POST method</li>
      </ul>
    </div>
  </div>
  
  <div style="text-align: center; margin-top: 30px;">
    <a href="admin_login.php" style="display: inline-block; background: #4a1b18; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; font-weight: 600;">
      Go to Regular Admin Login
    </a>
  </div>
</main>

<?php include 'visuals/footer.php'; ?>

</body>
</html>
