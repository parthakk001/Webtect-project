// Student portal JavaScript.
// Data now comes from PHP + MySQL through AJAX (JSON). Nothing is stored in localStorage any more.

// ---------- AJAX helper ----------
function csrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute("content") : "";
}

function encodeForm(data) {
    return Object.keys(data).map(function (key) {
        return encodeURIComponent(key) + "=" + encodeURIComponent(data[key]);
    }).join("&");
}

// method: "GET" or "POST", data: object (POST only), callback(result, httpStatus)
function ajax(method, url, data, callback) {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState != 4) return;

        var result;
        try {
            result = JSON.parse(this.responseText);
        } catch (err) {
            result = { error: "Could not reach the server. Please try again." };
        }

        // Session finished: PHP tells us where to go
        if (this.status == 401 && result.redirect) {
            window.location.href = result.redirect;
            return;
        }
        callback(result, this.status);
    };

    xhttp.open(method, url, true);
    xhttp.setRequestHeader("X-CSRF-Token", csrfToken());
    if (method == "POST") {
        xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhttp.send(encodeForm(data));
    } else {
        xhttp.send();
    }
}

// ---------- Small DOM helpers ----------
function showStudentMessage(id, message, type) {
    var box = document.getElementById(id);
    if (box) {
        box.textContent = message;
        box.className = "student-message " + (type || "");
    }
}

function setText(id, text) {
    var box = document.getElementById(id);
    if (box) box.textContent = text;
}

function clearErrors(ids) {
    ids.forEach(function (id) { setText(id, ""); });
}

function addInfoLine(parent, label, value) {
    var p = document.createElement("p");
    var strong = document.createElement("strong");
    strong.textContent = label + ": ";
    p.appendChild(strong);
    p.appendChild(document.createTextNode(value));
    parent.appendChild(p);
}

function addCells(row, values) {
    values.forEach(function (value) {
        var cell = document.createElement("td");
        cell.textContent = (value === null || value === "" || value === undefined) ? "-" : value;
        row.appendChild(cell);
    });
}

// ---------- Room details ----------
function renderRoomDetails() {
    var details = document.getElementById("roomDetails");
    var select = document.getElementById("roomSelect");
    if (!details && !select) return;

    ajax("GET", "../Model/api_room.php", null, function (data) {
        if (data.error) {
            if (details) details.innerHTML = "<p></p>";
            if (details) details.firstChild.textContent = data.error;
            return;
        }

        // Fill the room drop-down
        if (select) {
            select.innerHTML = "";
            var first = document.createElement("option");
            first.value = "";
            first.textContent = data.rooms.length ? "Choose your assigned room" : "No room records available";
            select.appendChild(first);

            data.rooms.forEach(function (room) {
                var option = document.createElement("option");
                option.value = room.room_id;
                option.textContent = room.room_number + " - " + room.building +
                    " (Floor " + room.floor_number + ", " + room.room_type + ", " + room.room_status + ")";
                select.appendChild(option);
            });

            if (data.assignment) {
                select.value = data.assignment.room_id;
                document.getElementById("bedNumber").value = data.assignment.bed_number || "";
            }
        }

        // Show the assigned room
        if (!details) return;
        details.innerHTML = "";

        if (!data.assignment) {
            var p = document.createElement("p");
            p.textContent = "No room assignment is saved for your account yet. Select your room below.";
            details.appendChild(p);
            return;
        }

        var room = data.assignment;
        addInfoLine(details, "Student ID", data.student.id);
        addInfoLine(details, "Room Number", room.room_number);
        addInfoLine(details, "Building / Block", room.building);
        addInfoLine(details, "Floor", room.floor_number);
        addInfoLine(details, "Room Type", room.room_type);
        addInfoLine(details, "Room Status", room.room_status);
        addInfoLine(details, "Bed Number", room.bed_number || "Not specified");
    });
}

function saveRoomAssignment(event) {
    event.preventDefault();
    clearErrors(["roomError", "bedError"]);

    var roomId = document.getElementById("roomSelect").value;
    var bed = document.getElementById("bedNumber").value.trim();
    var ok = true;

    // Client-side checks (PHP checks the same things again)
    if (roomId === "") {
        setText("roomError", "Please select a room.");
        ok = false;
    }
    if (bed !== "" && !/^[0-9]{1,2}$/.test(bed)) {
        setText("bedError", "Bed number must be 1 or 2 digits (example: 02).");
        ok = false;
    }
    if (!ok) return;

    ajax("POST", "../Model/api_room.php", { room_id: roomId, bed_number: bed }, function (result, status) {
        if (result.success) {
            showStudentMessage("roomMessage", result.message, "success");
            renderRoomDetails();
            return;
        }
        // Errors sent back by PHP validation
        if (result.errors) {
            setText("roomError", result.errors.room_id || "");
            setText("bedError", result.errors.bed_number || "");
            showStudentMessage("roomMessage", "Please fix the highlighted fields.", "error");
        } else {
            showStudentMessage("roomMessage", result.error || "Something went wrong.", "error");
        }
    });
}

