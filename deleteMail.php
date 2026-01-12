<?php
session_start();
require "Connection.php"; // Include database connection

if (isset($_POST["letterNo"])) {
    $letterNo = $_POST["letterNo"];

    // Delete mail query
    $deleteQuery = "DELETE FROM `mails` WHERE `letterNo` = '" . $letterNo . "'";
    Database::iud($deleteQuery);

    echo "success"; // AJAX success message

}
?>