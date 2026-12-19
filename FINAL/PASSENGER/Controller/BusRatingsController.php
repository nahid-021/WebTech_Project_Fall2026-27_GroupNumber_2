
<?php

require_once __DIR__ . "/../Model/db.php";


// Initialize Variables

$Ratings = [];


// Fetch Reviews from Database

$db = new Database();

$Ratings = $db->getReviews();

?>
