



<?php

session_start();

require_once __DIR__ . "/../MODEL/database.php";


// Check manager login
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["userRole"] ?? "") !== "Manager"
) {
    header("Location: ../View/ManagerPage/manager-login.php");
    exit();
}


// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../View/ManagerPage/manager-maintenance-requests.php");
    exit();
}


$manager_id = (int) $_SESSION["user_id"];

$bus = trim($_POST["bus"] ?? "");
$issue = trim($_POST["issue"] ?? "");


// Validate empty fields
if ($bus === "" || $issue === "") {

    $_SESSION["maintenanceError"] = "All fields are required.";

    header("Location: ../View/ManagerPage/manager-maintenance-requests.php");
    exit();
}


// Validate bus
$allowedBuses = [
    "Green Line (DHAKA-BA-1234)",
    "Hanif Enterprise (DHAKA-BA-2001)"
];

if (!in_array($bus, $allowedBuses, true)) {

    $_SESSION["maintenanceError"] = "Invalid bus selected.";

    header("Location: ../View/ManagerPage/manager-maintenance-requests.php");
    exit();
}


// Validate issue
if (strlen($issue) < 5 || strlen($issue) > 2000) {

    $_SESSION["maintenanceError"] =
        "Issue description must contain 5-2000 characters.";

    header("Location: ../View/ManagerPage/manager-maintenance-requests.php");
    exit();
}


// Insert into database
try {

    $stmt = $conn->prepare(
        "INSERT INTO maintenance_requests
        (manager_id, bus, issue, status)
        VALUES (?, ?, ?, 'Pending')"
    );

    $stmt->bind_param(
        "iss",
        $manager_id,
        $bus,
        $issue
    );

    $stmt->execute();

    $_SESSION["maintenanceSuccess"] =
        "Maintenance request submitted successfully!";

    $stmt->close();

} catch (mysqli_sql_exception $e) {

    $_SESSION["maintenanceError"] =
        "Database Error: " . $e->getMessage();

}


header("Location: ../View/ManagerPage/manager-maintenance-requests.php");
exit();

?>


