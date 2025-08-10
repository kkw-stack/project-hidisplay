<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

if(empty($state)){
    echo json_encode($result);
    exit;
}

if($state==2){
    $query = "select * from tbl_otp where to_pseq = '{$_SESSION['member_info']['tm_refPartner']}'";
    $otp_data = _MQ_assoc($query);
    if(empty($otp_data)){
        $result['msg'] = '휴대전화를 하나이상 등록해주세요.';
        echo json_encode($result);
        exit;
    }
}

$query = "update tbl_member set 
            tm_otp_type = '{$state}'
            where tm_seq = {$_SESSION['tm_seq']}";
_MQ_noreturn($query);

$result = array(
    'code'=> true,
    'msg' => '수정되었습니다.'
);

echo json_encode($result);
?>

