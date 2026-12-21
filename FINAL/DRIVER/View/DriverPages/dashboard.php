<?php
require_once __DIR__ . "/../../Controller/DashboardController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../DriverDesign/driver.css">
        <title>BusSheba-Driver Dashboard</title>
    </head>

    <body>

        <div class="topnav">

            <div class="BUSNames">
                <img src="../../Asset/logo.png" class="logo" alt="BusSheba Logo">
                BusSheba
            </div>

            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="avaibalityStatus.php">Availability Status</a>
            <a href="SafetyReports.php">Safety Reports</a>
            <a href="BusInformation.php">Bus Information</a>
            <a href="ExpenseManagement.php">Expenses</a>
            <a href="Login.php" class="signout">Sign Out</a>

        </div>


       

        <div class="trip-history-container">

            <h1 class="dashboard title">Driver Dashboard</h1>

            <p class="dashboard lines">
                Manage Profile and See All the Expenses.
            </p>

        </div>


        <div class="trip-count-box">

            <div>

                <p>Total Registered Drivers</p>

                <h2><?php echo $TotalDrivers; ?></h2>

            </div>


            <div>

                <p>Total Expenses </p>

               <h2><?php echo $TotalExpense; ?> BDT</h2>

            </div>

        </div>


       

        <div class="SafetyReports">

            <div class="safety-cards">

                <h2>My Profile</h2>


                <div class="card">

                    <h3>
                        <?php echo htmlspecialchars($_SESSION["driver_name"]); ?>
                    </h3>

                    <p>
                        Driver ID: <?php echo htmlspecialchars($DriverID); ?>
                    </p>

                </div>


                <form method="post" action="" novalidate>

                    <input type="hidden" name="profile_token" value="<?php echo htmlspecialchars($ProfileToken); ?>">


                
<div class="form-group">

    <label for="DriverID">Driver ID</label>

    <input type="text" id="DriverID" name="DriverID" value="<?php echo htmlspecialchars($DriverID); ?>" readonly onfocus="CheckDriver()">

    <span id="driverresponse" class="error-msg">
    </span>

</div>

                    <div class="form-group">

                        <label for="Name">Full Name</label>

                        <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($Name); ?>">

                        <span class="error-msg">
                            <?php echo $NameError; ?>
                        </span>

                    </div>


                    <div class="form-group">

                        <label for="Phone">Phone Number</label>

                        <input type="tel" id="Phone" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>">

                        <span class="error-msg">
                            <?php echo $PhoneError; ?>
                        </span>

                    </div>


                    <div class="form-group">

                        <label for="Email">Email</label>

                        <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>">

                        <span class="error-msg">
                            <?php echo $EmailError; ?>
                        </span>

                    </div>


                    <input type="submit" class="Update" value="Update Profile">


                    <p>
                        <?php echo htmlspecialchars($Message); ?>
                    </p>

                </form>

            </div>

        </div>


        <div class="bus-sheba">

            <h2>BusSheba</h2>

            <p>Safe Journeys, On-time trips, Happy passengers.</p>

            <p>Check Your Bus Before Every Trip And Drive Safe</p>

        </div>


        <footer class="site-footer">

            <p>2026 BusSheba. All Rights Reserved.</p>

        </footer>
        <script src="../DriverJs/CheckDriver.js"></script>

    </body>

</html>