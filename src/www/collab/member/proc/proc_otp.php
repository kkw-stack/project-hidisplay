<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

if(empty($name)){
    $result['msg'] = '이름 입력해주세요.';
    echo json_encode($result);
    exit;
}

if(empty($phone)){
    $result['msg'] = '전화번호를 입력해주세요.';
    echo json_encode($result);
    exit;
}

if(empty($email)){
    $result['msg'] = '이메일를 입력해주세요.';
    echo json_encode($result);
    exit;
}

@$phone =  $enc->encrypt($phone);
@$email =  $enc->encrypt($email);

$query = "select count(*) as cnt from tbl_otp where to_phone ='{$phone}' and to_pseq = '{$_SESSION['member_info']['tm_refPartner']}}' and status = 'Y'";
$data =_MQ($query);

if($data['cnt'] > 0){
    $result['msg'] = '이미 등록되어있는 전화번호 입니다.';
    echo json_encode($result);
    exit;
}


$set_query = "to_author = '{$_SESSION['member_info']['tm_seq']}'
            , to_pseq = '{$_SESSION['member_info']['tm_refPartner']}'
            , to_name = '{$name}'
            , to_phone = '{$phone}'
            , to_email = '{$email}'
            , to_regdate = now()";

if(empty($seq)){
    $query = "insert tbl_otp set 
           {$set_query}";
    $ps = pdo_query($db,$query,array());
}
$result = array(
    'code'=> true,
    'msg' => '등록되었습니다.'
);

echo json_encode($result);
?>

