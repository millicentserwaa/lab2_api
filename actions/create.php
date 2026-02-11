<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once("../db.php");

if (!isset($_POST["title"])) {
    echo json_encode([
        "success" => false,
        "error" => "title is required"
    ]);
    exit;
}

$title = trim($_POST["title"]);
$status = isset($_POST["status"]) ? trim($_POST["status"]) : "pending";

$sql = "INSERT INTO tasks (title, status) VALUES (?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode([
        "success" => false,
        "error" => "Prepare failed",
        "details" => $conn->error
    ]);
    exit;
}

if (!$stmt->bind_param("ss", $title, $status)) {
    echo json_encode([
        "success" => false,
        "error" => "Bind failed",
        "details" => $stmt->error
    ]);
    exit;
}

if (!$stmt->execute()) {
    echo json_encode([
        "success" => false,
        "error" => "Execute failed",
        "details" => $stmt->error
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "data" => [
        "id" => $conn->insert_id
    ]
]);

