function filterTable() {
    var directive = document.getElementById("eVCdirective1").value;
    var searchQuery2 = document.getElementById("searchQuery2").value;
    var dateFilterTo = document.getElementById("dateFilterTo").value;
    var dateFilterFrom = document.getElementById("dateFilterFrom").value;

    var tableBody = document.getElementById("mail-table-body");
    var rows = tableBody.getElementsByTagName("tr");

    // Get the current active tab
    var generalTab = document.getElementById('generalMail');
    var academicTab = document.getElementById('academic_related_mails');
    var currentMailType = generalTab.classList.contains('active') ? 'General Mail' : 'Academic Related Mail';

    for (var i = 0; i < rows.length; i++) {
        var row = rows[i];
        var cells = row.getElementsByTagName("td");

        if (cells.length > 0) {
            var mailTypeCell = cells[5];
            var mailTypeText = mailTypeCell ? (mailTypeCell.textContent || mailTypeCell.innerText).trim() : "";

            // Only process rows that match the current mail type
            if (mailTypeText === currentMailType) {
                var showRow = true;

                // Check VC Directive filter
                if (directive) {
                    var directiveCell = cells[8];
                    var directiveText = directiveCell ? (directiveCell.textContent || directiveCell.innerText).trim() : "";
                    if (directiveText !== directive) {
                        showRow = false;
                    }
                }

                // Check date filters
                if (dateFilterFrom) {
                    var dateCell = cells[1]; // Date received cell
                    var dateText = dateCell ? (dateCell.textContent || dateCell.innerText).trim() : "";
                    if (dateText < dateFilterFrom) {
                        showRow = false;
                    }
                }

                if (dateFilterTo) {
                    var dateCell = cells[1]; // Date received cell
                    var dateText = dateCell ? (dateCell.textContent || dateCell.innerText).trim() : "";
                    if (dateText > dateFilterTo) {
                        showRow = false;
                    }
                }

                // Check search text if provided
                if (searchQuery2) {
                    var found = false;
                    for (var j = 0; j < cells.length; j++) {
                        var cellText = cells[j].textContent || cells[j].innerText;
                        if (cellText.toLowerCase().indexOf(searchQuery2.toLowerCase()) > -1) {
                            found = true;
                            break;
                        }
                    }
                    showRow = showRow && found;
                }

                row.style.display = showRow ? "" : "none";
            }
        }
    }
}




// function openModal(subject, faculty) {
//     document.getElementById("modalSubject").innerText = subject;
//     document.getElementById("modalFaculty").innerText = faculty;
//     const modal = new bootstrap.Modal(document.getElementById('exampleModal'));
//     modal.show();
// }

// function sendToRequiredPerson() {
//     alert("Mail has been sent to the required person.");
//     const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModal'));
//     modal.hide();
// }

// function markAsActioned() {
//     alert("Mail has been marked as actioned.");
//     const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModal'));
//     modal.hide();
// }

// function filterTable() {
//     const faculty = document.getElementById("facultyFilter").value;
//     const date = document.getElementById("dateFilter").value;
//     const rows = document.querySelectorAll("#mailTable tr");

//     rows.forEach(row => {
//         const rowFaculty = row.cells[2].innerText;
//         const rowDate = row.cells[3].innerText;
//         const matchesFaculty = faculty === "" || rowFaculty === faculty;
//         const matchesDate = date === "" || rowDate === date;

//         row.style.display = matchesFaculty && matchesDate ? "" : "none";
//     });
// }

function resetFilters() {
    document.getElementById("facultyFilter").value = "";
    document.getElementById("dateFilter").value = "";
    filterTable();
    filterEmails('sent');
}
var sentEmail = true;

function login() {
    // Get values from input fields
    var email = document.getElementById("email").value;
    var password = document.getElementById("password").value;
    var rememberme = document.getElementById("checkBox").checked;

    // Set up FormData
    var formData = new FormData();
    formData.append("e", email);
    formData.append("p", password);
    formData.append("rm", rememberme);
    console.log(formData);
    // Create a new XMLHttpRequest
    var r = new XMLHttpRequest();

    // Handle response
    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                window.location = "user-home.php";
            } else if (t == "success1") {
                window.location = "user-home.php";
            } else {
                document.getElementById("msg").classList.remove("d-none");
                document.getElementById("msg").children[1].innerHTML = t;
            }
        }
    };

    // Open and send the request
    r.open("POST", "login.php", true);
    r.send(formData);
}

