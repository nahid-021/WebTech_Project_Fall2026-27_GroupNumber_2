
<?php

require_once __DIR__ . "/../Model/db.php";

if (session_status() == PHP_SESSION_NONE)
{
    session_start();
}

date_default_timezone_set("Asia/Dhaka");

if (
    !isset($_SESSION["driver_loged_in"]) ||
    $_SESSION["driver_loged_in"] !== true ||
    empty($_SESSION["driver_id"])
)
{
    header("Location: Login.php");
    exit();
}

$driverId = (int) $_SESSION["driver_id"];


function validateExpenseDate(string $ExpenseDate): string
{
    if ($ExpenseDate == "")
    {
        return "*Expense Date Is Required";
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $ExpenseDate);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $ExpenseDate)
    {
        return "*Invalid Date Format. Please Use YYYY-MM-DD.";
    }

    if ($ExpenseDate > date("Y-m-d"))
    {
        return "*Future Expense Date Is Not Allowed";
    }

    return "";
}


function validateBusNumber(string $BusNumber): string
{
    if ($BusNumber == "")
    {
        return "*Bus Number Is Required";
    }

    if (!preg_match("/^[a-zA-Z0-9 -]{2,30}$/", $BusNumber))
    {
        return "*Enter a Valid Bus Number";
    }

    return "";
}


function validateExpenseType(string $ExpenseType): string
{
    if ($ExpenseType == "")
    {
        return "*Expense Type Is Required";
    }

    $validTypes = [
        "Toll Fee",
        "Parking Fee",
        "Food",
        "Maintenance",
        "Bus Cleaning",
        "Other"
    ];

    if (!in_array($ExpenseType, $validTypes, true))
    {
        return "*Invalid Expense Type Selected";
    }

    return "";
}


function validateAmount(string $Amount): string
{
    if ($Amount == "")
    {
        return "*Amount Is Required";
    }

    if (!preg_match("/^[0-9]{1,8}(\.[0-9]{1,2})?$/", $Amount))
    {
        return "*Enter a Valid Amount";
    }

    if ($Amount <= 0)
    {
        return "*Amount Must Be Greater Than Zero";
    }

    return "";
}


function validatePaymentMethod(string $PaymentMethod): string
{
    if ($PaymentMethod == "")
    {
        return "*Payment Method Is Required";
    }

    $validMethods = [
        "Cash",
        "Mobile Banking",
        "Card"
    ];

    if (!in_array($PaymentMethod, $validMethods, true))
    {
        return "*Invalid Payment Method Selected";
    }

    return "";
}


function validateExpenseDescription(string $Description): string
{
    if ($Description == "")
    {
        return "*Expense Description Is Required";
    }

    if (strlen($Description) < 5)
    {
        return "*Description Must Be At Least 5 Characters Long";
    }

    

    return "";
}



$ExpenseDate = "";
$BusNumber = "";
$ExpenseType = "";
$Amount = "";
$PaymentMethod = "";
$Description = "";

$DateError = "";
$BusError = "";
$TypeError = "";
$AmountError = "";
$PaymentError = "";
$DescError = "";

$Message = "";

$db = new Database();



if (isset($_SESSION["expense_message"]))
{
    $Message = $_SESSION["expense_message"];

    unset($_SESSION["expense_message"]);
}





if (!isset($_SESSION["expense_token"]))
{
    $_SESSION["expense_token"] = bin2hex(random_bytes(32));
}

$ExpenseToken = $_SESSION["expense_token"];

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $token = $_POST["expense_token"] ?? "";

   if (!isset($_POST["expense_token"]) ||
    $_POST["expense_token"] !== $_SESSION["expense_token"])
{
    exit("Invalid Form Request");
}
}





if (
    ($_SERVER["REQUEST_METHOD"] ?? "") == "POST"
    && isset($_POST["delete_id"])
)
{
    $deleteId = filter_var(
        $_POST["delete_id"],
        FILTER_VALIDATE_INT
    );

    if ($deleteId && $deleteId > 0)
    {
        if ($db->deleteExpense($deleteId, $driverId))
        {
            $_SESSION["expense_message"] =
                "Expense Deleted Successfully";
        }
        else
        {
            $_SESSION["expense_message"] =
                "Failed to Delete Expense";
        }
    }
    else
    {
        $_SESSION["expense_message"] =
            "Invalid Expense ID";
    }

    header("Location: ExpenseManagement.php");
    exit();
}





if (
    ($_SERVER["REQUEST_METHOD"] ?? "") == "POST"
    && !isset($_POST["delete_id"])
)
{
    $ExpenseDate = trim(is_string($_POST["expenseDate"] ?? null)
                         ? $_POST["expenseDate"] : "");

    $BusNumber = trim(is_string($_POST["busNumber"] ?? null)
                       ? $_POST["busNumber"] : "");

    $ExpenseType = trim(is_string($_POST["expenseType"] ?? null)
                         ? $_POST["expenseType"] : "");

    $Amount = trim(is_string($_POST["amount"] ?? null)
                    ? $_POST["amount"] : "");

    $PaymentMethod = trim(is_string($_POST["paymentMethod"] ?? null)
                           ? $_POST["paymentMethod"] : "");

    $Description = trim(is_string($_POST["description"] ?? null)
                         ? $_POST["description"] : "");


    $DateError = validateExpenseDate($ExpenseDate);

    $BusError = validateBusNumber($BusNumber);

    $TypeError = validateExpenseType($ExpenseType);

    $AmountError = validateAmount($Amount);

    $PaymentError = validatePaymentMethod($PaymentMethod);

    $DescError = validateExpenseDescription($Description);



    if (
        $DateError == "" &&
        $BusError == "" &&
        $TypeError == "" &&
        $AmountError == "" &&
        $PaymentError == "" &&
        $DescError == ""
    )
    {
        if (
            $db->addExpense(
                $driverId,
                $ExpenseDate,
                $BusNumber,
                $ExpenseType,
                $Amount,
                $PaymentMethod,
                $Description
            )
        )
        {
            $_SESSION["expense_message"] =
                "Expense Added Successfully";

            header("Location: ExpenseManagement.php");
            exit();
        }
        else
        {
            $Message = "Failed to Add Expense";
        }
    }

}
$ExpenseList = $db->getExpenses($driverId);

$TotalExpense = $db->getTotalExpense($driverId);
?>






?>
