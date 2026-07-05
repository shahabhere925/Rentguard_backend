<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$title = $data['title'];
$audience = $data['audience'];
$priority = $data['priority'];
$publishDate = $data['publishDate'];
$expiryDate = $data['expiryDate'];
$body = $data['body'];

$stmt = mysqli_prepare($connect, "UPDATE announcements SET title=?, audience=?, priority=?, publishDate=?, expiryDate=?, body=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "ssssssi", $title, $audience, $priority, $publishDate, $expiryDate, $body, $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["success" => true, "message" => "Announcement updated successfully."]);
} else {
    echo json_encode(["success" => false, "message" => "Update failed."]);
}
?>