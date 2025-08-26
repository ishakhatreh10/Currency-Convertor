<?php

require_once '../StatciFunctions/static.php';
$sessionName=session_name();
$sessionStatus=session_status();
removeSession($sessionName,$sessionStatus);
redirect("../index.php",true);
?>