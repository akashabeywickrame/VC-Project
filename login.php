<?php
session_start();

require "connection.php";

$email = $_POST["e"];
$password = $_POST["p"];
$rememberme = $_POST["rm"];

// echo $email." ".$password;

if (empty($email)) {
    echo "Please enter your Email Address.";
} else if (strlen(string: $email) > 100) {
    echo "Email must be less than 50 characters";
} else if (!filter_var(value: $email, filter: FILTER_VALIDATE_EMAIL)) {
    echo "Invalid Email Address";
} else if (empty($password)) {
    echo "Please enter your Password.";
} else if (strlen(string: $password) < 5 || strlen(string: $password) > 20) {
    echo "Password length should be between 05 and 20";
} else {
    $resulset = Database::search(query: "SELECT * FROM `users` WHERE email='" . $email . "' 
AND password='" . $password . "'");
    
if($email == 'vcoffice@gs.pdn.ac.lk'){
        echo 'success';
    }else{
        echo 'success1';
    }
    $n = $resulset->num_rows;
    // echo $n;
    if ($n == 1) {
        $d = $resulset->fetch_assoc();
        $_SESSION["u"] = $d;

        if ($rememberme == true) {

            setcookie("email", $email, time() + 60 * 60 * 24);
            setcookie("password", $password, time() + 60 * 60 * 24);

        } else {
            setcookie("email", "", -1);
            setcookie("password", "$password", -1);

        }

    } else {
        echo "Invalid Email or Password";
    }
}