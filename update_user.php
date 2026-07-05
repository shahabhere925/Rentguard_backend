<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include("connection.php");

$rawData = file_get_contents("php://input");
$data = json_decode($rawData);

if (isset($data->id) && isset($data->name) && isset($data->cnic)) {

    $id     = $data->id;
    $name   = $data->name;
    $cnic   = $data->cnic;
    $phone  = $data->phone;
    $email  = $data->email;
    $role   = $data->role;
    $status = $data->status;

    $query = "UPDATE users SET name='$name', cnic='$cnic', phone='$phone', email='$email', role='$role', status='$status' WHERE id=$id";
    $result = mysqli_query($connect, $query);

    if ($result) {
        echo json_encode([
            "success" => true,
            "message" => "User updated!"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Failed: " . mysqli_error($connect)
        ]);
    }

} else {
    echo json_encode([
        "success" => false,
        "message" => "No data received."
    ]);
}
?>