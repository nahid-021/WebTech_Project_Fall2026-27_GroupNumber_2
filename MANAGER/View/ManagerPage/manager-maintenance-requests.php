

<?php

session_start();

require_once __DIR__ . "/../../MODEL/database.php";

// Check manager login
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["userRole"] ?? "") !== "Manager"
) {
    header("Location: manager-login.php");
    exit();
}

// Get logged-in manager ID
$managerId = (int) $_SESSION["user_id"];

// Fetch requests from database
$stmt = $conn->prepare(
    "SELECT bus, issue, status, created_at
     FROM maintenance_requests
     WHERE manager_id = ?
     ORDER BY created_at DESC"
);

$stmt->bind_param("i", $managerId);
$stmt->execute();

$requests = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en-US">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="../ManagerDesign/manager-maintenance-requests.css">

    <title>BusSheba - Manager Maintenance Requests</title>

</head>

<body>

    <!-- Navigation -->

    <div class="topnav">

        <a href="manager-dashboard.php" class="logo">
            🚌 BusSheba
        </a>

        <div class="nav-links">

            <a href="manager-dashboard.php">
                Dashboard
            </a>

            <a href="manager-maintenance-requests.php">
                Maintenance Requests
            </a>

            <a href="manager-service-history.php">
                Service History
            </a>

            <a href="manager-spare-parts.php">
                Spare Parts
            </a>

        </div>

        <div class="manager-profile">

            <span class="profile-icon">M</span>

            <div class="profile-info">

                <span class="manager-name">Manager</span>
                <span class="manager-role">Manager</span>

            </div>

        </div>

        <button
            type="button"
            class="signout"
            onclick="window.location.href='../../CONTROLLER/LogoutController.php'">

            Sign out

        </button>

    </div>


    <!-- Main Content -->

    <div class="main-content">

        <?php if (isset($_SESSION["maintenanceSuccess"])): ?>

            <p class="success">
                <?= htmlspecialchars($_SESSION["maintenanceSuccess"]) ?>
            </p>

            <?php unset($_SESSION["maintenanceSuccess"]); ?>

        <?php endif; ?>


        <?php if (isset($_SESSION["maintenanceError"])): ?>

            <p class="error">
                <?= htmlspecialchars($_SESSION["maintenanceError"]) ?>
            </p>

            <?php unset($_SESSION["maintenanceError"]); ?>

        <?php endif; ?>


        <!-- Maintenance Form -->

        <div class="panel">

            <h3>Report a Maintenance Issue</h3>

            <form
                id="maintenanceForm"
                action="../../CONTROLLER/MaintenanceController.php"
                method="POST">

                <div class="form-group">

                    <label for="bus">Bus</label>

                    <select id="bus" name="bus" required>

                        <option value="">— Select a bus —</option>

                        <option value="Green Line (DHAKA-BA-1234)">
                            Green Line (DHAKA-BA-1234)
                        </option>

                        <option value="Hanif Enterprise (DHAKA-BA-2001)">
                            Hanif Enterprise (DHAKA-BA-2001)
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label for="issue">Issue Description</label>

                    <textarea
                        id="issue"
                        name="issue"
                        rows="4"
                        minlength="5"
                        maxlength="2000"
                        required
                    ></textarea>

                </div>


                <button type="submit" class="submit-btn">
                    Submit Request
                </button>

            </form>

        </div>


        <!-- Maintenance Request Table -->

        <div class="panel">

            <h3>My Maintenance Requests</h3>

            <div class="search-box">

                <input
                    type="text"
                    id="searchRequest"
                    placeholder="Search by issue or bus number..."
                >

                <button
                    type="button"
                    class="search-btn"
                    id="searchBtn">

                    Search

                </button>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>Bus</th>
                        <th>Issue</th>
                        <th>Status</th>
                        <th>Reported</th>
                        <th>Action</th>

                    </tr>

                </thead>


                <tbody id="requestTable">

                    <?php if ($requests->num_rows > 0): ?>

                        <?php while ($row = $requests->fetch_assoc()): ?>

                            <?php
                            $statusClass = strtolower($row["status"]);
                            ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($row["bus"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["issue"]) ?>
                                </td>

                                <td>

                                    <span class="status <?= htmlspecialchars($statusClass) ?>">

                                        <?= htmlspecialchars($row["status"]) ?>

                                    </span>

                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        date(
                                            "Y-m-d H:i",
                                            strtotime($row["created_at"])
                                        )
                                    ) ?>
                                </td>

                                <td class="action">
                                    —
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="empty">
                                No maintenance requests found.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- Footer -->

    <div class="footer">

        <h3>BusSheba</h3>

        <p>
            Online bus ticket booking and travel management system.
        </p>

        <div class="footer-links">

            <a href="manager-dashboard.php">Home</a>

            <a href="manager-service-history.php">Services</a>

            <a href="manager-spare-parts.php">Spare Parts</a>

        </div>

        <p>
            © 2026 BusSheba — All rights reserved.
        </p>

    </div>


    <?php $stmt->close(); ?>


    <!-- Search Functionality -->

    <script>

        function searchRequests() {

            const searchValue = document
                .getElementById("searchRequest")
                .value
                .toLowerCase()
                .trim();

            const rows = document.querySelectorAll(
                "#requestTable tr"
            );

            rows.forEach(function(row) {

                const rowText = row.innerText.toLowerCase();

                row.style.display =
                    rowText.includes(searchValue) ? "" : "none";

            });

        }

        document
            .getElementById("searchBtn")
            .addEventListener("click", searchRequests);

        document
            .getElementById("searchRequest")
            .addEventListener("keyup", searchRequests);

    </script>

</body>

</html>


