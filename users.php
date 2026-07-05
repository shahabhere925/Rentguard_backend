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

if (isset($data->name) && isset($data->cnic)) {

    $name   = $data->name;
    $cnic   = $data->cnic;
    $phone  = $data->phone;
    $email  = $data->email;
    $role   = $data->role;
    $status = $data->status;

    $query = "INSERT INTO users (name, cnic, phone, email, role, status) 
              VALUES ('$name', '$cnic', '$phone', '$email', '$role', '$status')";
    $result = mysqli_query($connect, $query);

    if ($result) {
        echo json_encode([
            "success" => true,
            "message" => "User added!",
            "id"      => mysqli_insert_id($connect)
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