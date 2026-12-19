<?php

session_start();

$rememberEmail = $_COOKIE["remember_user"] ?? "";

?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../ManagerDesign/manager-login.css">

    <title>BusSheba - Manager Login</title>
</head>

<body>

    
    <header class="header">
        <h1>🚌 BusSheba</h1>
        <p>Your Journey, Our Responsibility</p>
    </header>


    
    <div class="main-container">

        
        <div class="welcome-section">

            <h2>Welcome Back, Manager!</h2>

            <p>
                Login to your manager account and manage
                bus operations, bookings, drivers and passenger services.
            </p>

            <h3>Manage Your Journey With Us!</h3>

        </div>


        
        <div class="login-container">

            <h2>Manager Login</h2>

            <p class="subtitle">
                Enter your information below to login.
            </p>

            <?php

if (isset($_SESSION["registerSuccess"]))
{
    echo '<p style="color:green;">'
        . htmlspecialchars($_SESSION["registerSuccess"])
        . '</p>';

    unset($_SESSION["registerSuccess"]);
}


if (isset($_SESSION["loginError"]))
{
    echo '<p style="color:red;">'
        . htmlspecialchars($_SESSION["loginError"])
        . '</p>';

    unset($_SESSION["loginError"]);
}

?>

           <form action="../CONTROLLER/LoginController.php"
      method="POST"
      onsubmit="return collect_data()">

                
                <div class="form-group">

                    <label for="ManagerEmail">Manager Email Address:</label>

                    <input
    type="email"
    id="ManagerEmail"
    name="ManagerEmail"
    placeholder="Enter your manager email"
    value="<?php echo htmlspecialchars($rememberEmail); ?>"
    required
>

                    <span id="EmailError" class="error"></span>

                </div>


                
                <div class="form-group">

                    <label for="ManagerPassword">Password:</label>

                    <div class="password-box">

                        <input
                            type="password"
                            id="ManagerPassword"
                            name="ManagerPassword"
                            placeholder="Enter your password"
                        >

                        <span
                            class="show-password"
                            onclick="togglePassword()">
                            Show
                        </span>

                    </div>

                    <span id="PasswordError" class="error"></span>

                </div>



                
                <div class="extra-options">

                    <label>

    <input type="checkbox"
           id="RememberMe"
           name="RememberMe"
           value="1"
           <?php
           if ($rememberEmail != "")
           {
               echo "checked";
           }
           ?>
    >

    Remember Me

</label>

                    <a href="Manager-Forgot-Password.html">
                        Forgot Password?
                    </a>

                </div>


                
                <button type="submit" class="login-btn">
                    Login
                </button>


                
                <p class="register-link">
                    Don't have a manager account?

                    <a href="Manager-Registration.php">
    Register Now
</a>
                </p>

                <p id="LoginMessage"></p>

            </form>

        </div>

    </div>


    
    <footer class="footer">

        <p>© 2026 BusSheba. All Rights Reserved.</p>

        <p>Safe Journey | Easy Booking | Better Service</p>

    </footer>


    <script src="../Manager.js/manager-login.js"></script>
</body>
</html>