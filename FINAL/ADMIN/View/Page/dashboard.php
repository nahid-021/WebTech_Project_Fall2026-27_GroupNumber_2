<?php
session_start();

if(empty($_SESSION["logged_in"]))
{
    header("Location: login.php");
    exit();
}

$UserName = $_SESSION["username"] ?? "";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../Design/style.css">
        <title> Admin Dashboard </title>
    </head>

    <body>
        <div class="container">

            <div class="header">
                <img src="../Assets/logo.png" id="logo">
                <h1> Admin Dashboard </h1>
            </div>

            <div class="topnav">
                <a href="dashboard.php" class="active"> Dashboard </a>
                <a href="timetable.php"> Timetable </a>
                <a href="buses.php"> buses </a>
                <a href="staff.php"> Staff </a>
                <a href="fares.php"> Fares </a>
                <a href="logout.php"> Logout </a>
            </div>

            <br>

            <h3> Welcome, <?php echo htmlspecialchars($UserName); ?>! </h3>

            <!-- <fieldset>
                <legend> Today's Summary </legend>
                <table>
                    <tr>
                        <td class="card"> <h2> 20 </h2> Total Buses </td>
                        <td class="card"> <h2> 10 </h2> Trips Today </td>
                        <td class="card"> <h2> 3 </h2> Pending Applications </td>
                        <td class="card"> <h2> 400k </h2> Revenue Today (Tk) </td>
                    </tr>
                </table>
            </fieldset> -->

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
                    <tr>
                        <td> 07:00 AM </td>
                        <td> Dhaka to Rangpur </td>
                        <td> DH-1021 </td>
                        <td> AC </td>
                        <td> Shafwan </td>
                        <td class="ok"> On Time </td>
                    </tr>
                    <tr>
                        <td> 07:00 AM </td>
                        <td> Rangpur to Dhaka </td>
                        <td> RG-2045 </td>
                        <td> AC </td>
                        <td> Aritra </td>
                        <td class="ok"> On Time </td>
                    </tr>
                    <tr>
                        <td> 09:30 AM </td>
                        <td> Dhaka to Rangpur </td>
                        <td> DH-1034 </td>
                        <td> Non-AC </td>
                        <td> Ishrak </td>
                        <td class="late"> Delayed </td>
                    </tr>
                    <tr>
                        <td> 09:30 AM </td>
                        <td> Rangpur to Dhaka </td>
                        <td> RG-2051 </td>
                        <td> Non-AC </td>
                        <td> Rahad </td>
                        <td class="ok"> On Time </td>
                    </tr>
                    <tr>
                        <td> 11:00 PM </td>
                        <td> Dhaka to Rangpur </td>
                        <td> DH-1008 </td>
                        <td> AC </td>
                        <td> Not Assigned </td>
                        <td class="none"> No Driver </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend> Alerts </legend>
                <p> 11:00 PM Dhaka to Rangpur trip has no driver assigned. </p>
                <p> Bus DH-1034 is due for maintenance. </p>
                <p> 3 new job applications are waiting for review. </p>
                <p> Diesel price has changed. Please review the fares. </p>
            </fieldset>

            <div class="footer">
                <h5> @BusSheba </h5>
            </div>

        </div>
    </body>
</html>







