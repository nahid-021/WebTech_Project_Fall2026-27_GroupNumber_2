<?php
require_once __DIR__ ."/../../Controller/SafetyReportsController.php";
?>





<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel = "stylesheet" href="../DriverDesign/driver.css">
        <title>BusSheba-Safety Report</title>
        
         
    </head>

    <body>
        <div class="topnav">
          <div class = "BUSNames">
            <img src="../../Asset/logo.png" class="logo">
            BusSheba
            </div>
            <a href="dashboard.html" >Dashboard</a>
            <a href="avaibalityStatus.php">Availability Status</a>
            <a href="SafetyReports.php" class = "active">Safety Reports</a>
            <a href="TripHistory.html">Trip History</a>
            <a href="PassengerVerify.html">Passenger Verify</a>

            <a href="Login.php" class="signout">Sign Out</a>
        </div>
        


<div class="SafetyReports">

    <div class="safety-cards">

        <h2>Submit a Safety Report</h2>

        <form method="post" action="" novalidate>

            <div class="form-row">

                <div class="form-group">

                    <label for="reportDate">Report Date</label>

                    <input
                        type="date"
                        id="reportDate"
                        name="reportDate"
                        value="<?php echo htmlspecialchars($ReportDate); ?>"
                    >

                    <p class="error-msg">
                        <?php echo $DateError; ?>
                    </p>

                </div>


                <div class="form-group">

                    <label for="type">Report Type</label>

                    <select id="type" name="type">

                        <option value="">Select Report Type</option>

                        <option value="Accident"
                        <?php if ($ReportType == "Accident") echo "selected"; ?>>
                            Accident
                        </option>

                        <option value="Breakdown"
                        <?php if ($ReportType == "Breakdown") echo "selected"; ?>>
                            Breakdown
                        </option>

                        <option value="Fire/Emergency"
                        <?php if ($ReportType == "Fire/Emergency") echo "selected"; ?>>
                            Fire / Emergency
                        </option>

                        <option value="Passenger Incident"
                        <?php if ($ReportType == "Passenger Incident") echo "selected"; ?>>
                            Passenger Incident
                        </option>

                        <option value="Road Hazard"
                        <?php if ($ReportType == "Road Hazard") echo "selected"; ?>>
                            Road Hazard
                        </option>

                        <option value="Maintenance Required"
                        <?php if ($ReportType == "Maintenance Required") echo "selected"; ?>>
                            Maintenance Required
                        </option>

                        <option value="Other"
                        <?php if ($ReportType == "Other") echo "selected"; ?>>
                            Other
                        </option>

                    </select>

                    <p class="error-msg">
                        <?php echo $TypeError; ?>
                    </p>

                </div>

            </div>


            <!-- DESCRIPTION -->

            <div class="form-group">

                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Describe the safety issue"
                ><?php echo htmlspecialchars($Description); ?></textarea>

                <p class="error-msg">
                    <?php echo $DescError; ?>
                </p>

            </div>


            <!-- SAFETY ISSUES -->

            <div class="form-group">

                <label>Safety Issue</label>

                <div class="issue-options">

                    <label>
                        <input
                            type="checkbox"
                            name="issues[]"
                            value="Brake Problem"
                            <?php if (in_array("Brake Problem", $Issues, true)) echo "checked"; ?>
                        >
                        Brake Problem
                    </label>


                    <label>
                        <input
                            type="checkbox"
                            name="issues[]"
                            value="Engine Problem"
                            <?php if (in_array("Engine Problem", $Issues, true)) echo "checked"; ?>
                        >
                        Engine Problem
                    </label>


                    <label>
                        <input
                            type="checkbox"
                            name="issues[]"
                            value="Tire Problem"
                            <?php if (in_array("Tire Problem", $Issues, true)) echo "checked"; ?>
                        >
                        Tire Problem
                    </label>


                    <label>
                        <input
                            type="checkbox"
                            name="issues[]"
                            value="Light Problem"
                            <?php if (in_array("Light Problem", $Issues, true)) echo "checked"; ?>
                        >
                        Light Problem
                    </label>


                    <label>
                        <input
                            type="checkbox"
                            name="issues[]"
                            value="Steering Problem"
                            <?php if (in_array("Steering Problem", $Issues, true)) echo "checked"; ?>
                        >
                        Steering Problem
                    </label>


                    <label>
                        <input
                            type="checkbox"
                            name="issues[]"
                            value="Other"
                            <?php if (in_array("Other", $Issues, true)) echo "checked"; ?>
                        >
                        Other
                    </label>

                </div>

                <p class="error-msg">
                    <?php echo $IssueError; ?>
                </p>

            </div>


            <!-- SUBMIT BUTTON -->

            <button type="submit" class="submit-button">
                Submit Report
            </button>

            <p class="error-msg">
                <?php echo htmlspecialchars($Message); ?>
            </p>

        </form>

    </div>

</div>


<!-- ================= DRIVER REPORT TABLE ================= -->

<div class="container-card">

    <h2>Driver Report</h2>

    <div class="table-wrap">

        <table class="data-table" id="ReportTable">

            <tr>
                <td>Date</td>
                <td>Report Type</td>
                <td>Description</td>
                <td>Safety Issue</td>
                <td>Action</td>
            </tr>


            <?php if (!empty($ReportList)) { ?>

                <?php foreach ($ReportList as $report) { ?>

                    <tr>

                        <td>
                            <?php
                            echo htmlspecialchars($report["report_date"]);
                            ?>
                        </td>


                        <td>
                            <?php
                            echo htmlspecialchars($report["report_type"]);
                            ?>
                        </td>


                        <td>
                            <?php
                            echo htmlspecialchars($report["description"]);
                            ?>
                        </td>


                        <td>
                            <?php
                            echo htmlspecialchars($report["safety_issues"]);
                            ?>
                        </td>


                        <td>

                            <form
                                method="post"
                                action=""
                                onsubmit="return confirm('Are you sure you want to delete this report?');"
                            >

                                <input
                                    type="hidden"
                                    name="delete_id"
                                    value="<?php echo (int)$report["report_id"]; ?>"
                                >

                                <button type="submit">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5">
                        No Safety Reports Available
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>




<div class="bus-sheba">

    <h2>BusSheba</h2>

    <p>Safe Journeys, On-time trips, Happy passengers.</p>

    <p>Check Your Bus Before Every Trip And Drive Safe</p>

</div>


<footer class="site-footer">

    <p>2026 BusSheba. All Rights Reserved.</p>

</footer>

</body>

</html>

           