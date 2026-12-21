<?php

require_once __DIR__ . "/../Model/db.php";

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

if(
    !isset($_SESSION["driver_loged_in"]) ||
    $_SESSION["driver_loged_in"] !== true ||
    empty($_SESSION["driver_id"])
)
{
    header("Location: Login.php");
    exit();
}

$driverId = (int) $_SESSION["driver_id"];

$db = new Database();


$BusList = $db->getBusInformation();

$TotalBuses = count($BusList);

$ActiveBuses = 0;

$MaintenanceBuses = 0;

$WorkshopBuses = 0;


foreach($BusList as $bus)
{
    if($bus["status"] == "Active")
    {
        $ActiveBuses++;
    }

    if($bus["status"] == "Maintenance Due")
    {
        $MaintenanceBuses++;
    }

    
}

?>