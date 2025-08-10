<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

$email = $enc->encrypt($email);
$pass = hash("sha256", $pass);

$query="SELECT A.* 
				FROM tbl_member as A  
				WHERE tm_email='{$email}' and tm_isDel='FALSE' ";
$id_check = _MQ($query);

$query="SELECT A.* 
				FROM tbl_member as A  
				WHERE tm_email='{$email}' and tm_password= '{$pass}' and tm_isDel='FALSE' ";
$data = _MQ($query);

if(!empty($token)) {
    $pram = array(
        'secret' => '6LdIPwIhAAAAAN_oeHFB57fbyWy99BsrbJNL2kFN',
        'response' => $token,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    );
    
    $url = "https://www.google.com/recaptcha/api/siteverify";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $pram);
    $response = curl_exec($ch);
    curl_close($ch);

    $responseKeys = json_decode($response, true);
    if (!$responseKeys["success"]) {
        $result['msg'] = '로봇 인증을 다시한번해주세요. 문제가 동일하게 생길시\n관리자에게 문의바랍니다.';
        echo json_encode($result);
        exit;
    }
}

if(empty($data)){
    $result['msg'] = 'ID 또는 패스워드가 올바르지 않습니다.';
    echo json_encode($result);
}else{
    if($data['tm_otp_type']==2){
        $result = array(
            'code'=> true,
            'otp' => true,
            'pseq' => $data['tm_refPartner']
        );
        echo json_encode($result);
        exit;
    }
    $_SESSION['tm_seq'] = $data['tm_seq'];
    $_SESSION['member_info'] = $data;
    $result = array(
        'code'=> true,
        'nick' => $data['tm_name']
    );

    $query="update tbl_member set  tm_lastLogin = now()
				WHERE tm_email = '{$email}' ";
    _MQ_noreturn($query);

    echo json_encode($result);
}


?>

