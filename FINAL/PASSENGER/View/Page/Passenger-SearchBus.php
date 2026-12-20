<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/Passenger-SearchBus.css">
    <title>Search Buses</title>
</head>
<body>
    <div class="topnav">
    <a href="" class="logo">
        <img src="../Assets/logo.jpg" alt="">
    </a>
    <a href="Passenger-HomePage.php">Home</a>
    <a href="Passenger-SearchBus.php">Search Buses</a>
    <a href="Passenger-PreviousBookings.php">Previous Bookings</a>
    <a href="Passenger-BusRatings.php">Bus Ratings</a>
    <a href="Passenger-Reviews.php">Reviews</a>


    <a href="Passenger-EditProfile.php" class="edit-profile">Edit Profile</a>
    <a href="../../Controller/LogoutController.php" class="signout"> Sign Out </a>

</div>

    <div class="header">
        <h2>Find your preffered Bus</h2>
        <p>Book Bus Tickets from us at Your Best Deal</p>
    </div>


<div class="bus-section">

    <div class="filter">

        <h3>Filters: </h3>

        <h4>Bus Type</h4>

        <input type="radio" id="all" name="bustype" value="all" checked onchange="filterBuses()">
        <label for="all">All</label>
        <br><br>

        <input type="radio" id="ac" name="bustype" value="AC" onchange="filterBuses()">
        <label for="ac">AC</label>
        <br><br>

        <input type="radio" id="nonac" name="bustype" value="Non-AC" onchange="filterBuses()">
        <label for="nonac">Non-AC</label>


    </div>

<div class="available-buses">

        <h3>Available Buses</h3>
    <div id="busList"></div>

    </div>


</div>

<div class="footer">
    <p class="copyright">&copy; 2026 BusSheba |</p>
    <p class="rights">All Rights Reserved.</p>
</div>
<script src="../JS/Passenger-SearchBus.js"></script>
</body>
</html>