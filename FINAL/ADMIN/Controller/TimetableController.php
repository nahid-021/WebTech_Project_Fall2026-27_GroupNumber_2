<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["logged_in"]))
{
    if(isset($_POST["checkTrips"]))
    {
        echo "* Please log in again";
        exit();
    }
    header("Location: login.php");
    exit();
}

function busClass(string $Status): string
{
    if($Status == "Active")
    {
        return "ok";
    }
    if($Status == "Maintenance Due")
    {
        return "late";
    }
    return "none";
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

function validateTripId(string $TripId): string
{
    if($TripId == "")
    {
        return "* Please select a trip to cancel";
    }
    if(!ctype_digit($TripId))
    {
        return "* Please select a valid trip";
    }
    return "";
}

function validateDirection(string $Direction): string
{
    if($Direction == "")
    {
        return "* Please select the direction";
    }
    if($Direction != "Dhaka to Rangpur" && $Direction != "Rangpur to Dhaka")
    {
        return "* Please select a valid direction";
    }
    return "";
}

function validateTime(string $Time): string
{
    if($Time == "")
    {
        return "* Please select the departure time";
    }
    if(!preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $Time))
    {
        return "* Please enter a valid time";
    }
    return "";
}

function validateBus(string $Bus): string
{
    if($Bus == "")
    {
        return "* Please select a bus";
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

if(isset($_POST["checkTrips"]))
{
    $BusNo = trim($_POST["Bus"] ?? "");
    $Info = "";

    if($BusNo != "")
    {
        $db = new Database();
        $Row = $db->getBus($BusNo);

        if($Row)
        {
            $Info = "Status: <span class='" . busClass($Row["status"]) . "'>" . htmlspecialchars($Row["status"]) . "</span>. ";
            $List = $db->getTripsByBus($BusNo);

            if(count($List) == 0)
            {
                $Info .= "No trips scheduled.";
            }
            else
            {
                $Parts = [];
                foreach($List as $Item)
                {
                    $Parts[] = date("h:i A", strtotime($Item["depart_time"])) . " " . $Item["direction"];
                }
                $Info .= "Trips: " . implode(", ", $Parts) . ".";
            }
        }
        else
        {
            $Info = "* Bus not found";
        }
    }

    echo $Info;
    exit();
}

$Direction = $Time = $Bus = $Driver = $Conductor = "";
$DirectionError = $TimeError = $BusError = $DriverError = $ConductorError = "";
$Message = "";
$TripId = $CancelError = $CancelMessage = "";

$db = new Database();

if(isset($_POST["cancelTrip"]))
{
    $TripId = trim($_POST["TripId"] ?? "");
    $CancelError = validateTripId($TripId);

    if($CancelError == "")
    {
        $TripRow = $db->getTrip((int)$TripId);

        if(!$TripRow)
        {
            $CancelError = "* Selected trip was not found";
        }
        else
        {
            $TripText = date("h:i A", strtotime($TripRow["depart_time"])) . " " . $TripRow["direction"] . " (" . $TripRow["bus_no"] . ")";

            if($db->cancelTrip($TripRow["id"], $TripRow["driver_id"], $TripRow["conductor_id"]))
            {
                $CancelMessage = "Cancelled the " . $TripText . " trip. Its driver and conductor are available again.";
                $TripId = "";
            }
            else
            {
                $CancelError = "* Cancel failed. Please try again";
            }
        }
    }
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && !isset($_POST["cancelTrip"]))
{
    $Direction = $_POST["Direction"] ?? "";
    $Time = $_POST["Time"] ?? "";
    $Bus = trim($_POST["Bus"] ?? "");
    $Driver = $_POST["Driver"] ?? "";
    $Conductor = $_POST["Conductor"] ?? "";

    $DirectionError = validateDirection($Direction);
    $TimeError = validateTime($Time);
    $BusError = validateBus($Bus);
    $DriverError = validateDriver($Driver);
    $ConductorError = validateConductor($Conductor);

    if($DirectionError == "" && $TimeError == "" && $BusError == "" && $DriverError == "" && $ConductorError == "")
    {
        $BusRow = $db->getBus($Bus);
        $DriverRow = $db->getStaffMember((int)$Driver);
        $ConductorRow = $db->getStaffMember((int)$Conductor);

        if(!$BusRow)
        {
            $BusError = "* Selected bus was not found";
        }
        else if($BusRow["status"] == "In Workshop")
        {
            $BusError = "* This bus is in the workshop and cannot be assigned";
        }
        else if($db->busHasTrip($Bus, $Time . ":00"))
        {
            $TimeError = "* This bus already has a trip at that time";
        }

        if(!$DriverRow || $DriverRow["position"] != "Driver" || $DriverRow["status"] != "Available")
        {
            $DriverError = "* Selected driver is not available";
        }
        if(!$ConductorRow || $ConductorRow["position"] != "Conductor" || $ConductorRow["status"] != "Available")
        {
            $ConductorError = "* Selected conductor is not available";
        }

        if($BusError == "" && $TimeError == "" && $DriverError == "" && $ConductorError == "")
        {
            $TimeText = date("h:i A", strtotime($Time));
            $Assignment = $Bus . ", " . $TimeText . ", " . $Direction;

            if($db->createTrip($Direction, $Time . ":00", $Bus, $DriverRow["id"], $ConductorRow["id"], $Assignment))
            {
                $Message = "Assigned " . $Bus . " to the " . $TimeText . " " . $Direction . " trip. Driver: " . $DriverRow["name"] . ", Conductor: " . $ConductorRow["name"] . ".";
                $Direction = $Time = $Bus = $Driver = $Conductor = "";
            }
            else
            {
                $BusError = "* Assignment failed. Please try again";
            }
        }
    }
}

$Trips = $db->getAllTrips();
$Buses = $db->getAllBuses();
$StaffList = $db->getAllStaff();

$FromDhaka = [];
$FromRangpur = [];

foreach($Trips as $Item)
{
    if($Item["direction"] == "Dhaka to Rangpur")
    {
        $FromDhaka[] = $Item;
    }
    else
    {
        $FromRangpur[] = $Item;
    }
}
