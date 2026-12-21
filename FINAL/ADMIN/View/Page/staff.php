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
                        <td class="card"> <h2> <?php echo $LeaveCount; ?> </h2> On Leave </td>
                    </tr>
                </table>
            </fieldset>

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
                    <tr>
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
                        <td> Done </td>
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
