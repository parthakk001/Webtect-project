<?php
// AJAX endpoint (returns JSON): the logged-in student's room + room list, and saving an assignment.
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/db.php";

$isPost = $_SERVER["REQUEST_METHOD"] === "POST";
// Only a normal page load resets the idle timer, AJAX calls do not
require_login("student", true, false);

$studentId = $_SESSION["user_id"];

// ---------- Save the room assignment ----------
if ($isPost) {
    require_post_with_csrf();

    $roomId = trim($_POST["room_id"] ?? "");
    $bed = trim($_POST["bed_number"] ?? "");
    $errors = [];

    if ($roomId === "") {
        $errors["room_id"] = "Please select a room.";
    }
    if ($bed !== "" && !preg_match('/^[0-9]{1,2}$/', $bed)) {
        $errors["bed_number"] = "Bed number must be 1 or 2 digits (example: 02).";
    }

    if (empty($errors["room_id"])) {
        $stmt = $conn->prepare("SELECT room_status FROM rooms WHERE room_id = ?");
        $stmt->bind_param("s", $roomId);
        $stmt->execute();
        $room = $stmt->get_result()->fetch_assoc();

        if (!$room) {
            $errors["room_id"] = "That room does not exist.";
        } elseif ($room["room_status"] === "Maintenance") {
            $errors["room_id"] = "This room is under maintenance.";
        } else {
            // A "Full" room is allowed only if the student already lives in it
            $stmt = $conn->prepare("SELECT room_id FROM room_assignments WHERE student_id = ?");
            $stmt->bind_param("s", $studentId);
            $stmt->execute();
            $mine = $stmt->get_result()->fetch_assoc();
            if ($room["room_status"] === "Full" && (!$mine || $mine["room_id"] !== $roomId)) {
                $errors["room_id"] = "This room is full.";
            }
        }
    }

    // Same bed in the same room cannot belong to two students
    if (empty($errors) && $bed !== "") {
        $stmt = $conn->prepare("SELECT student_id FROM room_assignments WHERE room_id = ? AND bed_number = ? AND student_id <> ?");
        $stmt->bind_param("sss", $roomId, $bed, $studentId);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $errors["bed_number"] = "That bed is already taken in this room.";
        }
    }

    if (!empty($errors)) {
        json_out(["success" => false, "errors" => $errors], 422);
    }

    $bedValue = ($bed === "") ? null : $bed;
    $stmt = $conn->prepare("INSERT INTO room_assignments (student_id, room_id, bed_number) VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE room_id = VALUES(room_id), bed_number = VALUES(bed_number)");
    $stmt->bind_param("sss", $studentId, $roomId, $bedValue);
    $stmt->execute();

    json_out(["success" => true, "message" => "Room assignment saved."]);
}

// ---------- Send the data ----------
$rooms = [];
$result = $conn->query("SELECT room_id, room_number, building, floor_number, room_type, room_status FROM rooms ORDER BY building, room_number");
while ($row = $result->fetch_assoc()) {
    $rooms[] = $row;
}

$stmt = $conn->prepare("SELECT r.room_id, r.room_number, r.building, r.floor_number, r.room_type, r.room_status, a.bed_number
                        FROM room_assignments a
                        JOIN rooms r ON r.room_id = a.room_id
                        WHERE a.student_id = ?");
$stmt->bind_param("s", $studentId);
$stmt->execute();
$assignment = $stmt->get_result()->fetch_assoc();

json_out([
    "student"    => ["id" => $studentId, "name" => $_SESSION["full_name"]],
    "rooms"      => $rooms,
    "assignment" => $assignment ?: null
]);
