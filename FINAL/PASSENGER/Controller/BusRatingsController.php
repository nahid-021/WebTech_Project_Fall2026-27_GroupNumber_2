
<?php

require_once __DIR__ . "/../Model/db.php";




$Ratings = [];




$db = new Database();

$Ratings = $db->getReviews();

?>
