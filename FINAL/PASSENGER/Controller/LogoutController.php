
<?php

session_start();

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Delete Remember Me Cookie
setcookie("remember_user", "", time() - 3600, "/");

// Redirect to Passenger Login Page
header("Location: ../View/Page/Passenger-LoginPage.php");
exit();

?>
