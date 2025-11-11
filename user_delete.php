<?php
include 'config/database.php';

// Ambil input JSON
$data = json_decode(file_get_contents("php://input"));

// Fallback kalau pakai form-data
if (!$data) {
    $data = (object) $_POST;
}

// Validasi ID
if (!isset($data->id)) {
    http_response_code(400);
    echo json_encode(["message" => "Missing user id"]);
    exit;
}

// Query
$query = "DELETE FROM users WHERE id = :id";
$stmt = $conn->prepare($query);
$stmt->bindParam(":id", $data->id);

if ($stmt->execute()) {

    if ($stmt->rowCount() > 0) {
        echo json_encode([
            "message" => "User deleted",
            "deleted_id" => $data->id
        ]);
    } else {
        echo json_encode([
            "message" => "User not found",
            "deleted_id" => $data->id
        ]);
    }

} else {
    echo json_encode(["message" => "Error deleting user"]);
}
?>
