<?php
require_once __DIR__ . "/../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../Design/Style.css">
        <title> Admin Login </title>
        <style>
            body.login{
                max-width: 360px;
            }
            .loginhead{
                text-align: center;
                margin-bottom: 20px;
            }
            .loginhead h1{
                color: black;
                font-weight: normal;
                font-size: 24px;
            }
            fieldset{
                background-color: whitesmoke;
                border: 1px solid lightgray;
                border-radius: 6px;
                padding: 16px;
            }
            label{
                font-size: 14px;
                font-weight: bold;
            }
            p{
                margin: 4px 0;
            }
            .newbox{
                border: 1px solid lightgray;
                border-radius: 6px;
                text-align: center;
                padding: 16px;
                margin-top: 16px;
            }
            a{
                color: steelblue;
                text-decoration: none;
            }
            a:hover{
                text-decoration: underline;
            }
        </style>
    </head>
    <body class="login">

        <div class="loginhead">
            <img src="../Assets/logo.png" id="logo">
            <h1> Sign in to Bus Admin </h1>
        </div>

        <form method="post" action="">
            <fieldset>
                <table>
                    <tr>
                        <td> <label for="username">Username</label> </td>
                    </tr>
                    <tr>
                        <td> <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>">
                             <p> <?php echo $UserNameError; ?> </p> </td>
                    </tr>
                    <tr>
                        <td> <label for="password">Password</label> </td>
                    </tr>
                    <tr>
                        <td> <input type="password" id="password" name="password">
                             <p> <?php echo $PasswordError; ?> </p> </td>
                    </tr>
                    <tr>
                        <td> <input type="checkbox" id="remember" name="remember" <?php if($Remember) echo "checked"; ?>> Remember me
                             <p> <?php echo $Message; ?> </p> </td>
                    </tr>
                    <tr>
                        <td> <input type="submit" value="Sign in"> </td>
                    </tr>
                </table>
            </fieldset>
        </form>

        <div class="newbox">
            New to Bus Admin? <a href="register.php"> Create an account </a>
        </div>

    </body>
</html>
