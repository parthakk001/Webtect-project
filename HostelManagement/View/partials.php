<?php
// Sidebar shared by every student / staff page.
function render_sidebar($role, $active) {
    if ($role === "student") {
        $title = "Student Portal";
        $links = [
            "dashboard"  => ["dashboard.php", "Dashboard"],
            "room"       => ["room_details.php", "Room Details"],
            "payment"    => ["payment_status.php", "Payment Status"],
            "complaints" => ["complaint_dashboard.php", "Complaints"],
        ];
    } else {
        $title = "Staff Portal";
        $links = [
            "dashboard"  => ["dashboard.php", "Dashboard"],
            "checkin"    => ["staff/checkInOut.html", "Check-in / Check-out"],
            "complaints" => ["dashboard.php#complaints", "Complaints"],
            "inspection" => ["staff/roomInspection.html", "Room Inspection"],
            "records"    => ["staff/staffDashboard.html", "Staff Records"],
        ];
    }
    $remaining = SESSION_TIMEOUT - (time() - $_SESSION["last_activity"]);
    ?>
    <aside class="sidebar <?= e($role) ?>-sidebar">
        <h2><?= e($title) ?></h2>
        <nav>
            <?php foreach ($links as $key => $link) { ?>
                <a href="<?= e($link[0]) ?>"<?= $key === $active ? ' class="active"' : '' ?>><?= e($link[1]) ?></a>
            <?php } ?>
        </nav>
        <div class="session-timer">
            Session ends in
            <strong id="sessionTimer" data-remaining="<?= (int) $remaining ?>" data-role="<?= e($role) ?>">--:--</strong>
        </div>
        <a href="../Model/logout.php" class="logout">Logout</a>
    </aside>
    <?php
}
