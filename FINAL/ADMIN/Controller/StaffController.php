<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["logged_in"]))
{
    header("Location: login.php");
    exit();
}

function staffClass(string $Status): string
{
    if($Status == "Available")
    {
        return "ok";
    }
    if($Status == "On Leave")
    {
        return "late";
    }
    return "";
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

function validateTrip(string $Trip): string
{
    if($Trip == "")
    {
        return "* Please select a trip";
    }
    return "";
}

function validateDriver(string $Driver): string
{
    if($Driver == "")
    {
        return "* Please select a driver";
    }
    return "";
}

function validateConductor(string $Conductor): string
{
    if($Conductor == "")
    {
        return "* Please select a conductor";
    }
    return "";
}

function applicationClass(string $Status): string
{
    if($Status == "Approved")
    {
        return "ok";
    }
    if($Status == "Rejected")
    {
        return "none";
    }
    return "late";
}

function yearsText(int $Years): string
{
    if($Years == 1)
    {
        return "1 year";
    }
    return $Years . " years";
}

$Trip = $Driver = $Conductor = "";
$TripError = $DriverError = $ConductorError = "";
$Message = "";

$db = new Database();

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Trip = $_POST["Trip"] ?? "";
    $Driver = $_POST["Driver"] ?? "";
    $Conductor = $_POST["Conductor"] ?? "";

    $TripError = validateTrip($Trip);
    $DriverError = validateDriver($Driver);
    $ConductorError = validateConductor($Conductor);

    if($TripError == "" && $DriverError == "" && $ConductorError == "")
    {
        $TripRow = $db->getTrip((int)$Trip);
        $DriverRow = $db->getStaffMember((int)$Driver);
        $ConductorRow = $db->getStaffMember((int)$Conductor);

        if(!$TripRow || ($TripRow["driver_id"] != "" && $TripRow["conductor_id"] != ""))
        {
            $TripError = "* Selected trip does not need staff";
        }
        if(!$DriverRow || $DriverRow["position"] != "Driver" || $DriverRow["status"] != "Available")
        {
            $DriverError = "* Selected driver is not available";
        }
        if(!$ConductorRow || $ConductorRow["position"] != "Conductor" || $ConductorRow["status"] != "Available")
        {
            $ConductorError = "* Selected conductor is not available";
        }

        if($TripError == "" && $DriverError == "" && $ConductorError == "")
        {
            $TripText = date("h:i A", strtotime($TripRow["depart_time"])) . " " . $TripRow["direction"] . " (" . $TripRow["bus_no"] . ")";
            $Assignment = $TripRow["bus_no"] . ", " . date("h:i A", strtotime($TripRow["depart_time"])) . ", " . $TripRow["direction"];

            if($db->assignStaff($TripRow["id"], $DriverRow["id"], $ConductorRow["id"], $Assignment))
            {
                $Message = "Assigned " . $DriverRow["name"] . " (driver) and " . $ConductorRow["name"] . " (conductor) to " . $TripText . ".";
                $Trip = $Driver = $Conductor = "";
            }
            else
            {
                $TripError = "* Assignment failed. Please try again";
            }
        }
    }
}

$StaffList = $db->getAllStaff();
$Applications = $db->getAllApplications();
$Trips = $db->getAllTrips();

$NeedStaff = [];
foreach($Trips as $Item)
{
    if($Item["driver_id"] == "" || $Item["conductor_id"] == "")
    {
        $NeedStaff[] = $Item;
    }
}

$DriverCount = 0;
$ConductorCount = 0;
$AvailableCount = 0;

foreach($StaffList as $Member)
{
    if($Member["position"] == "Driver")
    {
        $DriverCount++;
    }
    else
    {
        $ConductorCount++;
    }
    if($Member["status"] == "Available")
    {
        $AvailableCount++;
    }
}
