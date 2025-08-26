<?php

 header("Content-Type:application/json");

 header("Access-Control-Allow-Origin: localhost");

header("Access-Control-Allow-Methods: GET");

function fetchData($url):array {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $data = curl_exec($ch);
    $response=json_decode($data, true);
    $httpcode=curl_getinfo($ch);
    curl_close($ch);
    return [$response,$httpcode];
}

$requestMethod = isset($_SERVER['HTTP_REQUEST_METHOD']) ? $_SERVER['HTTP_REQUEST_METHOD'] : '';

if($requestMethod==="POST"){

    http_response_code(405);
    echo json_encode(["message" => "Only GET requests are allowed","code"=>405,"data"=>[]]);
    exit;

}else{

    $coinListUrl = 'https://api.coingecko.com/api/v3/simple/supported_vs_currencies';
    $coins = fetchData($coinListUrl);
    $httpCode=$coins[1];
    
    if($httpCode!=429){
    
        if(!empty($coins)){
    
            echo json_encode(["message"=>"Success","code"=>200,"data"=>$coins[0]]);
        }else{
        
            echo json_encode(["message"=>"Not Success","code"=>2000,"data"=>[]]);
        }
    
    }else{
    
        echo json_encode(["message"=>"You are reached out of the limit rate ","code"=>429,"data"=>[]]);
    }
}


?>