
<?php
require_once __DIR__ . "/../../Controller/BusRatingsController.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/Passenger-BusRatings.css">
    <title>Bus Ratings</title>
</head>
<body>

    <div class="topnav">
        <a href="" class="logo">
            <img src="../../Assets/logo.jpg" alt="">
        </a>
        <a href="Passenger-HomePage.php">Home</a>
        <a href="Passenger-SearchBus.php">Search Buses</a>
        <a href="Passenger-PreviousBookings.php">Previous Bookings</a>
        <a href="Passenger-BusRatings.php">Bus Ratings</a>
        <a href="Passenger-Reviews.php">Reviews</a>

        <a href="../../Controller/LogoutController.php" class="signout"> Sign Out </a>
    </div>

    <div class="heading">
        <h2>Bus Company Ratings</h2>
        <p>See how each bus is rated by passengers</p>
    </div>

    <div class="ratings-section">
        <h3>All Bus Ratings</h3>

        <?php
        if(count($Ratings) > 0)
        {
            foreach($Ratings as $Rating)
            {
                echo "<div class='rating-card'>";

                echo "<h4>" . htmlspecialchars($Rating["operator"]) . "</h4>";

                echo "<p>Average Rating: " . htmlspecialchars($Rating["average_rating"]) . " / 5</p>";

                echo "<p>Total Reviews: " . htmlspecialchars($Rating["total_reviews"]) . "</p>";

                echo "</div>";
            }
        }
        else
        {
            echo "<p>No Bus Ratings Available Yet.</p>";
        }
        ?>

    </div>

    <div class="footer">
        <p class="copyright">&copy; 2026 BusSheba |</p>
        <p class="rights">All Rights Reserved.</p>
    </div>

</body>
</html>
