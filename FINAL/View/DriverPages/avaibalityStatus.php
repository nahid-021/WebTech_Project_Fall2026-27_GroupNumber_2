
<?php
require_once __DIR__ . "/../../Controller/AvailabilityStatusController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">

    <link rel="stylesheet" href="../DriverDesign/driver.css">

    <title>BusSheba-Availability Status</title>

</head>

<body>

    <div class="topnav">

        <div class="BUSNames">

            <img src="../../Asset/logo.png" class="logo" alt="BusSheba Logo">

            BusSheba

        </div>

        <a href="dashboard.html">Dashboard</a>

        <a href="avaibalityStatus.php" class="active">Availability Status</a>

        <a href="SafetyReports.php">Safety Reports</a>

        <a href="TripHistory.html">Trip History</a>

        <a href="PassengerVerify.html">Passenger Verify</a>

        <a href="Login.php" class="signout">Sign Out</a>

    </div>


    

    <div class="SafetyReports">

        <div class="safety-cards">

            <h2>Availability Status</h2>

            <form method="post" action="" novalidate>

                <div class="form-row">

                    <div class="form-group">

                        <label for="date">Date</label>

                        <input
                            type="date"
                            id="date"
                            name="date"
                            value="<?php echo htmlspecialchars($Date); ?>"
                        >

                        <p class="error-msg" id="dateError">
                            <?php echo $DateError; ?>
                        </p>

                    </div>


                    <div class="form-group">

                        <label for="status">Status</label>

                        <select id="status" name="status">

                            <option value="">Select Status</option>

                            <option value="Available"
                                <?php if ($Status == "Available") echo "selected"; ?>>
                                Available
                            </option>

                            <option value="On Duty"
                                <?php if ($Status == "On Duty") echo "selected"; ?>>
                                On Duty
                            </option>

                            <option value="On Leave"
                                <?php if ($Status == "On Leave") echo "selected"; ?>>
                                On Leave
                            </option>

                        </select>

                        <p class="error-msg" id="statusError">
                            <?php echo $StatusError; ?>
                        </p>

                    </div>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label>Shift</label>

                        <div class="issue-options">

                            <label>
                                <input
                                    type="radio"
                                    name="shift"
                                    value="Morning"
                                    <?php if ($Shift == "Morning") echo "checked"; ?>
                                >
                                Morning
                            </label>

                            <label>
                                <input
                                    type="radio"
                                    name="shift"
                                    value="Afternoon"
                                    <?php if ($Shift == "Afternoon") echo "checked"; ?>
                                >
                                Afternoon
                            </label>

                            <label>
                                <input
                                    type="radio"
                                    name="shift"
                                    value="Night"
                                    <?php if ($Shift == "Night") echo "checked"; ?>
                                >
                                Night
                            </label>

                        </div>

                        <p class="error-msg" id="shiftError">
                            <?php echo $ShiftError; ?>
                        </p>

                    </div>

                </div>


                <div class="form-group">

                    <label for="note">Note</label>

                    <textarea
                        id="note"
                        name="note"
                        rows="4"
                        placeholder="Write a note here"
                    ><?php echo htmlspecialchars($Note); ?></textarea>

                    <p class="error-msg" id="noteError">
                        <?php echo $NoteError; ?>
                    </p>

                </div>


                <button type="submit" class="submit-button">
                    ADD
                </button>

                <p class="error-msg">
                    <?php echo htmlspecialchars($Message); ?>
                </p>

            </form>

        </div>

    </div>


    <!-- Driver Schedule -->

    <div class="container-card">

        <h2>Driver Schedule</h2>

        <div class="table-wrap">

            <table class="data-table" id="ScheduleTable">

                <tr>
                    <td>Date</td>
                    <td>Status</td>
                    <td>Shift</td>
                    <td>Note</td>
                    <td>Action</td>
                </tr>


                <?php

                if (!empty($ScheduleList)) {

                    foreach ($ScheduleList as $schedule) {

                ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($schedule["schedule_date"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($schedule["status"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($schedule["shift"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($schedule["note"] ?? ""); ?>
                    </td>

                    <td>

                        <form method="post" action=""
                            onsubmit="return confirm('Are you sure you want to delete this schedule?');">

                            <input
                                type="hidden"
                                name="delete_id"
                                value="<?php echo (int)$schedule["availability_id"]; ?>"
                            >

                            <button type="submit">Delete</button>

                        </form>

                    </td>

                </tr>

                <?php

                    }

                } else {

                ?>

                <tr>
                    <td colspan="5">No Schedule Available</td>
                </tr>

                <?php
                }
                ?>

            </table>

        </div>

    </div>


    <div class="bus-sheba">

        <h2>BusSheba</h2>

        <p>Safe Journeys, On-time trips,Happy passengers.</p>

        <p>Check Your Bus Before Every Trip And Drive Safe</p>

    </div>


    <footer class="site-footer">

        <p>2026 BusSheba.All rights Reserved.</p>

    </footer>

</body>
</html>
