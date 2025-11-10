<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>POST vs GET Demo - Kokobap</title>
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
      background: #d44521;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 600;
      margin-top: 10px;
    }
    
    .demo-form button:hover {
      background: #a83218;
    }
    
    .info-box {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      margin: 15px 0;
      border-left: 4px solid #d44521;
    }
    
    .info-box strong {
      color: #d44521;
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
  <h1 style="text-align: center; color: #d44521;">POST vs GET Methods Demo</h1>
  <p style="text-align: center; max-width: 700px; margin: 0 auto;">
    Try logging in with both methods to see the difference! The authentication page uses <strong>$_REQUEST</strong> to accept both.
  </p>
  
  <div class="demo-grid">
    <!-- POST Method Demo -->
    <div class="demo-card">
      <h2>
        <span class="method-badge post-badge">POST</span>
        Secure Login
      </h2>
      
      <div class="info-box">
        <p><strong>✅ Secure:</strong> Data is hidden in request body</p>
        <p><strong>✅ Best for:</strong> Passwords, sensitive data</p>
        <p><strong>✅ URL:</strong> Clean, no visible data</p>
      </div>
      
      <form method="POST" action="customer_auth.php" class="demo-form">
        <input type="text" name="username" placeholder="Enter any username" required>
        <input type="password" name="password" placeholder="Enter any password" required>
        <button type="submit">Login with POST</button>
      </form>
      
      <p style="font-size: 0.9em; color: #666;">
        The URL will look like this:
      </p>
      <div class="url-example">
        customer_auth.php
      </div>
      <p style="font-size: 0.85em; color: #999;">
        (Data is sent in the request body, not visible in URL)
      </p>
    </div>
    
    <!-- GET Method Demo -->
    <div class="demo-card">
      <h2>
        <span class="method-badge get-badge">GET</span>
        Visible Login
      </h2>
      
      <div class="info-box">
        <p><strong>⚠️ Not Secure:</strong> Data visible in URL</p>
        <p><strong>⚠️ Avoid for:</strong> Passwords, sensitive data</p>
        <p><strong>✅ Good for:</strong> Search queries, filters</p>
      </div>
      
      <form method="GET" action="customer_auth.php" class="demo-form">
        <input type="text" name="username" placeholder="Enter any username" required>
        <input type="password" name="password" placeholder="Enter any password" required>
        <button type="submit">Login with GET</button>
      </form>
      
      <p style="font-size: 0.9em; color: #666;">
        The URL will look like this:
      </p>
      <div class="url-example">
        customer_auth.php?username=john&password=123
      </div>
      <p style="font-size: 0.85em; color: #999;">
        (⚠️ Data is visible in the URL - NOT secure!)
      </p>
    </div>
  </div>
  
  <div class="demo-card" style="margin-top: 30px;">
    <h2>Understanding the Code</h2>
    
    <div class="info-box">
      <h3 style="margin-top: 0;">In customer_auth.php:</h3>
      <pre style="background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 5px; overflow-x: auto;">
<span style="color: #66d9ef;">// Using $_REQUEST to catch both POST and GET data</span>
$username = $_REQUEST['username'];
$password = $_REQUEST['password'];

<span style="color: #66d9ef;">// Alternative: Use specific methods</span>
<span style="color: #75715e;">// $username = $_POST['username'];  // Only POST</span>
<span style="color: #75715e;">// $username = $_GET['username'];   // Only GET</span>
      </pre>
    </div>
    
    <div class="info-box">
      <h3 style="margin-top: 0;">Key Differences:</h3>
      <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
          <th style="text-align: left; padding: 10px; border-bottom: 2px solid #ddd;">Feature</th>
          <th style="text-align: left; padding: 10px; border-bottom: 2px solid #ddd;">POST</th>
          <th style="text-align: left; padding: 10px; border-bottom: 2px solid #ddd;">GET</th>
        </tr>
        <tr>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Data in URL</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">❌ No</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">✅ Yes</td>
        </tr>
        <tr>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Can be Bookmarked</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">❌ No</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">✅ Yes</td>
        </tr>
        <tr>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Data Size Limit</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Large</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">~2000 chars</td>
        </tr>
        <tr>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Security</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">More Secure</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Less Secure</td>
        </tr>
        <tr>
          <td style="padding: 10px;">Best For</td>
          <td style="padding: 10px;">Login, Forms</td>
          <td style="padding: 10px;">Search, Filters</td>
        </tr>
      </table>
    </div>
  </div>
  
  <div style="text-align: center; margin-top: 30px;">
    <a href="customer_login.php" style="display: inline-block; background: #d44521; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; font-weight: 600;">
      Go to Regular Login Page
    </a>
  </div>
</main>

<?php include 'visuals/footer.php'; ?>

</body>
</html>
