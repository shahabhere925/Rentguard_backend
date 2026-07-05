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

$tenant = $data['tenant'];
$landlord = $data['landlord'];
$property = $data['property'];
$rent = $data['rent'];
$startDate = $data['startDate'];
$endDate = $data['endDate'];
$status = $data['status'];
$notes = $data['notes'] ?? '';

$stmt = mysqli_prepare($connect, "INSERT INTO agreements (tenant, landlord, property, rent, startDate, endDate, status, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssssssss", $tenant, $landlord, $property, $rent, $startDate, $endDate, $status, $notes);

if (mysqli_stmt_execute($stmt)) {
    $id = mysqli_insert_id($connect);
    echo json_encode(["success" => true, "message" => "Agreement added successfully.", "id" => $id]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to add agreement."]);
}
?>