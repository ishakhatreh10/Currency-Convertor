<?php

header("Access-Control-Allow-Origin: localhost");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once '../DB/connection.php';

$requestMethod = isset($_SERVER['HTTP_REQUEST_METHOD']) ? $_SERVER['HTTP_REQUEST_METHOD'] : '';

 if(strtoupper($requestMethod)!=="POST"){

    http_response_code(405);
    echo json_encode(["message" => "Only POST requests are allowed","status_code"=>405]);
    exit;

 }else{

        global $conn;

        $input = json_decode(file_get_contents("php://input"), true);
        $userID=$input['userID'];
        $stmt=$conn->prepare("SELECT name,email,account_date_created,account_time_created FROM users WHERE id=?");
        $stmt->execute(array($userID));
        $result = $stmt->get_result();
        $rows = $result->fetch_assoc();
        http_response_code(200);
       echo json_encode(["message" => "YES","status_code"=>200,"data"=>$rows]);
 }
?>