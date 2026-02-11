<?php
require_once("../db.php");

if (!isset($_POST["id"])) {
    echo json_encode([
        "success" => false,
        "error" => "id is required"
    ]);
    exit;
}

$id = intval($_POST["id"]);

$stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
if ($stmt === false) {
    echo json_encode(["success" => false, "error" => "Prepare failed", "details" => $conn->error]);
    exit;
}

$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    echo json_encode(["success" => false, "error" => "Execute failed", "details" => $stmt->error]);
    exit;
}

if ($conn->affected_rows === 0) {
    echo json_encode([
        "success" => false,
        "error" => "not found"
    ]);
    exit;
}

echo json_encode(["success" => true]);