function register(event) {
    event.preventDefault();

    var fname = document.getElementById("fname").value;
    var lname = document.getElementById("lname").value;
    var username = document.getElementById("username").value;
    var employment = document.getElementById("employment").value;
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmPassword").value;

    // Set up FormData
    var formData = new FormData();
    formData.append("f", fname);
    formData.append("l", lname);
    formData.append("un", username);
    formData.append("em", employment);
    formData.append("p", password);
    formData.append("cp", confirmPassword);
    console.log(formData);
    // Create a new XMLHttpRequest
    var r = new XMLHttpRequest();

    // Handle response
    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                window.location = "index.php";
            } else {
                document.getElementById("msg").classList.remove("d-none");
                document.getElementById("msg").children[1].innerHTML = " " + t;
            }
        }
    };

    // Open and send the request
    r.open("POST", "registerProcess.php", true);
    r.send(formData);
}

window.filterEmails = filterEmails;

document.addEventListener("DOMContentLoaded", function () {
    const defaultTab = new URL(window.location.href).searchParams.get("tab") || "sent";
    filterEmails(defaultTab);
});

function filterEmails(type) {
    // Update the URL with the selected tab
    const newUrl = window.location.pathname + "?tab=" + type;
    history.pushState(null, "", newUrl);

    // Fetch emails from the server based on the selected tab
    fetch(`fetch-emails.php?tab=${type}`)
        .then(response => response.text())
        .then(data => {
            // Update the table content with the fetched data
            document.getElementById("email-table-body").innerHTML = data;

            // Show/hide columns and buttons based on the selected tab
            const actionTakenColumns = document.querySelectorAll('.actionTakenColumn');
            const actionTakenHeader = document.getElementById('actionTaken1');
            const actionButton = document.getElementById('actionButton');
            const updateButtons = document.querySelectorAll('.updateButton');
            const textAreas = document.querySelectorAll('textarea');
            const directive = document.querySelectorAll('vcDirective');

            if (type === 'sent') {
                // Hide "Action Taken" column and buttons for sent emails
                // actionButton.classList.add('d-none');
                directive.forEach(directive => directive.disabled = true);
                actionTakenHeader.remove();
                updateButtons.forEach(button => button.classList.add('d-none'));
                actionTakenColumns.forEach(cell => cell.style.display = 'none');
                textAreas.forEach(textArea => textArea.disabled = true);
            } else {
                // Show "Action Taken" column and buttons for received emails
                // actionButton.classList.remove('d-none');
                document.querySelector('thead tr').appendChild(actionTakenHeader);
                updateButtons.forEach(button => button.classList.remove('d-none'));
                actionTakenColumns.forEach(cell => cell.style.display = '');
                textAreas.forEach(textArea => textArea.disabled = false);
            }
        });

    fetch(`fetch_mails.php?tab=${type}`)
        .then(response => response.text())
        .then(data => {
            // Update the table content with the fetched data
            document.getElementById("mail-table-body").innerHTML = data;

            // Show/hide columns and buttons based on the selected tab
            const actionTakenColumns = document.querySelectorAll('.actionTakenColumn');
            const actionButton = document.getElementById('actionButton');
            const updateButtons = document.querySelectorAll('.updateBtn'); // Corrected to use querySelectorAll
            const textAreas = document.querySelectorAll('textarea');
            const directive = document.querySelectorAll('vcDirective');
            const updateHeaders = document.querySelectorAll('.updateBtn');

            if (type === 'sent') {
                // Hide "Action Taken" column and buttons for sent emails
                actionButton.classList.add('d-none');
                directive.forEach(directive => directive.disabled = true);
                actionTakenColumns.forEach(cell => cell.style.display = 'none');
                textAreas.forEach(textArea => textArea.disabled = true);
                // updateButtons.forEach(button => button.classList.add('d-none')); // Iterate over NodeList
                // updateHeaders.forEach(header => header.classList.add('d-none')); // Iterate over NodeList
            } else {
                // Show "Action Taken" column and buttons for received emails
                actionButton.classList.remove('d-none');
                actionTakenColumns.forEach(cell => cell.style.display = '');
                updateButtons.forEach(button => button.classList.remove('d-none')); // Iterate over NodeList
                updateHeaders.forEach(header => header.classList.remove('d-none')); // Iterate over NodeList
            }
        });

    // Highlight the active tab
    document.querySelectorAll('.tabView').forEach(link => link.classList.remove('active'));
    document.querySelector(`.tabView[onclick="filterEmails('${type}')"]`).classList.add('active');
}



