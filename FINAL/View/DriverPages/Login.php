<?php
require_once __DIR__ . "/../../Controller/DriverLoginController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../DriverDesign/driver.css">
    <title>BusSheba-Login</title>
</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-image">
            <img src="../../Asset/loginImage.jpeg" class="background-image">
        </div>

        <div class="login">

            <h2>BusSheba</h2>
            <h1>Driver Login</h1>

            <p>Login To Your Driver Account</p>

            <form method="post" action="" novalidate>

                <label for="username">Driver ID</label>
                <input type="text" id="username" name="username"
                    placeholder="Enter Driver ID"
                    value="<?php echo htmlspecialchars($UserName); ?>">
                <div class="error-msg"><?php echo $UserNameError; ?></div>

                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Enter Your Password">
                <div class="error-msg"><?php echo $PasswordError; ?></div>

                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="remember" style="width:auto; margin:0;"
                        <?php if ($Remember) echo "checked"; ?>>
                    Remember Me
                </label>

                <button type="submit">Login</button>

                <p class="error-msg"><?php echo $Message; ?></p>

            </form>

            <p class="register-link">
                Don't Have An Account?
                <a href="Register.php">Register Here</a>
            </p>

        </div>

    </div>

</body>

</html>