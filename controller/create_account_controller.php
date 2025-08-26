<?php

require_once '../StatciFunctions/static.php';
require_once '../DB/connection.php';

class CreateAccount{

        static function insert(array $data,string $tableName):void{

              try{
                
                global $conn;
                $stmt=$conn->prepare("INSERT INTO $tableName VALUES(?,?,?,?,?,?,?,?)");
                 $stmt->execute($data);
                 $stmt->close();
                 $conn->close();

              }catch(Exception $e){
                    
                $path="../view/signup.php";
                $_SESSION['error']='There is an issue';
                redirect($path);
              }
        }

        static function getUserIPAddress():string{

                   $hostName=gethostname();
                   $ip_address=gethostbyname($hostName);
                   return $ip_address;
        }
}

$path="../view/signup.php";

$request=$_SERVER['REQUEST_METHOD'];

if($request==="POST"){
          
          $data=["fullName"=>$_POST['fullname'],"email"=>$_POST['email'],"password"=>$_POST['password'],'confirmpassword'=>$_POST['confirmpassword']];

          if(checkEmpty($data)){

                 redirect($path);
          }else{

                $secureValues=secureInputFildsValues($data);
                $email=$secureValues[1]; 
                if(!checkEmail($email)){

                    $_SESSION['error']='This email is not valid';
                    redirect($path);

                }else{

                       $email=remove_illegal_characters($email);

                       if(!isValidMailType($email)){

                                $_SESSION['error']='This email type is not valid';
                                redirect($path);
                       }else{
                            
                             
                           $date=date("Y/m/d");

                           $time=date("h:i:sa");

                           $id=randomID();
                           $ip_address=CreateAccount::getUserIPAddress();
                           $userINFO=[$id,$secureValues[0],$secureValues[1],$secureValues[2],$secureValues[3],$date,$time,$ip_address];

                           CreateAccount::insert($userINFO,"users");

                           header("Location:../view/signin.php");

                           exit();
                       }
                }
          } 
}else{

    $redirect="../view/errorPages/403.php";
    $message="This request method $request is not allowed";
    header("Location:$redirect?message=$message");
    exit();
}

?>