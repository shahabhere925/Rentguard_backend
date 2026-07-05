<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include("connection.php");

$data=json_decode(file_get_contents("php://input"));

if(
isset($data->id) &&
isset($data->name) &&
isset($data->email) &&
isset($data->phone)
)
{

$id=$data->id;
$name=$data->name;
$email=$data->email;
$phone=$data->phone;

$query="UPDATE users
SET
name='$name',
email='$email',
phone='$phone'
WHERE id='$id'";

$result=mysqli_query($connect,$query);

if($result)
{
echo json_encode([
"success"=>true,
"message"=>"Profile Updated Successfully"
]);
}
else
{
echo json_encode([
"success"=>false,
"message"=>mysqli_error($connect)
]);
}

}
else
{
echo json_encode([
"success"=>false,
"message"=>"Missing Data"
]);
}
?>