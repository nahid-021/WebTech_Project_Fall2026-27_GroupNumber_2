<?php
require_once __DIR__ . "/../../Controller/BusInformationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>

    <meta charset="UTF-8">

    <link rel="stylesheet" href="../DriverDesign/driver.css">

    <title>BusSheba-Bus Information</title>

</head>

<body>

    <div class="topnav">

        <div class="BUSNames">

            <img src="../../Asset/logo.png" class="logo">

            BusSheba

        </div>

        <a href="dashboard.php">Dashboard</a>

        <a href="avaibalityStatus.php">Availability Status</a>

        <a href="SafetyReports.php">Safety Reports</a>

        <a href="BusInformation.php" class="active">Bus Information</a>

        <a href="ExpenseManagement.php">Expenses</a>

        <a href="Login.php" class="signout">Sign Out</a>

    </div>


    <div class="trip-history-container">

        <h2>Bus Information & Status</h2>

        <p>View and Search Bus Information.</p>

    </div>


    <div class="trip-count-box">

        <div>
            <p>Total Buses</p>
            <h2><?php echo $TotalBuses; ?></h2>
        </div>

        <div>
            <p>Active Buses</p>
            <h2><?php echo $ActiveBuses; ?></h2>
        </div>

        <div>
            <p>Maintenance Due</p>
            <h2><?php echo $MaintenanceBuses; ?></h2>
        </div>


    </div>


    <div class="search-panel">

        <div class="form-group">

            <label for="searchBus">Search Bus</label>

            <input type="text" id="searchBus"
                   placeholder="Enter Bus Number"
                   oninput="SearchBus()">

        </div>

    </div>


    <div class="table-wrap">

        <table class="data-table" id="BusTable">

            <tr>

                <td>Bus ID</td>
                <td>Bus Number</td>
                <td>Make</td>
                <td>Service Type</td>
                <td>Seats</td>
                <td>Fuel</td>
                <td>Last Service</td>
                <td>Status</td>
                

            </tr>


            <?php foreach($BusList as $bus) { ?>

            <tr>

                <td>
                    <?php echo $bus["id"]; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($bus["bus_no"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($bus["make"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($bus["service_type"]); ?>
                </td>

                <td>
                    <?php echo $bus["seats"]; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($bus["fuel"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($bus["last_service"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($bus["status"]); ?>
                </td>

               

            </tr>

            <?php } ?>


        </table>

    </div>



    <div class="bus-sheba">

        <h2>BusSheba</h2>

        <p>Safe Journeys, On-time trips, Happy passengers.</p>

        <p>Check Your Bus Before Every Trip And Drive Safe</p>

    </div>


    <footer class="site-footer">

        <p>2026 BusSheba. All Rights Reserved.</p>

    </footer>


    <script src="../DriverJs/BusInformation.js"></script>

</body>

</html>