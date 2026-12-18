<?php
require_once __DIR__ . "/../Model/db.php";

function validateName(string $Name): string
{
    if($Name == "")
    {
        return "* Please enter your full name";
    }
    if(strlen($Name) < 6 || strlen($Name) > 100)
    {
        return "* Name must be between 6 and 100 characters";
    }
    return "";
}

function validateEmail(string $Email): string
{
    if($Email == "")
    {
        return "* Please enter your email";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL) || strlen($Email) > 100)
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
    if(!preg_match("/^01\d{9}$/", $Phone))
    {
        return "* Phone must be 11 digits and start with 01";
    }
    return "";
}

function validateDOB(string $DOB): string
{
    if($DOB == "")
    {
        return "* Please select your date of birth";
    }
    $parts = explode("-", $DOB);
    if(count($parts) != 3 || !checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]))
    {
        return "* Please enter a valid date of birth";
    }
    if(strtotime($DOB) > strtotime("-18 years"))
    {
        return "* You must be at least 18 years old";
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
    if(strlen($Address) > 255)
    {
        return "* Address must be at most 255 characters";
    }
    return "";
}

function validateEmployeeId(string $EmployeeId): string
{
    if($EmployeeId == "")
    {
        return "* Please enter your employee ID";
    }
    if(strlen($EmployeeId) < 5 || strlen($EmployeeId) > 30)
    {
        return "* Employee ID must be between 5 and 30 characters";
    }
    return "";
}

function validateDesignation(string $Designation): string
{
    $allowed = ["Operations Manager", "Terminal Manager", "Accounts Officer", "Maintenance Manager"];
    if($Designation == "")
    {
        return "* Please select your designation";
    }
    if(!in_array($Designation, $allowed))
    {
        return "* Please select a valid designation";
    }
    return "";
}

function validateUserName(string $UserName): string
{
    if($UserName == "")
    {
        return "* Please enter a username";
    }
    if(strlen($UserName) < 4 || strlen($UserName) > 50)
    {
        return "* Username must be between 4 and 50 characters";
    }
    return "";
}

function validatePassword(string $Password): string
{
    if($Password == "")
    {
        return "* Please enter a password";
    }
    if(strlen($Password) < 6)
    {
        return "* Password must have at least 6 characters";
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

if(isset($_POST["checkField"]))
{
    $Field = $_POST["checkField"];
    $Value = trim($_POST["Value"] ?? "");
    $Error = "* Invalid request";

    if($Field == "UserName")
    {
        $Error = validateUserName($Value);
        if($Error == "" && (new Database())->userExist($Value, "", ""))
        {
            $Error = "* Username already exists";
        }
    }
    else if($Field == "Email")
    {
        $Error = validateEmail($Value);
        if($Error == "" && (new Database())->userExist("", $Value, ""))
        {
            $Error = "* Email already exists";
        }
    }
    else if($Field == "EmployeeID")
    {
        $Error = validateEmployeeId($Value);
        if($Error == "" && (new Database())->userExist("", "", $Value))
        {
            $Error = "* Employee ID already exists";
        }
    }

    echo $Error == "" ? "<span class='ok'>Available</span>" : $Error;
    exit();
}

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
