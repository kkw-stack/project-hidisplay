<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

if(empty($ta_ver)){
    $result['msg'] = '버전을 입력해주세요.';
    echo json_encode($result);
    exit;
}
if(empty($ta_content)){
    $result['msg'] = '내용은 필수입력입니다.';
    echo json_encode($result);
    exit;
}

$ta_content = addslashes($ta_content);
$set_query = "ta_type = '{$ta_type}'
            , ta_content = '{$ta_content}'
            , ta_ver = '{$ta_ver}'
            , ta_show = '{$ta_show}'
            , ta_mmseq = '{$_SESSION['admin_idx']}'
            , ta_regdate = now()";
if(empty($seq)){
    $query = "insert tbl_agreement set 
           {$set_query}";
    _MQ_noreturn($query);
    $query_title = "등록";

    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_agreement set 
            {$set_query}
            where ta_seq = {$seq}";
    _MQ_noreturn($query);
    $query_title = "수정";
}

if($ta_type==1){
    $log_title = '이용 약관';
}else if($ta_type==2){
    $log_title = '개인정보처리방침 약관';
}else if($ta_type==3){
    $log_title = '이메일 무단 수집 거부 약관';
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='{$log_title} ".$query_title." || ".$query_title." {$log_title} : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

