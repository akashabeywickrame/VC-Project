<?php
session_start();
require "Connection.php"; // Include your database connection file

$selectedTab = isset($_GET["tab"]) ? $_GET["tab"] : "received"; // Get the selected tab from the query parameter
$loggedInEmail = $_SESSION["u"]["email"]; // Get the logged-in user's email

if ($selectedTab == 'sent') {
    // Fetch sent emails
    $email_rs = Database::search("SELECT * FROM `emails` WHERE sender='" . $loggedInEmail . "'");
    $email_num = $email_rs->num_rows;

    for ($i = 0; $i < $email_num; $i++) {
        $email_data = $email_rs->fetch_assoc();
        $isSent = ($email_data["sender"] == $loggedInEmail); // Check if the email was sent by the logged-in user
        ?>
        <tr>
            <td><?php echo $email_data["id"]; ?></td>
            <td><?php echo $email_data["sender"]; ?></td>
            <td><?php echo $email_data["receiver"]; ?></td>
            <td><?php echo $email_data["subject"]; ?></td>
            <td><?php echo $email_data["content"]; ?></td>
            <td><?php echo $email_data["date"]; ?></td>

            <!-- Action column will only be displayed for received emails -->
            <!-- <td class="actionTakenColumn">
                <select id="actionStatus<?php echo $email_data["id"] ?>">
                    <option value="pending">Pending</option>
                    <option value="forwarded">Forwarded</option>
                </select>
            </td> -->

            <td>
                <?php if ($email_data["status"] == "pending") { ?>
                    <h5>
                        <div class="badge alert-danger" role="alert">
                            <?php echo $email_data["status"]; ?>
                        </div>
                    </h5>
                <?php } else { ?>
                    <h5>
                        <div class="badge alert-success" role="alert">
                            <?php echo $email_data["status"]; ?>
                        </div>
                    </h5>
                <?php } ?>
            </td>

            <td>
                <textarea class="form-control remarksTextarea" rows="3" data-email-id="<?php echo $email_data["id"]; ?>"
                    disabled
                    id="remarks<?php echo $email_data["id"]; ?>"><?php echo htmlspecialchars($email_data["remarks"]); ?></textarea>
            </td>

            <!-- Update button will only appear for received emails -->
            <!-- <td id="updateBtnRow">
                <button type="button" class="btn btn-primary updateButton" data-email-id="<?php echo $email_data["id"]; ?>"
                    onclick="update(<?php echo $email_data['id'] ?>)">
                    Update
                </button>
            </td> -->
        </tr>
        <?php
    }
} else {
    // Fetch received emails
    $email_rs = Database::search("SELECT * FROM `emails` WHERE receiver='" . $loggedInEmail . "'");
    $email_num = $email_rs->num_rows;

    for ($i = 0; $i < $email_num; $i++) {
        $email_data = $email_rs->fetch_assoc();
        $isSent = ($email_data["sender"] == $loggedInEmail); // Check if the email was sent by the logged-in user
        ?>
        <tr>
            <td><?php echo $email_data["id"]; ?></td>
            <td><?php echo $email_data["sender"]; ?></td>
            <td><?php echo $email_data["receiver"]; ?></td>
            <td><?php echo $email_data["subject"]; ?></td>
            <td><?php echo $email_data["content"]; ?></td>
            <td><?php echo $email_data["date"]; ?></td>

            <!-- Action column will only be displayed for received emails -->
            <td class="actionTakenColumn">
                <select id="actionStatus<?php echo $email_data["id"] ?>">
                    <option value="pending">Pending</option>
                    <option value="forwarded">Forwarded</option>
                    <option value="action taken">Action Taken</option>
                </select>
            </td>

            <td>
                <textarea class="form-control remarksTextarea" rows="3" data-email-id="<?php echo $email_data["id"]; ?>" <?php echo $isSent ? 'disabled' : ''; ?>
                    id="remarks<?php echo $email_data["id"]; ?>"><?php echo htmlspecialchars($email_data["remarks"]); ?></textarea>
            </td>

            <!-- Update button will only appear for received emails -->
            <td id="updateBtnRow">
                <button type="button" class="btn btn-primary updateButton" data-email-id="<?php echo $email_data["id"]; ?>"
                    onclick="update(<?php echo $email_data['id'] ?>)">
                    Update
                </button>
            </td>
        </tr>
        <?php
    }
}
?>