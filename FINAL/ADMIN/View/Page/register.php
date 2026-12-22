<?php
require_once __DIR__ . "/../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../Design/style.css">
        <title> Create Account </title>
    </head>

    <body class="register">

        <div>
            <img src="../Assets/logo.png" id="logo">
            <h1> Create your account </h1>
        </div>

        <form method="post" action="">

            <fieldset>
                <legend> Personal Information </legend>
                <table>
                    <tr>
                        <td> <label for="FullName"> Full Name </label> </td>
                        <td> <input type="text" id="FullName" name="FullName" placeholder="Enter your full name" value="<?php echo htmlspecialchars($Name); ?>">
                             <p> <?php echo $NameError; ?> </p> </td>
                    </tr>

                    <tr>
                        <td> <label for="Email"> Email </label> </td>
                        <td> <input type="email" id="Email" name="Email" placeholder="Enter your email" value="<?php echo htmlspecialchars($Email); ?>" oninput="CheckField('Email', 'Email', 'emailresponse')">
                             <p id="emailresponse"> <?php echo $EmailError; ?> </p> </td>
                    </tr>

                    <tr>
                        <td> <label for="Phone"> Phone </label> </td>
                        <td> <input type="text" id="Phone" name="Phone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Phone); ?>">
                             <p> <?php echo $PhoneError; ?> </p> </td>
                    </tr>

                    <tr>
                        <td> <label for="DOB"> Date of Birth </label> </td>
                        <td> <input type="date" id="DOB" name="DOB" value="<?php echo htmlspecialchars($DOB); ?>">
                             <p> <?php echo $DOBError; ?> </p> </td>
                    </tr>

                    <tr>
                        <td> <label> Gender </label> </td>
                        <td> <input type="radio" id="Male" name="Gender" value="Male" <?php if($Gender == "Male") echo "checked"; ?>> Male
                             <input type="radio" id="Female" name="Gender" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female
                             <p> <?php echo $GenderError; ?> </p> </td>
                    </tr>

                    <tr>
                        <td> <label for="Address"> Address </label> </td>
                        <td> <textarea id="Address" name="Address" style="resize: none;"><?php echo htmlspecialchars($Address); ?></textarea>
                             <p> <?php echo $AddressError; ?> </p> </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend> Work Information </legend>
                <table>
                    <tr>
                        <td> <label for="EmployeeID"> Employee ID </label> </td>
                        <td> <input type="text" id="EmployeeID" name="EmployeeID" placeholder="Example: EMP-1024" value="<?php echo htmlspecialchars($EmployeeId); ?>" oninput="CheckField('EmployeeID', 'EmployeeID', 'employeeresponse')">
                             <p id="employeeresponse"> <?php echo $EmployeeError; ?> </p> </td>
                    </tr>

                    <tr>
                        <td> <label for="Designation"> Designation </label> </td>
                        <td> <select id="Designation" name="Designation">
                                 <option value=""> Select Designation </option>
                                 <option value="Operations Manager" <?php if($Designation == "Operations Manager") echo "selected"; ?>> Operations Manager </option>
                                 <option value="Terminal Manager" <?php if($Designation == "Terminal Manager") echo "selected"; ?>> Terminal Manager </option>
                                 <option value="Accounts Officer" <?php if($Designation == "Accounts Officer") echo "selected"; ?>> Accounts Officer </option>
                                 <option value="Maintenance Manager" <?php if($Designation == "Maintenance Manager") echo "selected"; ?>> Maintenance Manager </option>
                             </select>
                             <p> <?php echo $DesignationError; ?> </p> </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend> Login Account </legend>
                <table>
                    <tr>
                        <td> <label for="UserName"> Username </label> </td>
                        <td> <input type="text" id="UserName" name="UserName" placeholder="Choose a username" value="<?php echo htmlspecialchars($UserName); ?>" oninput="CheckField('UserName', 'UserName', 'userresponse')">
                             <p id="userresponse"> <?php echo $UserNameError; ?> </p> </td>
                    </tr>

                    <tr>
                        <td> <label for="Password"> Password </label> </td>
                        <td> <input type="password" id="Password" name="Password" placeholder="At least 4 characters">
                             <p> <?php echo $PasswordError; ?> </p> </td>
                    </tr>

                    <tr>
                        <td> <label for="ConfirmPassword"> Confirm Password </label> </td>
                        <td> <input type="password" id="ConfirmPassword" name="ConfirmPassword" placeholder="Type the password again">
                             <p> <?php echo $ConfirmError; ?> </p> </td>
                    </tr>
                </table>
            </fieldset>

            <input type="checkbox" id="Terms" name="Terms" <?php if($Terms) echo "checked"; ?>> I agree to the terms and conditions
            <p> <?php echo $TermsError; ?> </p>
            <br>

            <input type="submit" value="Create account">
            <p> <?php echo $Message; ?> </p>

        </form>

        <div>
            Already have an account? <a href="login.php"> Sign in </a>
        </div>

        <script src="../JS/CheckUser.js"></script>
    </body>
</html>
