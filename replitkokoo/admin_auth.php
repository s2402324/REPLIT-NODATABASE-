<?php
session_start();

$username = $_REQUEST['username'] ?? '';
$password = $_REQUEST['password'] ?? '';

if (!empty($username) && !empty($password)) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_password'] = $password; 
    $_SESSION['admin_name'] = $username;
    $_SESSION['admin_login_time'] = date('F j, Y g:i A');
    $_SESSION['admin_login_method'] = $_SERVER['REQUEST_METHOD']; 
    
    header("Location: index_admin.php"); 
    exit();
} else {
    echo "<script>
            alert('Please enter both username and password.');
            window.history.back();
          </script>";
    exit();
}
?>
