
<?php
require_once __DIR__ . "/../../Controller/RegisterController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../DriverDesign/driver.css">
    <title>BusSheba-Register</title>
</head>

<body class="register-page">

    <div class="login-container">

        <div class="login-image">
            <img src="../../Asset/loginImage.jpeg" class="background-image">
        </div>

        <div class="login">

            <h2>BusSheba</h2>
            <h1>Driver Register</h1>

            <p>Create Your Driver Account</p>

            <form method="post" action="" novalidate>

                <label for="registerID">Driver ID</label>

<input type="text" id="registerID" name="DriverID"
       placeholder="Enter Driver ID"
       value="<?php echo htmlspecialchars($DriverID); ?>"
       oninput="CheckRegisterID()">

<div id="IDError" class="error-msg">
    <?php echo $DriverIDError; ?>
</div>

                <label for="driverName">Full Name</label>
                <input type="text" id="driverName" name="Name"
                    placeholder="Enter Your Name"
                    value="<?php echo htmlspecialchars($Name); ?>">
                <div id="NameError" class="error-msg"><?php echo $NameError; ?></div>

               
                <label for="registerEmail">Email</label>

<input type="email" id="registerEmail" name="Email"
       placeholder="Enter your Email"
       value="<?php echo htmlspecialchars($Email); ?>"
       oninput="CheckEmail()">

<div id="EmailError" class="error-msg">
    <?php echo $EmailError; ?>
</div>

                <label for="registerNumber">Phone Number</label>
                <input type="tel" id="registerNumber" name="Phone"
                    placeholder="Enter your Number"
                    value="<?php echo htmlspecialchars($Phone); ?>">
                <div id="PhoneError" class="error-msg"><?php echo $PhoneError; ?></div>

                <label for="registerpassword">Password</label>
                <input type="password" id="registerpassword" name="Password"
                    placeholder="Create Your Password">
                <div id="passwordError" class="error-msg"><?php echo $PasswordError; ?></div>

                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="ConfirmPassword"
                    placeholder="Confirm Password">
                <div id="ConfirmError" class="error-msg"><?php echo $ConfirmPasswordError; ?></div>

                <button type="submit">Register</button>

                <p class="error-msg"><?php echo $Message; ?></p>

            </form>

            <p class="register-link">
                Already Have An Account?
                <a href="Login.php">Login Here</a>
            </p>

        </div>

    </div>
<script src="../DriverJs/CheckDriver.js"></script>
</body>

</html>