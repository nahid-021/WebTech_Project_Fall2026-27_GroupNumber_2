<?php
require_once __DIR__ . "/../../Controller/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/Passenger-RegisterPage.css">
    <title>Registration</title>
</head>

<body>

    <div class="register-section">

        <img src="../../Assets/logo.jpg" class="logo">
        <h2>BusSheba Registration</h2>

        <form method="post" action="" novalidate>

            <table>
                <tr>
                    <td><label for="Name">Name:</label></td>
                    <td>
                        <input type="text" id="Name" name="Name"
                            placeholder="Enter Your Name"
                            value="<?php echo htmlspecialchars($Name); ?>">

                        <span class="error">
                            <?php echo $NameError; ?>
                        </span>
                    </td>
                </tr>

                <tr>
                    <td><label>Gender:</label></td>
                    <td>
                        <input type="radio" name="Gender" value="Male"
                            <?php if ($Gender == "Male") echo "checked"; ?>> Male

                        <input type="radio" name="Gender" value="Female"
                            <?php if ($Gender == "Female") echo "checked"; ?>> Female

                        <span class="error">
                            <?php echo $GenderError; ?>
                        </span>
                    </td>
                </tr>

                <tr>
                    <td><label for="Age">Age:</label></td>
                    <td>
                        <input type="number" id="Age" name="Age"
                            placeholder="Enter Your Age"
                            value="<?php echo htmlspecialchars($Age); ?>">

                        <span class="error">
                            <?php echo $AgeError; ?>
                        </span>
                    </td>
                </tr>

                <tr>
                    <td><label for="Email">Email:</label></td>
                    <td>
                        <input type="email" id="Email" name="Email"
                            placeholder="Enter Your Email"
                            value="<?php echo htmlspecialchars($Email); ?>">

                        <span class="error">
                            <?php echo $EmailError; ?>
                        </span>
                    </td>
                </tr>

                <tr>
                    <td><label for="Username">Username:</label></td>
                    <td>
                        <input type="text" id="Username" name="Username"
                            placeholder="Enter Your Username"
                            value="<?php echo htmlspecialchars($Username); ?>">

                        <span class="error">
                            <?php echo $UsernameError; ?>
                        </span>
                    </td>
                </tr>

                <tr>
                    <td><label for="Password">Password:</label></td>
                    <td>
                        <input type="password" id="Password" name="Password"
                            placeholder="Enter Your Password">

                        <span class="error">
                            <?php echo $PasswordError; ?>
                        </span>
                    </td>
                </tr>

                <tr>
                    <td><label for="ConfirmPassword">Confirm Password:</label></td>
                    <td>
                        <input type="password" id="ConfirmPassword" name="ConfirmPassword"
                            placeholder="Confirm Your Password">

                        <span class="error">
                            <?php echo $ConfirmPasswordError; ?>
                        </span>
                    </td>
                </tr>
            </table>

            <br>

            <input type="submit" id="submit" value="Register">

        </form>

        <div class="login">
            <p>Already have an account?</p>
            <a href="Passenger-LoginPage.html">Login</a>
        </div>

    </div>

</body>
</html>