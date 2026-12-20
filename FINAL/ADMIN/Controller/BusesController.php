<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["logged_in"]))
{
    if(isset($_POST["checkBus"]))
    {
        echo "* Please log in again";
        exit();
    }
    header("Location: login.php");
    exit();
}

function statusClass(string $Status): string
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

function validateBus(string $Bus): string
{
    if($Bus == "")
    {
        return "* Please select a bus";
    }
    return "";
}

function validateStatus(string $Status): string
{
    if($Status == "")
    {
        return "* Please select the new status";
    }
    if(!in_array($Status, ["Active", "In Workshop", "Maintenance Due"]))
    {
        return "* Please select a valid status";
    }
    return "";
}

function validateReason(string $Reason): string
{
    if($Reason == "")
    {
        return "* Please select the reason";
    }
    if(!in_array($Reason, ["Routine service", "Repair", "Accident", "Back in service"]))
    {
        return "* Please select a valid reason";
    }
    return "";
}

function validateStatusDate(string $Date): string
{
    if($Date == "")
    {
        return "* Please select the date";
    }
    $Parts = explode("-", $Date);
    if(count($Parts) != 3 || !checkdate((int)$Parts[1], (int)$Parts[2], (int)$Parts[0]))
    {
        return "* Please enter a valid date";
    }
    if($Date > date("Y-m-d"))
    {
        return "* Date cannot be in the future";
    }
    return "";
}

function validateConsistency(string $Status, string $Reason): string
{
    if($Status == "Active" && $Reason != "Back in service")
    {
        return "* Active status needs the reason Back in service";
    }
    if($Status != "Active" && $Reason == "Back in service")
    {
        return "* Back in service only fits the Active status";
    }
    return "";
}

if(isset($_POST["checkBus"]))
{
    $BusNo = trim($_POST["Bus"] ?? "");
    $Info = "";

    if($BusNo != "")
    {
        $db = new Database();
        $Row = $db->getBus($BusNo);

        if($Row)
        {
            $Info = "Current status: <span class='" . statusClass($Row["status"]) . "'>" . htmlspecialchars($Row["status"]) . "</span>";
            if($Row["status_reason"] != "")
            {
                $Info .= " (" . htmlspecialchars($Row["status_reason"]) . ", " . date("d M Y", strtotime($Row["status_date"])) . ")";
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

$Bus = $Status = $Reason = $StatusDate = "";
$BusError = $StatusError = $ReasonError = $DateError = "";
$Message = "";

$db = new Database();

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Bus = trim($_POST["Bus"] ?? "");
    $Status = $_POST["Status"] ?? "";
    $Reason = $_POST["Reason"] ?? "";
    $StatusDate = $_POST["StatusDate"] ?? "";

    $BusError = validateBus($Bus);
    $StatusError = validateStatus($Status);
    $ReasonError = validateReason($Reason);
    $DateError = validateStatusDate($StatusDate);

    if($StatusError == "" && $ReasonError == "")
    {
        $ReasonError = validateConsistency($Status, $Reason);
    }

    if($BusError == "" && $StatusError == "" && $ReasonError == "" && $DateError == "")
    {
        if($db->getBus($Bus) == null)
        {
            $BusError = "* Selected bus was not found";
        }
        else if($db->updateBusStatus($Bus, $Status, $Reason, $StatusDate))
        {
            $Message = "Bus " . $Bus . " status updated to " . $Status;
            $Bus = $Status = $Reason = $StatusDate = "";
        }
        else
        {
            $BusError = "* Update failed. Please try again";
        }
    }
}

$Buses = $db->getAllBuses();
$Total = count($Buses);
$AcCount = 0;
$NonAcCount = 0;
$DueCount = 0;

foreach($Buses as $Item)
{
    if($Item["service_type"] == "AC")
    {
        $AcCount++;
    }
    else
    {
        $NonAcCount++;
    }
    if($Item["status"] == "Maintenance Due")
    {
        $DueCount++;
    }
}
