let receipts = [];

async function renderPayments() {
    let result = await sendRequest("receipt/fetchAllReceipts.php");
    if (result == null) {
        return;
    }
    receipts = result;
    let html = "";

    for (let i = 0; i < receipts.length; i++) {
        html += "<tr>";
        html += "<td>RCPT-" + receipts[i].id + "</td>";
        html += "<td>" + clean(receipts[i].student_name) + " (" + clean(receipts[i].student_id) + ")</td>";
        html += "<td>" + receipts[i].fee_month + "</td>";
        html += '<td class="in">৳ ' + receipts[i].amount + "</td>";
        html += '<td><button class="btn small" onclick="downloadReceipt(' + receipts[i].id + ')">Download receipt</button></td>';
        html += "</tr>";
    }
    document.getElementById("payBody").innerHTML = html;
}

function savePayment() {
    let name = document.getElementById("stuName").value;
    let studentId = document.getElementById("stuId").value;
    let room = document.getElementById("stuRoom").value;
    let month = document.getElementById("payMonthSel").value;
    let year = document.getElementById("payYear").value;
    let amount = document.getElementById("payAmount").value;
    let method = document.getElementById("payMethod").value;
    let date = document.getElementById("payDate").value;
    let errorBox = document.getElementById("payError");
    errorBox.innerHTML = "";

    if (name == "") {
        errorBox.innerHTML = "Please enter the student name.";
        return false;
    }
    if (studentId == "") {
        errorBox.innerHTML = "Please enter the student ID.";
        return false;
    }
    if (year.length != 4) {
        errorBox.innerHTML = "Fee year must be 4 digits (example: 2026).";
        return false;
    }
    if (amount == "" || amount <= 0) {
        errorBox.innerHTML = "Amount must be a number more than 0.";
        return false;
    }
    if (date == "") {
        errorBox.innerHTML = "Please select the payment date.";
        return false;
    }

    let payment = {
        name: name, studentId: studentId, room: room, month: year + "-" + month,
        amount: amount, method: method, date: date
    };

    sendRequest("receipt/addReceipt.php", payment).then(async function (result) {
        if (result != null) {
            document.getElementById("stuName").value = "";
            document.getElementById("stuId").value = "";
            document.getElementById("stuRoom").value = "";
            document.getElementById("payAmount").value = "";

            await renderPayments();
            downloadReceipt(result.id);
        }
    });
    return false;
}

function downloadReceipt(id) {
    let p = null;
    for (let i = 0; i < receipts.length; i++) {
        if (receipts[i].id == id) {
            p = receipts[i];
        }
    }

    let html = '<html><head><meta charset="UTF-8"></head><body>';
    html += "<h2>Hostel Fee Payment Receipt</h2>";
    html += "<p>Receipt no: RCPT-" + p.id + " | Date: " + p.pay_date + "</p>";
    html += "<p>Student name: " + clean(p.student_name) + "</p>";
    html += "<p>Student ID: " + clean(p.student_id) + "</p>";
    html += "<p>Room no.: " + clean(p.room) + "</p>";
    html += "<p>Fee month: " + p.fee_month + "</p>";
    html += "<p>Payment method: " + p.method + "</p>";
    html += "<p><b>Amount paid: ৳ " + p.amount + "</b></p>";
    html += "<p>Received by: Hostel Accountant</p>";
    html += "</body></html>";

    let a = document.createElement("a");
    a.href = URL.createObjectURL(new Blob([html], { type: "text/html" }));
    a.download = "RCPT-" + p.id + ".html";
    a.click();
}

document.getElementById("payDate").value = today();
document.getElementById("payMonthSel").value = today().substring(5, 7);
document.getElementById("payYear").value = today().substring(0, 4);
renderPayments();
