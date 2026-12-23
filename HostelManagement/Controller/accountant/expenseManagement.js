let expenses = [];

async function renderExpenses() {
    let result = await sendRequest("expense/fetchAllExpenses.php");
    if (result == null) {
        return;
    }
    expenses = result;
    let html = "";

    for (let i = 0; i < expenses.length; i++) {
        html += "<tr>";
        html += "<td>" + expenses[i].expense_date + "</td>";
        html += "<td>" + expenses[i].category + "</td>";
        html += "<td>" + clean(expenses[i].description) + "</td>";
        html += '<td class="out">৳ ' + expenses[i].amount + "</td>";
        html += '<td><button class="btn small" onclick="editExpense(' + i + ')">Edit</button>';
        html += '<button class="btn small danger" onclick="deleteExpense(' + expenses[i].id + ')">Delete</button></td>';
        html += "</tr>";
    }
    document.getElementById("expBody").innerHTML = html;
}

function resetExpenseForm() {
    document.getElementById("expId").value = "";
    document.getElementById("expCat").value = "Food";
    document.getElementById("expAmount").value = "";
    document.getElementById("expDate").value = today();
    document.getElementById("expDesc").value = "";
    document.getElementById("expError").innerHTML = "";
    document.getElementById("expSubmit").innerHTML = "Add expense";
    document.getElementById("expCancel").style.display = "none";
}

function saveExpense() {
    let id = document.getElementById("expId").value;
    let category = document.getElementById("expCat").value;
    let amount = document.getElementById("expAmount").value;
    let date = document.getElementById("expDate").value;
    let desc = document.getElementById("expDesc").value;
    let errorBox = document.getElementById("expError");
    errorBox.innerHTML = "";

    if (amount == "" || amount <= 0) {
        errorBox.innerHTML = "Amount must be a number more than 0.";
        return false;}
    if (date == "") {
        errorBox.innerHTML = "Please select the date.";
        return false;}

    let path = "expense/addExpense.php";
    if (id != "") {
        path = "expense/updateExpense.php"; }

    sendRequest(path, { id: id, category: category, amount: amount, date: date, desc: desc })
        .then(function (result) {
            if (result != null) {
                resetExpenseForm();
                renderExpenses();
            }
        });
    return false;
}

function editExpense(index) {
    let expense = expenses[index];

    document.getElementById("expId").value = expense.id;
    document.getElementById("expCat").value = expense.category;
    document.getElementById("expAmount").value = expense.amount;
    document.getElementById("expDate").value = expense.expense_date;
    document.getElementById("expDesc").value = expense.description;
    document.getElementById("expSubmit").innerHTML = "Update expense";
    document.getElementById("expCancel").style.display = "inline-block";
}

async function deleteExpense(id) {
    if (confirm("Delete this expense?")) {
        await sendRequest("expense/deleteExpense.php", { id: id });
        renderExpenses();
    }
}

resetExpenseForm();
renderExpenses();
