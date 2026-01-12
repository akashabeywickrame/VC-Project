<?php
include "database_connection.php"; // Include your database connection file

if (isset($_GET['letterId'])) {
    $letterId = $_GET['letterId'];

    // Fetch mail details from the database
    $query = "SELECT * FROM mails WHERE letterNo = '" . $letterId . "'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $letterId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $mailData = $result->fetch_assoc();
        echo json_encode([
            "success" => true,
            "letterNo" => $mailData["letterNo"],
            "recieved_date" => $mailData["recieved_date"],
            "sender" => $mailData["sender"],
            "subject" => $mailData["subject"],
            "content" => $mailData["content"],
            "letter_date" => $mailData["letter_date"],
            "letter_no_optional" => $mailData["letter_no_optional"],
            "vc_directive" => $mailData["vc_directive"],
            "refference" => $mailData["refference"],
            "letter_date_reference" => $mailData["letter_date_reference"],
            "remarks" => $mailData["remarks"]
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "No record found"]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}