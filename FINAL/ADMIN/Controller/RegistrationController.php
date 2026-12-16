<?php
require_once __DIR__ . "/../Model/db.php";

function validateName(string $Name): string
{
    if($Name == "")
    {
        return "* Please enter your full name";
    }
    if(strlen($Name) < 5)
    {
        return "* Name must be at least 5 characters";
    }
    return "";
}

function validateEmail(string $Email): string
{
    if($Email == "")
    {
        return "* Please enter your email";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "* Please enter the email in the correct format";
    }
    return "";
}

function validatePhone(string $Phone): string
{
    if($Phone == "")
    {
        return "* Please enter your phone number";
    }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
    {
        return "* Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateDOB(string $DOB): string
{
    if($DOB == "")
    {
        return "* Please select your date of birth";
    }
    return "";
}

function validateGender(string $Gender): string
{
    if($Gender == "")
    {
        return "* Please select your gender";
    }
    if($Gender != "Male" && $Gender != "Female")
    {
        return "* Please select a valid gender";
    }
    return "";
}

function validateAddress(string $Address): string
{
    if($Address == "")
    {
        return "* Please enter your address";
    }
    return "";
}

function validateEmployeeId(string $EmployeeId): string
{
    if($EmployeeId == "")
    {
        return "* Please enter your employee ID";
    }
    if(strlen($EmployeeId) < 5)
    {
        return "* Employee ID must be at least 5 characters";
    }
    return "";
}

function validateDesignation(string $Designation): string
{
    if($Designation == "")
    {
        return "* Please select your designation";
    }
    return "";
}

function validateUserName(string $UserName): string
{
    if($UserName == "")
    {
        return "* Please enter a username";
    }
    if(strlen($UserName) < 4)
    {
        return "* Username must be at least 4 characters";
    }
    return "";
}

function validatePassword(string $Password): string
{
    if($Password == "")
    {
        return "* Please enter a password";
    }
    if(strlen($Password) < 4)
    {
        return "* Password must be at least 4 characters";
    }
    return "";
}

function validateConfirm(string $Password, string $Confirm): string
{
    if($Confirm == "")
    {
        return "* Please type the password again";
    }
    if($Password != $Confirm)
    {
        return "* Passwords do not match";
    }
    return "";
}

function validateTerms(bool $Terms): string
{
    if(!$Terms)
    {
        return "* You must agree to the terms and conditions";
    }
    return "";
}

$Name = $Email = $Phone = $DOB = $Gender = $Address = $EmployeeId = $Designation = $UserName = "";
$Password = $ConfirmPassword = "";
$Terms = false;
$NameError = $EmailError = $PhoneError = $DOBError = $GenderError = $AddressError = "";
$EmployeeError = $DesignationError = $UserNameError = $PasswordError = $ConfirmError = $TermsError = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["FullName"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $DOB = $_POST["DOB"] ?? "";
    $Gender = $_POST["Gender"] ?? "";
    $Address = trim($_POST["Address"] ?? "");
    $EmployeeId = trim($_POST["EmployeeID"] ?? "");
    $Designation = $_POST["Designation"] ?? "";
    $UserName = trim($_POST["UserName"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";
    $Terms = isset($_POST["Terms"]);

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $DOBError = validateDOB($DOB);
    $GenderError = validateGender($Gender);
    $AddressError = validateAddress($Address);
    $EmployeeError = validateEmployeeId($EmployeeId);
    $DesignationError = validateDesignation($Designation);
    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);
    $ConfirmError = validateConfirm($Password, $ConfirmPassword);
    $TermsError = validateTerms($Terms);

    if($NameError == "" && $EmailError == "" && $PhoneError == "" && $DOBError == "" && $GenderError == "" && $AddressError == "" && $EmployeeError == "" && $DesignationError == "" && $UserNameError == "" && $PasswordError == "" && $ConfirmError == "" && $TermsError == "")
    {
        $db = new Database();

        if($db->userExist($UserName, $Email, $EmployeeId))
        {
            $Message = "* Username, email or employee ID already exists";
        }
        else if($db->createUser($Name, $Email, $Phone, $DOB, $Gender, $Address, $EmployeeId, $Designation, $UserName, $Password))
        {
            header("Location: login.php");
            exit();
        }
        else
        {
            $Message = "* Registration failed. Please try again";
        }
    }
}
