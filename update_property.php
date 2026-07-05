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

if (isset($data->id) && isset($data->name)) {

    $id       = $data->id;
    $name     = $data->name;
    $type     = $data->type;
    $city     = $data->city;
    $address  = $data->address;
    $rent     = $data->rent;
    $landlord = $data->landlord;
    $status   = $data->status;
    $img      = $data->img;

    $query = "UPDATE properties SET name='$name', type='$type', city='$city', address='$address', rent='$rent', landlord='$landlord', status='$status', img='$img' WHERE id=$id";
    $result = mysqli_query($connect, $query);

    if ($result) {
        echo json_encode([
            "success" => true,
            "message" => "Property updated!"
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