

<?php

session_start();

require_once __DIR__ . "/../../MODEL/database.php";

// Check Manager login
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["userRole"] ?? "") !== "Manager"
) {
    header("Location: manager-login.php");
    exit();
}

$managerId = (int) $_SESSION["user_id"];

// Fetch available spare parts for this manager
$partsStmt = $conn->prepare(
    "SELECT id, part_name, stock_quantity, unit_price
     FROM spare_parts
     WHERE manager_id = ?
     AND stock_quantity > 0
     ORDER BY part_name ASC"
);

$partsStmt->bind_param("i", $managerId);
$partsStmt->execute();

$partsResult = $partsStmt->get_result();

$availableParts = [];

while ($part = $partsResult->fetch_assoc()) {
    $availableParts[] = $part;
}

$partsStmt->close();

// Fetch service history with used parts
$historyStmt = $conn->prepare(
    "SELECT
        sh.id,
        sh.bus,
        sh.service_date,
        sh.cost,
        sh.work_done,
        sh.created_at,
        GROUP_CONCAT(
            CONCAT(p.part_name, ' (', sp.quantity, ')')
            ORDER BY p.part_name
            SEPARATOR ', '
        ) AS parts_used

     FROM service_history sh

     LEFT JOIN service_parts sp
        ON sh.id = sp.service_id

     LEFT JOIN spare_parts p
        ON sp.part_id = p.id

     WHERE sh.manager_id = ?

     GROUP BY sh.id

     ORDER BY sh.service_date DESC, sh.id DESC"
);

$historyStmt->bind_param("i", $managerId);
$historyStmt->execute();

$services = $historyStmt->get_result();

?>

<!DOCTYPE html>
<html lang="en-US">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="../ManagerDesign/manager-service-history.css">

    <title>BusSheba Manager Service History</title>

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

            <a href="manager-spare-parts.php">
                Parts
            </a>

            <a href="manager-maintenance-requests.php">
                Requests
            </a>

            <a href="manager-service-history.php" class="active">
                Services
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

        <?php if (isset($_SESSION["serviceSuccess"])): ?>

            <p class="success">
                <?= htmlspecialchars($_SESSION["serviceSuccess"]) ?>
            </p>

            <?php unset($_SESSION["serviceSuccess"]); ?>

        <?php endif; ?>


        <?php if (isset($_SESSION["serviceError"])): ?>

            <p class="error">
                <?= htmlspecialchars($_SESSION["serviceError"]) ?>
            </p>

            <?php unset($_SESSION["serviceError"]); ?>

        <?php endif; ?>


        <!-- Add Service Record -->

        <div class="panel">

            <h3>Add Service Record</h3>

            <form
                id="serviceForm"
                action="../../CONTROLLER/ServiceHistoryController.php"
                method="POST"
            >

                <div class="form-row">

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

                        <label for="serviceDate">Service Date</label>

                        <input
                            type="date"
                            id="serviceDate"
                            name="serviceDate"
                            max="<?= date('Y-m-d') ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="cost">Cost (৳)</label>

                        <input
                            type="number"
                            id="cost"
                            name="cost"
                            placeholder="0"
                            min="0"
                            max="99999999.99"
                            step="0.01"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label for="workDone">Work Done</label>

                    <textarea
                        id="workDone"
                        name="workDone"
                        rows="4"
                        minlength="5"
                        maxlength="5000"
                        required
                    ></textarea>

                </div>


                <!-- Parts Used -->

                <div class="form-group">

                    <label>Parts Used (optional, up to 3)</label>

                    <?php for ($i = 1; $i <= 3; $i++): ?>

                        <div class="parts-row">

                            <select name="part<?= $i ?>">

                                <option value="">
                                    — No part —
                                </option>

                                <?php foreach ($availableParts as $part): ?>

                                    <option value="<?= (int) $part["id"] ?>">

                                        <?= htmlspecialchars($part["part_name"]) ?>
                                        (Stock: <?= (int) $part["stock_quantity"] ?>)

                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <input
                                type="number"
                                name="quantity<?= $i ?>"
                                placeholder="Quantity used"
                                min="1"
                                step="1"
                            >

                        </div>

                    <?php endfor; ?>

                    <?php if (empty($availableParts)): ?>

                        <p class="empty">
                            No spare parts are currently available in your inventory.
                        </p>

                    <?php endif; ?>

                </div>


                <button type="submit" class="submit-btn">

                    Add Service Record

                </button>

            </form>

        </div>


        <!-- Service History Table -->

        <div class="panel">

            <h3>Service History</h3>

            <div class="search-box">

                <input
                    type="text"
                    id="searchService"
                    placeholder="Search by work done or bus number..."
                >

                <button
                    type="button"
                    class="search-btn"
                    id="searchBtn"
                >
                    Search
                </button>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>Bus</th>

                        <th>Date</th>

                        <th>Work Done</th>

                        <th>Parts Used</th>

                        <th>Cost</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody id="serviceTable">

                    <?php if ($services->num_rows > 0): ?>

                        <?php while ($row = $services->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($row["bus"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["service_date"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["work_done"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $row["parts_used"] ?? "No parts used"
                                    ) ?>
                                </td>

                                <td>
                                    ৳<?= number_format((float) $row["cost"], 2) ?>
                                </td>

                                <td class="action">
                                    —
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6" class="empty">
                                No service records found.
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

            <a href="manager-dashboard.php">Dashboard</a>

            <a href="manager-spare-parts.php">Spare Parts</a>

            <a href="manager-service-history.php">Services</a>

        </div>

        <p>
            © 2026 BusSheba — All rights reserved.
        </p>

    </div>


    <?php

    $historyStmt->close();

    ?>


    <!-- Search Functionality -->

    <script>

        function searchServices() {

            const searchValue = document
                .getElementById("searchService")
                .value
                .toLowerCase()
                .trim();

            const rows = document.querySelectorAll(
                "#serviceTable tr"
            );

            rows.forEach(function(row) {

                const rowText = row.innerText.toLowerCase();

                row.style.display =
                    rowText.includes(searchValue) ? "" : "none";

            });

        }

        document
            .getElementById("searchBtn")
            .addEventListener("click", searchServices);

        document
            .getElementById("searchService")
            .addEventListener("keyup", searchServices);

    </script>

</body>

</html>