function update(id) {
    // Get values from the form fields
    var actionStatus = document.getElementById("actionStatus" + id).value;
    var remarks = document.getElementById("remarks" + id).value;

    // Create a new XMLHttpRequest object
    var r = new XMLHttpRequest();

    // Set up the request
    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;  // Get the server's response
            alert(t);
            if (t == 'success') {
                window.location.reload();
            }
        }
    }

    // Open the request, using POST method
    r.open("POST", "updateEmail.php", true);
    // Set the Content-Type header for POST data
    r.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    // Send the request with the data in the body (encoded as URL-encoded string)
    r.send("id=" + id + "&action=" + actionStatus + "&remarks=" + encodeURIComponent(remarks));
}


function updateMail(letterNo) {
    // Get values from the modal form fields

    var VCdirective = document.getElementById("eVCdirective").value;
    var remarks = document.getElementById("eremarks").value;
    // Create FormData object to send to server
    var formData = new FormData();
    formData.append("id", letterNo);
    formData.append("VCdirective", VCdirective);
    formData.append("letter_no", document.getElementById("eletter_no").value);
    formData.append("recieved_date", document.getElementById("erecieved_date").value);
    formData.append("Sender", document.getElementById("eSender").value);
    formData.append("Subject", document.getElementById("eSubject").value);
    formData.append("Content", document.getElementById("eContent").value);
    formData.append("letter_date", document.getElementById("eletter_date").value);
    formData.append("letter_no_optional", document.getElementById("eletter_no_optional").value);
    formData.append("refference", document.getElementById("erefference").value);
    formData.append("letter_date_reference", document.getElementById("eletter_date_reference").value);
    formData.append("mailType", document.getElementById("mailType").value);
    formData.append("remarks", remarks);

    // Create a new XMLHttpRequest
    var r = new XMLHttpRequest();

    // Handle response
    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                // Close the modal
                var modal = bootstrap.Modal.getInstance(document.getElementById("staticBackdrop1"));
                if (modal) {
                    modal.hide();
                }
                alert("Mail updated successfully!");
                // Reload the page to show updated data
                window.location.reload();
            } else {
                // Show error message in the modal
                document.getElementById("msg").classList.remove("d-none");
                document.getElementById("msg").children[1].innerHTML = " " + t;
            }
        }
    };

    // Open and send the request
    r.open("POST", "updateMail.php", true);
    r.send(formData);
}

function updateMail2(letterNo) {
    // Get values from the modal form fields

    var VCdirective = document.getElementById("eVCdirective1").value;
    var remarks = document.getElementById("eremarks1").value;
    // alert(VCdirective);
    // Create FormData object to send to server
    var formData = new FormData();
    formData.append("id", letterNo);
    formData.append("VCdirective", VCdirective);
    formData.append("letter_no", document.getElementById("eletter_no1").value);
    formData.append("recieved_date", document.getElementById("erecieved_date1").value);
    formData.append("Sender", document.getElementById("eSender1").value);
    formData.append("Subject", document.getElementById("eSubject1").value);
    formData.append("Content", document.getElementById("eContent1").value);
    formData.append("letter_date", document.getElementById("eletter_date1").value);
    formData.append("letter_no_optional", document.getElementById("eletter_no_optional1").value);
    formData.append("refference", document.getElementById("erefference1").value);
    formData.append("letter_date_reference", document.getElementById("eletter_date_reference1").value);
    formData.append("mailType", document.getElementById("mailType1").value);
    formData.append("remarks", remarks);

    // Create a new XMLHttpRequest
    var r = new XMLHttpRequest();

    // Handle response
    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                // Close the modal
                var modal = bootstrap.Modal.getInstance(document.getElementById("staticBackdrop1"));
                if (modal) {
                    modal.hide();
                }
                alert("Mail updated successfully!");
                // Reload the page to show updated data
                window.location.reload();
            } else {
                // Show error message in the modal
                document.getElementById("msg").classList.remove("d-none");
                document.getElementById("msg").children[1].innerHTML = " " + t;
            }
        }
    };

    // Open and send the request
    r.open("POST", "updateMail.php", true);
    r.send(formData);
}

