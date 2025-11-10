<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration POST vs GET Demo - Kokobap</title>
  <link rel="stylesheet" href="assets/css/custom.css">
  <style>
    .demo-container {
      max-width: 1200px;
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
    
    .url-example {
      background: #e9ecef;
      padding: 10px;
      border-radius: 5px;
      font-family: monospace;
      font-size: 0.85em;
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
  <h1 style="text-align: center; color: #d44521;">Registration: POST vs GET Demo</h1>
  <p style="text-align: center; max-width: 700px; margin: 0 auto;">
    Try registering with both methods! The register_process.php uses <strong>$_REQUEST</strong> to accept both.
  </p>
  
  <div class="demo-grid">
    <!-- POST Method Demo -->
    <div class="demo-card">
      <h2>
        <span class="method-badge post-badge">POST</span>
        Secure Registration
      </h2>
      
      <div class="info-box">
        <p><strong>✅ Recommended:</strong> Data hidden in request body</p>
        <p><strong>✅ Secure:</strong> Personal info not visible in URL</p>
        <p><strong>✅ Standard:</strong> Used by all major websites</p>
      </div>
      
      <form method="POST" action="register_process.php" class="demo-form">
        <input type="text" name="fname" placeholder="First Name" required>
        <input type="text" name="lname" placeholder="Last Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="tel" name="phone" placeholder="Phone Number">
        <input type="date" name="dob" placeholder="Date of Birth">
        <input type="text" name="referral" placeholder="Referral Code (optional)">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">📝 Register with POST</button>
      </form>
      
      <p style="font-size: 0.9em; color: #666;">
        The URL will look like this:
      </p>
      <div class="url-example">
        register_process.php
      </div>
      <p style="font-size: 0.85em; color: #999;">
        (All personal data is hidden in request body)
      </p>
    </div>
    
    <!-- GET Method Demo -->
    <div class="demo-card">
      <h2>
        <span class="method-badge get-badge">GET</span>
        Visible Registration
      </h2>
      
      <div class="info-box">
        <p><strong>⚠️ NOT Recommended:</strong> All data visible!</p>
        <p><strong>⚠️ Privacy Risk:</strong> Personal info in URL</p>
        <p><strong>⚠️ Never use for:</strong> Passwords, sensitive data</p>
      </div>
      
      <form method="GET" action="register_process.php" class="demo-form">
        <input type="text" name="fname" placeholder="First Name" required>
        <input type="text" name="lname" placeholder="Last Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="tel" name="phone" placeholder="Phone Number">
        <input type="date" name="dob" placeholder="Date of Birth">
        <input type="text" name="referral" placeholder="Referral Code (optional)">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">⚠️ Register with GET</button>
      </form>
      
      <p style="font-size: 0.9em; color: #666;">
        The URL will look like this:
      </p>
      <div class="url-example" style="font-size: 0.75em;">
        register_process.php?fname=John&lname=Doe&email=john@example.com&phone=1234567890&dob=2000-01-01&password=secret123
      </div>
      <p style="font-size: 0.85em; color: #dc3545; font-weight: 600;">
        (⚠️ All your personal information is visible in the URL!)
      </p>
    </div>
  </div>
  
  <div class="demo-card" style="margin-top: 30px;">
    <h2>Understanding the Registration Code</h2>
    
    <div class="info-box">
      <h3 style="margin-top: 0;">In register_process.php:</h3>
      <pre style="background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 5px; overflow-x: auto;">
<span style="color: #66d9ef;">// Using $_REQUEST to catch both POST and GET</span>
$fname = $_REQUEST['fname'];
$lname = $_REQUEST['lname'];
$email = $_REQUEST['email'];
$password = $_REQUEST['password'];

<span style="color: #66d9ef;">// Store in session for demonstration</span>
$_SESSION['reg_fname'] = $fname;
$_SESSION['reg_method'] = $_SERVER['REQUEST_METHOD'];
<span style="color: #75715e;">// ... etc</span>
      </pre>
    </div>
    
    <div class="info-box">
      <h3 style="margin-top: 0;">Why POST is Essential for Registration:</h3>
      <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
          <th style="text-align: left; padding: 10px; border-bottom: 2px solid #ddd;">Aspect</th>
          <th style="text-align: left; padding: 10px; border-bottom: 2px solid #ddd;">POST ✅</th>
          <th style="text-align: left; padding: 10px; border-bottom: 2px solid #ddd;">GET ⚠️</th>
        </tr>
        <tr>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Data Visibility</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Hidden</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Visible in URL</td>
        </tr>
        <tr>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Data Length</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">No limit</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">~2000 chars</td>
        </tr>
        <tr>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Security</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Secure</td>
          <td style="padding: 10px; border-bottom: 1px solid #eee;">Not Secure</td>
        </tr>
        <tr>
          <td style="padding: 10px;">Use For</td>
          <td style="padding: 10px;">Registration, Forms</td>
          <td style="padding: 10px;">Search, Filters</td>
        </tr>
      </table>
    </div>
  </div>
  
  <div style="text-align: center; margin-top: 30px;">
    <a href="register.php" style="display: inline-block; background: #d44521; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; font-weight: 600;">
      Go to Regular Registration Page
    </a>
  </div>
</main>

<?php include 'visuals/footer.php'; ?>

</body>
</html>
