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

$name = $data['name'];
$type = $data['type'];
$city = $data['city'];
$address = $data['address'];
$rent = $data['rent'];
$landlord = $data['landlord'];
$status = $data['status'] ?? 'Pending';
$img = $data['img'] ?? '';

$stmt = mysqli_prepare($connect, "INSERT INTO properties (name, type, city, address, rent, landlord, status, img) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssssssss", $name, $type, $city, $address, $rent, $landlord, $status, $img);

if (mysqli_stmt_execute($stmt)) {
    $id = mysqli_insert_id($connect);
    echo json_encode(["success" => true, "message" => "Property added successfully.", "id" => $id]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to add property."]);
}
?>
