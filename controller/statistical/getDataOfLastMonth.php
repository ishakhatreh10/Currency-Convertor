<?php

session_start();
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

        try{

            global $conn;

            $input = json_decode(file_get_contents("php://input"), true);
            $userID=$input['userID'];
            $userName=$input['userName'];
            $sql = "
                    SELECT 
                        currency_transactions.oild_currency, 
                        currency_transactions.new_currency, 
                        currency_transactions.amount, 
                        currency_transactions.name, 
                        currency_transactions.transaction_date, 
                        currency_transactions.transaction_time,
                        currency_transactions.currency_amount 
                    FROM 
                        currency_transactions 
                    WHERE 
                        currency_transactions.user_id = $userID 
                        AND currency_transactions.isDone <> 0
                        AND DATE_SUB(CURDATE(), INTERVAL 1 MONTH)>currency_transactions.transaction_date
            ";

            $stmt=$conn->prepare($sql);
            $stmt->execute();
            $res = $stmt->get_result();
            $data=[];
            if($res->num_rows>0){

                
                        while($row=$res->fetch_all(MYSQLI_ASSOC)){

                            $data[]=$row;
                        }

                    $_SESSION['lastMonthTransactions']=$data;
                    http_response_code(200);
                    echo json_encode(["message" => "The process is completed successfully","code"=>200,"data"=>$data,'user_name'=>$userName]);
            }else{

                http_response_code(200);
                echo json_encode(["message" => "No data available for you $userName","code"=>200,"data"=>$data]);
            }
    }catch(Exception $e){

         echo json_encode(["message" => $e->getMessage(),"code"=>2003,"data"=>[]]);     
    }
 }
?>