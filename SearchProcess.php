<?php
require "connection.php"; // Include the Database class
session_start();

// Sanitize and validate the search input
$search_txt = isset($_POST["t"]) ? trim($_POST["t"]) : "";

// Get the selected tab from the query parameter (default to "sent")
$selectedTab = isset($_GET["tab"]) ? $_GET["tab"] : "sent";

// Get the logged-in user's email
$loggedInEmail = $_SESSION["u"]["email"];

// Initialize the query based on the selected tab
if ($selectedTab == 'sent') {
    // Fetch sent emails
    $query = "SELECT * FROM `mails` WHERE sender = ?";
    if (!empty($search_txt)) {
        $query .= " AND `subject` LIKE ?";
    }
} else {
    // Fetch received emails (including refferedTo)
    $query = "SELECT * FROM `mails` WHERE refferedTo = ?";
    if (!empty($search_txt)) {
        $query .= " AND `subject` LIKE ?";
    }
}

// Prepare the query using the Database class
Database::setUpConnection(); // Ensure the connection is set up
$stmt = Database::$connection->prepare($query);

if (!$stmt) {
    die("Error in preparing statement: " . Database::$connection->error);
}

// Bind parameters dynamically
if (!empty($search_txt)) {
    $search_param = "%" . $search_txt . "%";
    if ($selectedTab == 'sent') {
        $stmt->bind_param("ss", $loggedInEmail, $search_param);
    } else {
        $stmt->bind_param("ss", $loggedInEmail, $search_param);
    }
} else {
    $stmt->bind_param("s", $loggedInEmail);
}

// Execute the query
if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error);
}

$result = $stmt->get_result();
$mail_num = $result->num_rows;

// Display the results
for ($i = 0; $i < $mail_num; $i++) {
    $mail_data = $result->fetch_assoc();
    ?>
    <tr>
        <td><?php echo htmlspecialchars($mail_data["letterNo"]); ?></td>
        <td><?php echo htmlspecialchars($mail_data["recievedDate"]); ?></td>
        <td><?php echo htmlspecialchars($mail_data["sender"]); ?></td>
        <td><?php echo htmlspecialchars($mail_data["subject"]); ?></td>
        <td><?php echo htmlspecialchars($mail_data["content"]); ?></td>
        <td><?php echo htmlspecialchars($mail_data["letterDate"]); ?></td>
        <td><?php echo htmlspecialchars($mail_data["letterNumer"]); ?></td>
        <td><?php echo htmlspecialchars($mail_data["vcDirective"]); ?></td>
        <td><?php echo htmlspecialchars($mail_data["refferedTo"]); ?></td>
        <td><?php echo htmlspecialchars($mail_data["dateSentToReference"]); ?></td>
        <td>
            <?php if ($mail_data["action"] == "pending") { ?>
                <h5>
                    <div class="badge alert-danger" role="alert">
                        <?php echo htmlspecialchars($mail_data["action"]); ?>
                    </div>
                </h5>
            <?php } else { ?>
                <h5>
                    <div class="badge alert-success" role="alert">
                        <?php echo htmlspecialchars($mail_data["action"]); ?>
                    </div>
                </h5>
            <?php } ?>
        </td>
        <td>
            <?php if ($selectedTab != 'sent') { ?>
                <textarea class="form-control remarksTextarea" rows="3"
                    data-email-id="<?php echo htmlspecialchars($mail_data["letterNo"]); ?>"
                    id="remarks<?php echo htmlspecialchars($mail_data["letterNo"]); ?>"><?php echo htmlspecialchars($mail_data["suggestions"]); ?></textarea>
                <?php
            } else {
                ?>
                <textarea class="form-control remarksTextarea" rows="3" disabled
                    data-email-id="<?php echo htmlspecialchars($mail_data["letterNo"]); ?>"
                    id="remarks<?php echo htmlspecialchars($mail_data["letterNo"]); ?>"><?php echo htmlspecialchars($mail_data["suggestions"]); ?></textarea>
                <?php
            }
            ?>
        </td>
        <?php if ($selectedTab != 'sent') { ?>
            <td id="updateBtnRow">
                <button type="button" class="btn btn-primary updateButton"
                    data-email-id="<?php echo htmlspecialchars($mail_data["letterNo"]); ?>"
                    onclick="updateMail('<?php echo htmlspecialchars($mail_data['letterNo']); ?>');">
                    Update
                </button>
            </td>
        <?php } ?>
    </tr>
    <?php
}
?>