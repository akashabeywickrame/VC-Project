<?php
session_start();

require "connection.php";

$letterNo = $_POST["letter_no"];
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
// echo $letterNo . " " . $recieved_date . " " . $Sender . " " . $Subject . " " . $letter_date . " " . $letter_no_optional . " " . $VCdirective . " " . $refference . " " . $letter_date_reference . " " . $remarks;

if (empty($letterNo)) {
    echo "Enter the Letter Number.";
} else if (empty($recieved_date)) {
    echo "Please select the recieved date";
} else if (empty($Sender)) {
    echo "Please enter the Sender.";
} else if (empty($Subject)) {
    echo "Please enter the subject of the Mail.";
} else if (empty($content)) {
    echo "Please enter the content of the Mail.";
} else if (empty($letter_date)) {
    echo "Please select the date on the letter";
} else if (empty($VCdirective)) {
    echo "Please select a VC Directive";
} else {
    $resulset1 = Database::search(query: "SELECT * FROM `mails` WHERE `letterNo`='" . $letterNo . "'");

    $n = $resulset1->num_rows;
    if ($n == 0) {
        Database::iud(query: "INSERT INTO `mails`(`letterNo`,`recievedDate`,`sender`,`subject`,`content`,`letterDate`,`letterNumer`,`vcDirective`,
        `refferedTo`,`dateSentToReference`,`action`,`suggestions`,`mailType`)
         VALUES('" . $letterNo . "','" . $recieved_date . "','" . $Sender . "','" . $Subject . "','" . $content . "',
         '" . $letter_date . "','" . $letter_no_optional . "','" . $VCdirective . "','" . $refference . "','" . $letter_date_reference . "','" . $VCdirective . "','"
            . $remarks . "','" . $mailType . "')");
        echo "success";
    } else {
        echo "Mail already Added";
    }
}