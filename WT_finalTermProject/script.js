// Switch between pages (Live Queue, Walk-in Register, Book on Behalf)
function showPage(pageId, button) {
    var pages = document.querySelectorAll(".page");
    for (var i = 0; i < pages.length; i++) {
        pages[i].style.display = "none";
    }
    document.getElementById(pageId).style.display = "block";

    var buttons = document.querySelectorAll(".menu button");
    for (var j = 0; j < buttons.length; j++) {
        buttons[j].classList.remove("active");
    }
    button.classList.add("active");
}

// Update the Waiting / In Consultation / Completed counts
function updateCounts() {
    var rows = document.querySelectorAll("#queueList tr");
    var waiting = 0, consult = 0, done = 0;

    for (var i = 0; i < rows.length; i++) {
        var status = rows[i].cells[3].textContent.trim();
        if (status == "Waiting") waiting++;
        else if (status == "In Consultation") consult++;
        else if (status == "Completed") done++;
    }

    document.getElementById("waitingCount").textContent = waiting;
    document.getElementById("consultCount").textContent = consult;
    document.getElementById("doneCount").textContent = done;
}

// Call one patient from the Call button
function callPatient(button) {
    var row = button.parentNode.parentNode;
    row.cells[3].textContent = "In Consultation";
    row.cells[4].innerHTML =
        '<button type="button" class="cancel-btn" onclick="finishPatient(this)">Mark Done</button>';
    document.getElementById("queueMessage").textContent =
        "Now calling " + row.cells[0].textContent + " - " + row.cells[1].textContent;
    updateCounts();
}

// Call the first waiting patient
function callNext() {
    var rows = document.querySelectorAll("#queueList tr");
    for (var i = 0; i < rows.length; i++) {
        if (rows[i].cells[3].textContent.trim() == "Waiting") {
            callPatient(rows[i].cells[4].querySelector("button"));
            return;
        }
    }
    document.getElementById("queueMessage").textContent = "No waiting patients.";
}

// Mark a patient as completed
function finishPatient(button) {
    var row = button.parentNode.parentNode;
    row.cells[3].textContent = "Completed";
    row.cells[4].textContent = "-";
    updateCounts();
}