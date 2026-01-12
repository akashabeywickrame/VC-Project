<?php
include 'connection.php';

session_start();

$selectedTab = isset($_GET["tab"]) ? $_GET["tab"] : "received"; 
$loggedInEmail = $_SESSION["u"]["email"]; 

$input = $_POST['input'];

if (isset($_POST['input'])) {
    $input = $_POST['input'];

    if ($selectedTab == 'sent') {
        // Search in sent emails
        $query = "SELECT * FROM `mails` WHERE `sender`='" . $loggedInEmail . "'";
        if (!empty($input)) {
            $query .= " AND `subject` LIKE '{$input}%'";
        }
    } else {
        // Search in received emails
        $query = "SELECT * FROM `mails` WHERE `refferedTo`='" . $loggedInEmail . "'";
        if (!empty($input)) {
            $query .= " AND `subject` LIKE '{$input}%'";
        }
    }

    $result_rs = Database::search($query);
    $mail_num = $result_rs->num_rows;

    for ($i = 0; $i < $mail_num; $i++) {
        $mail_data = $result_rs->fetch_assoc();
        $isSent = ($mail_data["sender"] == $loggedInEmail); // Check if the email was sent by the logged-in user
        ?>
        <tr>
            <td><?php echo $mail_data["letterNo"]; ?></td>
            <td><?php echo $mail_data["recievedDate"]; ?></td>
            <td><?php echo $mail_data["sender"]; ?></td>
            <td><?php echo $mail_data["subject"]; ?></td>
            <td><?php echo $mail_data["content"]; ?></td>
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

            <?php if ($selectedTab != 'sent') { ?>
                <!-- Update button will only appear for received emails -->
                <td id="updateBtnRow">
                    <button type="button" class="btn btn-primary updateButton" data-email-id="<?php echo $mail_data["letterNo"]; ?>"
                        onclick="updateMail('<?php echo $mail_data['letterNo']; ?>');">
                        Update
                    </button>
                </td>
            <?php } ?>
        </tr>
        <?php
    }
} else if (empty($input)) {
    echo "Empty";
    // If no search input, display the initial table according to the selected tab
    if ($selectedTab == 'sent') {
        $query = "SELECT * FROM `mails` WHERE `sender`='" . $loggedInEmail . "'";
    } else {
        $query = "SELECT * FROM `mails` WHERE `refferedTo`='" . $loggedInEmail . "'";
    }

    $result_rs = Database::search($query);
    $mail_num = $result_rs->num_rows;

    for ($i = 0; $i < $mail_num; $i++) {
        $mail_data = $result_rs->fetch_assoc();
        $isSent = ($mail_data["sender"] == $loggedInEmail); // Check if the email was sent by the logged-in user
        ?>
            <tr>
                <td><?php echo $mail_data["letterNo"]; ?></td>
                <td><?php echo $mail_data["recievedDate"]; ?></td>
                <td><?php echo $mail_data["sender"]; ?></td>
                <td><?php echo $mail_data["subject"]; ?></td>
                <td><?php echo $mail_data["content"]; ?></td>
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

            <?php if ($selectedTab != 'sent') { ?>
                    <!-- Update button will only appear for received emails -->
                    <td id="updateBtnRow">
                        <button type="button" class="btn btn-primary updateButton" data-email-id="<?php echo $mail_data["letterNo"]; ?>"
                            onclick="updateMail('<?php echo $mail_data['letterNo']; ?>');">
                            Update
                        </button>
                    </td>
            <?php } ?>
            </tr>
        <?php
    }
}
?>