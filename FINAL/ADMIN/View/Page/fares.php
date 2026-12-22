<?php
require_once __DIR__ . "/../../Controller/FaresController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../Design/style.css">
        <script src="../JS/Fares.js"></script>
        <title> Fares </title>
    </head>

    <body>
        <div class="container">

            <div class="header">
                <img src="../Assets/logo.png" id="logo">
                <h1> Fare Management </h1>
            </div>

            <div class="topnav">
                <a href="dashboard.php"> Dashboard </a>
                <a href="timetable.php"> Timetable </a>
                <a href="buses.php"> Buses </a>
                <a href="staff.php"> Staff </a>
                <a href="fares.php" class="active"> Fares </a>
                <a href="logout.php"> Logout </a>
            </div>

            <br>

            <fieldset>
                <legend> Fuel and Fare Summary </legend>
                <table>
                    <tr>
                        <td class="card"> <h2> Tk 105 </h2> Diesel (per litre) </td>
                        <td class="card"> <h2> Tk 43 </h2> CNG (per cubic metre) </td>
                        <td class="card"> <h2> <?php echo date("d M Y", strtotime($LastUpdated)); ?> </h2> Fares Last Updated </td>
                        <td class="card"> <h2> <?php echo count($Fares); ?> </h2> Routes </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend> Current Fares </legend>
                <table class="data">
                    <tr>
                        <th> Route </th>
                        <th> Distance </th>
                        <th> AC Fare </th>
                        <th> Non-AC Fare </th>
                        <th> Last Updated </th>
                    </tr>
                    <?php foreach($Fares as $Item) { ?>
                    <tr>
                        <td> <?php echo htmlspecialchars($Item["route"] . " - " . $Item["destination"]); ?> </td>
                        <td> <?php echo $Item["distance_km"]; ?> km </td>
                        <td> Tk <?php echo $Item["ac_fare"]; ?> </td>
                        <td> Tk <?php echo $Item["non_ac_fare"]; ?> </td>
                        <td> <?php echo date("d M Y", strtotime($Item["last_updated"])); ?> </td>
                    </tr>
                    <?php } ?>
                </table>
                <p> The same fare applies in both directions. </p>
            </fieldset>

            <form method="post" action="">
                <fieldset>
                    <legend> Change a Fare </legend>
                    <table>
                        <tr>
                            <td> <label for="Route"> Route </label> </td>
                            <td> <select id="Route" name="Route" onchange="PreviewFare()">
                                     <option value=""> Select Route </option>
                                     <?php foreach($Fares as $Item) { ?>
                                     <option value="<?php echo $Item["id"]; ?>" <?php if($Route == $Item["id"]) echo "selected"; ?>> <?php echo htmlspecialchars($Item["route"] . " - " . $Item["destination"]); ?> </option>
                                     <?php } ?>
                                 </select>
                                 <p id="RouteError"> <?php echo $RouteError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label> Bus Type </label> </td>
                            <td> <input type="radio" id="AC" name="Type" value="AC" onclick="PreviewFare()" <?php if($Type == "AC") echo "checked"; ?>> AC
                                 <input type="radio" id="NonAC" name="Type" value="Non-AC" onclick="PreviewFare()" <?php if($Type == "Non-AC") echo "checked"; ?>> Non-AC
                                 <p id="TypeError"> <?php echo $TypeError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label> Change </label> </td>
                            <td> <input type="radio" id="Increase" name="Change" value="Increase" onclick="PreviewFare()" <?php if($Change == "Increase") echo "checked"; ?>> Increase
                                 <input type="radio" id="Decrease" name="Change" value="Decrease" onclick="PreviewFare()" <?php if($Change == "Decrease") echo "checked"; ?>> Decrease
                                 <p id="ChangeError"> <?php echo $ChangeError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label for="Percent"> Percentage (%) </label> </td>
                            <td> <input type="number" id="Percent" name="Percent" placeholder="Between 1 and 50" value="<?php echo htmlspecialchars($Percent); ?>" oninput="PreviewFare()">
                                 <span id="FarePreview"> </span>
                                 <p id="PercentError"> <?php echo $PercentError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label for="Reason"> Reason </label> </td>
                            <td> <select id="Reason" name="Reason">
                                     <option value=""> Select Reason </option>
                                     <option value="Fuel price change" <?php if($Reason == "Fuel price change") echo "selected"; ?>> Fuel price change </option>
                                     <option value="Maintenance cost" <?php if($Reason == "Maintenance cost") echo "selected"; ?>> Maintenance cost </option>
                                     <option value="Festival season" <?php if($Reason == "Festival season") echo "selected"; ?>> Festival season </option>
                                     <option value="Other" <?php if($Reason == "Other") echo "selected"; ?>> Other </option>
                                 </select>
                                 <p id="ReasonError"> <?php echo $ReasonError; ?> </p> </td>
                        </tr>

                        <tr>
                            <td> <label for="EffectiveDate"> Effective From </label> </td>
                            <td> <input type="date" id="EffectiveDate" name="EffectiveDate" value="<?php echo htmlspecialchars($EffectiveDate); ?>">
                                 <p id="DateError"> <?php echo $DateError; ?> </p> </td>
                        </tr>
                    </table>

                    <br>
                    <input type="submit" value="Update Fare">
                    <h3 class="ok" id="Result"> <?php echo htmlspecialchars($Message); ?> </h3>
                </fieldset>
            </form>

            <fieldset>
                <legend> Recent Fare Changes </legend>
                <table class="data">
                    <tr>
                        <th> Date </th>
                        <th> Route </th>
                        <th> Type </th>
                        <th> Old Fare </th>
                        <th> New Fare </th>
                        <th> Reason </th>
                    </tr>
                    <?php foreach($Changes as $Item) { ?>
                    <tr>
                        <td> <?php echo date("d M Y", strtotime($Item["change_date"])); ?> </td>
                        <td> <?php echo htmlspecialchars($Item["route"]); ?> </td>
                        <td> <?php echo htmlspecialchars($Item["bus_type"]); ?> </td>
                        <td> Tk <?php echo $Item["old_fare"]; ?> </td>
                        <td> Tk <?php echo $Item["new_fare"]; ?> </td>
                        <td> <?php echo htmlspecialchars($Item["reason"]); ?> </td>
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
