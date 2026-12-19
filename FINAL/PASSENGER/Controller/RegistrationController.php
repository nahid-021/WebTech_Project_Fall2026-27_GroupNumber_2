<?php
require_once __DIR__ . "/../Model/db.php";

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
            return "*Confirm Password Required";
        }

    if($Password != $ConfirmPassword)
        {
            return "*Passwords Do Not Match";
        }

    return "";
}


// Initialize Variables

$Name = $Gender = $Age = $Email = $Username = $Password = $ConfirmPassword = "";

$NameError = $GenderError = $AgeError = $EmailError = "";
$UsernameError = $PasswordError = $ConfirmPasswordError = "";


// Check Username Using AJAX

if(isset($_POST["checkUser"]))
{
    $UserName = trim($_POST["username"] ?? "");

    $UsernameError = validateUserName($UserName);

    if($UsernameError == "")
    {
        $db = new Database();

        if($db->userExist($UserName, ""))
        {
            $UsernameError = "Username Already Exists";
        }
    }

    echo $UsernameError == "" ? "<span class='success'> User Name Available </span>" : $UsernameError;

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
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

        
                
if($NameError == "" && $GenderError == "" && $AgeError == "" && $EmailError == "" && $UsernameError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
{
    $db = new Database();

    if($db->userExist($Username, $Email))
    {
        $UsernameError = "*Username or Email Already Exists";
    }
    else if($db->createUser($Name, $Gender, $Age, $Email, $Username, $Password))
    {
        header("Location: Passenger-LoginPage.php");
        exit();
    }
    else
    {
        $UsernameError = "*Failed for Registration";
    }
}

            
    }