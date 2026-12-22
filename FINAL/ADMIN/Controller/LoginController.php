<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(!empty($_SESSION["logged_in"]))
{
    header("Location: Dashboard.php");
    exit();
}

function validateUserName(string $UserName): string
{
    if($UserName == "")
    {
        return "* Please enter your username";
    }
    return "";
}

function validatePassword(string $Password): string
{
    if($Password == "")
    {
        return "* Please enter your password";
    }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

if(isset($_COOKIE["remember_user"]))
{
    $UserName = $_COOKIE["remember_user"];
    $Remember = true;
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    if($UserNameError == "" && $PasswordError == "")
    {
        $db = new Database();
        $user = $db->loginUser($UserName, $Password);

        if($user)
        {
            session_regenerate_id(true);
            $_SESSION["logged_in"] = true;
            $_SESSION["username"] = $user["username"];
            $_SESSION["name"] = $user["full_name"];

            if($Remember)
            {
                setcookie("remember_user", $user["username"], time() + 3600, "/");
            }
            else
            {
                setcookie("remember_user", "", time() - 3600, "/");
            }

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            $Message = "* Incorrect username or password";
        }
    }
}
