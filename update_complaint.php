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
$status = $data['status'];
$actionTaken = $data['actionTaken'];
$notes = $data['notes'];

$stmt = mysqli_prepare($connect, "UPDATE complaints SET status=?, actionTaken=?, notes=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "sssi", $status, $actionTaken, $notes, $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["success" => true, "message" => "Complaint updated successfully."]);
} else {
    echo json_encode(["success" => false, "message" => "Update failed."]);
}
?>