function updateMail3(letterNo) {
    var VCdirective = document.getElementById("VCdirective" + letterNo).value;
    var remarks = document.getElementById("remarks" + letterNo).value;

    // Create FormData object to send to server
    var formData = new FormData();
    formData.append("id", letterNo);
    formData.append("VCdirective", VCdirective);
    formData.append("remarks", remarks);


    // Create a new XMLHttpRequest
    var r = new XMLHttpRequest();

    // Handle response
    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                // Close the modal
                alert("Mail updated successfully!");
                // Reload the page to show updated data
                window.location.reload();
            } else {
                // Show error message in the modal
                alert(t);
            }
        }
    };

    // Open and send the request
    r.open("POST", "updateMail-user.php", true);
    r.send(formData);
}


function addNewMail() {
    // alert("Mail");
    var letter_no = document.getElementById('letter_no').value;
    var recieved_date = document.getElementById('recieved_date').value;
    var Sender = document.getElementById('Sender').value;
    var Subject = document.getElementById('Subject').value;
    var Content = document.getElementById('Content').value;
    var letter_date = document.getElementById('letter_date').value;
    var letter_no_optional = document.getElementById('letter_no_optional').value;
    var VCdirective = document.getElementById('VCdirective').value;
    var mailType = document.getElementById('mailType').value;
    var refference = document.getElementById('refference').value;
    var letter_date_reference = document.getElementById('letter_date_reference').value;
    var remarks = document.getElementById('remarks').value;

    var formData = new FormData();

    formData.append("letter_no", letter_no);
    formData.append("recieved_date", recieved_date);
    formData.append("Sender", Sender);
    formData.append("Subject", Subject);
    formData.append("Content", Content);
    formData.append("letter_date", letter_date);
    formData.append("letter_no_optional", letter_no_optional);
    formData.append("VCdirective", VCdirective);
    formData.append("refference", refference);
    formData.append("letter_date_reference", letter_date_reference);
    formData.append("remarks", remarks);
    formData.append("mailtype", mailType);
    console.log(formData);
    // Create a new XMLHttpRequest
    var r = new XMLHttpRequest();

    // Handle response
    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            alert(t);
            if (t === "success") {
                window.location.reload();

            } else {
                document.getElementById("msg").classList.remove("d-none");
                document.getElementById("msg").children[1].innerHTML = " " + t;
            }
        }
    };

    // Open and send the request
    r.open("POST", "addMailProcess.php", true);
    r.send(formData);

}

function openMail(evt, type) {
    // Declare all variables
    var i, tabcontent, tablinks;

    // Get all elements with class="tabcontent" and hide them
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }

    // Get all elements with class="tablinks" and remove the class "active"
    tablinks = document.getElementsByClassName("tablinks");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }

    // Show the current tab, and add an "active" class to the button that opened the tab
    document.getElementById(type).style.display = "block";
    evt.currentTarget.className += " active";
}

//paginatiion
document.addEventListener("DOMContentLoaded", function () {
    const rowsPerPage = 10;
    const table = document.getElementById("mailTable");
    const tableBody = table.querySelector("tbody");
    const paginationContainer = document.getElementById("pagination");

    // Function to update pagination
    function updatePagination() {
        const rows = Array.from(tableBody.querySelectorAll("tr")).filter(row => row.style.display !== "none");
        const totalRows = rows.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage);

        // Clear previous pagination
        paginationContainer.innerHTML = "";

        // Create pagination buttons
        for (let i = 1; i <= totalPages; i++) {
            const pageButton = document.createElement("button");
            pageButton.textContent = i;
            pageButton.className = "pagination-button";
            pageButton.addEventListener("click", () => showPage(i, rowsPerPage));
            paginationContainer.appendChild(pageButton);
        }

        // Show first page by default
        if (totalPages > 0) {
            showPage(1, rowsPerPage);
        }
    }

    // Function to show a specific page
    function showPage(pageNumber, rowsPerPage) {
        const rows = Array.from(tableBody.querySelectorAll("tr")).filter(row => row.style.display !== "none");
        const startIndex = (pageNumber - 1) * rowsPerPage;
        const endIndex = startIndex + rowsPerPage;

        // Hide all rows first
        rows.forEach(row => row.style.display = "none");

        // Show only rows for the current page
        for (let i = startIndex; i < endIndex && i < rows.length; i++) {
            rows[i].style.display = "";
        }

        // Highlight active page button
        document.querySelectorAll(".pagination-button").forEach(button => {
            button.classList.remove("active");
        });
        document.querySelectorAll(".pagination-button")[pageNumber - 1].classList.add("active");
    }

    // Initialize pagination
    updatePagination();

    // Update pagination when filterTableMail is called
    const originalFilterTableMail = window.filterTableMail;
    window.filterTableMail = function (mailType) {
        // Call the original function
        originalFilterTableMail(mailType);

        // Update pagination after filtering
        updatePagination();
    };
});

