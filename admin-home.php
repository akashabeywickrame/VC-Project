<?php
require "connection.php";

session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION["u"])) {
    // Redirect to login page if not logged in
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail Management | University of Peradeniya</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" href="styles/style.css">
</head>

<body onload="filterEmails('sent');">
    <?php
    $email_rs = Database::search("SELECT * FROM `emails`");
    $email_num = $email_rs->num_rows;
    ?>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-md navbar-dark p-3">
        <div class="row align-items-center">
            <div class="ml-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="white" class="bi bi-list"
                    viewBox="0 0 16 16" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
                    aria-controls="offcanvasExample">
                    <path fill-rule="evenodd"
                        d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5" />
                </svg>
            </div>
        </div>
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="resources/logo.png" alt="Logo" width="100">
            </a>
            <span class="navbar-text d-none d-md-block text-white" style="font-size: 35px;">
                University of Peradeniya
            </span>
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item">
                    <span class="navbar-text text-white me-3">
                        <strong><?php echo $_SESSION["u"]["email"]; ?></strong>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="btn btn-light" href="#">Register User</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasExampleLabel">Menu</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="nav nav-pills flex-column mb-md-5">
                <li class="nav-item">
                    <a href="#" class="nav-link active" aria-current="page" onclick="filterEmails('sent')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                            class="bi bi-send-check" viewBox="0 0 16 16">
                            <path
                                d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855a.75.75 0 0 0-.124 1.329l4.995 3.178 1.531 2.406a.5.5 0 0 0 .844-.536L6.637 10.07l7.494-7.494-1.895 4.738a.5.5 0 1 0 .928.372zm-2.54 1.183L5.93 9.363 1.591 6.602z" />
                            <path
                                d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0m-1.993-1.679a.5.5 0 0 0-.686.172l-1.17 1.95-.547-.547a.5.5 0 0 0-.708.708l.774.773a.75.75 0 0 0 1.174-.144l1.335-2.226a.5.5 0 0 0-.172-.686" />
                        </svg>
                        Sent
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link link-dark" onclick="filterEmails('received')">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                                class="bi bi-arrow-down-left-square" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M15 2a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1zM0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm10.096 3.146a.5.5 0 1 1 .707.708L6.707 9.95h2.768a.5.5 0 1 1 0 1H5.5a.5.5 0 0 1-.5-.5V6.475a.5.5 0 1 1 1 0v2.768z" />
                            </svg>
                            Received
                        </div>
                    </a>
                </li>
            </ul>
            <!-- Logout Button -->
            <div class="mt-4 sticky-bottom">
                <a href="logout.php" class="btn btn-danger w-100">Logout</a>
            </div>
        </div>
    </div>

    <!-- Sidebar -->

    <!-- Tabs Section -->
    <div class="container mt-4">
        <ul class="nav nav-tabs" id="mailTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="emails-tab" data-bs-toggle="tab" data-bs-target="#emails"
                    type="button" role="tab" aria-controls="emails" aria-selected="true">Emails</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="daily-mails-tab" data-bs-toggle="tab" data-bs-target="#daily-mails"
                    type="button" role="tab" aria-controls="daily-mails" aria-selected="false">Daily Mails</button>
            </li>
        </ul>
        <div class="tab-content mt-3">
            <!-- Emails Tab -->
            <div class="tab-pane fade show active" id="emails" role="tabpanel" aria-labelledby="emails-tab">
                <!-- Filter Section -->
                <div class="container mt-4">
                    <div class="d-flex gap-3 justify-content-start">
                        <h2>E-Mail Information</h2>
                        <button class="btn button-dark" data-bs-toggle="modal" data-bs-target="#staticBackdrop2">Add New
                            E-Mail</button>
                    </div>
                    <div class="row mb-3 mt-3">
                        <div class="col-md-6 col-lg-3 mb-2">
                            <select class="form-control" id="facultyFilter">
                                <option value>Filter by Faculty</option>
                                <option value="Engineering">Engineering</option>
                                <option value="Science">Science</option>
                                <option value="Arts">Arts</option>
                                <option value="Business">Business</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 d-flex align-items-center">
                            <label class="me-3">To:</label>
                            <input type="date" class="form-control" id="dateFilter">
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 d-flex align-items-center">
                            <label class="me-3">From:</label>
                            <input type="date" class="form-control" id="dateFilter">
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 d-flex align-items-center">
                            <label class="me-3">Status:</label>
                            <select class="form-control" id="actionTaken">
                                <option value>Pending</option>
                                <option value="forwarded">Action Taken</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 ">
                            <button class="btn btn-primary w-100" onclick="filterTable()">Apply Filters</button>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2">
                            <button class="btn btn-secondary w-100" onclick="resetFilters()">Reset Filters</button>
                        </div>
                    </div>

                    <!-- Mail Information Table -->
                    <div class="table-responsive">
                        <table id="mailTable" class="table table-striped table-bordered">
                            <thead class="tablehead">
                                <tr>
                                    <td>ID</td>
                                    <td>Sender Email</td>
                                    <td>Reciever Email</td>
                                    <td>Subject</td>
                                    <td>Content</td>
                                    <td>Date</td>
                                    <td id="actionTaken1">Action Taken</td>
                                    <td>Status</td>
                                    <td class="w-2">Remarks</td>
                                    <td id="actionButton">Action</td>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                for ($i = 0; $i < $email_num; $i++) {
                                    $email_data = $email_rs->fetch_assoc();
                                    $isSent = $email_data["sender"] == $_SESSION["u"]["email"]; // Determine if the email is sent
                                    ?>
                                    <tr class="<?php echo $isSent ? 'sent-email' : 'received-email'; ?>">
                                        <td><?php echo $email_data["id"]; ?></td>
                                        <td><?php echo $email_data["sender"]; ?></td>
                                        <td><?php echo $email_data["receiver"]; ?></td>
                                        <td><?php echo $email_data["subject"]; ?></td>
                                        <td><?php echo $email_data["content"]; ?></td>
                                        <td><?php echo $email_data["date"]; ?></td>

                                        <!-- Action column will only be displayed for received emails -->
                                        <?php if (!$isSent) { ?>
                                            <td class="actionTakenColumn">
                                                <select id="actionStatus<?php echo $email_data["id"] ?>">
                                                    <option value="pending">Pending</option>
                                                    <option value="forwarded">Forwarded</option>
                                                </select>
                                            </td>
                                        <?php } ?>

                                        <td>
                                            <?php
                                            if ($email_data["status"] == "pending") {
                                                ?>
                                                <h5>
                                                    <div class="badge alert-danger" role="alert">
                                                        <?php echo $email_data["status"]; ?>
                                                    </div>
                                                </h5>
                                                <?php
                                            } else {
                                                ?>
                                                <h5>
                                                    <div class="badge alert-success" role="alert">
                                                        <?php echo $email_data["status"]; ?>
                                                    </div>
                                                </h5>
                                                <?php
                                            }
                                            ?>
                                        </td>

                                        <td>
                                            <textarea class="form-control remarksTextarea" rows="3"
                                                data-email-id="<?php echo $email_data["id"]; ?>" <?php echo $isSent ? 'disabled' : ''; ?> id="remarks<?php echo $email_data["id"]; ?>">
                                                                                    <?php echo htmlspecialchars($email_data["remarks"]); ?>
                                                                            </textarea>
                                        </td>

                                        <!-- Update button will only appear for received emails -->
                                        <?php if (!$isSent) { ?>
                                            <td>
                                                <button type="button" class="btn btn-primary updateButton"
                                                    data-email-id="<?php echo $email_data["id"]; ?>"
                                                    onclick="update(<?php echo $email_data['id'] ?>)">
                                                    Update
                                                </button>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                    <?php
                                }
                                ?>


                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal for Actions -->

            </div>

            <!-- Daily Mails Tab -->

            <?php

            ?>

            <div class="tab-pane fade" id="daily-mails" role="tabpanel" aria-labelledby="daily-mails-tab">
                <div class="container mt-4">
                    <div class="d-flex gap-3 justify-content-start">
                        <h2>Mail Information</h2>
                        <button class="btn button-dark" data-bs-toggle="modal" data-bs-target="#staticBackdrop2">Add
                            New Mail</button>
                    </div>
                    <div class="row mb-3 mt-3">
                        <div class="col-md-6 col-lg-3 mb-2">
                            <select class="form-control" id="facultyFilter">
                                <option value>Filter by Faculty</option>
                                <option value="Engineering">Engineering</option>
                                <option value="Science">Science</option>
                                <option value="Arts">Arts</option>
                                <option value="Business">Business</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 d-flex align-items-center">
                            <label class="me-3">To:</label>
                            <input type="date" class="form-control" id="dateFilter">
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 d-flex align-items-center">
                            <label class="me-3">From:</label>
                            <input type="date" class="form-control" id="dateFilter">
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 d-flex align-items-center">
                            <label class="me-3">Status:</label>
                            <select class="form-control" id="actionTaken">
                                <option value>Pending</option>
                                <option value="forwarded">Action Taken</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 ">
                            <button class="btn btn-primary w-100" onclick="filterTable()">Apply Filters</button>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2">
                            <button class="btn btn-secondary w-100" onclick="resetFilters()">Reset Filters</button>
                        </div>
                    </div>

                    <!-- Mail Information Table -->
                    <div class="table-responsive">
                        <table id="mailTable" class="table table-striped table-bordered">
                            <thead class="tablehead">
                                <tr>
                                    <td>Letter No</td>
                                    <td>Date Recieved</td>
                                    <td>Sender</td>
                                    <td>Subject</td>
                                    <td>Letter Date</td>
                                    <td>Number on Letter</td>
                                    <td>VC Directive</td>
                                    <td>Reffered To</td>
                                    <td>Date sent to refered entity</td>
                                    <td class="w-2">Suggestions</td>
                                    <td id="actionButton">Action Taken</td>
                                    <td id="actionTaken1">Action</td>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $mail_rs = Database::search("SELECT * FROM `mails`");
                                $mail_num = $mail_rs->num_rows;

                                for ($j = 0; $j < $mail_num; $j++) {
                                    $email_data = $mail_rs->fetch_assoc();
                                    $isSent = $email_data["sender"] == $_SESSION["u"]["email"]; // Determine if the email is sent
                                    ?>
                                    <tr class="<?php echo $isSent ? 'sent-email' : 'received-email'; ?>">
                                        <td><?php echo $email_data["letterNo"]; ?></td>
                                        <td><?php echo $email_data["recievedDate"]; ?></td>
                                        <td><?php echo $email_data["sender"]; ?></td>
                                        <td><?php echo $email_data["subject"]; ?></td>
                                        <td><?php echo $email_data["letterDate"]; ?></td>
                                        <td><?php echo $email_data["letterNumer"]; ?></td>
                                        <td><?php echo $email_data["vcDirective"]; ?></td>
                                        <td><?php echo $email_data["refferedTo"]; ?></td>
                                        <td><?php echo $email_data["dateSentToReference"]; ?></td>
                                        <td>
                                            <textarea class="form-control remarksTextarea" rows="3"
                                                data-email-id="<?php echo $email_data["letterNo"]; ?>" <?php echo $isSent ? 'disabled' : ''; ?> id="remarks<?php echo $email_data["letterNo"]; ?>">
                                                                                                                        <?php echo htmlspecialchars($email_data["suggestions"]); ?>
                                                                                                    </textarea>
                                        </td>
                                        <td>
                                            <?php
                                            if ($email_data["action"] == "pending") {
                                                ?>
                                                <h5>
                                                    <div class="badge alert-danger" role="alert">
                                                        <?php echo $email_data["action"]; ?>
                                                    </div>
                                                </h5>
                                                <?php
                                            } else {
                                                ?>
                                                <h5>
                                                    <div class="badge alert-success" role="alert">
                                                        <?php echo $email_data["action"]; ?>
                                                    </div>
                                                </h5>
                                                <?php
                                            }
                                            ?>
                                        </td>
                                        <td class="actionTakenColumn">
                                            <select <?php echo $isSent ? 'disabled' : ''; ?>
                                                id="actionStatus<?php echo $email_data["letterNo"] ?>">
                                                <option value="pending">Pending</option>
                                                <option value="forwarded">Forwarded</option>
                                            </select>
                                        </td>

                                        <?php if (!$isSent) { ?>
                                            <td>
                                                <button type="button" class="btn btn-primary updateButton"
                                                    data-email-id="<?php echo $email_data["letterNo"]; ?>"
                                                    onclick="update(<?php echo $email_data['letterNo'] ?>)">
                                                    Update
                                                </button>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div id="pagination"></div>
                </div>

                <!-- Modal for E-mail Actions -->
                <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
                    tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Insert New E-Mail</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row p-3">
                                    <div class="col-md-12 mb-4">
                                        <input type="email" class="form-control" placeholder="Sender Email" id="sender"
                                            aria-label="Sender Email">
                                    </div>
                                    <div class="col-12 mb-4">
                                        <input type="email" class="form-control" placeholder="Reciever Email"
                                            id="reciever" aria-label="Reciever Email">
                                    </div>
                                    <div class="col-12 mb-4">
                                        <input type="text" class="form-control" placeholder="Subject"
                                            aria-label="Subject" id="sender">
                                    </div>
                                    <div class="col-12 mb-4">
                                        <textarea class="form-control" placeholder="Content" aria-label="Content"
                                            id="content" rows="4" cols="50"></textarea>
                                    </div>
                                    <div class="col-12 mb-4">
                                        <input type="date" class="form-control" placeholder="Date" aria-label="Date"
                                            id="date">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <select class="form-control" id="action">
                                            <option value="pending">Pending</option>
                                            <option value="Action_taken">Action Taken</option>
                                        </select>
                                    </div>
                                    <div class="col-12 w-100">
                                        <button class="btn button-dark w-100" onclick="addEmail();">Add New
                                            E-Mail</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal for Daily Mail Actions -->
                <div class="modal fade" id="staticBackdrop2" data-bs-backdrop="static" data-bs-keyboard="false"
                    tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel2">Insert New Mail</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row p-3">
                                    <div class="col-md-12 mb-4">
                                        <input type="text" class="form-control" placeholder="Letter No(Default)"
                                            id="letter_no" aria-label="Letter No">
                                    </div>
                                    <div class="col-12 mb-4">
                                        <input type="date" class="form-control" placeholder="Letter Recieved Date"
                                            aria-label="recieved_date" id="recieved_date">
                                        <script>
                                            document.addEventListener("DOMContentLoaded", function () {
                                                const dateInput = document.getElementById("recieved_date");

                                                // Add the placeholder as text inside the input
                                                dateInput.addEventListener("focus", function () {
                                                    dateInput.placeholder = ""; // Remove placeholder when focused
                                                });

                                                dateInput.addEventListener("blur", function () {
                                                    if (!dateInput.value) {
                                                        dateInput.placeholder = "Recieved Date"; // Restore placeholder if input is empty
                                                    }
                                                });
                                            });
                                        </script>
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <input type="text" class="form-control" placeholder="Sender" id="Sender"
                                            aria-label="Sender">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <input type="text" class="form-control" placeholder="Subject" id="Subject"
                                            aria-label="Subject">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <input type="date" class="form-control" placeholder="Letter Date"
                                            id="letter_date" aria-label="Letter No">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <input type="email" class="form-control" placeholder="Letter No (On Letter)"
                                            id="letter_no" aria-label="Letter No">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <input type="email" class="form-control" placeholder="Letter No" id="letter_no"
                                            aria-label="Letter No">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <select class="form-control" id="action">
                                            <option value="pending">Pending</option>
                                            <option value="Action_taken">Action Taken</option>
                                        </select>
                                    </div>
                                    <div class="col-12 w-100">
                                        <button class="btn button-dark w-100" onclick="addEmail();">Add New
                                            Mail</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="styles/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>