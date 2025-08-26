<?php
session_start();

require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Generate random id

function randomID(int $start=1,int $end=10,$length=6):string{
       
       $res="";

       for($i=1;$i<=$length;$i++){

               $currNum=random_int($start,$end);
               $res.=strval($currNum);
       }

       return $res;
}

//check empty

function checkEmpty(array $data):bool{
         
         $size=count($data);
         
         if(array_filter($data) === []){
              
              $_SESSION['error']="All fileds are empty";    
              return true;
         }

         $flag=false;
         
         $key="";

         foreach($data as $currKey=>$value){

                if(empty($value)){

                       $flag=true;
                       $key=$currKey;
                       break;
                }
         }

         if(!empty($key)){
                
                $fieldEmpty=$key;
                $_SESSION['error']="This field $fieldEmpty is required"; 
                return $flag;
         }

         return $flag; 
}

//Remove the session

function removeSession($session_name,$session_status){
    
    if(session_status() == $session_status && session_name()===$session_name){

        session_unset();
        session_destroy();
        setcookie($session_name, '', time() - 3600, '/'); 
    }
    
}

//Secure input data

function secureInputFildsValues(array $data):array{
             
            $res=[];

            foreach($data as $key=>$value){

                     $value=trim($value);
                     $value=htmlspecialchars($value);
                     $value=stripslashes($value);
                     $value=rtrim($value); 

                     array_push($res,$value);
            }

            return $res;
}

//Remove all Illigal characters

function remove_illegal_characters(string $email):string{

    $email=filter_var($email,FILTER_SANITIZE_EMAIL);

    return $email;
}

//Check if the email is illegal or not

function checkEmail(string $email):bool{

    return filter_var($email,FILTER_VALIDATE_EMAIL);
}

//Check if the input email is gmail or not

function isValidMailType(string $email):int{

     $domain=substr(strrchr($email, "@"), 1);
     $allowedTypes=["gmail","outlook","yahoo","hotmail"];
     $type=explode('.',$domain);
       
     if(!in_array($type[0],$allowedTypes)){

          return 0;
     }

     return 1;
}

//Redirect

function redirect(string $path,bool $isFailed=false){

        if(!$isFailed){
               
               header("Location:$path");
               exit();

        }else{
            
            header("Location:$path");
            exit();
        }
}

//Send Mail

function send_mail(string $from,string $message,string $name,string $subject):bool{

    try{

        $mail = new PHPMailer();

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ibrahimshakhatreh06@gmail.com';
        $mail->Password = 'efas ycfu pqno tofw';

        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
        $mail->setFrom($from, $name);
        $mail->addAddress('ibrahimshakhatreh06@gmail.com');
        $mail->CharSet="UTF-8";
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body =$message;

        return $mail->send();

}catch(Exception $e){

        return false;
}

}
?>