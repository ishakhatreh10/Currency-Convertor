<?php

session_start();

$sessionStatus=session_status();

if($sessionStatus==2){

    setcookie(session_name(), '', time() - 3600, '/');

}

?>