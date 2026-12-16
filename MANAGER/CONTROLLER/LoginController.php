

<?php

session_start();

// Database connection
require_once __DIR__ . "/../MODEL/database.php";


// Function to handle login errors
function loginError($message)
{
    $_SESSION["loginError"] = $message;

    header("Location: ../ManagerPage/manager-login.php");
    exit();
}


// Check form submission
if ($_SERVER["REQUEST_METHOD"] == "POST")
{

    // Receive form data
    $email = trim($_POST["ManagerEmail"] ?? "");

    $password = $_POST["ManagerPassword"] ?? "";


    // Empty field validation
    if ($email == "" || $password == "")
    {
        loginError("Email and Password are required");
    }


    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        loginError("Invalid Email Address");
    }


    // Search manager in database
    $stmt = $conn->prepare(
        "SELECT id, fullName, email, password, userRole
         FROM users
         WHERE email = ? AND userRole = 'Manager'"
    );

    if (!$stmt)
    {
        loginError("Database query failed");
    }


    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();


    // Check whether manager exists
    if ($result->num_rows == 1)
    {

        $user = $result->fetch_assoc();


        // Verify password
        if (password_verify($password, $user["password"]))
        {

            // Regenerate session ID
            session_regenerate_id(true);


            // Store user information in session
            $_SESSION["user_id"] = $user["id"];

            $_SESSION["fullName"] = $user["fullName"];

            $_SESSION["email"] = $user["email"];

            $_SESSION["userRole"] = $user["userRole"];


            // Remember Me functionality
            if (isset($_POST["RememberMe"]))
            {

                setcookie(
                    "remember_user",
                    $email,
                    time() + (86400 * 30),
                    "/",
                    "",
                    false,
                    true
                );

            }
            else
            {

                setcookie(
                    "remember_user",
                    "",
                    time() - 3600,
                    "/"
                );

            }


            // Close database statement
            $stmt->close();


            // Redirect to Manager Dashboard
            header("Location: ../ManagerPage/manager-dashboard.php");
            exit();

        }

    }


    // Invalid credentials
    $stmt->close();

    loginError("Invalid Email or Password");

}
else
{
    header("Location: ../ManagerPage/manager-login.php");
    exit();
}

?>

