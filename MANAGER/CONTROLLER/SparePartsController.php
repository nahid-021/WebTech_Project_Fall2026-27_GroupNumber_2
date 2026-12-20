

<?php

session_start();

require_once __DIR__ . "/../MODEL/database.php";

// Redirect location
$redirectPage = "../View/ManagerPage/manager-spare-parts.php";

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
    header("Location: " . $redirectPage);
    exit();
}

// Get logged-in manager ID
$managerId = (int) $_SESSION["user_id"];

// Get form data
$partName = trim($_POST["partName"] ?? "");
$stock = $_POST["stock"] ?? "";
$price = $_POST["price"] ?? "";

// Validate empty fields
if ($partName === "" || $stock === "" || $price === "") {

    $_SESSION["partError"] = "All fields are required.";

    header("Location: " . $redirectPage);
    exit();
}

// Validate part name
if (strlen($partName) > 100) {

    $_SESSION["partError"] =
        "Part name cannot exceed 100 characters.";

    header("Location: " . $redirectPage);
    exit();
}

// Validate stock quantity
if (
    !ctype_digit((string) $stock) ||
    (int) $stock < 0
) {

    $_SESSION["partError"] =
        "Stock must be a valid non-negative integer.";

    header("Location: " . $redirectPage);
    exit();
}

// Validate unit price
if (
    !is_numeric($price) ||
    !is_finite((float) $price) ||
    (float) $price < 0 ||
    (float) $price > 99999999.99
) {

    $_SESSION["partError"] =
        "Enter a valid non-negative unit price.";

    header("Location: " . $redirectPage);
    exit();
}

// Prepare values
$stockQuantity = (int) $stock;
$unitPrice = (float) $price;

// Insert into database
try {

    $stmt = $conn->prepare(
        "INSERT INTO spare_parts
        (manager_id, part_name, stock_quantity, unit_price)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "isid",
        $managerId,
        $partName,
        $stockQuantity,
        $unitPrice
    );

    $stmt->execute();

    $_SESSION["partSuccess"] =
        "Spare part added successfully!";

    $stmt->close();

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {

        $_SESSION["partError"] =
            "This spare part already exists in your inventory.";

    } else {

        $_SESSION["partError"] =
            "Database error. Could not add spare part.";

    }

}

// Return to Spare Parts page
header("Location: " . $redirectPage);
exit();

?>

