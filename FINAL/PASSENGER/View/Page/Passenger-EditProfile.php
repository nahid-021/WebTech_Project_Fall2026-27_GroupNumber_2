
<?php
require_once __DIR__ . "/../../Controller/EditProfileController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/Passenger-EditProfile.css">
    <script src="../JS/Passenger-EditProfile.js"></script>
    <title>Edit Profile</title>
</head>

<body>

    <div class="topnav">
        <a href="Passenger-HomePage.php" class="logo">
            <img src="../../Assets/logo.jpg" alt="">
        </a>

        <a href="Passenger-HomePage.php">Home</a>
        <a href="Passenger-SearchBus.php">Search Buses</a>
        <a href="Passenger-PreviousBookings.php">Previous Bookings</a>
        <a href="Passenger-BusRatings.php">Bus Ratings</a>
        <a href="Passenger-Reviews.php">Reviews</a>

        <a href="../../Controller/LogoutController.php" class="signout">Sign Out</a>
    </div>


    <div class="profile-section">

        <h2>Edit Your Profile</h2>

        <form method="post" action="" novalidate>

            <table>

                <tr>
                    <td><label for="Name">Name:</label></td>
                    <td>
                        <input type="text" id="Name" name="Name"
                            value="<?php echo htmlspecialchars($Name); ?>">

                        <span class="error"><?php echo $NameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label>Gender:</label></td>
                    <td>
                        <input type="radio" name="Gender" value="Male"
                            <?php if($Gender == "Male") echo "checked"; ?>> Male

                        <input type="radio" name="Gender" value="Female"
                            <?php if($Gender == "Female") echo "checked"; ?>> Female

                        <span class="error"><?php echo $GenderError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="Age">Age:</label></td>
                    <td>
                        <input type="number" id="Age" name="Age"
                            value="<?php echo htmlspecialchars((string)$Age); ?>">

                        <span class="error"><?php echo $AgeError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="Email">Email:</label></td>
                    <td>
                        <input type="email" id="Email" name="Email"
                            value="<?php echo htmlspecialchars($Email); ?>">

                        <span class="error"><?php echo $EmailError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="Username">Username:</label></td>
                    <td>
                        <input type="text" id="Username" name="Username"
                            value="<?php echo htmlspecialchars($Username); ?>"
                            onkeyup="CheckUsername()">

                        <span class="error"><?php echo $UsernameError; ?></span>

                        <p id="userresponse"></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="Password">New Password:</label></td>
                    <td>
                        <input type="password" id="Password" name="Password"
                            placeholder="Enter new password">

                        <span class="error"><?php echo $PasswordError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="ConfirmPassword">Confirm Password:</label></td>
                    <td>
                        <input type="password" id="ConfirmPassword" name="ConfirmPassword"
                            placeholder="Confirm new password">

                        <span class="error"><?php echo $ConfirmPasswordError; ?></span>
                    </td>
                </tr>

            </table>

            <br>

            <input type="submit" class="update-button" value="Update Profile">

            <p class="message">
                <?php echo $Message; ?>
            </p>

        </form>


        <form method="post" action="../../Controller/DeleteProfileController.php">

            <input type="submit" class="delete-button" value="Delete Profile">

        </form>

    </div>

</body>
</html>
