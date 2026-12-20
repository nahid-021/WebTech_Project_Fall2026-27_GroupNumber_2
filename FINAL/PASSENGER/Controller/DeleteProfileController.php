<?php

require_once __DIR__ . "/../Model/db.php";

session_start();

if(empty($_SESSION["loged_in"]))
{
    header("Location: ../View/Page/Passenger-LoginPage.php");
    exit();
}

$PassengerID = $_SESSION["passenger_id"];

$db = new Database();

if($db->deleteUser($PassengerID))
{
    $_SESSION = [];

    session_destroy();

    setcookie("remember_user", "", time() - 3600, "/");

    header("Location: ../View/Page/Passenger-LoginPage.php");
    exit();
}

echo "Failed to Delete Account";

?>