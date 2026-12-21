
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
        <a href="Passenger-PreviousBookings.php">Previous Bookings</a>
        <a href="Passenger-BusRatings.php">Bus Ratings</a>
        <a href="Passenger-Reviews.php">Reviews</a>

        
        <a href="../../Controller/LogoutController.php" class="signout">Sign Out</a>
        <a href="Passenger-EditProfile.php" class="edit-profile">Edit Profile</a>
    </div>

    
<div class="main">
    <h1>Book Your Bus Tickets</h1>
    <p>Compare prices from multiple bus operators and find the best deals</p>

    <form class="search-form" action="" method="GET">

        <div class="form-group">
            <label for="from">From</label>
            <input class="search-input" type="text" id="from"
                name="from" placeholder="Origin city"
                value="<?php echo htmlspecialchars($From); ?>">

            <p id="fromError" class="error">
                <?php echo $FromError; ?>
            </p>
        </div>

        <div class="form-group">
            <label for="to">To</label>
            <input class="search-input" type="text" id="to"
                name="to" placeholder="Destination city"
                value="<?php echo htmlspecialchars($To); ?>">

            <p id="toError" class="error">
                <?php echo $ToError; ?>
            </p>
        </div>

        <div class="form-group">
            <label for="date">Date</label>
            <input class="search-input" type="date" id="date"
                name="date"
                value="<?php echo htmlspecialchars($Date); ?>">

            <p id="dateError" class="error">
                <?php echo $DateError; ?>
            </p>
        </div>

        <div class="search-button">
            <input class="search" type="submit"
                name="search" value="Search Buses">
        </div>

    </form>
</div>

<h2 class="heading2">Why Choose BusSheba?</h2>

<div class="features">

    <div class="feature-list">

        <div class="feature">
            <h3>Secure Payments</h3>
            <p>Safe and encrypted payment processing</p>
        </div>

        <div class="feature">
            <h3>Multiple Operators</h3>
            <p>Compare and choose from various bus companies</p>
        </div>

        <div class="feature">
            <h3>Instant Booking</h3>
            <p>Get your tickets instantly via email & SMS</p>
        </div>

        <div class="feature">
            <h3>Best Prices</h3>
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
