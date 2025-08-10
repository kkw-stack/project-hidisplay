<?php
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

/*
$query="delete from tbl_otp where to_seq = {$seq}";
_MQ_noreturn($query);
*/
$query = "update tbl_otp set status = 'N' where to_seq = '{$seq}'";
_MQ_noreturn($query);

$query="select * from tbl_otp where to_pseq = {$_SESSION['member_info']['tm_refPartner']} and status = 'Y'";
$list = _MQ_assoc($query);
if(empty($list)){
    $query = "update tbl_member set tm_otp_type = 1 where tm_seq = '{$_SESSION['tm_seq']}'";
    _MQ_noreturn($query);
}
$result = array(
    'code'=> true,
    'msg' => '성공적으로 삭제되었습니다.'
);

echo json_encode($result);
?>

