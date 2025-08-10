<?php
$name = $_REQUEST['kwd'];
$headers[0]   = "X-IBM-Client-Id: 780c3e3d-114f-4ac1-b1d6-7e0c9753927f ";
$headers[]    = "x-ibm-client-secret: W5jR5rF4vM8cW7fF7cY5rT5hF2rB8jM7nE1kY5jT8eR3kV1fN3 ";
$headers[]    = "Content-type: application/json;charset=utf-8";
$is_post      = false;
$url = 'https://api.kisline.com/nice/sb/api/lgdisplay/nmSrch/nmSrch?name=LG그룹';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL,$url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec ($ch);
$status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close ($ch);
echo $response;
?>