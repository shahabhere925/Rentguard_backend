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

if (isset($data->title) && isset($data->body)) {

    $title       = $data->title;
    $audience    = $data->audience;
    $priority    = $data->priority;
    $publishDate = $data->publishDate;
    $expiryDate  = $data->expiryDate;
    $body        = $data->body;

    $query = "INSERT INTO announcements (title, audience, priority, publishDate, expiryDate, body) 
              VALUES ('$title', '$audience', '$priority', '$publishDate', '$expiryDate', '$body')";
    $result = mysqli_query($connect, $query);

    if ($result) {
        echo json_encode([
            "success" => true,
            "message" => "Announcement added!",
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