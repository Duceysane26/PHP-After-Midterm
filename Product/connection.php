<?php
$conn = new mysqli("localhost", "root", "", "C1230428");

if ($conn->connect_error) {
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode(["status" => false, "message" => "Database Connection Error"]);
    exit();
}

$conn->set_charset("utf8mb4");
?>