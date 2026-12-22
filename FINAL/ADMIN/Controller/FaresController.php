<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["logged_in"]))
{
    if(isset($_POST["checkFare"]))
    {
        echo "* Please log in again";
        exit();
    }
    header("Location: login.php");
    exit();
}

function calculateFare(int $Old, string $Change, int $Percent): int
{
    if($Change == "Increase")
    {
        return (int)round($Old + $Old * $Percent / 100);
    }
    return (int)round($Old - $Old * $Percent / 100);
}

function validateRoute(string $Route): string
{
    if($Route == "")
    {
        return "* Please select a route";
    }
    if(!ctype_digit($Route))
    {
        return "* Please select a valid route";
    }
    return "";
}

function validateType(string $Type): string
{
    if($Type == "")
    {
        return "* Please select AC or Non-AC";
    }
    if($Type != "AC" && $Type != "Non-AC")
    {
        return "* Please select a valid bus type";
    }
    return "";
}

function validateChange(string $Change): string
{
    if($Change == "")
    {
        return "* Please select Increase or Decrease";
    }
    if($Change != "Increase" && $Change != "Decrease")
    {
        return "* Please select a valid change";
    }
    return "";
}

function validatePercent(string $Percent): string
{
    if($Percent == "")
    {
        return "* Please enter the percentage";
    }
    if(!ctype_digit($Percent))
    {
        return "* Percentage must be a whole number";
    }
    if((int)$Percent < 1 || (int)$Percent > 50)
    {
        return "* Percentage must be between 1 and 50";
    }
    return "";
}

function validateReason(string $Reason): string
{
    if($Reason == "")
    {
        return "* Please select a reason";
    }
    if(!in_array($Reason, ["Fuel price change", "Maintenance cost", "Festival season", "Other"]))
    {
        return "* Please select a valid reason";
    }
    return "";
}

function validateEffectiveDate(string $Date): string
{
    if($Date == "")
    {
        return "* Please select the effective date";
    }
    $Parts = explode("-", $Date);
    if(count($Parts) != 3 || !checkdate((int)$Parts[1], (int)$Parts[2], (int)$Parts[0]))
    {
        return "* Please enter a valid date";
    }
    return "";
}

if(isset($_POST["checkFare"]))
{
    $Route = trim($_POST["Route"] ?? "");
    $Type = $_POST["Type"] ?? "";
    $Change = $_POST["Change"] ?? "";
    $Percent = trim($_POST["Percent"] ?? "");
    $Info = "";

    if($Route != "" && $Type != "" && $Change != "" && $Percent != "")
    {
        $Info = validateRoute($Route);
        if($Info == "")
        {
            $Info = validateType($Type);
        }
        if($Info == "")
        {
            $Info = validateChange($Change);
        }
        if($Info == "")
        {
            $Info = validatePercent($Percent);
        }
        if($Info == "")
        {
            $db = new Database();
            $Row = $db->getFare((int)$Route);

            if($Row)
            {
                $Old = $Type == "AC" ? (int)$Row["ac_fare"] : (int)$Row["non_ac_fare"];
                $New = calculateFare($Old, $Change, (int)$Percent);
                $Info = "Current fare Tk " . $Old . ", new fare Tk " . $New;
            }
            else
            {
                $Info = "* Route not found";
            }
        }
    }

    echo $Info;
    exit();
}

$Route = $Type = $Change = $Percent = $Reason = $EffectiveDate = "";
$RouteError = $TypeError = $ChangeError = $PercentError = $ReasonError = $DateError = "";
$Message = "";

$db = new Database();

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Route = trim($_POST["Route"] ?? "");
    $Type = $_POST["Type"] ?? "";
    $Change = $_POST["Change"] ?? "";
    $Percent = trim($_POST["Percent"] ?? "");
    $Reason = $_POST["Reason"] ?? "";
    $EffectiveDate = $_POST["EffectiveDate"] ?? "";

    $RouteError = validateRoute($Route);
    $TypeError = validateType($Type);
    $ChangeError = validateChange($Change);
    $PercentError = validatePercent($Percent);
    $ReasonError = validateReason($Reason);
    $DateError = validateEffectiveDate($EffectiveDate);

    if($RouteError == "" && $TypeError == "" && $ChangeError == "" && $PercentError == "" && $ReasonError == "" && $DateError == "")
    {
        $Row = $db->getFare((int)$Route);

        if(!$Row)
        {
            $RouteError = "* Selected route was not found";
        }
        else
        {
            $Old = $Type == "AC" ? (int)$Row["ac_fare"] : (int)$Row["non_ac_fare"];
            $New = calculateFare($Old, $Change, (int)$Percent);

            $RouteName = $Row["route"] . " - " . $Row["destination"];

            if($db->updateFare((int)$Route, $Type, $New, $EffectiveDate) && $db->addFareChange($EffectiveDate, $RouteName, $Type, $Old, $New, $Reason))
            {
                $Message = $RouteName . " " . $Type . " fare changes from Tk " . $Old . " to Tk " . $New . " (" . $Change . " by " . $Percent . "%) from " . $EffectiveDate . ". Reason: " . $Reason . ".";
                $Route = $Type = $Change = $Percent = $Reason = $EffectiveDate = "";
            }
            else
            {
                $RouteError = "* Update failed. Please try again";
            }
        }
    }
}

$Fares = $db->getAllFares();
$Changes = $db->getFareChanges();

$LastUpdated = "";
foreach($Fares as $Item)
{
    if($Item["last_updated"] > $LastUpdated)
    {
        $LastUpdated = $Item["last_updated"];
    }
}
