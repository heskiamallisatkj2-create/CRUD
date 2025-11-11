<?php
include 'config/database.php';

// Ambil raw JSON dari body request
$data = json_decode(file_get_contents("php://input"));

// Jika gagal decode JSON → pakai $_POST (fallback)
if (!$data) {
    $data = (object) $_POST;
}

// Validasi: id wajib
if (!isset($data->id)) {
    http_response_code(400);
    echo json_encode(["message" => "Missing user id"]);
    exit;
}

// Validasi: username, email, password wajib
if (!isset($data->username) || !isset($data->email) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode([
        "message" => "Username, email, and password are required"
    ]);
    exit;
}

// Query update
$query = "UPDATE users SET username = :username, email = :email, password = :password WHERE id = :id";
$stmt = $conn->prepare($query);

// Binding
$stmt->bindParam(":username", $data->username);
$stmt->bindParam(":email", $data->email);
$stmt->bindParam(":password", $data->password); // plain text (sesuai tugas)
$stmt->bindParam(":id", $data->id);

// Eksekusi
if ($stmt->execute()) {
    echo json_encode([
        "message" => "User updated",
        "updated_user" => [
            "id" => $data->id,
            "username" => $data->username,
            "email" => $data->email
        ]
    ]);
} else {
    echo json_encode(["message" => "Error updating user"]);
}
?>
