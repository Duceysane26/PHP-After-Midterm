<?php

$conn = new mysqli("localhost", "root", "", "ca234");

if ($conn->connect_error) {
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode(["status" => false, "message" => "Database Connection Error"]);
    exit();
}



?>
