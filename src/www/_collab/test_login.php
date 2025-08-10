<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);


$query="SELECT A.* 
				FROM tbl_member as A  
				WHERE tm_seq = {$seq}";
$data = _MQ($query);

if(empty($data)){
    $result['msg'] = '일치하는 계정이 없습니다.';
    echo json_encode($result);
}else{
    $_SESSION['tm_seq'] = $data['tm_seq'];
    $_SESSION['member_info'] = $data;
    $result = array(
        'code'=> true,
        'nick' => $data['tm_name']
    );
    echo json_encode($result);
}


?>

