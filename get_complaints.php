<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include 'connection.php';

$result = mysqli_query($connect, "SELECT * FROM complaints");
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode(["success" => true, "data" => $data]);
?>