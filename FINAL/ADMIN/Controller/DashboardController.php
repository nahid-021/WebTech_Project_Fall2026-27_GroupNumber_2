<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["logged_in"]))
{
    header("Location: login.php");
    exit();
}

function tripClass(string $Status): string
{
    if($Status == "On Time")
    {
        return "ok";
    }
    if($Status == "Delayed")
    {
        return "late";
    }
    return "none";
}

$UserName = $_SESSION["username"] ?? "";

$db = new Database();
$Buses = $db->getAllBuses();
$Trips = $db->getAllTrips(true);
$Applications = $db->getAllApplications();

$PendingCount = 0;
foreach($Applications as $App)
{
    if($App["status"] == "Pending")
    {
        $PendingCount++;
    }
}

$NeedStaffCount = 0;
$Alerts = [];

foreach($Trips as $Item)
{
    $TimeText = date("h:i A", strtotime($Item["depart_time"]));

    if($Item["driver_id"] == "")
    {
        $NeedStaffCount++;
        $Alerts[] = $TimeText . " " . $Item["direction"] . " trip has no driver assigned.";
    }
    else if($Item["conductor_id"] == "")
    {
        $NeedStaffCount++;
        $Alerts[] = $TimeText . " " . $Item["direction"] . " trip has no conductor assigned.";
    }
}

foreach($Buses as $Item)
{
    if($Item["status"] == "Maintenance Due")
    {
        $Alerts[] = "Bus " . $Item["bus_no"] . " is due for maintenance.";
    }
    if($Item["status"] == "In Workshop")
    {
        $Alerts[] = "Bus " . $Item["bus_no"] . " is in the workshop.";
    }
}

if($PendingCount > 0)
{
    $Alerts[] = $PendingCount . " new job applications are waiting for review.";
}
