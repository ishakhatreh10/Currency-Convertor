<?php

header("Access-Control-Allow-Origin: localhost");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once '../../DB/connection.php';

$requestMethod = isset($_SERVER['HTTP_REQUEST_METHOD']) ? $_SERVER['HTTP_REQUEST_METHOD'] : '';

 if(strtoupper($requestMethod)!=="POST"){

    http_response_code(405);
    echo json_encode(["message" => "Only POST requests are allowed","code"=>405,"data"=>[]]);
    exit;

 }else{

    global $conn;

       try{

        $input = json_decode(file_get_contents("php://input"), true);
        $userID=$input['userID'];
        $userName=$input['userName'];
 
        $sql="SELECT * FROM  currency_transactions WHERE currency_transactions.user_id=? AND currency_transactions.isDone=?";
        $stmt=$conn->prepare($sql);
        $stmt->execute([$userID,1]);
        $res = $stmt->get_result();
        $data=[];
        if($res->num_rows>0){
 
            
                    while($row=$res->fetch_all(MYSQLI_ASSOC)){
 
                        $data[]=$row;
                    }

                http_response_code(200);
                echo json_encode(["message" => "The process is completed successfully","code"=>200,"data"=>$data,'user_name'=>$userName]);
        }else{
 
            http_response_code(200);
            echo json_encode(["message" => "No data available for you $userName","code"=>200,"data"=>[]]);
        }

       }catch(Exception $e){

              echo json_encode(["message" => $e->getMessage(),"code"=>2003,"data"=>[]]);
       }
 }
?>