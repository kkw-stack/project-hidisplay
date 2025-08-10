<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

if(empty($seq)){
    echo json_encode($result);
    exit;
}



$query = "select * from tbl_portfolio where tp_seq = {$seq}";
$data = _MQ($query);

if(empty($data)){
    echo json_encode($result);
    exit;
}

$new_img = array();
$image_array = json_decode($data['tp_image'],'true');

foreach ($image_array as $key => $val){
    if($key == $index){
        continue;
    }else{
        array_push($new_img,$val);
    }
}
$new_img = json_encode($new_img);
$set_query = "tp_image = '{$new_img}'";

$query = "update tbl_portfolio set 
            {$set_query}
            where tp_seq = {$seq}";
_MQ_noreturn($query);

$result = array(
    'code'=> true,
    'msg' => '성공적으로 삭제되었습니다.'
);

echo json_encode($result);

?>

