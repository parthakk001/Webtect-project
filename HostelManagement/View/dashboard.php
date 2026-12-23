<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/partials.php";

// One dashboard for both roles: the page shows the student or the staff version
$role = $_SESSION["role"] ?? "student";
require_login($role);

$name = $_SESSION["full_name"];
$lastVisit = $_SESSION["last_visit"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= $role === "student" ? "Student Dashboard" : "Staff Dashboard" ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="session.js" defer></script>
    <script src="<?= $role === "student" ? "student.js" : "staff.js" ?>" defer></script>
</head>

<body class="dashboard-body">

    <?php render_sidebar($role, "dashboard"); ?>

    <main class="dashboard-main">

<?php if ($role === "student") { ?>

        <header class="dashboard-header student-header">
            <h1>Student Dashboard</h1>
            <p>Welcome, <?= e($name) ?>! This is your hostel student portal.</p>
            <p class="last-visit">
                <?= $lastVisit !== "" ? "Last login on this browser: " . e($lastVisit) : "This is your first login on this browser." ?>
            </p>
        </header>

        <section class="stat-cards">
            <div class="stat-card">
                <h3>My Room</h3>
                <p id="sumRoom">...</p>
            </div>
            <div class="stat-card">
                <h3>Total Due</h3>
                <p>৳ <span id="sumDue">...</span></p>
            </div>
            <div class="stat-card">
                <h3>Open Complaints</h3>
                <p id="sumComplaints">...</p>
            </div>
        </section>

        <section class="summary-cards">
            <div class="summary-card">
                <h3>Room Details</h3>
                <p>Check your assigned room, building, floor and bed information.</p>
                <a href="room_details.php">View Room</a>
            </div>
            <div class="summary-card">
                <h3>Payment Status</h3>
                <p>Check your monthly hostel fees, payment history and outstanding dues.</p>
                <a href="payment_status.php">View Payments</a>
            </div>
            <div class="summary-card">
                <h3>Complaints</h3>
                <p>Submit a hostel complaint and track its current status.</p>
                <a href="complaint_dashboard.php">Open Complaints</a>
            </div>
        </section>

<?php } else { ?>

        <header class="dashboard-header staff-header">
            <h1>Staff Dashboard</h1>
            <p>Welcome, <?= e($name) ?>! Manage daily hostel activities.</p>
            <p class="last-visit">
                <?= $lastVisit !== "" ? "Last login on this browser: " . e($lastVisit) : "This is your first login on this browser." ?>
            </p>
        </header>

        <section class="summary-cards">
            <div class="summary-card">
                <h3>Check-in / Check-out</h3>
                <p>Manage student entry and departure records.</p>
                <a href="#checkin">View Details</a>
            </div>

            <div class="summary-card">
                <h3>Complaint Handling</h3>
                <p><strong id="openCount">0</strong> complaint(s) still open.</p>
                <a href="#complaints">View Complaints</a>
            </div>

            <div class="summary-card">
                <h3>Room Inspection</h3>
                <p>Review cleanliness and maintenance.</p>
                <a href="#inspection">Inspect Rooms</a>
            </div>
        </section>

        <section class="management-section" id="checkin">
            <h2>Check-in / Check-out Management</h2>
            <p>Student entry and departure information.</p>

            <div class="staff-info">
                <p><strong>Student Name:</strong> Sample Student</p>
                <p><strong>Room Number:</strong> 205</p>
                <p><strong>Check-in Time:</strong> 09:00 AM</p>
                <p><strong>Check-out Time:</strong> 05:00 PM</p>
            </div>

            <div class="action-links">
                <a href="#checkin">Record Check-in</a>
                <a href="#checkin">Record Check-out</a>
            </div>
        </section>

        <section class="management-section" id="complaints">
            <h2>Complaint Handling</h2>
            <p>Complaints submitted by students. Change a status and press Save.</p>

            <div class="student-table-wrap">
                <table class="student-table staff-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Room</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="staffComplaintRows"></tbody>
                </table>
            </div>

            <p id="noStaffComplaints" class="empty-note" hidden>No complaints have been submitted yet.</p>
            <p id="staffMessage" class="student-message" role="status"></p>
        </section>

        <section class="management-section" id="inspection">
            <h2>Room Inspection</h2>
            <p>Review room cleanliness and maintenance issues.</p>

            <div class="staff-info">
                <p><strong>Room Number:</strong> 205</p>
                <p><strong>Cleanliness:</strong> Needs Inspection</p>
                <p><strong>Maintenance:</strong> Water Supply</p>
                <p><strong>Repair Status:</strong> Pending</p>
            </div>

            <div class="action-links">
                <a href="#inspection">Inspect Room</a>
                <a href="#inspection">Update Inspection</a>
            </div>
        </section>

<?php } ?>

    </main>

</body>
</html>
