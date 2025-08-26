<?php

header("Access-Control-Allow-Origin: localhost");

header("Access-Control-Allow-Methods: POST");

header('Content-Type:application/json');

require_once '../StatciFunctions/static.php';

require_once '../DB/connection.php';

$requestMethod=$_SERVER['REQUEST_METHOD'];

class ConverTorController{

      public static function conver(string $apiUrl,string $old,string $new):array{

                 $ch=curl_init();
                 curl_setopt($ch, CURLOPT_URL, $apiUrl);
                 curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                 curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                 $response = curl_exec($ch);
                 $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                 curl_close($ch);

                 if($http_code!=200 || !$response){

                       return [];
                 }
                 
                 $decode_response=json_decode($response,true);

                 return [$http_code,$decode_response[$old][$new]];
      }

      public static function insert($conn,array $data):void{

                   try{

                            $stmt=$conn->prepare("INSERT INTO currency_transactions VALUES(?,?,?,?,?,?,?,?,?,?)");
                            $stmt->execute($data);
                            $stmt->close();
                            $conn->close();
                   }catch(Exception $e){

                         $_SESSION['error']='There is an issue';
                         redirect('../view/currency.php');
                   }
      }
}

if($requestMethod==="POST"){
 
             $old=$_POST['old'];
             $new=$_POST['new'];
             $amount=$_POST['amount'];

             $data=["Old"=>$old,"Ndew"=>$new,"Amount"=>$amount];

             if(checkEmpty($data)){

                   redirect('../view/currency.php');
             }else{
    
                  $secureValues=secureInputFildsValues($data);
                  $from_currency=$secureValues[0];
                  $to_currency=$secureValues[1];
                  $api_url = "https://api.coingecko.com/api/v3/simple/price?ids=$from_currency&vs_currencies=$to_currency";
                  $res=ConverTorController::conver($api_url,$from_currency,$to_currency);
                  if(array_filter($res)===[]){

                         echo json_encode(['message'=>'There is an issue','code'=>4000]);
                  }else{
                        
                        global $conn; 
                        $convertor_value=$res[1];
                        $userID=$_SESSION['user_id'];
                        $transaction_id=randomID(1,8);
                        $date=date('Y-m-d');
                        $time=date('h:i:sa');
                        $old=$secureValues[0];
                        $new=$secureValues[1];
                        $amount=$secureValues[2];
                        $name=$_SESSION['userName'];
                        $data=[$transaction_id,$old,$new,$amount,$convertor_value,$name,$userID,1,$date,$time];
                        ConverTorController::insert($conn,$data);
                        $_SESSION['success']='The process is completed successfully';
                        redirect('../view/currency.php');
                  }
                  
             }
}else{
    
    $sessionName=session_name();
    $sessionStatus=session_status();
    removeSession($sessionName,$sessionStatus);
    redirect("../view/errorPages/403.php?message=You do not have permition to access this resource");
}

?>