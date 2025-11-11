<?php
include 'config/database.php';

$data = json_decode(file_get_contents("php://input"));

if (!$data) {
    $data = (object) $_POST;
}

if (!isset($data->username, $data->email, $data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid input"]);
    exit;
}

$query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
$stmt = $conn->prepare($query);

// *** INI YANG BENAR ***
$stmt->bindParam(":username", $data->username);
$stmt->bindParam(":email", $data->email);
$stmt->bindParam(":password", $data->password);

if ($stmt->execute()) {
    $id = $conn->lastInsertId();

    echo json_encode([
        "message" => "User created",
        "user" => [
            "id" => $id,
            "username" => $data->username,
            "email" => $data->email
        ]
    ]);
} else {
    echo json_encode(["message" => "Error creating user"]);
}
