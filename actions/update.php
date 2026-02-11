<?php
require_once("../db.php");

if (!isset($_POST["id"]) || !isset($_POST["title"]) || !isset($_POST["status"])) {
    echo json_encode([
        "success" => false,
        "error" => "id, title, and status are required"
    ]);
    exit;
}

$id = intval($_POST["id"]);
$title = trim($_POST["title"]);
$status = trim($_POST["status"]);

$stmt = $conn->prepare("UPDATE tasks SET title = ?, status = ? WHERE id = ?");
if ($stmt === false) {
    echo json_encode(["success" => false, "error" => "Prepare failed", "details" => $conn->error]);
    exit;
}

$stmt->bind_param("ssi", $title, $status, $id);

if (!$stmt->execute()) {
    echo json_encode(["success" => false, "error" => "Execute failed", "details" => $stmt->error]);
    exit;
}

if ($conn->affected_rows === 0) {
    echo json_encode([
        "success" => false,
        "error" => "not found or no change"
    ]);
    exit;
}

echo json_encode(["success" => true]);