function searchMail() {
    var txt = document.getElementById("searchQuery2").value;
    var tableBody = document.getElementById("mail-table-body");
    var rows = tableBody.getElementsByTagName("tr");

    // Get the current active tab
    var generalTab = document.getElementById('generalMail');
    var academicTab = document.getElementById('academic_related_mails');
    var currentMailType = generalTab.classList.contains('active') ? 'General Mail' : 'Academic Related Mail';

    // Loop through all rows
    for (var i = 0; i < rows.length; i++) {
        var row = rows[i];
        var cells = row.getElementsByTagName("td");

        // Skip rows that are already hidden by mail type filter
        if (cells.length > 0) {
            var mailTypeCell = cells[5];
            var mailTypeText = mailTypeCell ? (mailTypeCell.textContent || mailTypeCell.innerText).trim() : "";

            // Only search in rows that match the current mail type
            if (mailTypeText === currentMailType) {
                var found = false;

                // Search through all cells in the row
                for (var j = 0; j < cells.length; j++) {
                    var cellText = cells[j].textContent || cells[j].innerText;
                    if (cellText.toLowerCase().indexOf(txt.toLowerCase()) > -1) {
                        found = true;
                        break;
                    }
                }

                // Show/hide row based on search result
                row.style.display = found ? "" : "none";
            }
        }
    }
}

// document.getElementById("updateMailButton").addEventListener("click", function () {
//     let letterNo = document.getElementById("letterNo").value;
//     if (letterNo) {
//         updateMail(letterNo);
//     } else {
//         alert("Letter number not defined");
//     }
// });

function deleteMail(id) {
    // Show confirmation dialog
    if (confirm("Are you sure you want to delete this mail?")) {
        $.ajax({
            url: "deleteMail.php", // Server-side script to handle deletion
            type: "POST",
            data: { letterNo: id }, // Send the mail ID to delete
            success: function (response) {
                if (response.trim() === "success") {
                    alert("Mail deleted successfully!");
                    // Remove the deleted mail's row from the table
                    $("tr").filter(function () {
                        return $(this).find("td:first").text() == id;
                    }).remove();
                } else {
                    alert("Failed to delete mail. Please try again.");
                }
            },
            error: function () {
                alert("An error occurred while deleting the mail.");
            }
        });
    }
}

// document.addEventListener("DOMContentLoaded", function () {
//     document.querySelectorAll(".edit").forEach(button => {
//         button.addEventListener("click", function () {
//             var myModal = new bootstrap.Modal(document.getElementById("staticBackdrop1"));
//             myModal.show();
//         });
//     });
// });

function openModal(button) {

    // Get the row that contains the button
    var row = button.closest("tr");

    // Extract all data from the row cells
    var letterNo = row.cells[0].textContent.trim();
    var recieved_date = row.cells[1].textContent.trim();
    var sender = row.cells[2].textContent.trim();
    var subject = row.cells[3].textContent.trim();
    var content = row.cells[4].textContent.trim();
    var mailType = row.cells[5].textContent.trim();
    var letterDate = row.cells[6].textContent.trim();
    var letterNumOptional = row.cells[7].textContent.trim();
    var VCdirective = row.cells[8].textContent.trim();
    var refferedTo = row.cells[9].textContent.trim();
    var dateSentToRefference = row.cells[10].textContent.trim();
    var action = row.cells[11].textContent.trim();
    var remarks = row.cells[12].textContent.trim();

    // Populate the modal fields with the extracted data
    document.getElementById("eletter_no1").value = letterNo;
    document.getElementById("eSender1").value = sender;
    document.getElementById("erecieved_date1").value = recieved_date;
    document.getElementById("eSubject1").value = subject;
    document.getElementById("eContent1").value = content;
    document.getElementById("mailType1").value = mailType;
    document.getElementById("eletter_date1").value = letterDate;
    document.getElementById("eletter_no_optional1").value = letterNumOptional;
    document.getElementById("erefference1").value = refferedTo;
    document.getElementById("eletter_date_reference1").value = dateSentToRefference;
    document.getElementById("eremarks1").value = remarks;
    // Show the modal
    var modal = new bootstrap.Modal(document.getElementById("staticBackdrop1"));
    modal.show();
}

