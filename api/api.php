<?php
header('Content-Type:application/json');
header('Access-Control-Allow-Headers: API-Key, Secret-Key, Content-Type');
header('Access-Control-Allow-Origin: *');
require_once '../DB/connection.php';
$requestMethod = isset($_SERVER['HTTP_REQUEST_METHOD']) ? $_SERVER['HTTP_REQUEST_METHOD'] : '';

class Authentication{

    public static function checkAuthentication(string $apiKey,string $secrete_key):array{

          try{

               global $conn;
               $stmt=$conn->prepare("SELECT * FROM  api_key WHERE api_key=? AND secrete_key=?");
               $stmt->execute([$apiKey,$secrete_key]);
               $res = $stmt->get_result();
               $count=$res->num_rows;
               if($count>0){
 
                     $allData=$res->fetch_assoch();
                     return [true,$allData];
               }

               return [false,[]];

          }catch(Exception $e){

                return [false,'There is an issue'];

          }finally{

               $stmt->close();
               $conn->close();
          }
    }

    public static function getNumberOfUsers():array{

                try{

                    global $conn;
                    $stmt=$conn->prepare("SELECT COUNT(name) AS user_count FROM  users");
                    $stmt->execute([$apiKey,$secrete_key]);
                    $res = $stmt->get_result();
                    $count=$res->num_rows;
                    if($count>0){

                        $allData=$res->fetch_assoch();
                        $numberOfUsers=$allData['user_count'];
                        return [true,$numberOfUsers];
                    }

                    return [false,[]];

            }catch(Exception $e){

                    return [false,'There is an issue'];

            }finally{

                    $stmt->close();
                    $conn->close();
            }
    }
}
if($requestMethod!=='GET'){

      http_response_code(405);
      echo json_encode(["message" => "Only POST requests are allowed","code"=>405]);
      exit();
}else{

     $api_key=isset($_SERVER['HTTP_API_KEY']) ? $_SERVER['HTTP_API_KEY'] :'';
     $secrete_key= isset($_SERVER['HTTP_SECRETE_KEY']) ? $_SERVER['HTTP_SECRETE_KEY'] : '';
     
     $res=Authentication::checkAuthentication($api_key,$secrete_key);

     if($res[0]){

              $actionType=$_GET['action'];

              if($actionType==='number of users'){

                       $res=Authentication::getNumberOfUsers();

                       if($res[0]){

                             echo json_encode(["message" => 'The process is completes successfully',"code"=>200,"number_of_users"=>$res[1]]);
                             exit();   
                       }else{
                              
                             if(!is_array($res[1])){

                                echo json_encode(["message" => $res[1],"code"=>4000]);
                                exit(); 

                             }else{

                                  echo json_encode(["message" => 'There is not users available',"code"=>200]);
                                  exit(); 
                             }
                       }
              }
     }else{

          $data=$res[1];

          if(!is_array($data)){

            echo json_encode(["message" => $data,"code"=>5000]);
            exit();

          }else{

              echo json_encode(["message" => "You are not autorized","code"=>401]);
              exit();   
          }
     }
}

?>