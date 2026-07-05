<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include("connection.php");

$rawData = file_get_contents("php://input");
$data = json_decode($rawData);

if (isset($data->cnic) && isset($data->password) && isset($data->role)) {

    $cnic = mysqli_real_escape_string($connect, $data->cnic);
    $password = $data->password;
    $role = mysqli_real_escape_string($connect, $data->role);

    $query = "SELECT * FROM users WHERE cnic='$cnic' AND role='$role'";
    $result = mysqli_query($connect, $query);

    if ($result && mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user["password"])) {

            echo json_encode([
                "success" => true,
                "message" => "Login successful!",
                "user" => [
                    "id" => $user["id"],
                    "name" => $user["name"],
                    "cnic" => $user["cnic"],
                    "phone" => $user["phone"],
                    "email" => $user["email"],
                    "role" => $user["role"]
                ]
            ]);

        } else {

            echo json_encode([
                "success" => false,
                "message" => "Incorrect password."
            ]);

        }

    } else {

        echo json_encode([
            "success" => false,
            "message" => "User not found."
        ]);

    }

} else {

    echo json_encode([
        "success" => false,
        "message" => "No data received."
    ]);

}

mysqli_close($connect);
?>