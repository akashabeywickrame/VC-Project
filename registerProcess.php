<?php
session_start();

require "connection.php";

$fname = $_POST["f"];
$lname = $_POST["l"];
$email = $_POST["un"];
$employment = $_POST["em"];
$password = $_POST["p"];
$confirm_password = $_POST["cp"];

// echo $email." ".$password;

if (empty($fname)) {
    echo "Please enter your First Name.";
} else if (empty($lname)) {
    echo "Please enter your Last Name.";
} else if (empty($email)) {
    echo "Please enter your Email.";
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid Email Address";
} else if (empty($employment)) {
    echo "Please enter your employment status.";
} else if (empty($password)) {
    echo "Please enter your Password.";
} else if (strlen(string: $password) < 5 || strlen(string: $password) > 20) {
    echo "Password length should be between 05 and 20";
} else if (empty($confirm_password)) {
    echo "Please confirm your password.";
} else if ($confirm_password != $password) {
    echo "The passwords does not match.";
} else {
    $resulset1 = Database::search(query: "SELECT * FROM `users` WHERE `email`='" . $email . "' AND `fname`='" . $fname . "' AND `lname`='" . $lname . "'");

    $n = $resulset1->num_rows;
    if ($n == 0) {
        Database::iud(query: "INSERT INTO `users`(`fname`,`lname`,`email`,`user_employment`,`password`) 
        VALUES('" . $fname . "','" . $lname . "','" . $email . "','" . $employment . "','" . $password . "')");
        echo "success";
    } else {
        echo "User already exists!!";
    }

}