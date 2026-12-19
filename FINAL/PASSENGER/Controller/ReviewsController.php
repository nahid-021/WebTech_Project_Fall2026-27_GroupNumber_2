
<?php

require_once __DIR__ . "/../Model/db.php";

session_start();

if(empty($_SESSION["loged_in"]))
{
    header("Location: ../View/Page/Passenger-LoginPage.php");
    exit();
}


function validateOperator(string $Operator): string
{
    if($Operator == "")
        {
            return "*Bus Operator Required";
        }

    if($Operator != "Green Line Paribahan" && $Operator != "Hanif Enterprise" && $Operator != "Shohagh Paribahan" && $Operator != "Shyamoli Paribahan")
        {
            return "*Select a Valid Bus Operator";
        }

    return "";
}


function validateComment(string $Comment): string
{
    if($Comment == "")
        {
            return "*Comment Required";
        }

    if(strlen($Comment) < 5)
        {
            return "*Comment Must Be at least 5 characters";
        }

    if(strlen($Comment) > 1000)
        {
            return "*Comment Must Not Exceed 1000 characters";
        }

    return "";
}


// Initialize Variables

$Operator = "";
$Rating = "5";
$Comment = "";

$OperatorError = "";
$CommentError = "";

$Message = "";


// Check Form Submission

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Operator = trim($_POST["operator"] ?? "");
        $Rating = trim($_POST["rating"] ?? "");
        $Comment = trim($_POST["comment"] ?? "");

        $OperatorError = validateOperator($Operator);
        $CommentError = validateComment($Comment);


        if($OperatorError == "" && $CommentError == "")
        {
            $PassengerID = $_SESSION["passenger_id"];

            $db = new Database();

            if($db->createReview($PassengerID, $Operator, $Rating, $Comment))
            {
                $Message = "*Review Submitted Successfully";

                $Operator = "";
                $Rating = "5";
                $Comment = "";
            }
            else
            {
                $Message = "*Failed to Submit Review";
            }
        }
    }

?>
