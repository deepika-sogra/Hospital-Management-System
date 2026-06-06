<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$email = $data['email'];
$message = $data['message'];

$stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {
    $id = $stmt->insert_id;

    echo json_encode([
        "status" => "success",
        "id" => $id,
        "email" => $email
    ]);
} else {
    echo json_encode(["status" => "error"]);
}
?>