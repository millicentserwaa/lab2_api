<?php
header('Content-Type: application/json');

echo json_encode(["step" => "before require"]);

require_once("../db.php");

echo json_encode(["step" => "after require"]);
