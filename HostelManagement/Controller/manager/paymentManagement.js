/* =========================================================
   paymentManagement.js
   View: paymentManagement.html
   Model: payment/addPayment.php, fetchAllPayments.php,
          updatePayment.php, deletePayment.php
   ========================================================= */

document.addEventListener("DOMContentLoaded", function () {

    var paymentFields = ["payment_id", "student_id", "student_name", "fee_month", "total_fee",
                         "paid_amount", "due_amount", "payment_date", "payment_method", "payment_status"];

    var form = document.getElementById("paymentForm");
    var message = document.getElementById("paymentMessage");
    var recordsSection = document.getElementById("paymentRecordsSection");
    var tableBody = document.getElementById("paymentTableBody");
    var emptyPayments = document.getElementById("emptyPayments");
    var paymentCount = document.getElementById("paymentCount");
    var submitButton = document.getElementById("recordPayment");

    var paymentList = [];        // Model theke ana shob payment
    var editingPaymentId = "";   // khali = notun payment, na hole edit mode


    /* ---------- Due ar Status auto calculate ---------- */
    function getStatus(total, paid) {
        if (paid === 0) {
            return "Pending";
        }
        if (paid === total) {
            return "Paid";
        }
        return "Partial";
    }

    function calculateDue() {
        var totalInput = form.elements["total_fee"];
        var paidInput = form.elements["paid_amount"];

        if (totalInput.value === "" || paidInput.value === "") {
            form.elements["due_amount"].value = "";
            return;
        }

        var total = Number(totalInput.value);
        var paid = Number(paidInput.value);

        form.elements["due_amount"].value = (total - paid).toFixed(2);
        form.elements["payment_status"].value = getStatus(total, paid);
    }

    form.elements["total_fee"].addEventListener("input", calculateDue);
    form.elements["paid_amount"].addEventListener("input", calculateDue);


    /* ---------- Form theke data neya ---------- */
    function getPaymentData() {
        var p = {};

        p.payment_id = form.elements["payment_id"].value.trim();
        p.student_id = form.elements["student_id"].value.trim();
        p.student_name = form.elements["student_name"].value.trim();
        p.fee_month = form.elements["fee_month"].value;
        p.total_fee = Number(form.elements["total_fee"].value);
        p.paid_amount = Number(form.elements["paid_amount"].value);
        p.due_amount = (p.total_fee - p.paid_amount).toFixed(2);
        p.payment_date = form.elements["payment_date"].value;
        p.payment_method = form.elements["payment_method"].value;
        p.payment_status = getStatus(p.total_fee, p.paid_amount);

        return p;
    }


    /* ---------- Validation ---------- */
    function validatePayment(p) {
        if (isEmpty(p.payment_id) || isEmpty(p.student_id) || isEmpty(p.student_name)) {
            return "Please enter Payment ID, Student ID and Student Name.";
        }
        if (isEmpty(p.fee_month)) {
            return "Please select the Fee Month.";
        }
        if (isEmpty(p.payment_date)) {
            return "Please select the Payment Date.";
        }
        if (isEmpty(p.payment_method)) {
            return "Please select a Payment Method.";
        }
        if (form.elements["total_fee"].value === "" || form.elements["paid_amount"].value === "" ||
            !Number.isFinite(p.total_fee) || !Number.isFinite(p.paid_amount) ||
            p.total_fee <= 0 || p.paid_amount < 0 || p.paid_amount > p.total_fee) {
            return "Please enter valid payment amounts (paid amount cannot be more than total fee).";
        }
        return "";
    }


    /* ---------- Form reset (edit mode theke berhoye ashe) ---------- */
    function clearPaymentForm() {
        form.reset();
        editingPaymentId = "";
        submitButton.textContent = "Record Payment";
        form.elements["payment_id"].readOnly = false;
        form.elements["due_amount"].value = "";
    }


    /* ---------- Table render ---------- */
    function renderPayments() {
        var html = "";

        for (var i = 0; i < paymentList.length; i++) {
            var p = paymentList[i];

            html += "<tr>" +
                "<td>" + escapeHtml(p.payment_id) + "</td>" +
                "<td>" + escapeHtml(p.student_id) + "</td>" +
                "<td>" + escapeHtml(p.student_name) + "</td>" +
                "<td>" + escapeHtml(p.fee_month) + "</td>" +
                "<td>" + escapeHtml(p.total_fee) + "</td>" +
                "<td>" + escapeHtml(p.paid_amount) + "</td>" +
                "<td>" + escapeHtml(p.due_amount) + "</td>" +
                "<td>" + escapeHtml(p.payment_date) + "</td>" +
                "<td>" + escapeHtml(p.payment_method) + "</td>" +
                "<td>" + statusBadge(p.payment_status) + "</td>" +
                "<td>" + rowButtons(p.payment_id) + "</td>" +
                "</tr>";
        }

        tableBody.innerHTML = html;
        recordsSection.hidden = false;
        paymentCount.textContent = "Total payment records: " + paymentList.length;
        emptyPayments.hidden = paymentList.length !== 0;
    }


    /* ---------- Model theke shob payment ana ---------- */
    function loadPayments() {
        return callModel("payment/fetchAllPayments.php").then(function (res) {
            if (!res.success) {
                showMessage(message, res.message || "Could not load payments.", "error");
                return -1;
            }

            paymentList = res.data || [];
            renderPayments();
            return paymentList.length;
        });
    }


    /* ---------- Record / Update (ekei submit button, mode onujayi) ---------- */
    form.addEventListener("submit", function (event) {
        event.preventDefault();

        var payment = getPaymentData();
        var error = validatePayment(payment);

        if (error !== "") {
            showMessage(message, error, "error");
            return;
        }

        var isEditing = editingPaymentId !== "";
        var file = isEditing ? "payment/updatePayment.php" : "payment/addPayment.php";

        if (isEditing) {
            payment.payment_id = editingPaymentId;
        }

        callModel(file, makeFormData(payment)).then(function (res) {
            showMessage(message, res.message, res.success ? "success" : "error");

            if (res.success) {
                clearPaymentForm();
                loadPayments();
            }
        });
    });


    /* ---------- View ---------- */
    document.getElementById("viewPayments").addEventListener("click", function () {
        loadPayments().then(function (total) {
            if (total >= 0) {
                showMessage(message, "Total payment records: " + total, "success");
                scrollToElement(recordsSection);
            }
        });
    });


    /* ---------- Table er Edit / Delete button ---------- */
    tableBody.addEventListener("click", function (event) {
        var button = event.target.closest("button");

        if (!button) {
            return;
        }

        var id = button.dataset.id;

        if (button.dataset.action === "edit") {
            for (var i = 0; i < paymentList.length; i++) {
                if (String(paymentList[i].payment_id) === id) {
                    fillForm(form, paymentFields, paymentList[i]);
                    editingPaymentId = id;
                    form.elements["payment_id"].readOnly = true;
                    submitButton.textContent = "Update Payment";
                    showMessage(message, "Edit the information and click Update Payment.", "success");
                    scrollToElement(form);
                    break;
                }
            }
        }

        if (button.dataset.action === "delete") {
            if (!confirm("Do you want to delete this payment?")) {
                return;
            }

            callModel("payment/deletePayment.php", makeFormData({ payment_id: id })).then(function (res) {
                showMessage(message, res.message, res.success ? "success" : "error");

                if (res.success) {
                    if (editingPaymentId === id) {
                        clearPaymentForm();
                    }
                    loadPayments();
                }
            });
        }
    });
});
