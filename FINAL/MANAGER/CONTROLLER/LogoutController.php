
<?php

session_start();

// Remove all session variables
$_SESSION = [];

// Remove Remember Me cookie
setcookie(
    "remember_user",
    "",
    time() - 3600,
    "/"
);

// Remove PHP session cookie
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 3600,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Prevent browser from showing cached dashboard
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

// Redirect to Manager Login
header("Location: ../View/ManagerPage/manager-login.php");
exit();

?>
