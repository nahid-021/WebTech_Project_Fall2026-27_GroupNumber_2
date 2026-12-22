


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

// Get logged-in Manager ID
$managerId = (int) $_SESSION["user_id"];

// Fetch spare parts from database
$stmt = $conn->prepare(
    "SELECT id, part_name, stock_quantity, unit_price, updated_at
     FROM spare_parts
     WHERE manager_id = ?
     ORDER BY updated_at DESC"
);

$stmt->bind_param("i", $managerId);
$stmt->execute();

$parts = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en-US">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="../ManagerDesign/manager-spare-parts.css">

    <title>BusSheba - Manager Spare Parts</title>

</head>

<body>


    <!-- Navigation -->

    <div class="topnav">

        <a href="" class="logo">🚌 BusSheba</a>

        <div class="nav-links">

            <a href="manager-dashboard.php">
                Dashboard
            </a>

            <a href="manager-spare-parts.php" class="active">
                Parts
            </a>

            <a href="manager-maintenance-requests.php">
                Requests
            </a>

            <a href="manager-service-history.php">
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


        <!-- Success Message -->

        <?php if (isset($_SESSION["partSuccess"])): ?>

            <p class="success">

                <?= htmlspecialchars($_SESSION["partSuccess"]) ?>

            </p>

            <?php unset($_SESSION["partSuccess"]); ?>

        <?php endif; ?>


        <!-- Error Message -->

        <?php if (isset($_SESSION["partError"])): ?>

            <p class="error">

                <?= htmlspecialchars($_SESSION["partError"]) ?>

            </p>

            <?php unset($_SESSION["partError"]); ?>

        <?php endif; ?>



        <!-- Add Spare Part -->

        <div class="panel">

            <h3>Add Spare Part</h3>


            <form
                id="partForm"
                action="../../CONTROLLER/SparePartsController.php"
                method="POST"
            >


                <div class="form-row">


                    <div class="form-group">

                        <label for="partName">
                            Part Name
                        </label>

                        <input
                            type="text"
                            id="partName"
                            name="partName"
                            maxlength="100"
                            required
                        >

                    </div>



                    <div class="form-group">

                        <label for="stock">
                            Stock Quantity
                        </label>

                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            min="0"
                            step="1"
                            value="0"
                            required
                        >

                    </div>



                    <div class="form-group">

                        <label for="price">
                            Unit Price (৳)
                        </label>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            min="0"
                            max="99999999.99"
                            step="0.01"
                            value="0"
                            required
                        >

                    </div>


                </div>


                <button type="submit" class="submit-btn">

                    Add Part

                </button>


            </form>

        </div>



        <!-- All Spare Parts -->

        <div class="panel">

            <h3>All Spare Parts</h3>


            <!-- Search -->

            <div class="search-box">

                <input
                    type="text"
                    id="searchPart"
                    placeholder="Search by part name..."
                >

                <button
                    type="button"
                    class="search-btn"
                    id="searchBtn"
                >

                    Search

                </button>

            </div>



            <!-- Spare Parts Table -->

            <table>

                <thead>

                    <tr>

                        <th>Part Name</th>

                        <th>Stock</th>

                        <th>Unit Price</th>

                        <th>Last Updated</th>

                        <th>Action</th>

                    </tr>

                </thead>



                <tbody id="partsTable">


                    <?php if ($parts->num_rows > 0): ?>


                        <?php while ($row = $parts->fetch_assoc()): ?>


                            <tr>


                                <td>

                                    <?= htmlspecialchars($row["part_name"]) ?>

                                </td>


                                <td>

                                    <?= (int) $row["stock_quantity"] ?>

                                </td>


                                <td>

                                    ৳<?= number_format(
                                        (float) $row["unit_price"],
                                        2
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        date(
                                            "Y-m-d H:i",
                                            strtotime($row["updated_at"])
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

                                No spare parts found.

                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>

            </table>


            <p id="emptyMsg" class="empty"></p>


        </div>


    </div>



    <!-- Footer -->

    <div class="footer">

        <h3>BusSheba</h3>

        <p>

            Online bus ticket booking and travel management system.

        </p>


        <div class="footer-links">

            <a href="">Home</a>

            <a href="">Bus Ratings</a>

            <a href="">Contact</a>

        </div>


        <p>

            © 2026 BusSheba — All rights reserved.

        </p>

    </div>



    <?php

    $stmt->close();

    ?>



    <!-- Search Functionality -->

    <script>

        function searchParts() {

            const searchValue = document
                .getElementById("searchPart")
                .value
                .toLowerCase()
                .trim();

            const rows = document.querySelectorAll(
                "#partsTable tr"
            );

            rows.forEach(function(row) {

                const rowText = row.innerText.toLowerCase();

                row.style.display =
                    rowText.includes(searchValue) ? "" : "none";

            });

        }


        document
            .getElementById("searchBtn")
            .addEventListener("click", searchParts);


        document
            .getElementById("searchPart")
            .addEventListener("keyup", searchParts);

    </script>


</body>

</html>


