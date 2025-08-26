<?php

require_once '../StatciFunctions/static.php';

require_once '../DB/connection.php';

class LogIn{

    static function login(string $table,string $email,string $password):array{

           try{

                global $conn;

                $stmt=$conn->prepare("SELECT id,name FROM $table WHERE email=? AND user_password=?");
    
                $stmt->execute(array($email,$password));
    
                return [true,$stmt,$conn];

           }catch(Exception $e){

               return [false,"",""];
           }
    }
}

$path="../view/signin.php";

$request=$_SERVER['REQUEST_METHOD'];

if($request==="POST"){
          
          $data=["email"=>$_POST['email'],"password"=>$_POST['password']];

          if(checkEmpty($data)){

                 redirect($path);
          }else{

                $secureValues=secureInputFildsValues($data);
                $email=$secureValues[1]; 
                if(checkEmail($email)){

                       $_SESSION['error']='The email is not valid';
                       redirect($path);
                }else{

                      $email=remove_illegal_characters($email);
                      $res=LogIn::login("users",$secureValues[0],$secureValues[1]);

                        if($res[0]){
                               
                               $stmt=$res[1]; 
                               $connection=$res[2];
                               $result = $stmt->get_result();
                               $rows = $result->fetch_assoc();
                               $id=$rows['id'];
                               $name=$rows['name'];
                               $stmt->close();
                               $connection->close();
                               $_SESSION['logeedin']=true;
                               $_SESSION['user_id']=$id;
                               $_SESSION['userName']=$name;
                               $_SESSION['message']="You are logged in as $name";
                               $_SESSION['title']='Currecny Convertor';
                               header("Location:../view/currency.php?message=You are loggedin as $name&title=Currency Convertor");
                               exit();
                        }else{
                             
                             $_SESSION['error']='Your credentials are not valid';
                             redirect($path);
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