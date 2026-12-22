<?php

require_once __DIR__ . "/../Model/db.php";

header("Content-Type: application/json");

if(isset($_POST["bus_no"]) && isset($_POST["date"]))
{
    $BusNo = trim($_POST["bus_no"]);
    $Date = trim($_POST["date"]);

    $db = new Database();

    $Bus = $db->getAvailableSeats($BusNo, $Date);

    if($Bus)
    {
        echo json_encode($Bus);
    }
    else
    {
        echo json_encode(array(
            "available_seats" => null,
            "message" => "Bus not found"
        ));
    }
}
else
{
    echo json_encode(array(
        "message" => "Invalid request"
    ));
}

?>