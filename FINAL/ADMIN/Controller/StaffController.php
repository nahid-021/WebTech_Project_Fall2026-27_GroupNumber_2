<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(empty($_SESSION["logged_in"]))
{
    if(isset($_POST["appAction"]))
    {
        echo "* Please log in again";
        exit();
    }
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

function yearsText(int $Years): string
{
    if($Years == 1)
    {
        return "1 year";
    }
    return $Years . " years";
}

if(isset($_POST["appAction"]))
{
    $Action = $_POST["appAction"];
    $Id = (int)($_POST["Id"] ?? 0);

    if($Action != "Approved" && $Action != "Rejected")
    {
        echo "* Invalid action";
        exit();
    }

    $db = new Database();
    $App = $db->getApplication($Id);

    if(!$App)
    {
        echo "* Application not found";
        exit();
    }
    if($App["status"] != "Pending")
    {
        echo "* This application was already processed";
        exit();
    }
    if(!$db->updateApplicationStatus($Id, $Action))
    {
        echo "* Update failed. Please try again";
        exit();
    }

    $Name = htmlspecialchars($App["applicant"]);
    if($Action == "Approved")
    {
        echo $Name . "'s application has been approved. Login details will be sent to the applicant.";
    }
    else
    {
        echo $Name . "'s application has been rejected.";
    }
    exit();
}

$db = new Database();
$StaffList = $db->getAllStaff();
$Applications = $db->getAllApplications();

$DriverCount = 0;
$ConductorCount = 0;
$AvailableCount = 0;
$LeaveCount = 0;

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
    if($Member["status"] == "On Leave")
    {
        $LeaveCount++;
    }
}
