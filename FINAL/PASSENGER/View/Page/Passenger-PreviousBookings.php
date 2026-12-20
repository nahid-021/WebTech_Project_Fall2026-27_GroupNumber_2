<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/Passenger-PreviousBookings.css">
    <title>Previous Bookings</title>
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

    <a href="../../Controller/LogoutController.php" class="signout">
        Sign Out
    </a>

    <a href="Passenger-EditProfile.php" class="edit-profile">
        Edit Profile
    </a>

</div>


    <div class="header">
        <h2>My Bookings</h2>
        <p>View Your Booking History</p>
    </div>

<div class="history-section">

        <div class="history-filter">

            <h3>Ticket History</h3>

            <div class="search-box">
                <label for="search">Search</label>
                <input type="text" id="search" name="search" placeholder="Route or bus name">

            </div>

            <div class="sits-box">
                <label for="sits">Sits</label>
                <select id="sits" name="sits">
                    <option>1</option>
                    <option>2</option>
                    <option>3</option>
                    <option>4</option>
                </select>

            </div>

            <input type="button" class="filter-button" value="Filter">

        </div>

        <div class="ticket-history">

        </div>

    </div>

    <div class="footer">
    <p class="copyright">&copy; 2026 BusSheba |</p>
    <p class="rights">All Rights Reserved.</p>
    </div>



</body>
</html>