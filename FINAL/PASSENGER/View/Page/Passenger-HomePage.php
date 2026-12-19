
<?php

require_once __DIR__ . "/../../Controller/HomePageController.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/Passenger-HomePage.css">
    <title>Passenger Home Page</title>
</head>
<body>

    <div class="topnav">
        <a href="" class="logo">
            <img src="../../Assets/logo.jpg" alt="">
        </a>
        <a href="Passenger-HomePage.php">Home</a>
        <a href="Passenger-SearchBus.php">Search Buses</a>
        <a href="Passenger-PreviousBookings.html">Previous Bookings</a>
        <a href="Passenger-BusRatings.php">Bus Ratings</a>
        <a href="Passenger-Reviews.php">Reviews</a>

        <a href="../../Controller/LogoutController.php" class="signout">
            Sign Out
        </a>
    </div>

    <div class="hero">
        <h1>Book Your Bus Tickets</h1>
        <p>Compare prices from multiple bus operators and find the best deals</p>

        <form action="Passenger-SearchBus.php" method="GET">

            <div class="search-box">

                <div>
                    <label for="from">From</label>
                    <input type="text" id="from" name="from"
                        placeholder="Origin city" required>
                </div>

                <div>
                    <label for="to">To</label>
                    <input type="text" id="to" name="to"
                        placeholder="Destination city" required>
                </div>

                <div>
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" required>
                </div>

                <button type="submit">Search Buses</button>

            </div>

        </form>
    </div>

    <div class="features">
        <h2>Why Choose BusSheba?</h2>

        <div class="feature-container">

            <div>
                <h4>Secure Payments</h4>
                <p>Safe and encrypted payment processing</p>
            </div>

            <div>
                <h4>Multiple Operators</h4>
                <p>Compare and choose from various bus companies</p>
            </div>

            <div>
                <h4>Instant Booking</h4>
                <p>Get your tickets instantly via email & SMS</p>
            </div>

            <div>
                <h4>Best Prices</h4>
                <p>Find the most competitive fares</p>
            </div>

        </div>
    </div>

    <div class="footer">
        <p class="copyright">&copy; 2026 BusSheba |</p>
        <p class="rights">All Rights Reserved.</p>
    </div>

</body>
</html>
