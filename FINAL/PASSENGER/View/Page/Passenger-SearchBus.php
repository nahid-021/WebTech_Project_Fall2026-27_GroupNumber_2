
<?php
require_once __DIR__ . "/../../Controller/SearchBusController.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/Passenger-SearchBus.css">
    <script src="../JS/Passenger-CheckSeats.js"></script>
    <title>Search Buses</title>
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
        <h2>Find your preferred Bus</h2>
        <p>Book Bus Tickets from us at Your Best Deal</p>
    </div>


    <div class="bus-section">

        <div class="available-buses">

            <h3>Available Buses</h3>

            <div id="busList">

                <?php

                if(count($Buses) > 0)
                {
                    foreach($Buses as $Bus)
                    {
                        ?>

                        <div class="bus-card">

                            <div class="bus-info">

                                <h4>
                                    Bus Number:
                                    <?php echo htmlspecialchars($Bus["bus_no"]); ?>
                                </h4>

                                <p>
                                    From:
                                    <?php echo htmlspecialchars($Bus["route"]); ?>
                                </p>

                                <p>
                                    To:
                                    <?php echo htmlspecialchars($Bus["destination"]); ?>
                                </p>

                                <p>
                                    Journey Date:
                                    <?php echo date("d M Y", strtotime($Bus["last_updated"])); ?>
                                </p>

                                <p>
                                    Departure Time:
                                    <?php echo date("h:i A", strtotime($Bus["depart_time"])); ?>
                                </p>

                                <p>
                                    Bus Type:
                                    <?php echo htmlspecialchars($Bus["service_type"]); ?>
                                </p>

                                <p>
                                    Seats Available:
                                    <span id="seats-<?php echo htmlspecialchars($Bus["bus_no"]); ?>">
                                        <?php echo htmlspecialchars($Bus["available_seats"]); ?>
                                    </span>
                                </p>

                                <p>
                                    Ticket Price:
                                    <?php echo htmlspecialchars($Bus["ticket_price"]); ?> Taka
                                </p>

                            </div>


                            <form action="Passenger-PaymentPage.php" method="GET">

                                <input
                                    type="hidden"
                                    name="bus_no"
                                    value="<?php echo htmlspecialchars($Bus["bus_no"]); ?>"
                                >

                                <input
                                    type="hidden"
                                    name="date"
                                    value="<?php echo htmlspecialchars($Bus["last_updated"]); ?>"
                                >

                                <button type="submit" class="select-button">
                                    Select Bus
                                </button>

                            </form>

                        </div>

                        <script>
                            CheckSeats(
                                "<?php echo htmlspecialchars($Bus["bus_no"], ENT_QUOTES); ?>",
                                "<?php echo htmlspecialchars($Bus["last_updated"], ENT_QUOTES); ?>",
                                "seats-<?php echo htmlspecialchars($Bus["bus_no"], ENT_QUOTES); ?>"
                            );
                        </script>

                        <?php
                    }
                }
                else
                {
                    echo "<p>No buses available.</p>";
                }

                ?>

            </div>

        </div>

    </div>


    <div class="footer">

        <p class="copyright">&copy; 2026 BusSheba |</p>

        <p class="rights">All Rights Reserved.</p>

    </div>

</body>
</html>