// ---------- Payment status ----------
function renderPaymentStatus() {
    var body = document.getElementById("paymentRows");
    if (!body) return;

    ajax("GET", "../Model/api_payments.php", null, function (data) {
        if (data.error) {
            showStudentMessage("paymentMessage", data.error, "error");
            return;
        }

        body.innerHTML = "";
        data.payments.forEach(function (p) {
            var row = document.createElement("tr");
            addCells(row, [p.payment_id, p.fee_month, p.total_fee, p.paid_amount, p.due_amount,
                p.payment_date, p.payment_method, p.payment_status]);
            body.appendChild(row);
        });

        setText("totalFee", data.totals.total);
        setText("paidAmount", data.totals.paid);
        setText("dueAmount", data.totals.due);
        setText("paymentCount", data.totals.count);

        var empty = document.getElementById("noPayments");
        if (empty) empty.hidden = data.payments.length !== 0;
    });
}

// ---------- Complaints ----------
function renderComplaints() {
    var body = document.getElementById("complaintRows");
    if (!body) return;

    ajax("GET", "../Model/api_complaints.php", null, function (data) {
        if (data.error) {
            showStudentMessage("complaintMessage", data.error, "error");
            return;
        }

        body.innerHTML = "";
        data.complaints.forEach(function (c) {
            var row = document.createElement("tr");
            addCells(row, [c.complaint_id, c.category, c.description, c.date, c.status]);
            body.appendChild(row);
        });

        var empty = document.getElementById("noComplaints");
        if (empty) empty.hidden = data.complaints.length !== 0;
    });
}

function submitComplaint(event) {
    event.preventDefault();
    clearErrors(["categoryError", "descriptionError"]);

    var category = document.getElementById("category").value;
    var description = document.getElementById("description").value.trim();
    var ok = true;

    if (category === "") {
        setText("categoryError", "Please select a category.");
        ok = false;
    }
    if (description === "") {
        setText("descriptionError", "Please describe your problem.");
        ok = false;
    } else if (description.length < 10) {
        setText("descriptionError", "Description must be at least 10 characters.");
        ok = false;
    } else if (description.length > 500) {
        setText("descriptionError", "Description can be 500 characters at most.");
        ok = false;
    }
    if (!ok) return;

    ajax("POST", "../Model/api_complaints.php", { category: category, description: description }, function (result) {
        if (result.success) {
            document.getElementById("complaintForm").reset();
            setText("descCount", "0");
            showStudentMessage("complaintMessage", result.message, "success");
            renderComplaints();
            return;
        }
        if (result.errors) {
            setText("categoryError", result.errors.category || "");
            setText("descriptionError", result.errors.description || "");
            showStudentMessage("complaintMessage", "Please fix the highlighted fields.", "error");
        } else {
            showStudentMessage("complaintMessage", result.error || "Something went wrong.", "error");
        }
    });
}

// ---------- Dashboard summary cards ----------
function renderDashboardSummary() {
    if (!document.getElementById("sumRoom")) return;

    ajax("GET", "../Model/api_room.php", null, function (data) {
        if (data.error) { setText("sumRoom", "-"); return; }
        setText("sumRoom", data.assignment
            ? data.assignment.room_number + " (" + data.assignment.building + ")"
            : "Not assigned");
    });

    ajax("GET", "../Model/api_payments.php", null, function (data) {
        setText("sumDue", data.error ? "-" : data.totals.due);
    });

    ajax("GET", "../Model/api_complaints.php", null, function (data) {
        if (data.error) { setText("sumComplaints", "-"); return; }
        var open = data.complaints.filter(function (c) { return c.status !== "Resolved"; }).length;
        setText("sumComplaints", open);
    });
}

// ---------- Start ----------
function renderCurrentPage() {
    renderRoomDetails();
    renderPaymentStatus();
    renderComplaints();
    renderDashboardSummary();
}

window.addEventListener("DOMContentLoaded", function () {
    var assignmentForm = document.getElementById("assignmentForm");
    if (assignmentForm) assignmentForm.addEventListener("submit", saveRoomAssignment);

    var complaintForm = document.getElementById("complaintForm");
    if (complaintForm) complaintForm.addEventListener("submit", submitComplaint);

    var description = document.getElementById("description");
    if (description) {
        description.addEventListener("input", function () {
            setText("descCount", description.value.length);
        });
    }

    var refresh = document.getElementById("refreshData");
    if (refresh) refresh.addEventListener("click", renderCurrentPage);

    renderCurrentPage();
});
