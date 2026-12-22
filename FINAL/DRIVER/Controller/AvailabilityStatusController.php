
<?php

require_once __DIR__ . "/../Model/db.php";

if (session_status() == PHP_SESSION_NONE)
{
    session_start();
}




if (!isset($_SESSION["driver_loged_in"]))
{
    header("Location: Login.php");
    exit();
}

if ($_SESSION["driver_loged_in"] !== true)
{
    header("Location: Login.php");
    exit();
}

if (!isset($_SESSION["driver_id"]))
{
    header("Location: Login.php");
    exit();
}




$driverId = (int) $_SESSION["driver_id"];




function validateDate(string $Date): string
{
    if ($Date == "")
    {
        return "*Date is required";
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $Date);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $Date)
    {
        return "*Invalid date format. Please use YYYY-MM-DD.";
    }

    if ($Date < date("Y-m-d"))
    {
        return "*Past Date Is Not Allowed";
    }

    return "";
}


function validateStatus(string $Status): string
{
    if ($Status == "")
    {
        return "*Status is required";
    }

    $validStatuses = ["Available", "On Duty", "On Leave"];

    if (!in_array($Status, $validStatuses, true))
    {
        return "*Invalid status. Please select a valid option.";
    }

    return "";
}


function validateShift(string $Shift): string
{
    if ($Shift == "")
    {
        return "*Shift is required";
    }

    $allowedShifts = ["Morning", "Afternoon", "Night"];

    if (!in_array($Shift, $allowedShifts, true))
    {
        return "*Invalid shift. Please select a valid option.";
    }

    return "";
}


function validateNote(string $Note): string
{
    if (strlen($Note) > 500)
    {
        return "*Note must not exceed 500 characters.";
    }

    return "";
}


// ================= INITIALIZE VARIABLES =================

$Date = "";
$Status = "";
$Shift = "";
$Note = "";

$DateError = "";
$StatusError = "";
$ShiftError = "";
$NoteError = "";

$Message = "";

$db = new Database();


// ================= SUCCESS MESSAGE =================

if (isset($_SESSION["availability_message"]))
{
    $Message = $_SESSION["availability_message"];

    unset($_SESSION["availability_message"]);
}


// ================= DELETE SCHEDULE =================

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
        if ($db->deleteDriverAvailability($deleteId, $driverId))
        {
            $_SESSION["availability_message"] =
                "Schedule Deleted Successfully";
        }
        else
        {
            $_SESSION["availability_message"] =
                "Failed to Delete Schedule";
        }
    }
    else
    {
        $_SESSION["availability_message"] =
            "Invalid Schedule ID";
    }

    header("Location: avaibalityStatus.php");
    exit();
}


// ================= ADD SCHEDULE =================

if (
    ($_SERVER["REQUEST_METHOD"] ?? "") == "POST"
    && !isset($_POST["delete_id"])
)
{
    $Date = trim($_POST["date"] ?? "");

    $Status = trim($_POST["status"] ?? "");

    $Shift = trim($_POST["shift"] ?? "");

    $Note = trim($_POST["note"] ?? "");


    // VALIDATION

    $DateError = validateDate($Date);

    $StatusError = validateStatus($Status);

    $ShiftError = validateShift($Shift);

    $NoteError = validateNote($Note);


    // DATABASE INSERT

    if (
        $DateError == "" &&
        $StatusError == "" &&
        $ShiftError == "" &&
        $NoteError == ""
    )
    {
        if (
            $db->addDriverAvailability(
                $driverId,
                $Date,
                $Status,
                $Shift,
                $Note
            )
        )
        {
            $_SESSION["availability_message"] =
                "Schedule Added Successfully";

            header("Location: avaibalityStatus.php");
            exit();
        }
        else
        {
            $Message = "Failed to Add Schedule";
        }
    }
}


// ================= GET DRIVER SCHEDULE =================

$ScheduleList = $db->getDriverAvailability($driverId);

?>
