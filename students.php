<?php

$conn = new mysqli("localhost", "root", "", "ca234");


if ($conn->connect_error) {
    die("Connection Error!");
}

$sql = "SELECT * FROM students";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $data = [];

    while ($row = $result->fetch_assoc()) {

        $data[] = $row;

    }

    echo json_encode(["status" => true, "message" => "Students Found", "data" => $data]);

} else {

    echo json_encode(["status" => false, "message" => "Students Not Found"]);


}



?>