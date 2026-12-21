
<?php

require_once __DIR__ . "/../Model/db.php";

// Initialize Variables

$From = "";
$To = "";
$Date = "";

$Buses = [];

$SearchSubmitted = false;


// Check Search Submission

if(($_SERVER["REQUEST_METHOD"] ?? "") == "GET" &&
   (isset($_GET["from"]) || isset($_GET["to"]) || isset($_GET["date"])))
{
    $SearchSubmitted = true;

    $From = trim($_GET["from"] ?? "");
    $To = trim($_GET["to"] ?? "");
    $Date = trim($_GET["date"] ?? "");

    if($From != "" && $To != "" && $Date != "")
    {
        $db = new Database();

        $Buses = $db->searchBuses($From, $To, $Date);
    }
}

?>
