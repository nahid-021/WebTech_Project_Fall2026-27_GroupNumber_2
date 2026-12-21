<?php

require_once __DIR__ . "/../Model/db.php";

session_start();


if(!empty($_SESSION["driver_loged_in"]))
{
    header("Location: dashboard.html");
    exit();
}


function validateDriverID(string $DriverID): string
{
    if($DriverID == "")
        {
            return "*Driver ID Is Required";
        }

    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $DriverID))
        {
            return "*Driver ID Must be 4-20 characters (letters, numbers, underscore)";
        }

    return "";
}


function validateName(string $Name): string
{
    if($Name == "")
        {
            return "*Name Is Required";
        }

    if(!preg_match("/^[a-zA-Z .]{3,50}$/", $Name))
        {
            return "*Name Must be 3-50 characters (letters and spaces only)";
        }

    return "";
}


function validateEmail(string $Email): string
{
    if($Email == "")
        {
            return "*Email Is Required";
        }

    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "*Invalid Email Format";
        }

    return "";
}


function validatePhone(string $Phone): string
{
    if($Phone == "")
        {
            return "*Phone Number Is Required";
        }

    if(!preg_match("/^01[3-9][0-9]{8}$/", $Phone))
        {
            return "*Phone Number Must be 11 digits (e.g. 017XXXXXXXX)";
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


function validateConfirmPassword(string $Password, string $ConfirmPassword): string
{
    if($ConfirmPassword == "")
        {
            return "*Confirm Password Is Required";
        }

    if($Password !== $ConfirmPassword)
        {
            return "*Passwords Do Not Match";
        }

    return "";
}


$DriverID = "";
$Name = "";
$Email = "";
$Phone = "";
$Password = "";
$ConfirmPassword = "";

$DriverIDError = "";
$NameError = "";
$EmailError = "";
$PhoneError = "";
$PasswordError = "";
$ConfirmPasswordError = "";

$Message = "";
if(isset($_SESSION["register_message"]))
{
    $Message = $_SESSION["register_message"];
    unset($_SESSION["register_message"]);
}

if(isset($_POST["checkDriver"]))
{
    $DriverID = trim($_POST["DriverID"] ?? "");

    $DriverIDError = validateDriverID($DriverID);

    if($DriverIDError != "")
    {
        echo $DriverIDError;
    }
    else
    {
        $db = new Database();

        if($db->checkDriverID($DriverID))
        {
            echo "Driver ID Already Exists";
        }
        else
        {
            echo "Driver ID Is unAvailable";
        }
    }

    exit();
}


if(isset($_POST["checkEmail"]))
{
    $Email = trim($_POST["Email"] ?? "");

    $EmailError = validateEmail($Email);

    if($EmailError != "")
    {
        echo $EmailError;
    }
    else
    {
        $db = new Database();

        if($db->checkDriverEmail($Email))
        {
            echo "Email Already Exists";
        }
        else
        {
            echo "Email Is unAvailable";
        }
    }

    exit();
}


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $DriverID = trim($_POST["DriverID"] ?? "");
    $Name = trim($_POST["Name"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

    $DriverIDError = validateDriverID($DriverID);
    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);


    if($DriverIDError == "" && $NameError == "" && $EmailError == "" &&
       $PhoneError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
    {
        $db = new Database();

        if($db->driverExist($DriverID, $Email, $Phone))
        {
            $Message = "*Driver ID, Email or Phone Number Already Exists";
        }
        else
        {
            $success = $db->createDriver($Name, $Email, $Phone, $DriverID, $Password);

            if($success)
            {
                session_regenerate_id(true);

                $_SESSION["driver_loged_in"] = true;
                $_SESSION["driver_name"] = $Name;
                $_SESSION["driver_username"] = $DriverID;

                setcookie("driver_name", $Name, 0, "/");
                setcookie("driver_count", $db->countDrivers(), 0, "/");

                header("Location: login.php");
                exit();
            }
            else
            {
                $Message = "*Registration Failed. Please Try Again";
            }
        }
    }
}

?>