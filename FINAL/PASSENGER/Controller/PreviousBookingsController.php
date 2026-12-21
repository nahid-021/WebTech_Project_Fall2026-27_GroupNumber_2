
<?php

require_once __DIR__ . "/../Model/db.php";

$Bookings = [];

$db = new Database();

$Bookings = $db->getBookings();

?>
