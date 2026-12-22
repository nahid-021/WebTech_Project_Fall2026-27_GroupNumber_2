<?php
require_once __DIR__ . "/../../Controller/BusesController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../Design/style.css">
        <title> Buses </title>
    </head>

    <body>
        <div class="container">

            <div class="header">
                <img src="../Assets/logo.png" id="logo">
                <h1> Buses </h1>
            </div>

            <div class="topnav">
                <a href="dashboard.php"> Dashboard </a>
                <a href="timetable.php"> Timetable </a>
                <a href="buses.php" class="active"> Buses </a>
                <a href="staff.php"> Staff </a>
                <a href="fares.php"> Fares </a>
                <a href="logout.php"> Logout </a>
            </div>

            <br>

            <fieldset>
                <legend> Bus Summary </legend>
                <table>
                    <tr>
                        <td class="card"> <h2> <?php echo $Total; ?> </h2> Total Buses </td>
                        <td class="card"> <h2> <?php echo $AcCount; ?> </h2> AC Buses </td>
                        <td class="card"> <h2> <?php echo $NonAcCount; ?> </h2> Non-AC Buses </td>
                        <td class="card"> <h2> <?php echo $DueCount; ?> </h2> Maintenance Due </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend> Bus List </legend>
                <table class="data">
                    <tr>
                        <th> Bus No. </th>
                        <th> Make </th>
                        <th> Type </th>
                        <th> Seats </th>
                        <th> Fuel </th>
                        <th> Last Service </th>
                        <th> Status </th>
                    </tr>
                    <?php foreach($Buses as $Item) { ?>
                    <tr>
                        <td> <?php echo htmlspecialchars($Item["bus_no"]); ?> </td>
                        <td> <?php echo htmlspecialchars($Item["make"]); ?> </td>
                        <td> <?php echo htmlspecialchars($Item["service_type"]); ?> </td>
                        <td> <?php echo $Item["seats"]; ?> </td>
                        <td> <?php echo htmlspecialchars($Item["fuel"]); ?> </td>
                        <td> <?php echo date("d M Y", strtotime($Item["last_service"])); ?> </td>
                        <td class="<?php echo statusClass($Item["status"]); ?>"> <?php echo htmlspecialchars($Item["status"]); ?> </td>
                    </tr>
                    <?php } ?>
                </table>
            </fieldset>

            <form method="post" action="">
                <fieldset>
                    <legend> Update Bus Status </legend>
                    <table>
                        <tr>
                            <td> <label for="Bus"> Bus </label> </td>
                            <td> <select id="Bus" name="Bus">
                                     <option value=""> Select Bus </option>
                                     <?php foreach($Buses as $Item) { ?>
                                     <option value="<?php echo htmlspecialchars($Item["bus_no"]); ?>" <?php if($Bus == $Item["bus_no"]) echo "selected"; ?>> <?php echo htmlspecialchars($Item["bus_no"]); ?> </option>
                                     <?php } ?>
                                 </select>
                                 <p id="BusError"> <?php echo $BusError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label for="Status"> New Status </label> </td>
                            <td> <select id="Status" name="Status">
                                     <option value=""> Select Status </option>
                                     <option value="Active" <?php if($Status == "Active") echo "selected"; ?>> Active </option>
                                     <option value="In Workshop" <?php if($Status == "In Workshop") echo "selected"; ?>> In Workshop </option>
                                     <option value="Maintenance Due" <?php if($Status == "Maintenance Due") echo "selected"; ?>> Maintenance Due </option>
                                 </select>
                                 <p id="StatusError"> <?php echo $StatusError; ?> </p> </td>
                        </tr>
                        <tr>
                            <td> <label for="Reason"> Reason </label> </td>
                            <td> <select id="Reason" name="Reason">
                                     <option value=""> Select Reason </option>
                                     <option value="Routine service" <?php if($Reason == "Routine service") echo "selected"; ?>> Routine service </option>
                                     <option value="Repair" <?php if($Reason == "Repair") echo "selected"; ?>> Repair </option>
                                     <option value="Accident" <?php if($Reason == "Accident") echo "selected"; ?>> Accident </option>
                                     <option value="Back in service" <?php if($Reason == "Back in service") echo "selected"; ?>> Back in service </option>
                                 </select>
                                 <p id="ReasonError"> <?php echo $ReasonError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label for="StatusDate"> Date </label> </td>
                            <td> <input type="date" id="StatusDate" name="StatusDate" value="<?php echo htmlspecialchars($StatusDate); ?>">
                                 <p id="DateError"> <?php echo $DateError; ?> </p> </td>
                        </tr>
                    </table>

                    <br>
                    <input type="submit" value="Update Status">
                    <h3 class="ok" id="Result"> <?php echo htmlspecialchars($Message); ?> </h3>
                </fieldset>
            </form>

            <fieldset>
                <legend> Maintenance Requests </legend>
                <table class="data">
                    <tr>
                        <th> Bus </th>
                        <th> Issue </th>
                        <th> Status </th>
                        <th> Requested On </th>
                    </tr>
                    <?php foreach($Requests as $Req) { ?>
                    <tr>
                        <td> <?php echo htmlspecialchars($Req["bus"]); ?> </td>
                        <td> <?php echo htmlspecialchars($Req["issue"]); ?> </td>
                        <td class="<?php echo $Req["status"] == "Pending" ? "late" : "ok"; ?>"> <?php echo htmlspecialchars($Req["status"]); ?> </td>
                        <td> <?php echo date("d M Y", strtotime($Req["created_at"])); ?> </td>
                    </tr>
                    <?php } ?>
                    <?php if(count($Requests) == 0) { ?>
                    <tr>
                        <td colspan="4"> No maintenance requests yet. </td>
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
