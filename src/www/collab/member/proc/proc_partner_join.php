<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

$encryptService = Container::instance()->resolve(EncryptService::class);

// echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

if(empty($tm_email)){
    $result['msg'] = '이메일을 입력해주세요.';
    echo json_encode($result);
    exit;
}

@$org_tm_phone =  $tm_phone;
@$tm_email =  $encryptService->encode($tm_email);
@$tm_phone =  $encryptService->encode($tm_phone);
@$tp_tel =  $encryptService->encode($tp_tel);
@$tm_password = hash("sha256", $tm_password);
@$tm_space = json_encode($tm_space);
@$tm_use = json_encode($tm_use);

$phone_check = str_replace('-','',$org_tm_phone);
$phone_check = Container::instance()->resolve(EncryptService::class)->encode($phone_check);
$query = "select * from tbl_phone_certification where tpc_phone = '{$phone_check}' order by tpc_regdate desc";
$phone_check_data = _MQ($query);
if($phone_check_data['tpc_number']!=$phone_check_num){
    $result['msg'] = '인증번호를 다시 확인해주세요.';
    echo json_encode($result);
    exit;
}

$query = "select count(*) as cnt from tbl_member where tm_email ='{$tm_email}' and (tm_refPartner <> '{$seq}'  or tm_refPartner is null ) and tm_isDel='FALSE' ";
$data =_MQ($query);

if($data['cnt'] > 0){
    $result['msg'] = '가입되어있는 이메일이 있습니다.';
    echo json_encode($result);
    exit;
}


$add_query = '';
if($tm_agree1=='on'){
    $tm_agree1="Y";
}else{
    $tm_agree1="N";
}
if($tm_agree2=='on'){
    $tm_agree2="Y";
    $add_query = " , tm_marketing_date = now()";
}else{
    $tm_agree2="N";
}


$part_set_query = "
    tp_name = '{$tp_name}'
    , tp_companyNumber = '{$encryptService->encode($tp_companyNumber)}'
    , tp_ceo = '{$tp_ceo}'
    , tp_field = '{$tp_field}'
    , tp_field2 = '{$tp_field2}'
    , tp_address = '{$encryptService->encode($tp_address)}'
    , tp_address_sub = '{$encryptService->encode($tp_address_sub)}'
    , tp_tel    = '{$tp_tel}'
    , tp_position = '{$tp_position}'
    #, tp_foundation = '{$tp_foundation}'
    , tp_industry = '{$tp_industry}'
";

$set_query = "
             tm_email = '{$tm_email}'
            , tm_phone = '{$tm_phone}'
            , tm_type = '{$tm_type}'
            , tm_password = '{$tm_password}'
            , pass_last_date = now()
            , tm_name = '{$tm_name}'
            {$add_query}
            , tm_company_tel = '{$tm_company_tel}'
            , tm_agree1 = '{$tm_agree1}'
            , tm_agree2 = '{$tm_agree2}'
            , tm_position = '{$tm_position}'
            , tm_lastLogin = now() ";

$query = "update tbl_member set 
        {$set_query}
           where tm_refPartner = {$seq}";
_MQ_noreturn($query);

//$query = "update  tbl_partner set
//       {$part_set_query}
//           where tp_seq = {$seq}";
//_MQ_noreturn($query);

$query="SELECT A.* FROM tbl_member as A WHERE tm_refPartner='{$seq}'";
$data = _MQ($query);

$_SESSION['tm_seq'] = $data['tm_seq'];
$_SESSION['member_info'] = $data;

$result = array(
    'code'=> true,
    'msg' => '정보 입력이 완료되었습니다.'
);

echo json_encode($result);
?>

