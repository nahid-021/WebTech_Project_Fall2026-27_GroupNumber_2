<?php
require_once __DIR__ . "/../../Controller/StaffController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../Design/style.css">
        <script src="../JS/Staff.js"></script>
        <title> Staff </title>
    </head>

    <body>
        <div class="container">

            <div class="header">
                <img src="../Assets/logo.png" id="logo">
                <h1> Staff and Applications </h1>
            </div>

            <div class="topnav">
                <a href="dashboard.php"> Dashboard </a>
                <a href="timetable.php"> Timetable </a>
                <a href="buses.php"> Buses </a>
                <a href="staff.php" class="active"> Staff </a>
                <a href="fares.php"> Fares </a>
                <a href="logout.php"> Logout </a>
            </div>

            <br>

            <fieldset>
                <legend> Staff Summary </legend>
                <table>
                    <tr>
                        <td class="card"> <h2> <?php echo $DriverCount; ?> </h2> Drivers </td>
                        <td class="card"> <h2> <?php echo $ConductorCount; ?> </h2> Conductors </td>
                        <td class="card"> <h2> <?php echo $AvailableCount; ?> </h2> Available Staff </td>
                        <td class="card"> <h2> <?php echo count($NeedStaff); ?> </h2> Trips Requiring Staff </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend> Trips Requiring Staff </legend>
                <table class="data">
                    <tr>
                        <th> Departure </th>
                        <th> Route </th>
                        <th> Bus </th>
                        <th> Driver </th>
                        <th> Conductor </th>
                    </tr>
                    <?php foreach($NeedStaff as $Item) { ?>
                    <tr>
                        <td> <?php echo date("h:i A", strtotime($Item["depart_time"])); ?> </td>
                        <td> <?php echo htmlspecialchars($Item["direction"]); ?> </td>
                        <td> <?php echo htmlspecialchars($Item["bus_no"]); ?> (<?php echo htmlspecialchars($Item["service_type"]); ?>) </td>
                        <?php if($Item["driver"] == "") { ?>
                        <td class="none"> Not Assigned </td>
                        <?php } else { ?>
                        <td> <?php echo htmlspecialchars($Item["driver"]); ?> </td>
                        <?php } ?>
                        <?php if($Item["conductor"] == "") { ?>
                        <td class="none"> Not Assigned </td>
                        <?php } else { ?>
                        <td> <?php echo htmlspecialchars($Item["conductor"]); ?> </td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
                </table>
            </fieldset>

            <form method="post" action="">
                <fieldset>
                    <legend> Assign Staff to a Trip </legend>
                    <table>
                        <tr>
                            <td> <label for="Trip"> Trip </label> </td>
                            <td> <select id="Trip" name="Trip">
                                     <option value=""> Select Trip </option>
                                     <?php foreach($NeedStaff as $Item) { ?>
                                     <option value="<?php echo $Item["id"]; ?>" <?php if($Trip == $Item["id"]) echo "selected"; ?>> <?php echo date("h:i A", strtotime($Item["depart_time"])); ?> <?php echo htmlspecialchars($Item["direction"]); ?> (<?php echo htmlspecialchars($Item["bus_no"]); ?>) </option>
                                     <?php } ?>
                                 </select>
                                 <p id="TripError"> <?php echo $TripError; ?> </p> </td>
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
                    <input type="submit" value="Assign Staff">
                    <h3 class="ok" id="Result"> <?php echo htmlspecialchars($Message); ?> </h3>
                </fieldset>
            </form>

            <fieldset>
                <legend> Job Applications </legend>
                <table class="data">
                    <tr>
                        <th> Applicant </th>
                        <th> Position </th>
                        <th> Experience </th>
                        <th> License No. </th>
                        <th> Date Applied </th>
                        <th> Status </th>
                        <th> Action </th>
                    </tr>
                    <?php foreach($Applications as $App) { ?>
                    <tr id="AppRow<?php echo $App["id"]; ?>">
                        <td> <?php echo htmlspecialchars($App["applicant"]); ?> </td>
                        <td> <?php echo htmlspecialchars($App["position"]); ?> </td>
                        <td> <?php echo yearsText($App["experience_years"]); ?> </td>
                        <td> <?php echo htmlspecialchars($App["license_no"]); ?> </td>
                        <td> <?php echo date("d M Y", strtotime($App["date_applied"])); ?> </td>
                        <?php if($App["status"] == "Pending") { ?>
                        <td id="AppStatus<?php echo $App["id"]; ?>"> Pending </td>
                        <td id="AppAction<?php echo $App["id"]; ?>">
                            <input type="button" class="approve" value="Approve" onclick="UpdateApplication(<?php echo $App["id"]; ?>, 'Approved')">
                            <input type="button" class="reject" value="Reject" onclick="UpdateApplication(<?php echo $App["id"]; ?>, 'Rejected')">
                        </td>
                        <?php } else { ?>
                        <td class="<?php echo $App["status"] == "Approved" ? "ok" : "none"; ?>"> <?php echo htmlspecialchars($App["status"]); ?> </td>
                        <td> <input type="button" class="reject" value="Delete" onclick="UpdateApplication(<?php echo $App["id"]; ?>, 'Delete')"> </td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
                </table>
                <h3 class="ok" id="AppResult"> </h3>
            </fieldset>

            <fieldset>
                <legend> Staff List </legend>
                <table class="data">
                    <tr>
                        <th> Name </th>
                        <th> Position </th>
                        <th> Phone </th>
                        <th> Experience </th>
                        <th> Status </th>
                        <th> Current Assignment </th>
                    </tr>
                    <?php foreach($StaffList as $Member) { ?>
                    <tr>
                        <td> <?php echo htmlspecialchars($Member["name"]); ?> </td>
                        <td> <?php echo htmlspecialchars($Member["position"]); ?> </td>
                        <td> <?php echo htmlspecialchars($Member["phone"]); ?> </td>
                        <td> <?php echo yearsText($Member["experience_years"]); ?> </td>
                        <td class="<?php echo staffClass($Member["status"]); ?>"> <?php echo htmlspecialchars($Member["status"]); ?> </td>
                        <td>
                            <?php
                            if($Member["status"] == "On Leave")
                            {
                                echo "Back on " . date("d M Y", strtotime($Member["leave_until"]));
                            }
                            else if($Member["assignment"] != "")
                            {
                                echo htmlspecialchars($Member["assignment"]);
                            }
                            else
                            {
                                echo "None";
                            }
                            ?>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </fieldset>

            <div class="footer">
                <h5> @BusSheba </h5>
            </div>

        </div>
    </body>
</html>
