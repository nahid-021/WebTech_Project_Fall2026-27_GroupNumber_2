<?php
require_once __DIR__ . "/../../Controller/TimetableController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../Design/style.css">
        <script src="../JS/Timetable.js"></script>
        <title> Timetable </title>
    </head>

    <body>
        <div class="container">

            <div class="header">
                <img src="../Assets/logo.png" id="logo">
                <h1> Routes and Timetable </h1>
            </div>

            <div class="topnav">
                <a href="dashboard.php"> Dashboard </a>
                <a href="timetable.php" class="active"> Timetable </a>
                <a href="buses.php"> Buses </a>
                <a href="staff.php"> Staff </a>
                <a href="fares.php"> Fares </a>
                <a href="logout.php"> Logout </a>
            </div>

            <br>

            <fieldset>
                <legend> Route: Dhaka - Rangpur </legend>
                <table>
                    <tr>
                        <td>
                            <h3> Departing Dhaka </h3>
                            <table class="data">
                                <tr>
                                    <th> Time </th>
                                    <th> Bus </th>
                                    <th> Driver </th>
                                    <th> Conductor </th>
                                    <th> Status </th>
                                </tr>
                                <?php foreach($FromDhaka as $Item) { ?>
                                <tr>
                                    <td> <?php echo date("h:i A", strtotime($Item["depart_time"])); ?> </td>
                                    <td> <?php echo htmlspecialchars($Item["bus_no"]); ?> (<?php echo htmlspecialchars($Item["service_type"]); ?>) </td>
                                    <td> <?php echo $Item["driver"] == "" ? "Not Assigned" : htmlspecialchars($Item["driver"]); ?> </td>
                                    <td> <?php echo $Item["conductor"] == "" ? "Not Assigned" : htmlspecialchars($Item["conductor"]); ?> </td>
                                    <td class="<?php echo tripClass($Item["status"]); ?>"> <?php echo htmlspecialchars($Item["status"]); ?> </td>
                                </tr>
                                <?php } ?>
                            </table>
                        </td>

                        <td>
                            <h3> Departing Rangpur </h3>
                            <table class="data">
                                <tr>
                                    <th> Time </th>
                                    <th> Bus </th>
                                    <th> Driver </th>
                                    <th> Conductor </th>
                                    <th> Status </th>
                                </tr>
                                <?php foreach($FromRangpur as $Item) { ?>
                                <tr>
                                    <td> <?php echo date("h:i A", strtotime($Item["depart_time"])); ?> </td>
                                    <td> <?php echo htmlspecialchars($Item["bus_no"]); ?> (<?php echo htmlspecialchars($Item["service_type"]); ?>) </td>
                                    <td> <?php echo $Item["driver"] == "" ? "Not Assigned" : htmlspecialchars($Item["driver"]); ?> </td>
                                    <td> <?php echo $Item["conductor"] == "" ? "Not Assigned" : htmlspecialchars($Item["conductor"]); ?> </td>
                                    <td class="<?php echo tripClass($Item["status"]); ?>"> <?php echo htmlspecialchars($Item["status"]); ?> </td>
                                </tr>
                                <?php } ?>
                            </table>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <form method="post" action="">
                <fieldset>
                    <legend> Assign a Bus to a Departure </legend>
                    <table>
                        <tr>
                            <td> <label> Direction </label> </td>
                            <td> <input type="radio" id="FromDhaka" name="Direction" value="Dhaka to Rangpur" <?php if($Direction == "Dhaka to Rangpur") echo "checked"; ?>> From Dhaka
                                 <input type="radio" id="ToDhaka" name="Direction" value="Rangpur to Dhaka" <?php if($Direction == "Rangpur to Dhaka") echo "checked"; ?>> To Dhaka (return)
                                 <p id="DirectionError"> <?php echo $DirectionError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label for="Time"> Departure Time </label> </td>
                            <td> <input type="time" id="Time" name="Time" value="<?php echo htmlspecialchars($Time); ?>">
                                 <p id="TimeError"> <?php echo $TimeError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label for="Bus"> Bus </label> </td>
                            <td> <select id="Bus" name="Bus" onchange="CheckTrips()">
                                     <option value=""> Select Bus </option>
                                     <?php foreach($Buses as $Item) { ?>
                                     <option value="<?php echo htmlspecialchars($Item["bus_no"]); ?>" <?php if($Bus == $Item["bus_no"]) echo "selected"; ?>> <?php echo htmlspecialchars($Item["bus_no"]); ?> (<?php echo htmlspecialchars($Item["service_type"]); ?>) </option>
                                     <?php } ?>
                                 </select>
                                 <span id="BusInfo"> </span>
                                 <p id="BusError"> <?php echo $BusError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label for="Driver"> Driver </label> </td>
                            <td> <select id="Driver" name="Driver">
                                     <option value=""> Select Driver </option>
                                     <?php foreach($StaffList as $Member) { ?>
                                     <?php if($Member["position"] == "Driver" && $Member["status"] == "Available") { ?>
                                     <option value="<?php echo $Member["id"]; ?>" <?php if($Driver == $Member["id"]) echo "selected"; ?>> <?php echo htmlspecialchars($Member["name"]); ?> (Available) </option>
                                     <?php } ?>
                                     <?php } ?>
                                 </select>
                                 <p id="DriverError"> <?php echo $DriverError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label for="Conductor"> Conductor </label> </td>
                            <td> <select id="Conductor" name="Conductor">
                                     <option value=""> Select Conductor </option>
                                     <?php foreach($StaffList as $Member) { ?>
                                     <?php if($Member["position"] == "Conductor" && $Member["status"] == "Available") { ?>
                                     <option value="<?php echo $Member["id"]; ?>" <?php if($Conductor == $Member["id"]) echo "selected"; ?>> <?php echo htmlspecialchars($Member["name"]); ?> (Available) </option>
                                     <?php } ?>
                                     <?php } ?>
                                 </select>
                                 <p id="ConductorError"> <?php echo $ConductorError; ?> </p> </td>
                        </tr>
                    </table>

                    <br>
                    <input type="submit" value="Assign Bus">
                    <h3 class="ok" id="Result"> <?php echo htmlspecialchars($Message); ?> </h3>
                </fieldset>
            </form>

            <form method="post" action="" onsubmit="return confirm('Cancel this trip?')">
                <fieldset>
                    <legend> Cancel a Trip </legend>
                    <table>
                        <tr>
                            <td> <label for="TripId"> Trip </label> </td>
                            <td> <select id="TripId" name="TripId">
                                     <option value=""> Select Trip </option>
                                     <?php foreach($Trips as $Item) { ?>
                                     <option value="<?php echo $Item["id"]; ?>" <?php if($TripId == $Item["id"]) echo "selected"; ?>> <?php echo date("h:i A", strtotime($Item["depart_time"])); ?> <?php echo htmlspecialchars($Item["direction"]); ?> (<?php echo htmlspecialchars($Item["bus_no"]); ?>) </option>
                                     <?php } ?>
                                 </select>
                                 <p id="CancelError"> <?php echo $CancelError; ?> </p> </td>
                        </tr>
                    </table>

                    <br>
                    <input type="submit" name="cancelTrip" value="Cancel Trip">
                    <h3 class="ok" id="CancelResult"> <?php echo htmlspecialchars($CancelMessage); ?> </h3>
                </fieldset>
            </form>

            <div class="footer">
                <h5> @BusSheba </h5>
            </div>

        </div>
    </body>
</html>
