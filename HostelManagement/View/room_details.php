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
    <title>Student Room Details</title>
    <link rel="stylesheet" href="style.css">
    <script src="../Controller/session.js" defer></script>
    <script src="../Controller/student.js" defer></script>
</head>

<body class="dashboard-body">

    <?php render_sidebar("student", "room"); ?>

    <main class="dashboard-main">

        <header class="student-page-heading">
            <h1>My Room Details</h1>
            <p>View your room information and assignment.</p>

            <div class="student-id-row">
                <span>Student ID: <strong id="studentId"><?= e($_SESSION["user_id"]) ?></strong></span>
                <button type="button" id="refreshData">Refresh</button>
                <span>Welcome, <strong id="studentName"><?= e($_SESSION["full_name"]) ?></strong></span>
            </div>
        </header>

        <section class="student-panel">
            <h2>Assigned Room Information</h2>

            <div id="roomDetails" class="student-info">
                <p>Loading your room information...</p>
            </div>

            <p id="roomMessage" class="student-message" role="status"></p>
        </section>

        <section class="student-panel">
            <h2>Room Assignment</h2>

            <p>
                Rooms are loaded from the hostel database. Choose the room you were given and,
                if you know it, your bed number.
            </p>

            <form id="assignmentForm" class="student-form-grid" novalidate>
                <div>
                    <label for="roomSelect">Room</label>
                    <select id="roomSelect">
                        <option value="">No room records available</option>
                    </select>
                    <span class="field-error" id="roomError"></span>
                </div>

                <div>
                    <label for="bedNumber">Bed Number</label>
                    <input type="text" id="bedNumber" placeholder="Example: 02" maxlength="2">
                    <span class="field-error" id="bedError"></span>
                </div>

                <div class="full">
                    <button type="submit">Save Room Assignment</button>
                </div>
            </form>
        </section>

    </main>

</body>
</html>
