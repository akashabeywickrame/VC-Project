<?php

require "connection.php";

// if (isset($_POST['id'], $_POST['action'], $_POST['remarks'])) {
$id = $_POST['id'];


$VCdirective = $_POST['VCdirective'];
$remarks = $_POST['remarks'];
$recieved_date = $_POST["recieved_date"];
$Sender = $_POST["Sender"];
$Subject = $_POST["Subject"];
$content = $_POST["Content"];
$letter_date = $_POST["letter_date"];
$letter_no_optional = $_POST["letter_no_optional"];
$refference = $_POST["refference"];
$letter_date_reference = $_POST["letter_date_reference"];
$mailType = $_POST["mailType"];


// echo $VCdirective;

Database::iud("UPDATE `mails` SET 
    `vcDirective`='" . $VCdirective . "',
    `action`='" . $VCdirective . "',
    `suggestions`='" . $remarks . "',
    `recievedDate`='" . $recieved_date . "',
    `sender`='" . $Sender . "',
    `subject`='" . $Subject . "',
    `content`='" . $content . "',
    `letterDate`='" . $letter_date . "',
    `letterNumer`='" . $letter_no_optional . "',
    `refferedTo`='" . $refference . "',
    `dateSentToReference`='" . $letter_date_reference . "',
    `mailtype`='" . $mailType . "'
    WHERE `letterNo`='" . $id . "'
");
echo "success";
// }
?>