<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // ป้องกันปัญหา CORS

$url = "http://air4thai.pcd.go.th/services/getNewAQI_JSON.php";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
if(curl_errno($ch)){
    http_response_code(500);
    echo json_encode(["error"=>curl_error($ch)]);
    exit;
}
curl_close($ch);

echo $response;
