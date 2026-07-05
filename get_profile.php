<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include("connection.php");

$data = json_decode(file_get_contents("php://input"));

if(isset($data->id))
{
    $id = $data->id;

    $query = "SELECT id,name,email,phone,cnic,role FROM users WHERE id='$id'";

    $result = mysqli_query($connect,$query);

    if(mysqli_num_rows($result)>0)
    {
        $user = mysqli_fetch_assoc($result);

        echo json_encode([
            "success"=>true,
            "user"=>$user
        ]);
    }
    else
    {
        echo json_encode([
            "success"=>false,
            "message"=>"User not found"
        ]);
    }
}
else
{
    echo json_encode([
        "success"=>false,
        "message"=>"Invalid Request"
    ]);
}
?>