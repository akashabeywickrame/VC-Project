<?php
session_start();

require "connection.php";

if(isset($_POST['request'])){
    
    $request = $_POST['request'];

    $query = "SELECT * FROM mails WHERE vcDirective = '$request'";

}

