<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "millicent.bonsu";
$password = "YOUR_MYSQL_PASSWORD";
$database = "mobileapps_2026B_millicent_bonsu";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "error" => "Database connection failed"
    ]);
    exit;
}
?>
