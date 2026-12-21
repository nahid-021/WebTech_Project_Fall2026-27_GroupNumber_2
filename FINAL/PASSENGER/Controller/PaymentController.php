<?php

require_once __DIR__ . "/../Model/db.php";

$Bus = null;
$TicketPrice = 0;

if(isset($_GET["bus_no"]) && isset($_GET["date"]))
{
    $BusNo = trim($_GET["bus_no"]);
    $Date = trim($_GET["date"]);

    $db = new Database();

    $Bus = $db->getBusDetails($BusNo, $Date);

    if($Bus)
    {
        $TicketPrice = $Bus["ticket_price"];
    }
}

?>