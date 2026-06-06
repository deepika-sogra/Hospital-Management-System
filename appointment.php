<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$age = $data['age'];
$gender = $data['gender'];
$dept = $data['department'];
$doctor = $data['doctor'];
$date = $data['date'];
$notes = $data['notes'];

$stmt = $conn->prepare("INSERT INTO appointments (name, age, gender, department, doctor, date, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sisssss", $name, $age, $gender, $dept, $doctor, $date, $notes);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}