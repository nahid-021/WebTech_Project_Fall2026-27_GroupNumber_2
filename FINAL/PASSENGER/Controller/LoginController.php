<?php

require_once __DIR__ . "/../Model/db.php";

session_start();

// Already logged in -> go to Passenger Home Page

if(!empty($_SESSION["loged_in"]))
{
    header("Location: Passenger-HomePage.php");
    exit();
}


function validateUserName(string $UserName): string
{
    if($UserName == "")
        {
            return "*Username Is Required";
        }

    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "*Username Must be 4-20 characters (letters, numbers, underscore)";
        }

    return "";
}


function validatePassword(string $Password): string
{
    if($Password == "")
        {
            return "*Password Is Required";
        }

    if(strlen($Password) < 8)
        {
            return "*Password Must be at least 8 characters";
        }

    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
        {
            return "*Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }

    return "";
}


// Initialize Variables

$UserName = "";
$Password = "";

$UserNameError = "";
$PasswordError = "";

$Message = "";
$Remember = false;


// Check Remember Me Cookie

if(isset($_COOKIE["remember_user"]))
{
    $UserName = $_COOKIE["remember_user"];
    $Remember = true;
}


// Check Form Submission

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

            $_SESSION["loged_in"] = true;
            $_SESSION["passenger_id"] = $user["passenger_id"];
            $_SESSION["name"] = $user["name"];
            $_SESSION["username"] = $UserName;

            $Message = "*Logged In Successfully";


            if($Remember)
            {
                setcookie("remember_user", $UserName, time() + (86400 * 30), "/");
            }
            else
            {
                setcookie("remember_user", "", time() - 3600, "/");
            }

            header("Location: Passenger-HomePage.html");
            exit();
        }
        else
        {
            $Message = "*Invalid Username or Password";
        }
    }
}

?>
