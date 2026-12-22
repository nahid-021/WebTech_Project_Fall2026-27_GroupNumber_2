
<?php

session_start();

require_once __DIR__ . "/../MODEL/database.php";

// Enable detailed MySQL errors for local debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

header("Content-Type: application/json; charset=UTF-8");


// Check Manager login
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["userRole"] ?? "") !== "Manager"
) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Manager login required."
    ]);

    exit();
}


$managerId = (int) $_SESSION["user_id"];


try {

    // 1. Count buses needing service
    $busQuery = $conn->query(
        "SELECT COUNT(*) AS total
         FROM buses
         WHERE status IN ('Maintenance Due', 'In Workshop')"
    );

    $busCount = (int) $busQuery->fetch_assoc()["total"];


    // 2. Fetch Manager's open maintenance requests
    $stmt = $conn->prepare(
        "SELECT bus, issue, status
         FROM maintenance_requests
         WHERE manager_id = ?
         AND status IN ('Pending', 'In Progress')
         ORDER BY created_at DESC"
    );

    $stmt->bind_param("i", $managerId);

    $stmt->execute();

    $requestResult = $stmt->get_result();

    $requests = [];

    while ($row = $requestResult->fetch_assoc()) {

        $requests[] = $row;

    }

    $stmt->close();

    $requestCount = count($requests);


    // 3. Fetch Manager's low-stock spare parts
    $stmt = $conn->prepare(
        "SELECT part_name, stock_quantity, unit_price
         FROM spare_parts
         WHERE manager_id = ?
         AND stock_quantity <= 5
         ORDER BY stock_quantity ASC"
    );

    $stmt->bind_param("i", $managerId);

    $stmt->execute();

    $partsResult = $stmt->get_result();

    $parts = [];

    while ($row = $partsResult->fetch_assoc()) {

        $parts[] = $row;

    }

    $stmt->close();

    $lowStockCount = count($parts);


    // 4. Calculate total service/labor cost
    $stmt = $conn->prepare(
        "SELECT COALESCE(SUM(cost), 0) AS total
         FROM service_history
         WHERE manager_id = ?"
    );

    $stmt->bind_param("i", $managerId);

    $stmt->execute();

    $laborCost = (float) $stmt->get_result()
        ->fetch_assoc()["total"];

    $stmt->close();


    // 5. Calculate used spare-parts cost
    $stmt = $conn->prepare(
        "SELECT COALESCE(
            SUM(sp.quantity * p.unit_price), 0
         ) AS total

         FROM service_parts AS sp

         INNER JOIN service_history AS sh
             ON sp.service_id = sh.id

         INNER JOIN spare_parts AS p
             ON sp.part_id = p.id

         WHERE sh.manager_id = ?
         AND p.manager_id = ?"
    );

    $stmt->bind_param(
        "ii",
        $managerId,
        $managerId
    );

    $stmt->execute();

    $partsCost = (float) $stmt->get_result()
        ->fetch_assoc()["total"];

    $stmt->close();


    // 6. Calculate total maintenance cost
    $totalCost = $laborCost + $partsCost;


    // 7. Fetch buses needing service
    $busResult = $conn->query(
        "SELECT bus_no, status, status_reason
         FROM buses
         WHERE status IN ('Maintenance Due', 'In Workshop')
         ORDER BY bus_no"
    );

    $serviceBuses = [];

    while ($row = $busResult->fetch_assoc()) {

        $serviceBuses[] = $row;

    }


    // 8. Return all dashboard information
    echo json_encode([

        "success" => true,

        "busCount" => $busCount,

        "requestCount" => $requestCount,

        "requests" => $requests,

        "lowStockCount" => $lowStockCount,

        "parts" => $parts,

        "laborCost" => $laborCost,

        "partsCost" => $partsCost,

        "totalCost" => $totalCost,

        "serviceBuses" => $serviceBuses

    ], JSON_UNESCAPED_UNICODE);


} catch (Throwable $e) {

    // Detailed error for local development only
    error_log("Dashboard Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => $e->getMessage()

    ], JSON_UNESCAPED_UNICODE);

}

?>

