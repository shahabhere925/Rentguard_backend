<?php
$connect = mysqli_connect(
    "sql211.infinityfree.com",
    "if0_42336932",
    "8sZaU5aL6FEDmpt",
    "if0_42336932_rentguard"
);

if (!$connect) {
    die(json_encode([
        "success" => false,
        "message" => "Connection failed: " . mysqli_connect_error()
    ]));
}
?>