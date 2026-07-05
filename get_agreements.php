<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include("connection.php");

$query = "SELECT * FROM agreements";
$result = mysqli_query($connect, $query);

$agreements = [];
while ($row = mysqli_fetch_assoc($result)) {
    $agreements[] = $row;
}

echo json_encode([
    "success" => true,
    "data"    => $agreements
]);
?>
