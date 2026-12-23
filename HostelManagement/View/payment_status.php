<?php
require_once __DIR__ . "/../Model/auth.php";
require_once __DIR__ . "/partials.php";
require_login("student");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title>Student Payment Status</title>
    <link rel="stylesheet" href="style.css">
    <script src="../Controller/session.js" defer></script>
    <script src="../Controller/student.js" defer></script>
</head>

<body class="dashboard-body">

    <?php render_sidebar("student", "payment"); ?>

    <main class="dashboard-main">

        <header class="student-page-heading">
            <h1>Payment Status</h1>
            <p>Review your hostel fee payments and outstanding dues.</p>

            <div class="student-id-row">
                <span>Student ID: <strong id="studentId"><?= e($_SESSION["user_id"]) ?></strong></span>
                <button type="button" id="refreshData">Refresh</button>
                <span>Welcome, <strong id="studentName"><?= e($_SESSION["full_name"]) ?></strong></span>
            </div>
        </header>

        <section class="stat-cards">
            <div class="stat-card">
                <h3>Total Hostel Fee</h3>
                <p>৳ <span id="totalFee">0.00</span></p>
            </div>

            <div class="stat-card">
                <h3>Total Paid</h3>
                <p>৳ <span id="paidAmount">0.00</span></p>
            </div>

            <div class="stat-card">
                <h3>Total Due</h3>
                <p>৳ <span id="dueAmount">0.00</span></p>
            </div>

            <div class="stat-card">
                <h3>Payment Records</h3>
                <p id="paymentCount">0</p>
            </div>
        </section>

        <section class="student-panel">
            <h2>My Payment History</h2>

            <p>Payment records are loaded from the hostel database for your Student ID only.</p>

            <div class="student-table-wrap">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>Payment ID</th>
                            <th>Fee Month</th>
                            <th>Total Fee (৳)</th>
                            <th>Paid (৳)</th>
                            <th>Due (৳)</th>
                            <th>Payment Date</th>
                            <th>Method</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="paymentRows"></tbody>
                </table>
            </div>

            <p id="noPayments" class="empty-note" hidden>No payment records found for your account.</p>
        </section>

    </main>

</body>
</html>
