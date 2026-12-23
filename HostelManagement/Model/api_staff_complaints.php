<?php
// AJAX endpoint (returns JSON) for STAFF: list all complaints (GET) or change a status (POST).
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/db.php";

$isPost = $_SERVER["REQUEST_METHOD"] === "POST";
require_login("staff", true, false);

$allowedStatus = ["Pending", "In Progress", "Resolved"];

// ---------- Update the status of one complaint ----------
if ($isPost) {
    require_post_with_csrf();

    $id = (int) ($_POST["complaint_id"] ?? 0);
    $status = trim($_POST["status"] ?? "");

    if ($id <= 0) {
        json_out(["success" => false, "error" => "Invalid complaint."], 422);
    }
    if (!in_array($status, $allowedStatus, true)) {
        json_out(["success" => false, "error" => "Invalid status."], 422);
    }

    $stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE complaint_id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    json_out(["success" => true, "message" => "Complaint status updated."]);
}

// ---------- Send all complaints ----------
$sql = "SELECT c.complaint_id, c.student_id, u.full_name, r.room_number, r.building,
               c.category, c.description, c.created_at, c.status
        FROM complaints c
        LEFT JOIN users u ON u.user_id = c.student_id
        LEFT JOIN room_assignments a ON a.student_id = c.student_id
        LEFT JOIN rooms r ON r.room_id = a.room_id
        ORDER BY (c.status = 'Resolved') ASC, c.created_at DESC";
$result = $conn->query($sql);

$complaints = [];
$pending = 0;
while ($row = $result->fetch_assoc()) {
    if ($row["status"] !== "Resolved") {
        $pending++;
    }
    $complaints[] = [
        "complaint_id" => (int) $row["complaint_id"],
        "code"         => "CMP" . str_pad($row["complaint_id"], 4, "0", STR_PAD_LEFT),
        "student"      => ($row["full_name"] ?? "Unknown") . " (" . $row["student_id"] . ")",
        "room"         => $row["room_number"] ? $row["room_number"] . ", " . $row["building"] : "Not assigned",
        "category"     => $row["category"],
        "description"  => $row["description"],
        "date"         => date("d M Y", strtotime($row["created_at"])),
        "status"       => $row["status"]
    ];
}

json_out([
    "complaints" => $complaints,
    "open_count" => $pending,
    "statuses"   => $allowedStatus
]);
