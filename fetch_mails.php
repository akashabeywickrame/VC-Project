<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <?php
    session_start();
    require "Connection.php"; // Include your database connection file
    
    $selectedTab = isset($_GET["tab"]) ? $_GET["tab"] : "received"; // Get the selected tab from the query parameter
    $loggedInEmail = $_SESSION["u"]["email"]; // Get the logged-in user's email
    $loggedInName = $_SESSION["u"]["user_employment"];

    if ($selectedTab == 'sent') {

        ?>

        <!-- 

        Modal for Daily Mail Actions -->
        <div class="modal fade" id="staticBackdrop3" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel2">Edit Mail</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row p-3">
                            <div id="msg" class="alert alert-danger border-danger alert-dismissible fade show d-none"
                                role="alert">
                                <strong class="text-danger">ERROR ! :</strong><span class="error-msg text-black"></span>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Letter No</label>
                                <input type="text" class="form-control" disabled placeholder="Letter No(Default)"
                                    id="eletter_no" aria-label="Letter No">
                            </div>
                            <div class="col-12 mb-4">
                                <label class="mb-2">Date Recieved</label>
                                <input type="date" class="form-control" placeholder="Letter Recieved Date"
                                    aria-label="recieved_date" id="erecieved_date">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Sender</label>
                                <select class="form-control" id="eSender">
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
                                <label class="mb-2">Subject</label>
                                <input type="text" class="form-control" placeholder="Subject" id="eSubject"
                                    aria-label="Subject">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Content</label>
                                <input type="text" class="form-control" placeholder="Content" id="eContent"
                                    aria-label="Content">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Mail Type</label>
                                <select class="form-control" id="mailType">
                                    <option value="General Mail">General Mail</option>
                                    <option value="Academic Related Mail">Academic Related Mail</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Letter Date</label>
                                <input type="date" class="form-control" placeholder="Letter Date" id="eletter_date"
                                    aria-label="Letter No">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Number on Letter (Optional)</label>
                                <input type="text" class="form-control" placeholder="Letter No (On Letter - Optional)"
                                    id="eletter_no_optional" aria-label="Letter No">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">VC Directive</label>
                                <select class="form-control" id="eVCdirective">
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
                                <select class="form-control" id="erefference">
                                    <option value="undefined">None</option>
                                    <?php

                                    $mail_rs1 = Database::search("SELECT `user_employment` FROM `users`");
                                    $mail_num = $mail_rs1->num_rows;

                                    for ($i = 0; $i < $mail_num; $i++) {
                                        $mail_data1 = $mail_rs1->fetch_assoc();
                                        ?>
                                        <option value="<?php echo $mail_data1['user_employment'] ?>">
                                            <?php echo $mail_data1['user_employment'] ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Date sent to the Reference(Optional)</label>
                                <input type="date" class="form-control" placeholder="Letter Date"
                                    id="eletter_date_reference" aria-label="Letter No">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Remarks</label>
                                <input type="text Area" class="form-control" placeholder="Remarks" id="eremarks"
                                    aria-label="Letter No">
                            </div>
                            <div class="col-12 w-100">
                                <button class="btn button-dark w-100" id="updateMailButton" data-letter-no=""
                                    onclick="updateMail(document.getElementById('eletter_no').value);">
                                    Update
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal for Daily Mail Actions -->
        <?php

        // Fetch sent mails
        $mail_rs = Database::search("SELECT * FROM `mails` WHERE sender LIKE '%" . $loggedInName . "%'");
        $mail_num = $mail_rs->num_rows;

        for ($i = 0; $i < $mail_num; $i++) {
            $mail_data = $mail_rs->fetch_assoc();
            $isSent = ($mail_data["sender"] == $loggedInEmail); // Check if the email was sent by the logged-in user
            ?>
            <tr>
                <td><?php echo $mail_data["letterNo"]; ?></td>
                <td><?php echo $mail_data["recievedDate"]; ?></td>
                <td><?php echo $mail_data["sender"]; ?></td>
                <td><?php echo $mail_data["subject"]; ?></td>
                <td><textarea><?php echo $mail_data["content"]; ?></textarea></td>
                <td><?php echo $mail_data["mailtype"]; ?></td>
                <td><?php echo $mail_data["letterDate"]; ?></td>
                <td><?php echo $mail_data["letterNumer"]; ?></td>
                <td><?php echo $mail_data["vcDirective"]; ?></td>
                <td><?php echo $mail_data["refferedTo"]; ?></td>
                <td><?php echo $mail_data["dateSentToReference"]; ?></td>
                <td>
                    <?php if ($mail_data["vcDirective"] == "pending") { ?>
                        <h5>
                            <div class="badge alert-danger" role="alert">
                                <?php echo $mail_data["vcDirective"]; ?>
                            </div>
                        </h5>
                    <?php } else { ?>
                        <h5>
                            <div class="badge alert-success" role="alert">
                                <?php echo $mail_data["vcDirective"]; ?>
                            </div>
                        </h5>
                    <?php } ?>
                </td>
                <td>
                    <textarea class="form-control remarksTextarea" rows="3"
                        data-email-id="<?php echo $mail_data["letterNo"]; ?>" disabled
                        id="remarks<?php echo $mail_data["letterNo"]; ?>"><?php echo htmlspecialchars($mail_data["suggestions"]); ?></textarea>
                </td>

                <!-- Update button will only appear for received emails -->
                <?php
                if ($loggedInName == 'Vice Chancellor') {
                    ?>
                    <td id="updateBtnRow d-grid">
                        <button type="button" class="btn btn-primary mb-2 w-100 edit"
                            data-email-id="<?php echo $mail_data["letterNo"]; ?>" id="editBtn" onclick="openModal2(this);">
                            Edit
                        </button>
                        <button type="button" class="btn btn-danger w-100" data-email-id="<?php echo $mail_data["letterNo"]; ?>"
                            onclick="deleteMail('<?php echo $mail_data['letterNo']; ?>');">
                            Delete
                        </button>
                    </td>
                    <?php
                }
                ?>
            </tr>
            <?php
        }
    } else {

        ?>

        <!-- Modal for Daily Mail Actions -->
        <div class="modal fade" id="staticBackdrop1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Edit Mail</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row p-3">
                            <div id="msg" class="alert alert-danger border-danger alert-dismissible fade show d-none"
                                role="alert">
                                <strong class="text-danger">ERROR ! :</strong><span class="error-msg text-black"></span>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Letter No</label>
                                <input type="text" class="form-control" disabled placeholder="Letter No(Default)"
                                    id="eletter_no1" aria-label="Letter No">
                            </div>
                            <div class="col-12 mb-4">
                                <label class="mb-2">Date Recieved</label>
                                <input type="date" class="form-control" placeholder="Letter Recieved Date"
                                    aria-label="recieved_date" id="erecieved_date1">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Sender</label>
                                <select class="form-control" id="eSender1">
                                    <?php

                                    $mail_rs = Database::search("SELECT `user_employment` FROM `users`");
                                    $mail_num = $mail_rs->num_rows;

                                    for ($i = 0; $i < $mail_num; $i++) {
                                        $mail_data2 = $mail_rs->fetch_assoc();
                                        ?>
                                        <option value="<?php echo $mail_data2['user_employment'] ?>">
                                            <?php echo $mail_data2['user_employment'] ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Subject</label>
                                <input type="text" class="form-control" placeholder="Subject" id="eSubject1"
                                    aria-label="Subject">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Content</label>
                                <input type="text" class="form-control" placeholder="Content" id="eContent1"
                                    aria-label="Content">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Mail Type</label>
                                <select class="form-control" id="mailType1">
                                    <option value="General Mail">General Mail</option>
                                    <option value="Academic Related Mail">Academic Related Mail</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Letter Date</label>
                                <input type="date" class="form-control" placeholder="Letter Date" id="eletter_date1"
                                    aria-label="Letter No">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Number on Letter (Optional)</label>
                                <input type="text" class="form-control" placeholder="Letter No (On Letter - Optional)"
                                    id="eletter_no_optional1" aria-label="Letter No">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">VC Directive</label>
                                <select class="form-control" id="eVCdirective1">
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
                                <select class="form-control" id="erefference1">
                                    <option value="undefined">None</option>
                                    <?php

                                    $mail_rs1 = Database::search("SELECT `user_employment` FROM `users`");
                                    $mail_num = $mail_rs1->num_rows;

                                    for ($i = 0; $i < $mail_num; $i++) {
                                        $mail_data1 = $mail_rs1->fetch_assoc();
                                        ?>
                                        <option value="<?php echo $mail_data1['user_employment'] ?>">
                                            <?php echo $mail_data1['user_employment'] ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Date sent to the Reference(Optional)</label>
                                <input type="date" class="form-control" placeholder="Letter Date"
                                    id="eletter_date_reference1" aria-label="Letter No">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="mb-2">Remarks</label>
                                <input type="text Area" class="form-control" placeholder="Remarks" id="eremarks1"
                                    aria-label="Letter No">
                            </div>
                            <div class="col-12 w-100">
                                <button class="btn button-dark w-100" id="updateMailButton" data-letter-no=""
                                    onclick="updateMail2(document.getElementById('eletter_no1').value);">
                                    Update
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal for Daily Mail Actions -->

        <?php

        // Fetch received mails
        $mail_rs = Database::search("SELECT * FROM `mails` WHERE refferedTo LIKE '%" . $loggedInName . "%'");
        $mail_num = $mail_rs->num_rows;

        for ($i = 0; $i < $mail_num; $i++) {
            $mail_data = $mail_rs->fetch_assoc();
            $isSent = ($mail_data["refferedTo"] == $loggedInEmail); // Check if the email was sent by the logged-in user
            ?>
            <tr>
                <td><?php echo $mail_data["letterNo"]; ?></td>
                <td><?php echo $mail_data["recievedDate"]; ?></td>
                <td><?php echo $mail_data["sender"]; ?></td>
                <td><?php echo $mail_data["subject"]; ?></td>
                <td><textarea disabled><?php echo $mail_data["content"]; ?></textarea></td>
                <td><?php echo $mail_data["mailtype"]; ?></td>
                <td><?php echo $mail_data["letterDate"]; ?></td>
                <td><?php echo $mail_data["letterNumer"]; ?></td>
                <td class="w-5"><select class="form-control" id="VCdirective<?php echo $mail_data["letterNo"]; ?>">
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
                    </select></td>
                <td><?php echo $mail_data["refferedTo"]; ?></td>
                <td><?php echo $mail_data["dateSentToReference"]; ?></td>
                <td>
                    <?php if ($mail_data["action"] == "pending") { ?>
                        <h5>
                            <div class="badge alert-danger" role="alert">
                                <?php echo $mail_data["action"]; ?>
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
                    <textarea class="form-control remarksTextarea" rows="3"
                        data-email-id="<?php echo $mail_data["letterNo"]; ?>"
                        id="remarks<?php echo $mail_data["letterNo"]; ?>"><?php echo htmlspecialchars($mail_data["suggestions"]); ?>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </textarea>
                </td>

                <!-- Update button will only appear for received emails -->
                <td id="updateBtnRow d-grid">
                    <?php
                    if ($loggedInName == 'Vice Chancellor') {
                        ?>
                        <!-- <button type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop1"
                        class="btn btn-primary mb-2 w-100 edit" data-email-id="<?php echo $mail_data["letterNo"]; ?>">
                        Edit
                    </button> -->
                        <button type="button" class="btn btn-primary mb-2 w-100 edit"
                            data-email-id="<?php echo $mail_data["letterNo"]; ?>" id="editBtn" onclick="openModal(this);">
                            Edit
                        </button>
                        <button type="button" class="btn btn-danger w-100" data-email-id="<?php echo $mail_data["letterNo"]; ?>"
                            onclick="deleteMail('<?php echo $mail_data['letterNo']; ?>');">
                            Delete
                        </button>
                        <?php
                    } else {
                        ?>
                        <button type="button" class="btn btn-primary updateButton mb-2 w-100"
                            data-email-id="<?php echo $mail_data["letterNo"]; ?>"
                            onclick="updateMail3('<?php echo $mail_data['letterNo']; ?>');">
                            Update
                        </button>
                        <?php
                    }
                    ?>
                </td>
            </tr>
            <?php
        }
    }

    ?>
    <script src="styles/script.js"></script>
    <script type="text/javascript">
        // $(document).ready(function () {
        //     $(document).on('click', '.edit', function () {
        //         alert("Edit button clicked!");
        //     });
        // });
    </script>
</body>

</html>