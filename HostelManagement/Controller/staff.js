// Staff dashboard JavaScript: load all complaints and update their status with AJAX (JSON).

function csrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute("content") : "";
}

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
        xhttp.send(Object.keys(data).map(function (key) {
            return encodeURIComponent(key) + "=" + encodeURIComponent(data[key]);
        }).join("&"));
    } else {
        xhttp.send();
    }
}

function showStaffMessage(message, type) {
    var box = document.getElementById("staffMessage");
    if (box) {
        box.textContent = message;
        box.className = "student-message " + (type || "");
    }
}

function loadStaffComplaints() {
    var body = document.getElementById("staffComplaintRows");
    if (!body) return;

    ajax("GET", "../Model/api_staff_complaints.php", null, function (data) {
        if (data.error) {
            showStaffMessage(data.error, "error");
            return;
        }

        body.innerHTML = "";
        data.complaints.forEach(function (c) {
            var row = document.createElement("tr");

            [c.code, c.student, c.room, c.category, c.description, c.date].forEach(function (value) {
                var cell = document.createElement("td");
                cell.textContent = value;
                row.appendChild(cell);
            });

            // Status drop-down
            var statusCell = document.createElement("td");
            var select = document.createElement("select");
            data.statuses.forEach(function (name) {
                var option = document.createElement("option");
                option.value = name;
                option.textContent = name;
                if (name === c.status) option.selected = true;
                select.appendChild(option);
            });
            statusCell.appendChild(select);
            row.appendChild(statusCell);

            // Save button
            var actionCell = document.createElement("td");
            var button = document.createElement("button");
            button.type = "button";
            button.textContent = "Save";
            button.addEventListener("click", function () {
                updateStatus(c.complaint_id, select.value);
            });
            actionCell.appendChild(button);
            row.appendChild(actionCell);

            body.appendChild(row);
        });

        var openBox = document.getElementById("openCount");
        if (openBox) openBox.textContent = data.open_count;

        var empty = document.getElementById("noStaffComplaints");
        if (empty) empty.hidden = data.complaints.length !== 0;
    });
}

function updateStatus(id, status) {
    ajax("POST", "../Model/api_staff_complaints.php", { complaint_id: id, status: status }, function (result) {
        if (result.success) {
            showStaffMessage(result.message, "success");
            loadStaffComplaints();
        } else {
            showStaffMessage(result.error || "Could not update the complaint.", "error");
        }
    });
}

window.addEventListener("DOMContentLoaded", loadStaffComplaints);
