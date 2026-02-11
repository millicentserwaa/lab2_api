<?php
require_once("../db.php");
$sql = "SELECT id, title, status, created_at FROM tasks";
$result = $conn->query($sql);
$data = [];
if ($result){
while ($row = $result->fetch_assoc()){
$data[] = $row;
}
}
echo json_encode([
"success" => true,
"data" => $data
]);

