<?php
session_start();

require "connection.php";

$sender = $_POST["sender"];
$reciever = $_POST["reciever"];
$subject = $_POST["subject"];
$content = $_POST["content"];
$date = $_POST["date"];
$action = $_POST["action"];

if (empty($sender)) {
    echo "Please enter sender email.";
} else if (empty($reciever)) {
    echo "Please enter receiver email.";
} else if (empty($subject)) {
    echo "Please enter the subject.";
} else if (empty($content)) {
    echo "Please enter the content.";
} else if (empty($date)) {
    echo "Please select the date.";
} else if (empty($action)) {
    echo "Please select an action.";
} else {
    $resulset1 = Database::search("SELECT * FROM `emails` WHERE `sender`='" . $sender . "' AND `receiver`='" . $reciever . "' AND `date`='" . $date . "'");

    $n = $resulset1->num_rows;
    if ($n == 0) {
        Database::iud("INSERT INTO `emails`(`sender`, `receiver`, `subject`, `content`, `date`, `status`) 
                      VALUES ('" . $sender . "','" . $reciever . "','" . $subject . "','" . $content . "','" . $date . "','" . $action . "')");
        echo "success";
    } else {
        echo "Email already exists";
    }
}
