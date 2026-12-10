<?php

require_once __DIR__ . "/../Model/db.php";

session_start();



// Login page khullei (Sign Out chapleo) purono login muche jabe
if(($_SERVER["REQUEST_METHOD"] ?? "") == "GET")
{
    $_SESSION = array();
    session_destroy();
    session_start();

    setcookie("driver_name", "", time() - 3600, "/");
    setcookie("driver_count", "", time() - 3600, "/");
}


function validateUserName(string $UserName): string
{
    if($UserName == "")
        {
            return "*Driver ID Is Required";
        }

    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "*Driver ID Must be 4-20 characters (letters, numbers, underscore)";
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




$UserName = "";
$Password = "";

$UserNameError = "";
$PasswordError = "";

$Message = "";
$Remember = false;




if(isset($_COOKIE["remember_driver"]))
{
    $UserName = $_COOKIE["remember_driver"];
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

        $driver = $db->loginDriver($UserName, $Password);


        if($driver)
        {
            session_regenerate_id(true);

            $_SESSION["driver_loged_in"] = true;
            $_SESSION["driver_id"] = $driver["driver_id"];
            $_SESSION["driver_name"] = $driver["name"];
            $_SESSION["driver_username"] = $UserName;

            setcookie("driver_name", $driver["name"], 0, "/");
            setcookie("driver_count", $db->countDrivers(), 0, "/");

            $Message = "*Logged In Successfully";


            if($Remember)
            {
                setcookie("remember_driver", $UserName, time() + 3600, "/");
            }
            else
            {
                setcookie("remember_driver", "", time() - 3600, "/");
            }

            header("Location: dashboard.html");
            exit();
        }
        else
        {
            $Message = "*Invalid Driver ID or Password";
        }
    }
}

?>