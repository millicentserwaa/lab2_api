<?php
require_once("../db.php");

if (!isset($_GET["id"])) {
    echo json_encode([
        "success" => false,
        "error" => "id is required"
    ]);
    exit;
}

$id = intval($_GET["id"]);

$stmt = $conn->prepare("SELECT id, title, status, created_at FROM tasks WHERE id = ?");
if ($stmt === false) {
    echo json_encode(["success" => false, "error" => "Prepare failed", "details" => $conn->error]);
    exit;
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "error" => "not found"
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "data" => $result->fetch_assoc()
]);
