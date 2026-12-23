<?php
// AJAX endpoint (returns JSON): list the student's complaints (GET) or submit a new one (POST).
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/db.php";

$isPost = $_SERVER["REQUEST_METHOD"] === "POST";
require_login("student", true, false);

$studentId = $_SESSION["user_id"];
$categories = ["Electricity", "Water Supply", "Room Facilities", "Cleanliness", "Internet", "Other"];

// ---------- Submit a new complaint ----------
if ($isPost) {
    require_post_with_csrf();

    $category = trim($_POST["category"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $errors = [];

    if ($category === "") {
        $errors["category"] = "Please select a category.";
    } elseif (!in_array($category, $categories, true)) {
        $errors["category"] = "Invalid category.";
    }

    $length = mb_strlen($description);
    if ($description === "") {
        $errors["description"] = "Please describe your problem.";
    } elseif ($length < 10) {
        $errors["description"] = "Description must be at least 10 characters.";
    } elseif ($length > 500) {
        $errors["description"] = "Description can be 500 characters at most.";
    }

    if (!empty($errors)) {
        json_out(["success" => false, "errors" => $errors], 422);
    }

    $stmt = $conn->prepare("INSERT INTO complaints (student_id, category, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $studentId, $category, $description);
    $stmt->execute();

    json_out(["success" => true, "message" => "Your complaint has been submitted successfully."]);
}

// ---------- Send the list ----------
$stmt = $conn->prepare("SELECT complaint_id, category, description, created_at, status
                        FROM complaints WHERE student_id = ? ORDER BY created_at DESC, complaint_id DESC");
$stmt->bind_param("s", $studentId);
$stmt->execute();
$result = $stmt->get_result();

$complaints = [];
while ($row = $result->fetch_assoc()) {
    $complaints[] = [
        "complaint_id" => "CMP" . str_pad($row["complaint_id"], 4, "0", STR_PAD_LEFT),
        "category"     => $row["category"],
        "description"  => $row["description"],
        "date"         => date("d M Y", strtotime($row["created_at"])),
        "status"       => $row["status"]
    ];
}

json_out([
    "student"    => ["id" => $studentId, "name" => $_SESSION["full_name"]],
    "complaints" => $complaints
]);
