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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="icon" class="icon" href="resources//logo2.png" sizes="16x16">
    <link rel="stylesheet" href="styles/style.css">
    <!-- PDF Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

</head>

<body onload="filterEmails('sent')">
    <?php
    $selectedTab = isset($_GET["tab"]) ? $_GET["tab"] : "received"; // Get the selected tab from the query parameter
    $loggedInEmail = $_SESSION["u"]["email"]; // Get the logged-in user's email
    $loggedInName = $_SESSION["u"]["user_employment"];
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const rowsPerPage = 2;
            const table = document.getElementById("mailTable");
            const rows = Array.from(table.getElementsByTagName("tr")).slice(1); // Exclude header row
            const pageCount = Math.ceil(rows.length / rowsPerPage);
            const pagination = document.getElementById("pagination");

            function showPage(page) {
                rows.forEach((row, index) => {
                    row.style.display = (index >= (page - 1) * rowsPerPage && index < page * rowsPerPage) ? "table-row" : "none";
                });
            }

            function createPagination() {
                pagination.innerHTML = "";
                for (let i = 1; i <= pageCount; i++) {
                    let li = document.createElement("li");
                    li.className = "page-item";
                    if (i === 1) li.classList.add("active");
                    let a = document.createElement("a");
                    a.className = "page-link";
                    a.href = "#";
                    a.textContent = i;
                    a.addEventListener("click", function (e) {
                        e.preventDefault();
                        document.querySelectorAll(".pagination .page-item").forEach(el => el.classList.remove("active"));
                        li.classList.add("active");
                        showPage(i);
                    });
                    li.appendChild(a);
                    pagination.appendChild(li);
                }
            }

            showPage(1);
            createPagination();
        });
    </script>
    <?php
    $selectedTab;
    // $email_rs = Database::search("SELECT * FROM `emails` WHERE sender='" . $_SESSION["u"]["email"] . "' UNION SELECT * FROM `emails` WHERE receiver='" . $_SESSION["u"]["email"] . "'");
    // $email_rs = Database::search("SELECT * FROM `emails`");
    // $email_num = $email_rs->num_rows;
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
                        <strong>Hello, <?php echo $_SESSION["u"]["user_employment"]; ?></strong>
                    </span>
                </li>
                <?php
                if ($loggedInEmail == 'Vice Chancellor') {
                    ?>
                    <li class="nav-item">
                        <a class="btn btn-light" href="register.php">Register User</a>
                    </li>
                    <?php
                }
                ?>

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
                    <a href="#" class="nav-link tabView active" aria-current="page" onclick="filterEmails('sent')">
                        <?php $selectedTab = 'sent'; ?>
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
                    <a href="#" class="nav-link tabView link-dark" onclick="filterEmails('received')">
                        <?php $selectedTab = 'received'; ?>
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
                <button class="nav-link" id="emails-tab" data-bs-toggle="tab" data-bs-target="#emails" type="button"
                    role="tab" aria-controls="emails" aria-selected="true">Emails</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="daily-mails-tab" data-bs-toggle="tab" data-bs-target="#daily-mails"
                    type="button" role="tab" aria-controls="daily-mails" aria-selected="false">Mails</button>
            </li>
        </ul>
        <div class="tab-content mt-3">
            <!-- Emails Tab -->
            <div class="tab-pane fade show active" id="emails" role="tabpanel" aria-labelledby="emails-tab">
                <!-- Filter Section -->
                <div class="container mt-4">
                    <div class="d-flex gap-3 justify-content-start">
                        <h2>E-Mail Information</h2>
                        <?php $loggedInUser = $_SESSION["u"]["email"];

                        if ($loggedInUser == 'vcoffice@gs.pdn.ac.lk') {
                            ?>
                            <button class="btn button-dark" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Add New
                                E-Mail</button>
                            <?php
                        }

                        ?>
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
                                                <input type="email" class="form-control" placeholder="Sender Email"
                                                    id="sender_e" aria-label="Sender Email">
                                            </div>
                                            <div class="col-12 mb-4">
                                                <input type="email" class="form-control" placeholder="Reciever Email"
                                                    id="reciever_e" aria-label="Reciever Email">
                                            </div>
                                            <div class="col-12 mb-4">
                                                <input type="text" class="form-control" placeholder="Subject"
                                                    aria-label="Subject" id="subject_e">
                                            </div>
                                            <div class="col-12 mb-4">
                                                <input class="form-control" placeholder="Content" aria-label="Content"
                                                    id="content_e" rows="4" cols="50">
                                            </div>
                                            <div class="col-12 mb-4">
                                                <input type="date" class="form-control" placeholder="Date"
                                                    aria-label="Date" id="date_e">
                                            </div>
                                            <div class="col-md-12 mb-4">
                                                <select class="form-control" id="action_e">
                                                    <option value="pending">Pending</option>
                                                    <option value="forwarded">Forwarded</option>
                                                    <option value="action taken">Action Taken</option>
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
                    </div>
                    <div class="row mb-3 mt-3">
                        <div class="d-flex col-md-6 col-lg-6 mb-2 gap-3">
                            <input type="text" name="search" value="" class="form-control" placeholder="Search..."
                                id="searchQuery1" autocomplete="off">
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2">
                            <select class="form-control" id="facultyFilter">
                                <option value>Filter by Faculty</option>
                                <option value="Engineering">Engineering</option>
                                <option value="Science">Science</option>
                                <option value="Arts">Arts</option>
                                <option value="Business">Business</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-3 d-flex align-items-center">
                            <label class="me-3">Date recieved:</label>
                            <input type="date" class="form-control" id="dateFilterTo">
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 d-flex align-items-center">
                            <label class="me-3">Date sent:</label>
                            <input type="date" class="form-control" id="dateFilterFrom">
                        </div>
                        <div class="col-md-6 col-lg-3 d-flex align-items-center">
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

                    <!-- EMail Information Table -->
                    <div class="table-responsive">
                        <table id="mailTable" class="table table-striped table-bordered">
                            <thead class="tablehead email-table-head">
                                <tr>
                                    <td class="email-header">ID</td>
                                    <td class="email-header">Sender Email</td>
                                    <td class="email-header">Reciever Email</td>
                                    <td class="email-header">Subject</td>
                                    <td class="email-header">Content</td>
                                    <td class="email-header">Date</td>
                                    <td id="actionTaken1" class="email-header">Action Taken</td>
                                    <td class="email-header">Status</td>
                                    <td class="email-header w-2">Remarks</td>
                                    <td id="actionButton">Action</td>

                                </tr>
                            </thead>
                            <tbody id="email-table-body">
                                <!-- Emails will be dynamically loaded here -->
                            </tbody>

                        </table>
                        <!-- <button id="actionButton" class="btn btn-primary">Action Button</button> -->
                    </div>
                </div>

                <!-- Modal for Actions -->

            </div>

            <!-- Daily Mails Tab -->

            <?php

            ?>

            <div class="tab-pane fade" id="daily-mails" role="tabpanel" aria-labelledby="daily-mails-tab">
                <ul class="nav nav-pills nav-fill mb-4">
                    <li class="nav-item">
                        <a class="nav-link active" id="generalMail" aria-current="page"
                            onclick="filterTableMail('generalMail')">General Mails</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="academic_related_mails"
                            onclick="filterTableMail('academic_related_mails')">Academic Related
                            Mails</a>
                    </li>
                </ul>
                <div class="container mt-4">

                    <div class="d-flex gap-3 justify-content-start">
                        <h2>Mail Information</h2>
                        <?php $loggedInUser = $_SESSION["u"]["email"];

                        if ($loggedInUser == 'vcoffice@gs.pdn.ac.lk') {
                            ?>
                            <button class="btn button-dark" data-bs-toggle="modal" data-bs-target="#staticBackdrop2">Add
                                New Mail
                            </button>

                            <button class="btn btn-success ms-auto" id="downloadPdfBtn"
                                onclick="downloadTableAsPDF()">Download as PDF
                            </button>
                            <?php
                        }
                        ?>

                    </div>
                    <div class="row mb-3 mt-3">
                        <div class="d-flex col-md-6 mb-2 gap-3">
                            <input type="text" class="form-control" placeholder="Search by subject..." id="searchQuery2"
                                onkeyup="myFunction()">
                        </div>
                        <div class="col-md-6 col-lg-6 mb-2 d-flex">
                            <label class="mb-2">VC Directive</label>
                            <select class="form-control" id="eVCdirective2">
                                <option value="Approved">Approved</option>
                                <option value="Recommended & Forwarded">Recommended & Forwarded</option>
                                <option value="Signed">Signed</option>
                                <option value="Reffered to">Reffered to</option>
                                <option value="File">File</option>
                                <option value="Noted">Noted</option>
                                <option value="Diary">Diary</option>
                                <option value="Recommended">Recommended</option>
                                <option value="Forwarded">Forwarded</option>
                                <option value="Permission Granted">Permission Granted</option>
                                <option value="Appointed">Appointed</option>
                                <option value="Return">Return</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-3 d-flex align-items-center">
                            <label class="me-3">Date recieved:</label>
                            <input type="date" class="form-control" id="dateFilterTo">
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 d-flex align-items-center">
                            <label class="me-3">Date sent:</label>
                            <input type="date" class="form-control" id="dateFilterFrom">
                        </div>
                        <div class="col-md-6 col-lg-3 d-flex align-items-center">
                            <label class="me-3">Letter Date To:</label>
                            <input type="date" class="form-control" id="letterDateFilterTo">
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2 d-flex align-items-center">
                            <label class="me-3">Letter Date From:</label>
                            <input type="date" class="form-control" id="letterDateFilterFrom">
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2">
                            <button class="btn btn-primary w-100" onclick="myFunction()">Apply Filters</button>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-2">
                            <button class="btn btn-secondary w-100" onclick="clearAllFilters()">Clear Filters</button>
                        </div>
                    </div>

                    <!-- Mail Information Table -->
                    <div class="table-responsive">
                        <table id="mailTable" class="table table-striped table-bordered">
                            <thead class="tablehead mail-table-head">
                                <tr class="align-items-center justify-content-center">
                                    <td class="mail-header">Letter No</td>
                                    <td class="mail-header">Date Recieved</td>
                                    <td class="mail-header">Sender</td>
                                    <td class="mail-header">Subject</td>
                                    <td class="mail-header">Content</td>
                                    <td class="mail-header">Mail Type</td>
                                    <td class="mail-header">Letter Date</td>
                                    <td class="mail-header">Number on Letter</td>
                                    <td class="mail-header">VC Directive</td>
                                    <td class="mail-header">Reffered To</td>
                                    <td class="mail-header">Date sent to refered entity</td>
                                    <td id="actionButton">Action</td>
                                    <td class="mail-header w-2">Remarks</td>
                                    <td class="mail-header updateBtn">Update</td>
                                </tr>
                            </thead>
                            <tbody id="mail-table-body">
                                <!-- Mails will be dynamically loaded here -->
                            </tbody>
                        </table>
                    </div>
                    <!-- <div id="pagination"></div> -->
                </div>

                <!-- Modal for E-mail Actions -->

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
                                    <div id="msg"
                                        class="alert alert-danger border-danger alert-dismissible fade show d-none"
                                        role="alert">
                                        <strong class="text-danger">ERROR ! :</strong><span
                                            class="error-msg text-black"></span>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <input type="text" class="form-control" placeholder="Letter No(Default)"
                                            id="letter_no" aria-label="Letter No">
                                    </div>
                                    <div class="col-12 mb-4">
                                        <label class="mb-2">Date Recieved</label>
                                        <input type="date" class="form-control" placeholder="Letter Recieved Date"
                                            aria-label="recieved_date" id="recieved_date">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <label class="mb-2">Sender</label>
                                        <select class="form-control" id="Sender">
                                            <?php

                                            $mail_rs = Database::search("SELECT `user_employment` FROM `users`");
                                            $mail_num = $mail_rs->num_rows;

                                            for ($i = 0; $i < $mail_num; $i++) {
                                                $mail_data = $mail_rs->fetch_assoc();
                                                ?>
                                                <option value="<?php echo $mail_data['user_employment'] ?>">
                                                    <?php echo $mail_data['user_employment'] ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <input type="text" class="form-control" placeholder="Subject" id="Subject"
                                            aria-label="Subject">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <input type="text" class="form-control" placeholder="Content" id="Content"
                                            aria-label="Content">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <label class="mb-2">Letter Date</label>
                                        <input type="date" class="form-control" placeholder="Letter Date"
                                            id="letter_date" aria-label="Letter No">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <input type="text" class="form-control"
                                            placeholder="Letter No (On Letter - Optional)" id="letter_no_optional"
                                            aria-label="Letter No">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <label class="mb-2">Mail Type</label>
                                        <select class="form-control" id="mailType">
                                            <option value="General Mail">General Mail</option>
                                            <option value="Academic Related Mail">Academic Related Mail</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <label class="mb-2">VC Directive</label>
                                        <select class="form-control" id="VCdirective">
                                            <option value="Approved">Approved</option>
                                            <option value="Recommended & Forwarded">Recommended & Forwarded</option>
                                            <option value="Signed">Signed</option>
                                            <option value="Reffered to">Reffered to</option>
                                            <option value="File">File</option>
                                            <option value="Noted">Noted</option>
                                            <option value="Diary">Diary</option>
                                            <option value="Recommended">Recommended</option>
                                            <option value="Forwarded">Forwarded</option>
                                            <option value="Permission Granted">Permission Granted</option>
                                            <option value="Appointed">Appointed</option>
                                            <option value="Return">Return</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <label class="mb-2">Reffered Entity (Optional)</label>
                                        <select class="form-control" id="refference">
                                            <option value="undefined">None</option>
                                            <?php

                                            $mail_rs = Database::search("SELECT `user_employment` FROM `users`");
                                            $mail_num = $mail_rs->num_rows;

                                            for ($i = 0; $i < $mail_num; $i++) {
                                                $mail_data = $mail_rs->fetch_assoc();
                                                ?>
                                                <option value="<?php echo $mail_data['user_employment'] ?>">
                                                    <?php echo $mail_data['user_employment'] ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <label class="mb-2">Date sent to the Reference(Optional)</label>
                                        <input type="date" class="form-control" placeholder="Letter Date"
                                            id="letter_date_reference" aria-label="Letter No">
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <input type="text Area" class="form-control" placeholder="Remarks" id="remarks"
                                            aria-label="Letter No">
                                    </div>
                                    <div class="col-12 w-100">
                                        <button class="btn button-dark w-100" onclick="addNewMail();">Add New
                                            Mail</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Pagination -->
        <nav aria-label="...">
            <ul class="pagination justify-content-center mt-4" id="pagination">
                <!-- Pagination buttons will be dynamically added here by JavaScript -->
            </ul>
        </nav>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="styles/script.js"></script>
    <script>
        function myFunction() {
            // Get filter values
            var searchText = document.getElementById("searchQuery2").value.toUpperCase();
            var vcDirective = document.getElementById("eVCdirective2").value;
            var dateReceivedTo = document.getElementById("dateFilterTo").value;
            var dateReceivedFrom = document.getElementById("dateFilterFrom").value;
            var letterDateTo = document.getElementById("letterDateFilterTo").value;
            var letterDateFrom = document.getElementById("letterDateFilterFrom").value;

            // Get table and rows
            var table = document.getElementById("mail-table-body");
            var rows = table.getElementsByTagName("tr");

            // Loop through all rows
            for (var i = 0; i < rows.length; i++) {
                var row = rows[i];
                var cells = row.getElementsByTagName("td");

                // Subject filter (column 3)
                var subject = cells[3] ? (cells[3].textContent || cells[3].innerText) : "";

                // VC Directive filter (column 8, which contains a <select>)
                var directiveSelect = cells[11] ? cells[11].querySelector('select') : null;
                var directiveValue = directiveSelect ? directiveSelect.value : "";

                // Date filters
                var dateReceived = cells[1] ? (cells[1].textContent || cells[1].innerText) : "";
                var letterDate = cells[6] ? (cells[6].textContent || cells[6].innerText) : "";

                // Apply filters
                var matchesSearch = searchText === "" || subject.toUpperCase().indexOf(searchText) > -1;
                var matchesDirective = vcDirective === "" || directiveValue === vcDirective;

                // Date Received filter (between from and to)
                var matchesDateReceived = true;
                if (dateReceivedFrom && dateReceived) {
                    matchesDateReceived = (dateReceived >= dateReceivedFrom);
                }
                if (matchesDateReceived && dateReceivedTo && dateReceived) {
                    matchesDateReceived = (dateReceived <= dateReceivedTo);
                }

                // Letter Date filter (between from and to)
                var matchesLetterDate = true;
                if (letterDateFrom && letterDate) {
                    matchesLetterDate = (letterDate >= letterDateFrom);
                }
                if (matchesLetterDate && letterDateTo && letterDate) {
                    matchesLetterDate = (letterDate <= letterDateTo);
                }

                // Show row only if it matches all active filters
                if (matchesSearch && matchesDirective && matchesDateReceived && matchesLetterDate) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        }


        function clearAllFilters() {
            // Clear search text
            document.getElementById("searchQuery2").value = "";

            // Reset VC Directive dropdown
            document.getElementById("eVCdirective2").value = "";

            // Clear date filters
            document.getElementById("dateFilterTo").value = ""; // Date received
            document.getElementById("dateFilterFrom").value = ""; // Date sent

            // Clear letter date filters
            document.getElementById("letterDateFilterTo").value = "";
            document.getElementById("letterDateFilterFrom").value = "";

            // Show all rows in the table
            var table = document.getElementById("mail-table-body");
            var rows = table.getElementsByTagName("tr");

            for (var i = 0; i < rows.length; i++) {
                rows[i].style.display = "";
            }

            // Show success message
            alert("All filters have been cleared!");
        }
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            $("#eVCdirective1").on('change', function () {
                console.log("Called")
                myFunction();
            });
        });

        // function handleResults(request, dropdown) {
        //     var value = $(this).val();
        //     // alert(value);
        //     $.ajax({
        //         url: "fetch.php",
        //         type: "POST",
        //         data: 'request=' + value,
        //         beforeSend: function () {
        //             $("#mail-table-body").html("<span>Its working....</span>");
        //         },
        //         success: function () {
        //             $("#mail-table-body").html(data);
        //         }
        //     })
        // }
    </script>

    <script>
        function filterByLetterDate() {
            // Get letter date filter values
            var letterDateTo = document.getElementById("letterDateFilterTo").value;
            var letterDateFrom = document.getElementById("letterDateFilterFrom").value;

            // Get table and rows
            var table = document.getElementById("mail-table-body");
            var rows = table.getElementsByTagName("tr");

            // Loop through all rows
            for (var i = 0; i < rows.length; i++) {
                var row = rows[i];
                var cells = row.getElementsByTagName("td");

                // Get letter date value (column index 6)
                var letterDate = cells[6] ? cells[6].textContent || cells[6].innerText : "";

                // Check if row matches letter date filters
                var matchesLetterDateTo = letterDateTo === "" || (letterDate && letterDate <= letterDateTo);
                var matchesLetterDateFrom = letterDateFrom === "" || (letterDate && letterDate >= letterDateFrom);

                // Show row only if it matches letter date filters
                if (matchesLetterDateTo && matchesLetterDateFrom) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        }
    </script>

    <script>
        function filterTable() {
            // Call the myFunction to apply all filters
            myFunction();
        }
    </script>

    <script>
        function resetFilters() {
            // Call the clearAllFilters function to reset all filters
            clearAllFilters();
        }
    </script>

</body>

</html>