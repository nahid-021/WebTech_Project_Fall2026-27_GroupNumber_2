
<?php

function validateFrom(string $From): string
{
    if($From == "")
        {
            return "*Origin City Required";
        }

    return "";
}

function validateTo(string $To): string
{
    if($To == "")
        {
            return "*Destination City Required";
        }

    return "";
}

function validateDate(string $Date): string
{
    if($Date == "")
        {
            return "*Journey Date Required";
        }

    if(strtotime($Date) === false || date("Y-m-d", strtotime($Date)) != $Date)
        {
            return "*Enter a Valid Journey Date";
        }

    if($Date < date("Y-m-d"))
        {
            return "*Journey Date Cannot Be in the Past";
        }

    return "";
}


// Initialize Variables

$From = $To = $Date = "";

$FromError = $ToError = $DateError = "";


// Check Form Submission

if(($_SERVER["REQUEST_METHOD"] ?? "") == "GET" && isset($_GET["search"]))
    {
        $From = trim($_GET["from"] ?? "");
        $To = trim($_GET["to"] ?? "");
        $Date = trim($_GET["date"] ?? "");

        $FromError = validateFrom($From);
        $ToError = validateTo($To);
        $DateError = validateDate($Date);


        if($FromError == "" && $ToError == "" && $DateError == "")
        {
            header("Location: ../View/Page/Passenger-SearchBus.php?from=" . urlencode($From) . "&to=" . urlencode($To) . "&date=" . urlencode($Date));
            exit();
        }

    }

?>
