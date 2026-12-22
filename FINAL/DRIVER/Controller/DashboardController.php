<?php

require_once __DIR__ . "/../Model/db.php";

if (session_status() == PHP_SESSION_NONE)
{
    session_start();
}

if (
    !isset($_SESSION["driver_loged_in"]) ||
    $_SESSION["driver_loged_in"] !== true ||
    empty($_SESSION["driver_id"])
)
{
    header("Location: Login.php");
    exit();
}

$driverId = (int) $_SESSION["driver_id"];




function validateName(string $Name): string
{
    if ($Name == "")
    {
        return "*Name Is Required";
    }

    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
    {
        return "*Enter a Valid Name";
    }

    return "";
}


function validatePhone(string $Phone): string
{
    if ($Phone == "")
    {
        return "*Phone Number Is Required";
    }

    if (!preg_match("/^01[3-9][0-9]{8}$/", $Phone))
    {
        return "*Enter a Valid Phone Number";
    }

    return "";
}


function validateEmail(string $Email): string
{
    if ($Email == "")
    {
        return "*Email Is Required";
    }

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "*Invalid Email Format";
    }

    return "";
}




$db = new Database();

$Driver = $db->getDriverProfile($driverId);

if (!$Driver)
{
    header("Location: Login.php");
    exit();
}




$DriverID = $Driver["username"];
$Name = $Driver["name"];
$Phone = $Driver["phone"];
$Email = $Driver["email"];

$NameError = "";
$PhoneError = "";
$EmailError = "";

$Message = "";




$TotalDrivers = $db->countDrivers();

$TotalExpense = $db->getTotalExpense($driverId);




if (isset($_SESSION["profile_message"]))
{
    $Message = $_SESSION["profile_message"];

    unset($_SESSION["profile_message"]);
}




if (!isset($_SESSION["profile_token"]))
{
    $_SESSION["profile_token"] = bin2hex(random_bytes(32));
}

$ProfileToken = $_SESSION["profile_token"];




if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    if (($_POST["profile_token"] ?? "") !== $ProfileToken)
    {
        exit("Invalid Form Request");
    }
    if (isset($_POST["checkDriver"]))
{
    $id = $_POST["DriverID"] ?? "";

    if ($id === $DriverID)
    {
        echo "Driver ID Verified";
    }
    

    exit();
}

    $Name = trim($_POST["Name"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Email = trim($_POST["Email"] ?? "");


    $NameError = validateName($Name);
    $PhoneError = validatePhone($Phone);
    $EmailError = validateEmail($Email);


    if ($NameError == "" && $PhoneError == "" && $EmailError == "")
    {
        if ($db->profileExists($driverId, $Email, $Phone))
        {
            $Message = "*Email or Phone Number Already Exists";
        }
        else
        {
            $success = $db->updateDriverProfile($driverId, $Name, $Email, $Phone);

            if ($success)
            {
                $_SESSION["driver_name"] = $Name;

                setcookie("driver_name", $Name, 0, "/");

                $_SESSION["profile_message"] = "Profile Updated Successfully";

                header("Location: dashboard.php");
                exit();
            }
            else
            {
                $Message = "*Failed to Update Profile";
            }
        }
    }
}