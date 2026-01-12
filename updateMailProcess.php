<?php
session_start();

require "connection.php";

$letterNo = $_POST["letterNo"];
$recieved_date = $_POST["recieved_date"];
$Sender = $_POST["Sender"];
$Subject = $_POST["Subject"];
$content = $_POST["Content"];
$letter_date = $_POST["letter_date"];
$letter_no_optional = $_POST["letter_no_optional"];
$VCdirective = $_POST["VCdirective"];
$refference = $_POST["refference"];
$letter_date_reference = $_POST["letter_date_reference"];
$remarks = $_POST["remarks"];
$mailType = $_POST["mailtype"];

if ($letter_date_reference == "") {
    $letter_date_reference = NULL;
}
// echo $refference." ".$Sender;
// echo $letterNo . " " . $recieved_date . " " . $Sender . " " . $Subject . " " . $letter_date . " " . $letter_no_optional . " " . $VCdirective . " " . $refference . " " . $letter_date_reference . " " . $remarks;


Database::iud(query: "UPDATE `mails` SET  recievedDate = '" . $recieved_date . "',sender = '" . $Sender . "'
    ,subject = '" . $Subject . "' ,content = '" . $content . "' ,letterDate = '" . $letter_date . "' ,letterNumer = '" . $letter_no_optional . "' 
    ,vcDirective = '" . $VCdirective . "',letterNumer = '" . $letter_no_optional . "',action='" . $VCdirective . "',refferedTo = '" . $refference . "'
    ,dateSentToReference = '" . $letter_date_reference . "',suggestions = '" . $remarks . "',mailtype = '" . $mailType . "' WHERE letterNo = '" . $letterNo . "'
    ");
echo "Updated Successfully";