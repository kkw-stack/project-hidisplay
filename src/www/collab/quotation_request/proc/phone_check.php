<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

$container = Container::instance();
$encrypt = $container->resolve(EncryptService::class);

// echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);
$phone = str_replace('-','',$phone);
$phone = $encrypt->encode($phone);
//$phone = $enc->encrypt($phone);

$query = "select * from tbl_phone_certification where tpc_phone = '{$phone}' order by tpc_regdate desc";
$data = _MQ($query);
if($data['tpc_number']==$number){
    $result = array(
        'code'=> true,
        'msg' => '인증이 완료되었습니다.'
    );
}else{
    $result = array(
        'code'=> false,
        'msg' => '인증번호가 올바르지않습니다.'
    );
}

echo json_encode($result);
?>