function openModal2(button) {
    // Get the row that contains the button
    var row = button.closest("tr");

    // Extract all data from the row cells
    var letterNo = row.cells[0].textContent.trim();
    var recieved_date = row.cells[1].textContent.trim();
    var sender = row.cells[2].textContent.trim();
    var subject = row.cells[3].textContent.trim();
    var content = row.cells[4].textContent.trim();
    var mailType = row.cells[5].textContent.trim();
    var letterDate = row.cells[6].textContent.trim();
    var letterNumOptional = row.cells[7].textContent.trim();
    var VCdirective = row.cells[8].textContent.trim();
    var refferedTo = row.cells[9].textContent.trim();
    var dateSentToRefference = row.cells[10].textContent.trim();
    var action = row.cells[11].textContent.trim();
    var remarks = row.cells[12].textContent.trim();

    // Populate the modal fields with the extracted data
    document.getElementById("eletter_no").value = letterNo;
    document.getElementById("eSender").value = sender;
    document.getElementById("erecieved_date").value = recieved_date;
    document.getElementById("eSubject").value = subject;
    document.getElementById("eContent").value = content;
    document.getElementById("mailType").value = mailType;
    document.getElementById("eletter_date").value = letterDate;
    document.getElementById("eletter_no_optional").value = letterNumOptional;
    document.getElementById("eVCdirective").value = VCdirective;
    document.getElementById("erefference").value = refferedTo;
    document.getElementById("eletter_date_reference").value = dateSentToRefference;
    document.getElementById("eremarks").value = remarks;

    // Show the modal
    var modal = new bootstrap.Modal(document.getElementById("staticBackdrop3"));
    modal.show();
}

// document.addEventListener("DOMContentLoaded", function () {
//     document.getElementById("dailyMailTab").addEventListener("click", function () {
//         filterTableMail("daily");
//     });

//     document.getElementById("otherMailTab").addEventListener("click", function () {
//         filterTableMail("other");
//     });
// });

function filterTableMail(mailType) {
    // Get the table body element
    var tableBody = document.getElementById("mail-table-body");
    var rows = tableBody.getElementsByTagName("tr");

    // Get the current tab (sent or received)
    var currentTab = new URL(window.location.href).searchParams.get("tab") || "sent";

    // Loop through all rows in the table
    for (var i = 0; i < rows.length; i++) {
        var cells = rows[i].getElementsByTagName("td");

        // Skip rows with no cells
        if (cells.length === 0) continue;

        // Get mail type from the appropriate cell (column 6, index 5)
        var mailTypeCell = cells[5];
        var mailTypeText = mailTypeCell ? (mailTypeCell.textContent || mailTypeCell.innerText).trim() : "";

        // Determine if this is a sent or received mail based on the current tab
        // We don't need to check a specific cell for sent/received status since we're already in the correct tab

        // Check if the row matches the selected mail type
        var isMatchingMailType = false;

        if (mailType === "generalMail") {
            isMatchingMailType = mailTypeText === "General Mail";
        } else if (mailType === "academic_related_mails") {
            isMatchingMailType = mailTypeText === "Academic Related Mail";
        }

        // Show/hide rows based on the mail type
        if (isMatchingMailType) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }

    // Update the active tab styling
    setActiveTab(mailType);
}

function setActiveTab(activeTab) {
    var generalTab = document.getElementById('generalMail');
    var academicTab = document.getElementById('academic_related_mails');

    if (activeTab === 'generalMail') {
        generalTab.classList.add("active");
        academicTab.classList.remove("active");
    } else {
        academicTab.classList.add("active");
        generalTab.classList.remove("active");
    }
}

