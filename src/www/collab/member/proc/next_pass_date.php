<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$result = array(
    'code'=> false
);

if(empty($_SESSION['tm_seq'])){
    echo json_encode($result);
    exit;
}


$query = "update tbl_member set
           pass_last_date = now(),
           tm_reseted = NULL
           where tm_seq = {$_SESSION['tm_seq']}";
_MQ_noreturn($query);

$query="SELECT pass_last_date FROM tbl_member where tm_seq = {$_SESSION['tm_seq']} ";
$data = _MQ($query);

$_SESSION['member_info']['pass_last_date'] = $data['pass_last_date'];
$_SESSION['member_info']['tm_reseted'] = null;
$result = array(
    'code'=> true
);

echo json_encode($result);
