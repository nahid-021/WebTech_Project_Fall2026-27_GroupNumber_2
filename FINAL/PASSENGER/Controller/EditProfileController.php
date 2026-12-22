
<?php

require_once __DIR__ . "/../Model/db.php";

session_start();

if(empty($_SESSION["loged_in"]))
{
    header("Location: ../View/Page/Passenger-LoginPage.php");
    exit();
}


function validateName(string $Name): string
{
    if($Name == "")
    {
        return "*Name Required";
    }

    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
    {
        return "*Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }

    return "";
}


function validateGender(string $Gender): string
{
    if($Gender == "")
    {
        return "*Gender Required";
    }

    if($Gender != "Male" && $Gender != "Female")
    {
        return "*Select a valid Gender";
    }

    return "";
}


function validateAge(string $Age): string
{
    if($Age == "")
    {
        return "*Age Required";
    }

    if(!filter_var($Age, FILTER_VALIDATE_INT) || $Age < 1 || $Age > 120)
    {
        return "*Enter a valid Age";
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
        return "*Enter a Valid Email Address";
    }

    return "";
}


function validateUserName(string $Username): string
{
    if($Username == "")
    {
        return "*Username Is Required";
    }

    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $Username))
    {
        return "*Username Must be 4-20 characters (letters, numbers, underscore)";
    }

    return "";
}


function validatePassword(string $Password): string
{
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
    if($Password != $ConfirmPassword)
    {
        return "*Passwords Do Not Match";
    }

    return "";
}


// Initialize Variables

$PassengerID = $_SESSION["passenger_id"];

$db = new Database();

$User = $db->getUserById($PassengerID);

if(!$User)
{
    session_destroy();

    header("Location: ../View/Page/Passenger-LoginPage.php");
    exit();
}

$Name = $User["name"];
$Gender = $User["gender"];
$Age = $User["age"];
$Email = $User["email"];
$Username = $User["username"];

$Password = "";
$ConfirmPassword = "";

$NameError = $GenderError = $AgeError = $EmailError = "";
$UsernameError = $PasswordError = $ConfirmPasswordError = "";

$Message = "";


// Check Username Using AJAX

if(isset($_POST["checkUsernameForUpdate"]))
{
    $CheckUsername = trim($_POST["username"] ?? "");

    if($CheckUsername == "")
    {
        echo "";
    }
    else if(validateUserName($CheckUsername) != "")
    {
        echo "*Invalid Username";
    }
    else if($db->userExistForUpdate($CheckUsername, $Email, $PassengerID))
    {
        echo "Username already taken";
    }
    else
    {
        echo "Username available";
    }

    exit();
}


// Check Form Submission

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["Name"] ?? "");
    $Gender = $_POST["Gender"] ?? "";
    $Age = trim($_POST["Age"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Username = trim($_POST["Username"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

    $NameError = validateName($Name);
    $GenderError = validateGender($Gender);
    $AgeError = validateAge($Age);
    $EmailError = validateEmail($Email);
    $UsernameError = validateUserName($Username);

    if($Password != "" || $ConfirmPassword != "")
    {
        if($Password == "")
        {
            $PasswordError = "*Password Is Required";
        }
        else
        {
            $PasswordError = validatePassword($Password);
        }

        if($ConfirmPassword == "")
        {
            $ConfirmPasswordError = "*Confirm Password Required";
        }
        else
        {
            $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
        }
    }

    if($NameError == "" && $GenderError == "" && $AgeError == "" &&
       $EmailError == "" && $UsernameError == "" &&
       $PasswordError == "" && $ConfirmPasswordError == "")
    {
        if($db->userExistForUpdate($Username, $Email, $PassengerID))
        {
            $UsernameError = "*Username or Email Already Exists";
        }
        else if($db->updateUser($PassengerID, $Name, $Gender, $Age, $Email, $Username, $Password))
        {
            $_SESSION["name"] = $Name;
            $_SESSION["username"] = $Username;

            $Message = "*Profile Updated Successfully";

            $User = $db->getUserById($PassengerID);
        }
        else
        {
            $Message = "*Failed to Update Profile";
        }
    }
}

?>
