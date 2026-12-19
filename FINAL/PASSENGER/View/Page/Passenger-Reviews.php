
<?php

require_once __DIR__ . "/../../Controller/ReviewsController.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/Passenger-Reviews.css">
    <script src="../JS/Passenger-Reviews.js"></script>
    <title>Passenger Reviews</title>
</head>

<body>

<div class="topnav">

    <a href="" class="logo">
        <img src="../../Assets/logo.jpg" alt="BusSheba Logo">
    </a>

    <a href="Passenger-HomePage.html">Home</a>
    <a href="Passenger-SearchBus.html">Search Buses</a>
    <a href="Passenger-PreviousBookings.html">Previous Bookings</a>
    <a href="Passenger-BusRatings.html">Bus Ratings</a>
    <a href="Passenger-Reviews.php">Reviews</a>

    <a href="../../Controller/LogoutController.php" class="signout">
        Sign Out
    </a>

</div>


    <div class="header">

        <h2>My Reviews</h2>

        <p>Share feedback on your completed trips</p>

    </div>


    <div class="review-section">

        <h3>Give Review</h3>

        <form method="post" action="" onsubmit="return collect_data()" novalidate>

            <div class="review-details">

                <div class="bus-operator">

                    <label for="operator">Bus Operator</label>

                    <select id="operator" name="operator">

                        <option value="">Select Bus Operator</option>

                        <option value="Green Line Paribahan"
                            <?php if ($Operator == "Green Line Paribahan") echo "selected"; ?>>
                            Green Line Paribahan
                        </option>

                        <option value="Hanif Enterprise"
                            <?php if ($Operator == "Hanif Enterprise") echo "selected"; ?>>
                            Hanif Enterprise
                        </option>

                        <option value="Shohagh Paribahan"
                            <?php if ($Operator == "Shohagh Paribahan") echo "selected"; ?>>
                            Shohagh Paribahan
                        </option>

                        <option value="Shyamoli Paribahan"
                            <?php if ($Operator == "Shyamoli Paribahan") echo "selected"; ?>>
                            Shyamoli Paribahan
                        </option>

                    </select>

                    <p id="operatorError" class="error"></p>

                    <span class="error">
                        <?php echo $OperatorError; ?>
                    </span>

                </div>


                <div class="rating">

                    <label for="rating">Rating</label>

                    <select id="rating" name="rating">

                        <option value="5" <?php if ($Rating == "5") echo "selected"; ?>>
                            5 Star
                        </option>

                        <option value="4" <?php if ($Rating == "4") echo "selected"; ?>>
                            4 Star
                        </option>

                        <option value="3" <?php if ($Rating == "3") echo "selected"; ?>>
                            3 Star
                        </option>

                        <option value="2" <?php if ($Rating == "2") echo "selected"; ?>>
                            2 Star
                        </option>

                        <option value="1" <?php if ($Rating == "1") echo "selected"; ?>>
                            1 Star
                        </option>

                    </select>

                    <span class="error">
                        <?php echo $RatingError; ?>
                    </span>

                </div>

            </div>


            <br>

            <label for="comment">Comment</label>

            <textarea id="comment" name="comment"
                placeholder="Enter Your Comment Here..."><?php echo htmlspecialchars($Comment); ?></textarea>

            <p id="commentError" class="error"></p>

            <span class="error">
                <?php echo $CommentError; ?>
            </span>

            <br><br>


            <div class="submit">

                <input type="submit" class="submit-button" value="Submit Review">

            </div>


            <p class="message">
                <?php echo $Message; ?>
            </p>

        </form>

    </div>


    <div class="footer">

        <p class="copyright">&copy; 2026 BusSheba |</p>

        <p class="rights">All Rights Reserved.</p>

    </div>

</body>

</html>
