
<?php

require_once __DIR__ . "/../Model/db.php";

if (session_status() == PHP_SESSION_NONE)
{
    session_start();
}




if (
    !isset($_SESSION["driver_loged_in"]) ||
    $_SESSION["driver_loged_in"] !== true ||
    !isset($_SESSION["driver_id"])
)
{
    header("Location: Login.php");
    exit();
}

$driverId = (int) $_SESSION["driver_id"];




function validateReportDate(string $ReportDate): string
{
    if ($ReportDate == "")
    {
        return "*Report Date is required";
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $ReportDate);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $ReportDate)
    {
        return "*Invalid date format. Please use YYYY-MM-DD.";
    }

    if ($ReportDate > date("Y-m-d"))
    {
        return "*Future Report Date Is Not Allowed";
    }

    return "";
}


function validateReportType(string $ReportType): string
{
    if ($ReportType == "")
    {
        return "*Report Type is required";
    }

    $validTypes = [
        "Accident",
        "Breakdown",
        "Fire/Emergency",
        "Passenger Incident",
        "Road Hazard",
        "Maintenance Required",
        "Other"
    ];

    if (!in_array($ReportType, $validTypes, true))
    {
        return "*Invalid Report Type selected";
    }

    return "";
}


function validateReportDescription(string $Description): string
{
    if ($Description == "")
    {
        return "*Report Description is required";
    }

    if (strlen($Description) < 5)
    {
        return "*Description must be at least 10 characters long";
    }

    if (strlen($Description) > 500)
    {
        return "*Description must not exceed 500 characters";
    }

    return "";
}


function validateSafetyIssues(array $SafetyIssues): string
{
    if (empty($SafetyIssues))
    {
        return "*At least one Safety Issue must be selected";
    }

    $validIssues = [
        "Brake Problem",
        "Engine Problem",
        "Tire Problem",
        "Light Problem",
        "Steering Problem",
        "Other"
    ];

    foreach ($SafetyIssues as $issue)
    {
        if (
            !is_string($issue) ||
            !in_array($issue, $validIssues, true)
        )
        {
            return "*Invalid Safety Issue selected";
        }
    }

    return "";
}



$ReportDate = "";
$ReportType = "";
$Description = "";

$Issues = [];

$DateError = "";
$TypeError = "";
$DescError = "";
$IssueError = "";

$Message = "";

$db = new Database();


// ================= SUCCESS MESSAGE =================

if (isset($_SESSION["safety_message"]))
{
    $Message = $_SESSION["safety_message"];

    unset($_SESSION["safety_message"]);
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
        if ($db->deleteSafetyReport($deleteId, $driverId))
        {
            $_SESSION["safety_message"] =
                "Safety Report Deleted Successfully";
        }
        else
        {
            $_SESSION["safety_message"] =
                "Failed to Delete Report";
        }
    }
    else
    {
        $_SESSION["safety_message"] =
            "Invalid Report ID";
    }

    header("Location: SafetyReports.php");
    exit();
}



if (
    ($_SERVER["REQUEST_METHOD"] ?? "") == "POST"
    && !isset($_POST["delete_id"])
)
{
    $ReportDate = trim($_POST["reportDate"] ?? "");

    $ReportType = trim($_POST["type"] ?? "");

    $Description = trim($_POST["description"] ?? "");

    $rawIssues = $_POST["issues"] ?? [];

    if (!is_array($rawIssues))
    {
        $rawIssues = [];
    }

    $Issues = array_values(array_unique($rawIssues));


   

    $DateError = validateReportDate($ReportDate);

    $TypeError = validateReportType($ReportType);

    $DescError = validateReportDescription($Description);

    $IssueError = validateSafetyIssues($Issues);


   

    if (
        $DateError == "" &&
        $TypeError == "" &&
        $DescError == "" &&
        $IssueError == ""
    )
    {
        $safetyIssues = implode(", ", $Issues);

        if (
            $db->addSafetyReport(
                $driverId,
                $ReportDate,
                $ReportType,
                $Description,
                $safetyIssues
            )
        )
        {
            $_SESSION["safety_message"] =
                "Safety Report Submitted Successfully";

            header("Location: SafetyReports.php");
            exit();
        }
        else
        {
            $Message = "Failed to Submit Safety Report";
        }
    }
}



$ReportList = $db->getSafetyReports($driverId);

?>
