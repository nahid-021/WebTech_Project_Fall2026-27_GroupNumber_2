
<?php

$servername = "localhost";
$username = "root";
$dbPassword = "";
$dbname = "registration";

$conn = new mysqli(
    $servername,
    $username,
    $dbPassword,
    $dbname
);

if ($conn->connect_error) {
    die("Database Connection Failed");
}

$conn->set_charset("utf8mb4");

?>
