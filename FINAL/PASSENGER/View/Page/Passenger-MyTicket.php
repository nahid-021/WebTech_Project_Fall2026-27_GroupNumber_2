<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/Passenger-MyTicket.css">
    <title>Your Ticket</title>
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


    <div class="header">
        <h2>Your Ticket</h2>
        <p>Print or Download Your ticket from here</p>
    </div>

    <div class="ticket-section">
        <div class="ticket-details">
            <img src="../../Assets/ticket.jpg" alt="">
        </div>

        <div class="ticket-actions">

            <input type="button" class="print-button" value="Print">
            <input type="button" class="download-button" value="Download as PDF">

        </div>

    </div>

<div class="footer">
    <p class="copyright">&copy; 2026 BusSheba |</p>
    <p class="rights">All Rights Reserved.</p>
</div>

</body>

</html>