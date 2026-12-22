
<?php

session_start();

require_once __DIR__ . "/../Model/db.php";

$Bus = null;
$TicketPrice = 0;
$Message = "";

if(empty($_SESSION["loged_in"]))
{
    header("Location: Passenger-LoginPage.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $BusNo = trim($_POST["bus_no"] ?? "");
    $Date = trim($_POST["date"] ?? "");
    $Seats = (int)($_POST["seats"] ?? 0);
    $PaymentMethod = trim($_POST["payment"] ?? "");

    if($PaymentMethod == "")
    {
        $Message = "*Please select a payment method.";
    }
    else if($BusNo != "" && $Date != "" && $Seats >= 1 && $Seats <= 4)
    {
        if($PaymentMethod == "Online Payment" || $PaymentMethod == "Pay at Counter")
        {
            $db = new Database();

            $Bus = $db->getBusDetails($BusNo, $Date);

            if($Bus && $Seats <= (int)$Bus["available_seats"])
            {
                $TicketPrice = $Bus["ticket_price"];
                $TotalPrice = $TicketPrice * $Seats;

                $PassengerName = $_SESSION["name"];

                if($db->createBooking($PassengerName, $BusNo, $Date, $Seats, $TotalPrice))
                {
                    header("Location: /WebTech_Project_Fall2026-27_GroupNumber_2/FINAL/PASSENGER/View/Page/Passenger-MyTicket.php");
                    exit();
                }
                else
                {
                    $Message = "Booking could not be completed.";
                }
            }
            else
            {
                $Message = "Booking could not be completed. Not enough seats available.";
            }
        }
        else
        {
            $Message = "Please select a valid payment method.";
        }
    }
    else
    {
        $Message = "Booking could not be completed.";
    }

    if($Bus == null && $BusNo != "" && $Date != "")
    {
        $db = new Database();
        $Bus = $db->getBusDetails($BusNo, $Date);

        if($Bus)
        {
            $TicketPrice = $Bus["ticket_price"];
        }
    }
}
else if(isset($_GET["bus_no"]) && isset($_GET["date"]))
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
