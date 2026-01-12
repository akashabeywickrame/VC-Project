<?php
session_start();
require "connection.php";

$directive = $_POST["d"];
$search = $_POST["search"];
$date_to = $_POST["to"];
$date_from = $_POST["from"];

$selectedTab = isset($_GET["tab"]) ? $_GET["tab"] : "received"; // Get the selected tab from the query parameter
$loggedInEmail = $_SESSION["u"]["email"]; // Get the logged-in user's email
$loggedInName = $_SESSION["u"]["user_employment"];

$sql_query = "SELECT * FROM mails WHERE vcDirective = '" . $directive . "' ";

if (!empty($search)) {
    $sql_query .= " AND subject LIKE '$search' ";
} elseif (!empty($date_to)) {
    $sql_query .= " AND letterDate BETWEEN '" . $date_to . "' AND '" . $date_from . "' OR recievedDate BETWEEN '" . $date_to . "' AND '" . $date_from . "'";
}

// SQL Query to fetch filtered data
$resulset = Database::search($sql_query);
$n = $resulset->num_rows;
// Display data in a table

if ($n == 0) {

} else {
    for ($i = 0; $i < $n; $i++) {
        $mail_data = $mail_rs->fetch_assoc();
        $isSent = ($mail_data["sender"] == $loggedInEmail); // Check if the email was sent by the logged-in user
        ?>
        <tr>
            <td><?php echo $mail_data["letterNo"]; ?></td>
            <td><?php echo $mail_data["recievedDate"]; ?></td>
            <td><?php echo $mail_data["sender"]; ?></td>
            <td><?php echo $mail_data["subject"]; ?></td>
            <td><textarea><?php echo $mail_data["content"]; ?></textarea></td>
            <td><?php echo $mail_data["letterDate"]; ?></td>
            <td><?php echo $mail_data["letterNumer"]; ?></td>
            <td><?php echo $mail_data["vcDirective"]; ?></td>
            <td><?php echo $mail_data["refferedTo"]; ?></td>
            <td><?php echo $mail_data["dateSentToReference"]; ?></td>
            <td>
                <?php if ($mail_data["action"] == "pending") { ?>
                    <h5>
                        <div class="badge alert-danger" role="alert">
                            <?php echo $mail_data["status"]; ?>
                        </div>
                    </h5>
                <?php } else { ?>
                    <h5>
                        <div class="badge alert-success" role="alert">
                            <?php echo $mail_data["action"]; ?>
                        </div>
                    </h5>
                <?php } ?>
            </td>
            <td>
                <textarea class="form-control remarksTextarea" rows="3" data-email-id="<?php echo $mail_data["letterNo"]; ?>"
                    disabled
                    id="remarks<?php echo $mail_data["letterNo"]; ?>"><?php echo htmlspecialchars($mail_data["suggestions"]); ?></textarea>
            </td>

            <!-- Update button will only appear for received emails -->
            <td>
                <button type="button" class="btn btn-primary mb-2 w-100 edit"
                    data-email-id="<?php echo $mail_data["letterNo"]; ?>" id="editBtn" onclick="openModal2(this)">
                    Edit
                </button>
                <button type="button" class="btn btn-danger w-100" data-email-id="<?php echo $mail_data["letterNo"]; ?>"
                    onclick="deleteMail('<?php echo $mail_data['letterNo']; ?>');">
                    Delete
                </button>
            </td>
        </tr>
        <?php
    }
}
$stmt->close();
$conn->close();
?>