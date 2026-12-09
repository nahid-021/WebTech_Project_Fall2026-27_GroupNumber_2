<?php
require_once __DIR__ . "/../../Controller/LoginController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/Passenger-LoginPage.css">
    <script src="../JS/Passenger-LoginPage.js"></script>
    <title>Login</title>
</head>

<body>

    <div class="login-section">

        <img src="../../Assets/logo.jpg" alt="BusSheba Logo" class="logo">

        <h2>BusSheba Login</h2>

        <form method="post" action="" onsubmit="return collect_data()">

            <div class="login-form">

                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                    value="<?php echo htmlspecialchars($UserName); ?>">

                <p id="usernameError"></p>

                <span class="error">
                    <?php echo $UserNameError; ?>
                </span>


                <label for="password">Password</label>
                <input type="password" id="password" name="password">

                <p id="passwordError"></p>

                <span class="error">
                    <?php echo $PasswordError; ?>
                </span>


                <div class="remember">
                    <input type="checkbox" name="remember" id="remember"
                        <?php if($Remember) echo "checked"; ?>>

                    <label for="remember">Remember Me</label>
                </div>

            </div>

            <input type="submit" class="login-button" value="Login">

            <p class="message">
                <?php echo $Message; ?>
            </p>

            <div class="register">
                <p>Don't have an account?</p>
                <a href="Passenger-RegisterPage.php">Register</a>
            </div>

        </form>

    </div>

</body>

</html>
