<?php

require "connection.php";

$id = $_POST['id'];
$VCdirective = $_POST['VCdirective'];
$remarks = $_POST['remarks'];

Database::iud("UPDATE `mails` SET 
    `vcDirective`='" . $VCdirective . "',
    `action`='" . $VCdirective . "',
    `suggestions`='" . $remarks . "'
    
    WHERE `letterNo`='" . $id . "'
");
echo "success";
// }
?>