function addEmail() {
    // Get values from form fields
    var sender = document.getElementById("sender_e").value;
    var reciever = document.getElementById("reciever_e").value;
    var subject = document.getElementById("subject_e").value;
    var content = document.getElementById("content_e").value;
    var date = document.getElementById("date_e").value;
    var action = document.getElementById("action_e").value;

    // Create FormData object and append values
    var f = new FormData();
    f.append("sender", sender);
    f.append("reciever", reciever);
    f.append("subject", subject);
    f.append("content", content);
    f.append("date", date);
    f.append("action", action);

    // Create and send AJAX request
    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                alert("Email added successfully!");
                window.location.reload();
            } else {
                alert(t);
                setTimeout(function () {
                    document.getElementById("error-message").textContent = "";
                }, 3000);
            }
        }
    };

    r.open("POST", "addEmailProcess.php", true);
    r.send(f);
}

// Function to download table as PDF
function downloadTableAsPDF() {
    console.log("Downloading PDF...");

    // Determine which tab is active
    const emailsTab = document.getElementById('emails');
    const dailyMailsTab = document.getElementById('daily-mails');
    let activeTab = '';

    if (emailsTab && emailsTab.classList.contains('active')) {
        activeTab = 'emails';
        console.log("Active tab: Emails");
    } else if (dailyMailsTab && dailyMailsTab.classList.contains('active')) {
        activeTab = 'daily-mails';
        console.log("Active tab: Daily Mails");
    } else {
        console.log("No active tab detected, defaulting to daily-mails");
        activeTab = 'daily-mails';
    }

    // Get the appropriate table body based on the active tab
    let tableBody;
    if (activeTab === 'emails') {
        tableBody = document.getElementById("email-table-body");
    } else {
        tableBody = document.getElementById("mail-table-body");
    }

    if (!tableBody) {
        console.error("Table body not found!");
        alert("Error: Table body not found. Please try again.");
        return;
    }

    // Get all rows from the table body
    const allRows = tableBody.getElementsByTagName("tr");
    console.log("Total rows found:", allRows.length);

    // Get the table headers based on the active tab
    let headers = [];
    if (activeTab === 'emails') {
        const emailHeaders = document.querySelectorAll('.email-header');
        emailHeaders.forEach(header => {
            headers.push(header.textContent.trim());
        });
    } else {
        const mailHeaders = document.querySelectorAll('.mail-header');
        mailHeaders.forEach(header => {
            // Skip the update button column
            if (!header.classList.contains('updateBtn')) {
                headers.push(header.textContent.trim());
            }
        });
    }

    console.log("Headers:", headers);

    // Extract data from ONLY VISIBLE rows
    const rows = [];
    for (let i = 0; i < allRows.length; i++) {
        const row = allRows[i];
        // Only include rows that are visible (not hidden by filters)
        if (row.style.display !== 'none') {
            const cells = row.getElementsByTagName("td");
            const rowData = [];

            // Extract cell data (excluding update button column)
            for (let j = 0; j < cells.length; j++) {
                // Skip the update button column
                if (!cells[j].classList.contains('updateBtn')) {
                    // Get the content of the cell
                    let cellContent = cells[j].textContent.trim();

                    // Special handling for remarks column
                    if (cells[j].classList.contains('w-2')) {
                        // Get the textarea content if it exists
                        const textarea = cells[j].querySelector('textarea');
                        if (textarea) {
                            cellContent = textarea.value.trim();
                        }
                    }

                    // Special handling for action column
                    if (cells[j].id === 'actionButton') {
                        const actionButton = cells[j].querySelector('button');
                        if (actionButton) {
                            cellContent = actionButton.textContent.trim();
                        }
                    }

                    rowData.push(cellContent);
                }
            }

            rows.push(rowData);
        }
    }

    console.log("Visible rows to include in PDF:", rows.length);

    if (rows.length === 0) {
        alert("No visible rows found to include in the PDF. Please make sure there are visible rows in the table.");
        return;
    }

    // Create PDF document with landscape orientation for more space
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('landscape');

    // Add title based on active tab
    let title = "Mail Information";
    if (activeTab === 'emails') {
        title = "Email Information";
    }

    // Add title with better styling
    doc.setFontSize(18);
    doc.setTextColor(41, 128, 185); // Blue color
    doc.setFont('helvetica', 'bold');
    doc.text(title, 14, 20);

    // Add date with better styling
    const today = new Date();
    const dateStr = today.toLocaleDateString();
    doc.setFontSize(10);
    doc.setTextColor(100, 100, 100); // Gray color
    doc.setFont('helvetica', 'normal');
    doc.text(`Generated on: ${dateStr}`, 14, 27);

    // Define column widths based on content type
    const columnStyles = {};
    headers.forEach((header, index) => {
        switch (header) {
            case 'Subject':
            case 'Content':
            case 'Remarks':
                columnStyles[index] = { cellWidth: 50 };
                break;
            case 'Sender':
            case 'Reffered To':
                columnStyles[index] = { cellWidth: 40 };
                break;
            case 'Date Recieved':
            case 'Letter Date':
            case 'Date sent to refered entity':
                columnStyles[index] = { cellWidth: 30 };
                break;
            case 'Letter No':
            case 'Mail Type':
            case 'Number on Letter':
            case 'VC Directive':
            case 'Action':
                columnStyles[index] = { cellWidth: 25 };
                break;
            default:
                columnStyles[index] = { cellWidth: 20 };
        }
    });

    // Calculate total width of all columns
    let totalWidth = 0;
    Object.values(columnStyles).forEach(style => {
        totalWidth += style.cellWidth;
    });

    // Adjust column widths if total exceeds page width
    const maxWidth = 280; // Maximum width for landscape orientation
    if (totalWidth > maxWidth) {
        const scaleFactor = maxWidth / totalWidth;
        Object.keys(columnStyles).forEach(key => {
            columnStyles[key].cellWidth *= scaleFactor;
        });
    }

    // Generate table with improved styling and page breaks
    doc.autoTable({
        head: [headers],
        body: rows,
        startY: 35,
        theme: 'grid',
        styles: {
            fontSize: 8,
            cellPadding: 2,
            lineColor: [200, 200, 200],
            lineWidth: 0.1,
            overflow: 'linebreak',
            cellWidth: 'wrap',
            minCellWidth: 15,
            halign: 'left'
        },
        headStyles: {
            fillColor: [41, 128, 185],
            textColor: 255,
            fontStyle: 'bold',
            halign: 'center',
            fontSize: 9
        },
        bodyStyles: {
            textColor: [50, 50, 50],
            fontSize: 8
        },
        alternateRowStyles: {
            fillColor: [245, 245, 245]
        },
        columnStyles: columnStyles,
        // Enable word wrapping for better text display
        didParseCell: function (data) {
            // Apply word wrapping to all cells
            data.cell.styles.cellPadding = { top: 2, right: 2, bottom: 2, left: 2 };

            // Special handling for remarks and content columns
            if (data.column.index === headers.indexOf('Remarks') ||
                data.column.index === headers.indexOf('Content') ||
                data.column.index === headers.indexOf('Subject')) {
                data.cell.styles.textColor = [0, 0, 0];
                data.cell.styles.fontStyle = 'normal';
            }
        },
        // Add footer text on each page
        didDrawPage: function (data) {
            // Add footer text on each page
            doc.setFontSize(8);
            doc.setTextColor(150, 150, 150);
            doc.text("This is a computer generated document", doc.internal.pageSize.width / 2, doc.internal.pageSize.height - 10, { align: 'center' });
        },
        // Ensure table flows to new pages
        margin: { top: 35, right: 10, bottom: 20, left: 10 },
        // Ensure headers are repeated on each page
        showHead: 'firstPage',
        // Ensure table fits on page
        tableWidth: 'auto',
        // Ensure all content is visible
        overflow: 'linebreak',
        // Ensure headers are repeated on each page
        showFoot: 'lastPage'
    });

    // Save the PDF with appropriate name based on active tab
    const pdfName = activeTab === 'emails' ? 'email-information' : 'mail-information';
    doc.save(`${pdfName}-${dateStr.replace(/\//g, '-')}.pdf`);
}

// Add event listener to the download button
document.addEventListener("DOMContentLoaded", function () {
    const downloadBtn = document.getElementById("downloadPdfBtn");
    if (downloadBtn) {
        downloadBtn.addEventListener("click", downloadTableAsPDF);
    }
});




