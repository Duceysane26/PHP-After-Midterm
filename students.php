<?php

header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "ca234");

if ($conn->connect_error) {

    echo json_encode([
        "status" => false,
        "message" => "Connection Error!"
    ]);

    exit();

}

$conn->set_charset("utf8mb4");


$action = isset($_POST['action']) ? $_POST['action'] : "fetch";


// ---------- Fetch All Students ----------
if ($action == "fetch") {

    $sql = "SELECT * FROM students ORDER BY student_id ASC";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $data = [];

        while ($row = $result->fetch_assoc()) {

            $data[] = $row;

        }

        echo json_encode([
            "status" => true,
            "message" => "Students Found",
            "data" => $data
        ]);

    } else {

        echo json_encode([
            "status" => false,
            "message" => "Students Not Found"
        ]);

    }

    exit();

}


// ---------- Get Single Student ----------
if ($action == "get") {

    $id = $_POST['student_id'];

    $sql = "SELECT * FROM students WHERE student_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $data = $result->fetch_assoc();

        echo json_encode([
            "status" => true,
            "message" => "Student Found",
            "data" => $data
        ]);

    } else {

        echo json_encode([
            "status" => false,
            "message" => "Student Not Found"
        ]);

    }

    exit();

}


// ---------- Insert Student ----------
if ($action == "insert") {

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $class = $_POST['class'];
    $grade = $_POST['grade'];

    $sql = "INSERT INTO students
            (first_name, last_name, gender, age, address, `class`, grade, date_registered)
            VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssissd",
        $first_name,
        $last_name,
        $gender,
        $age,
        $address,
        $class,
        $grade
    );

    if ($stmt->execute()) {

        echo json_encode([
            "status" => true,
            "message" => "Student Registered Successfully!"
        ]);

    } else {

        echo json_encode([
            "status" => false,
            "message" => "Registration Failed!"
        ]);

    }

    exit();

}


// ---------- Update Student ----------
if ($action == "update") {

    $id = $_POST['student_id'];

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $class = $_POST['class'];
    $grade = $_POST['grade'];

    $sql = "UPDATE students SET
            first_name = ?,
            last_name = ?,
            gender = ?,
            age = ?,
            address = ?,
            `class` = ?,
            grade = ?
            WHERE student_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssissdi",
        $first_name,
        $last_name,
        $gender,
        $age,
        $address,
        $class,
        $grade,
        $id
    );

    if ($stmt->execute()) {

        if ($stmt->affected_rows >= 0) {

            echo json_encode([
                "status" => true,
                "message" => "Student Updated Successfully!"
            ]);

        }

    } else {

        echo json_encode([
            "status" => false,
            "message" => "Update Failed!"
        ]);

    }

    exit();

}


// ---------- Delete Student ----------
if ($action == "delete") {

    $id = $_POST['student_id'];

    $sql = "DELETE FROM students WHERE student_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        if ($stmt->affected_rows > 0) {

            echo json_encode([
                "status" => true,
                "message" => "Student Deleted Successfully!"
            ]);

        } else {

            echo json_encode([
                "status" => false,
                "message" => "Student Not Found!"
            ]);

        }

    } else {

        echo json_encode([
            "status" => false,
            "message" => "Delete Failed!"
        ]);

    }

    exit();

}


echo json_encode([
    "status" => false,
    "message" => "Invalid Action!"
]);


$conn->close();

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>