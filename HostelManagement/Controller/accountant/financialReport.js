let MONTHS = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

function changeReportType() {
    let type = document.getElementById("repType").value;

    document.getElementById("repDate").style.display = "none";
    document.getElementById("repMonth").style.display = "none";
    document.getElementById("repYear").style.display = "none";

    if (type == "daily") {
        document.getElementById("repDate").style.display = "block";
    } else if (type == "monthly") {
        document.getElementById("repMonth").style.display = "block";
        document.getElementById("repYear").style.display = "block";
    } else {
        document.getElementById("repYear").style.display = "block";
    }
}

async function generateReport() {
    let type = document.getElementById("repType").value;
    let date = document.getElementById("repDate").value;
    let month = document.getElementById("repMonth").value;
    let year = document.getElementById("repYear").value;
    let errorBox = document.getElementById("repError");
    errorBox.innerHTML = "";

    if (type == "daily" && date == "") {
        errorBox.innerHTML = "Please select a date.";
        return;
    }
    if (type != "daily" && year.length != 4) {
        errorBox.innerHTML = "Year must be 4 digits (example: 2026).";
        return;
    }

    let key = year;
    let label = year;
    if (type == "daily") {
        key = date;
        label = date;
    } else if (type == "monthly") {
        key = year + "-" + month;
        label = MONTHS[month - 1] + " " + year;
    }

    let result = await sendRequest("report/getReport.php?key=" + key);
    if (result == null) {
        return;
    }

    let income = 0;
    let expense = 0;
    let categories = {};
    let catHtml = "";
    let txnHtml = "";

    for (let i = 0; i < result.payments.length; i++) {
        let p = result.payments[i];
        income += Number(p.amount);
        txnHtml += "<tr><td>" + p.pay_date + "</td><td>Income</td>";
        txnHtml += "<td>Fee from " + clean(p.student_name) + " (" + p.fee_month + ")</td>";
        txnHtml += '<td class="in">৳ ' + p.amount + "</td></tr>";
    }

    for (let i = 0; i < result.expenses.length; i++) {
        let x = result.expenses[i];
        expense += Number(x.amount);

        if (categories[x.category] == undefined) {
            categories[x.category] = 0;
        }
        categories[x.category] += Number(x.amount);

        txnHtml += "<tr><td>" + x.expense_date + "</td><td>Expense</td>";
        txnHtml += "<td>" + x.category + ": " + clean(x.description) + "</td>";
        txnHtml += '<td class="out">৳ ' + x.amount + "</td></tr>";
    }

    for (let name in categories) {
        catHtml += "<tr><td>" + name + "</td><td>৳ " + categories[name] + "</td></tr>";
    }

    document.getElementById("repTitle").innerHTML = "Report for " + label;
    document.getElementById("sIncome").innerHTML = "৳ " + income;
    document.getElementById("sExpense").innerHTML = "৳ " + expense;
    document.getElementById("sNet").innerHTML = "৳ " + (income - expense);
    document.getElementById("catBody").innerHTML = catHtml;
    document.getElementById("txnBody").innerHTML = txnHtml;
}

document.getElementById("repDate").value = today();
document.getElementById("repMonth").value = today().substring(5, 7);
document.getElementById("repYear").value = today().substring(0, 4);
changeReportType();
generateReport();
