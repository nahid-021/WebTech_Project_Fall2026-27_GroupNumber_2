
<?php

session_start();

require_once __DIR__ . "/../MODEL/database.php";

// Redirect helper
function serviceRedirect()
{
    header("Location: ../View/ManagerPage/manager-service-history.php");
    exit();
}

// Check Manager login
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["userRole"] ?? "") !== "Manager"
) {
    header("Location: ../View/ManagerPage/manager-login.php");
    exit();
}

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    serviceRedirect();
}

$managerId = (int) $_SESSION["user_id"];

$bus = trim($_POST["bus"] ?? "");
$serviceDate = trim($_POST["serviceDate"] ?? "");
$cost = trim($_POST["cost"] ?? "");
$workDone = trim($_POST["workDone"] ?? "");

// Allowed buses
$allowedBuses = [
    "Green Line (DHAKA-BA-1234)",
    "Hanif Enterprise (DHAKA-BA-2001)"
];

// Validate empty fields
if (
    $bus === "" ||
    $serviceDate === "" ||
    $cost === "" ||
    $workDone === ""
) {
    $_SESSION["serviceError"] = "All required fields must be completed.";
    serviceRedirect();
}

// Validate bus
if (!in_array($bus, $allowedBuses, true)) {
    $_SESSION["serviceError"] = "Invalid bus selected.";
    serviceRedirect();
}

// Validate date
$dateObject = DateTime::createFromFormat("!Y-m-d", $serviceDate);

if (
    !$dateObject ||
    $dateObject->format("Y-m-d") !== $serviceDate ||
    $serviceDate > date("Y-m-d")
) {
    $_SESSION["serviceError"] = "Enter a valid service date. Future dates are not allowed.";
    serviceRedirect();
}

// Validate cost
if (
    !is_numeric($cost) ||
    !is_finite((float) $cost) ||
    (float) $cost < 0 ||
    (float) $cost > 99999999.99
) {
    $_SESSION["serviceError"] = "Enter a valid non-negative service cost.";
    serviceRedirect();
}

// Validate work description
if (strlen($workDone) < 5 || strlen($workDone) > 5000) {
    $_SESSION["serviceError"] = "Work description must contain 5-5000 characters.";
    serviceRedirect();
}

// Collect selected parts and quantities
$requestedParts = [];

for ($i = 1; $i <= 3; $i++) {

    $partId = trim($_POST["part" . $i] ?? "");
    $quantity = trim($_POST["quantity" . $i] ?? "");

    if ($partId === "") {

        if ($quantity !== "") {
            $_SESSION["serviceError"] =
                "Select a spare part before entering its quantity.";
            serviceRedirect();
        }

        continue;
    }

    if (
        !ctype_digit($partId) ||
        (int) $partId <= 0
    ) {
        $_SESSION["serviceError"] = "Invalid spare part selected.";
        serviceRedirect();
    }

    if (
        $quantity === "" ||
        !ctype_digit($quantity) ||
        (int) $quantity <= 0
    ) {
        $_SESSION["serviceError"] = "Enter a valid positive quantity for every selected part.";
        serviceRedirect();
    }

    $partId = (int) $partId;
    $quantity = (int) $quantity;

    // Combine duplicate selections of the same part
    if (!isset($requestedParts[$partId])) {
        $requestedParts[$partId] = 0;
    }

    $requestedParts[$partId] += $quantity;
}

// Sort IDs to keep locking order consistent
ksort($requestedParts);

try {

    // Start database transaction
    $conn->begin_transaction();

    // Check stock and lock selected spare-part records
    $checkedParts = [];

    $checkStmt = $conn->prepare(
        "SELECT part_name, stock_quantity
         FROM spare_parts
         WHERE id = ? AND manager_id = ?
         FOR UPDATE"
    );

    foreach ($requestedParts as $partId => $quantity) {

        $checkStmt->bind_param(
            "ii",
            $partId,
            $managerId
        );

        $checkStmt->execute();

        $result = $checkStmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception("Selected spare part does not belong to your inventory.");
        }

        $part = $result->fetch_assoc();

        if ((int) $part["stock_quantity"] < $quantity) {
            throw new Exception(
                "Insufficient stock for " . $part["part_name"] .
                ". Available stock: " . $part["stock_quantity"]
            );
        }

        $checkedParts[$partId] = [
            "part_name" => $part["part_name"],
            "quantity" => $quantity
        ];
    }

    $checkStmt->close();

    // Insert service history
    $serviceCost = (float) $cost;

    $serviceStmt = $conn->prepare(
        "INSERT INTO service_history
        (manager_id, bus, service_date, cost, work_done)
        VALUES (?, ?, ?, ?, ?)"
    );

    $serviceStmt->bind_param(
        "issds",
        $managerId,
        $bus,
        $serviceDate,
        $serviceCost,
        $workDone
    );

    $serviceStmt->execute();

    $serviceId = $conn->insert_id;

    $serviceStmt->close();

    // Insert used parts and deduct stock
    if (!empty($checkedParts)) {

        $partsStmt = $conn->prepare(
            "INSERT INTO service_parts
            (service_id, part_id, quantity)
            VALUES (?, ?, ?)"
        );

        $updateStockStmt = $conn->prepare(
            "UPDATE spare_parts
             SET stock_quantity = stock_quantity - ?
             WHERE id = ?
             AND manager_id = ?
             AND stock_quantity >= ?"
        );

        foreach ($checkedParts as $partId => $part) {

            $quantity = $part["quantity"];

            // Save service-part relationship
            $partsStmt->bind_param(
                "iii",
                $serviceId,
                $partId,
                $quantity
            );

            $partsStmt->execute();

            // Deduct used quantity from stock
            $updateStockStmt->bind_param(
                "iiii",
                $quantity,
                $partId,
                $managerId,
                $quantity
            );

            $updateStockStmt->execute();

            if ($updateStockStmt->affected_rows !== 1) {
                throw new Exception(
                    "Stock update failed for " . $part["part_name"]
                );
            }
        }

        $partsStmt->close();
        $updateStockStmt->close();
    }

    // Commit all database changes
    $conn->commit();

    $_SESSION["serviceSuccess"] =
        "Service record added successfully!";

} catch (Throwable $e) {

    // Undo all changes if anything fails
    try {
        $conn->rollback();
    } catch (Throwable $rollbackError) {
        // Keep the original error.
    }

    $_SESSION["serviceError"] =
        $e instanceof mysqli_sql_exception
            ? "Database error. Service record could not be saved."
            : $e->getMessage();
}

serviceRedirect();

?>
