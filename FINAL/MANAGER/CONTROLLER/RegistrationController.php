


<?php

session_start();

require_once __DIR__ . "/../MODEL/database.php";


// Registration error handler
function registerError($message)
{
    $_SESSION["registerError"] = $message;

    header("Location: ../View/ManagerPage/manager-registration.php");
    exit();
}


// Check form submission
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../View/ManagerPage/manager-registration.php");
    exit();
}


// Receive form information
$fullName = trim($_POST["fullName"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$userRole = trim($_POST["userRole"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirmPassword"] ?? "";


// Empty field validation
if (
    $fullName === "" ||
    $email === "" ||
    $phone === "" ||
    $userRole === "" ||
    $password === "" ||
    $confirmPassword === ""
) {
    registerError("All fields are required");
}


// Name validation
if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $fullName)) {

    registerError("Enter a valid full name");
}


// Email validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    registerError("Enter a valid email address");
}


// Phone validation
if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {

    registerError("Enter a valid Bangladeshi phone number");
}


// Account type validation
if ($userRole !== "Manager") {

    registerError("Select a valid account type");
}


// Password validation
if (strlen($password) < 6) {

    registerError("Password must contain at least 6 characters");
}


// Confirm password validation
if ($password !== $confirmPassword) {

    registerError("Passwords do not match");
}


// Terms and conditions validation
if (!isset($_POST["terms"])) {

    registerError("Accept the terms and conditions");
}


try {

    // Check duplicate email in managers table
    $check = $conn->prepare(
        "SELECT id FROM managers WHERE email = ?"
    );

    $check->bind_param("s", $email);

    $check->execute();

    $check->store_result();

    if ($check->num_rows > 0) {

        $check->close();

        registerError("Email already registered");
    }

    $check->close();


    // Hash password
    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    // Insert manager information
    $stmt = $conn->prepare(
        "INSERT INTO managers
        (fullName, email, phone, userRole, password)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $fullName,
        $email,
        $phone,
        $userRole,
        $hashedPassword
    );


    // Execute insertion
    $stmt->execute();

    $stmt->close();


    $_SESSION["registerSuccess"] =
        "Registration Successful! Please Login.";

    header("Location: ../View/ManagerPage/manager-login.php");
    exit();


} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {

        registerError("Email already registered");

    }

    registerError("Database error. Registration failed.");

}

?>


