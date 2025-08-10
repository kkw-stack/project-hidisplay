<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

$org_tm_phone = $phone;
// 응답 변조를 통해 인증 우회 방지 서버에서 한번더 체크
$phone_check = str_replace('-','',$org_tm_phone);
$phone_check = $enc->encrypt($phone_check);
$query = "select * from tbl_phone_certification where tpc_phone = '{$phone_check}' order by tpc_regdate desc";
$phone_check_data = _MQ($query);
if($phone_check_data['tpc_number']!=$phone_check_num){
    $result['msg'] = '인증번호를 다시 확인해주세요.';
    echo json_encode($result);
    exit;
}

$query="SELECT A.* 
				FROM tbl_member as A  
				WHERE tm_refPartner='{$p_num}' and tm_isDel='FALSE' ";
$data = _MQ($query);

if(empty($data)){
    $result['msg'] = 'ID 또는 패스워드가 올바르지 않습니다.';
    echo json_encode($result);
}else{
    $query = "update tbl_otp set to_logindate = now() where to_pseq = '{$data['tm_refPartner']}' and to_phone = '{$enc->encrypt($phone)}'";
    _MQ_noreturn($query);
    $_SESSION['tm_seq'] = $data['tm_seq'];
    $_SESSION['member_info'] = $data;
    $result = array(
        'code'=> true,
        'nick' => $data['tm_name']
    );
    echo json_encode($result);
}


?>

