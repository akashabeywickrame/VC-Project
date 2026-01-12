<?php

require "connection.php";

// if (isset($_POST['id'], $_POST['action'], $_POST['remarks'])) {
$id = $_POST['id'];

$action = $_POST['action'];
$remarks = $_POST['remarks'];

Database::iud("UPDATE `emails` SET `status`='" . $action . "',`remarks`='" . $remarks . "' WHERE `id`='" . $id . "'");
echo "success";
// }
?>