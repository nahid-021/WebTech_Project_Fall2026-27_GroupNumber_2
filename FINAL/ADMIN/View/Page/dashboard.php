<?php
require_once __DIR__ . "/../../Controller/DashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../Design/style.css">
        <title> Dashboard </title>
    </head>

    <body>
        <div class="container">

            <div class="header">
                <img src="../Assets/logo.png" id="logo">
                <h1> Bus Admin Dashboard </h1>
            </div>

            <div class="topnav">
                <a href="dashboard.php" class="active"> Dashboard </a>
                <a href="timetable.php"> Timetable </a>
                <a href="buses.php"> Buses </a>
                <a href="staff.php"> Staff </a>
                <a href="fares.php"> Fares </a>
                <a href="logout.php"> Logout </a>
            </div>

            <br>

            <h3> Welcome, <?php echo htmlspecialchars($UserName); ?>! </h3>

            <fieldset>
                <legend> Today's Summary </legend>
                <table>
                    <tr>
                        <td class="card"> <h2> <?php echo count($Buses); ?> </h2> Total Buses </td>
                        <td class="card"> <h2> <?php echo count($Trips); ?> </h2> Trips Today </td>
                        <td class="card"> <h2> <?php echo $PendingCount; ?> </h2> Pending Applications </td>
                        <td class="card"> <h2> <?php echo $NeedStaffCount; ?> </h2> Trips Requiring Staff </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend> Today's Departures </legend>
                <table class="data">
                    <tr>
                        <th> Time </th>
                        <th> Route </th>
                        <th> Bus </th>
                        <th> Type </th>
                        <th> Driver </th>
                        <th> Status </th>
                    </tr>
                    <?php foreach($Trips as $Item) { ?>
                    <tr>
                        <td> <?php echo date("h:i A", strtotime($Item["depart_time"])); ?> </td>
                        <td> <?php echo htmlspecialchars($Item["direction"]); ?> </td>
                        <td> <?php echo htmlspecialchars($Item["bus_no"]); ?> </td>
                        <td> <?php echo htmlspecialchars($Item["service_type"]); ?> </td>
                        <td> <?php echo $Item["driver"] == "" ? "Not Assigned" : htmlspecialchars($Item["driver"]); ?> </td>
                        <td class="<?php echo tripClass($Item["status"]); ?>"> <?php echo htmlspecialchars($Item["status"]); ?> </td>
                    </tr>
                    <?php } ?>
                </table>
            </fieldset>

            <fieldset>
                <legend> Alerts </legend>
                <?php if(count($Alerts) == 0) { ?>
                <h3> No alerts right now. </h3>
                <?php } ?>
                <?php foreach($Alerts as $Alert) { ?>
                <p> <?php echo htmlspecialchars($Alert); ?> </p>
                <?php } ?>
            </fieldset>

            <div class="footer">
                <h5> @BusSheba </h5>
            </div>

        </div>
    </body>
</html>
