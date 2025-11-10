<?php
session_start();

// DEMONSTRATION: Using $_REQUEST to accept data from both POST and GET methods
// This allows the form to work with either method

$fname     = $_REQUEST['fname'] ?? '';
$lname     = $_REQUEST['lname'] ?? '';
$email     = $_REQUEST['email'] ?? '';
$phone     = $_REQUEST['phone'] ?? '';
$dob       = $_REQUEST['dob'] ?? '';
$referral  = $_REQUEST['referral'] ?? '';
$password  = $_REQUEST['password'] ?? '';

// Validate that required fields are filled
if (!empty($fname) && !empty($lname) && !empty($email) && !empty($password)) {
    // Store registration data in session for demonstration
    $_SESSION['registered'] = true;
    $_SESSION['reg_fname'] = $fname;
    $_SESSION['reg_lname'] = $lname;
    $_SESSION['reg_email'] = $email;
    $_SESSION['reg_phone'] = $phone;
    $_SESSION['reg_dob'] = $dob;
    $_SESSION['reg_referral'] = $referral;
    $_SESSION['reg_password'] = $password; // For demo only - NEVER do this in real projects!
    $_SESSION['reg_time'] = date('F j, Y g:i A');
    $_SESSION['reg_method'] = $_SERVER['REQUEST_METHOD']; // Shows if POST or GET was used
    $_SESSION['reg_username'] = $fname . ' ' . $lname; // Create username from name
    
    // Redirect to registration success page
    echo "<script>
            alert('Thank you for registering!');
            window.location.href = 'register_success.php';
          </script>";
} else {
    echo "<script>
            alert('Please fill in all required fields (First Name, Last Name, Email, Password).');
            window.history.back();
          </script>";
}
?>
