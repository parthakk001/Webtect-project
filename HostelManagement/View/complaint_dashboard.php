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
    <title>Student Complaint Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="../Controller/session.js" defer></script>
    <script src="../Controller/student.js" defer></script>
</head>

<body class="dashboard-body">

    <?php render_sidebar("student", "complaints"); ?>

    <main class="dashboard-main">

        <header class="student-page-heading">
            <h1>Complaint Dashboard</h1>
            <p>Submit a hostel complaint and track its progress.</p>

            <div class="student-id-row">
                <span>Student ID: <strong id="studentId"><?= e($_SESSION["user_id"]) ?></strong></span>
                <button type="button" id="refreshData">Refresh</button>
                <span>Welcome, <strong id="studentName"><?= e($_SESSION["full_name"]) ?></strong></span>
            </div>
        </header>

        <section class="student-panel">
            <h2>Submit a New Complaint</h2>

            <form id="complaintForm" class="student-form-grid" novalidate>
                <div>
                    <label for="category">Complaint Category</label>
                    <select id="category">
                        <option value="">Select a category</option>
                        <option>Electricity</option>
                        <option>Water Supply</option>
                        <option>Room Facilities</option>
                        <option>Cleanliness</option>
                        <option>Internet</option>
                        <option>Other</option>
                    </select>
                    <span class="field-error" id="categoryError"></span>
                </div>

                <div class="full">
                    <label for="description">Complaint Description</label>
                    <textarea id="description" rows="4" maxlength="500" placeholder="Describe your problem..."></textarea>
                    <small class="char-count"><span id="descCount">0</span> / 500</small>
                    <span class="field-error" id="descriptionError"></span>
                </div>

                <div class="full">
                    <button type="submit">Submit Complaint</button>
                </div>
            </form>

            <p id="complaintMessage" class="student-message" role="status"></p>
        </section>

        <section class="student-panel">
            <h2>My Complaint History</h2>

            <div class="student-table-wrap">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>Complaint ID</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="complaintRows"></tbody>
                </table>
            </div>

            <p id="noComplaints" class="empty-note" hidden>No complaints submitted yet.</p>
        </section>

    </main>

</body>
</html>
