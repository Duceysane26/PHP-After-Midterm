<?php
header("Content-Type: application/json");
require("config.php");

$action = isset($_POST["action"]) ? $_POST["action"] : "";

function readAll($conn)
{
    $sql = "SELECT * FROM students ORDER BY student_id ASC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode(["status" => true, "message" => "Students Found", "data" => $data]);
    } else {
        echo json_encode(["status" => false, "message" => "Students Not Found"]);
    }
}

function read($conn)
{
    $id = isset($_POST["student_id"]) ? (int) $_POST["student_id"] : 0;

    $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode(["status" => true, "message" => "Student Found", "data" => $data]);
    } else {
        echo json_encode(["status" => false, "message" => "Student Not Found"]);
    }
}

function create($conn)
{
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $age = (int) ($_POST["age"] ?? 0);
    $address = trim($_POST["address"] ?? "");
    $class = $_POST["class"] ?? "";
    $grade = (float) ($_POST["grade"] ?? 0);

    $sql = "INSERT INTO students
            (first_name, last_name, gender, age, address, `class`, grade, date_registered)
            VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssissd", $first_name, $last_name, $gender, $age, $address, $class, $grade);

    if ($stmt->execute()) {
        echo json_encode(["status" => true, "message" => "Student Registered Successfully!"]);
    } else {
        echo json_encode(["status" => false, "message" => "Registration Failed!"]);
    }
}

function update($conn)
{
    $id = (int) ($_POST["student_id"] ?? 0);
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $age = (int) ($_POST["age"] ?? 0);
    $address = trim($_POST["address"] ?? "");
    $class = $_POST["class"] ?? "";
    $grade = (float) ($_POST["grade"] ?? 0);

    $sql = "UPDATE students SET
            first_name = ?, last_name = ?, gender = ?, age = ?,
            address = ?, `class` = ?, grade = ?
            WHERE student_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssissdi", $first_name, $last_name, $gender, $age, $address, $class, $grade, $id);

    if ($stmt->execute()) {
        echo json_encode(["status" => true, "message" => "Student Updated Successfully!"]);
    } else {
        echo json_encode(["status" => false, "message" => "Update Failed!"]);
    }
}

function delete($conn)
{
    $id = (int) ($_POST["student_id"] ?? 0);

    $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo json_encode(["status" => true, "message" => "Student Deleted Successfully!"]);
    } else {
        echo json_encode(["status" => false, "message" => "Student Not Found or Delete Failed!"]);
    }
}

if ($action == "create") {
    create($conn);
} else if ($action == "update") {
    update($conn);
} else if ($action == "readAll") {
    readAll($conn);
} else if ($action == "read") {
    read($conn);
} else if ($action == "delete") {
    delete($conn);
} else {
    echo json_encode(["status" => false, "message" => "Invalid Action!"]);
}
?>