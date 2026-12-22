<?php
require_once __DIR__ . "/../../Controller/PreviousBookingsController.php";
?>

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

        

        
<div class="ticket-history">

    <h3>Booking History</h3>

    <table class="booking-table">

        <tr>
            <th>Passenger Name</th>
            <th>Bus Number</th>
            <th>Journey Date</th>
            <th>Seats</th>
            <th>Total Price</th>
        </tr>

        <?php
        if(count($Bookings) > 0)
        {
            foreach($Bookings as $Booking)
            {
                ?>

                <tr>
                    <td><?php echo htmlspecialchars($Booking["passenger_name"]); ?></td>

                    <td><?php echo htmlspecialchars($Booking["bus_no"]); ?></td>

                    <td><?php echo date("d M Y", strtotime($Booking["journey_date"])); ?></td>

                    <td><?php echo htmlspecialchars($Booking["seats"]); ?></td>

                    <td><?php echo htmlspecialchars($Booking["total_price"]); ?> Taka</td>
                </tr>

                <?php
            }
        }
        else
        {
            echo "<tr><td colspan='5'>No Previous Bookings Found</td></tr>";
        }
        ?>

    </table>

</div>


    </div>

    <div class="footer">
    <p class="copyright">&copy; 2026 BusSheba |</p>
    <p class="rights">All Rights Reserved.</p>
    </div>



</body>
</html>