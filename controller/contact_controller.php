<?php

require_once '../StatciFunctions/static.php';
require_once '../DB/connection.php';

class ContactController{

          static function insert(string $tableName,array $data):void{

                   try{

                        global $conn;
                        $stmt=$conn->prepare("INSERT INTO $tableName VALUES(?,?,?,?,?,?)");
                        $stmt->execute($data);
                        $stmt->close();
                        $conn->close();
                        
                   }catch(Exception $e){
                     $m="There is an issue";
                    $path="../view/contact.php?errorMessage=$m";
                    redirect($path);
                   }
          }
}

$request=$_SERVER['REQUEST_METHOD'];

if($request==='POST'){

          $data=["name="=>$_POST['name'],"email"=>$_POST['email'],"message"=>$_POST['message']];
          if(checkEmpty($data)){

                header("Location:../view/contact.php");
                exit();
          }else{

               $secure=secureInputFildsValues($data);
               
               $email=remove_illegal_characters($secure[1]);

               if(checkEmail($email)===0){
                       $_SESSION['valid_email']="The email is not valid";
                       $path="../view/contact.php";
                       redirect($path);
               }else{

                    if(isValidMailType($email)<1){

                        $_SESSION['valid_email']="The email type is not allowed";
                        $path="../view/contact.php";
                        redirect($path);

                    }else{
                         $name=$secure[0];
                         if(!send_mail($email,$secure[2],$secure[0],"Mail from $name")){

                            $_SESSION['valid_email']="The email is not sent";
                            $path="../view/contact.php";
                            redirect($path);

                         }else{
                              
                              $id=randomID(5);
                                $date=date("Y-m-d");
                                $time=date("h:i:sa");

                               $info=[$id,$secure[0],$secure[1],$secure[2],$date,$time];
                               ContactController::insert("contact",$info);
                               redirect("../index.php");
                         }
                    } 
               }
          }
}else{

     $redirect="../view/errorPages/403.php";
     $message="You do not have permission to complete this proccess with this method $request";
     header("Location:$redirect?message=$message");
     exit();
}

?>