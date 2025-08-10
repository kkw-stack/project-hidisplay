<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);


@$mm_ip_arr = array();
if(!empty($mm_ip)){
	$mm_ip_arr = explode(",",$mm_ip);
}

@$mm_otp_arr = array();
if(!empty($mm_otp)){
    $mm_otp_arr = explode("\n",$mm_otp);
}



if(empty($mm_id)){
    $result['msg'] = '아이디를 입력해주세요.';
    echo json_encode($result);
    exit;
}

$add_query = '';
if(!empty($seq)){
    $query = "select * from tbl_manager_member where mm_seq = {$seq}";
    $data =_MQ($query);
    $add_query = " and mm_seq <> {$data['mm_seq']} ";
}
$query = "select count(*) as cnt from tbl_manager_member where mm_id ='{$mm_id}' {$add_query} ";
$data =_MQ($query);

if($data['cnt'] > 0){
    $result['msg'] = '가입되어있는 아이디입니다.';
    echo json_encode($result);
    exit;
}
if($mm_pwd != $mm_pwd_confirm){
    $result['msg'] = '비밀번호가 서로 다릅니다.';
    echo json_encode($result);
    exit;
}
$auth = 0;
foreach($_REQUEST['mm_auth_num'] as $key => $val){
    $auth = $auth+$val;
}

$set_query = "mm_id = '{$mm_id}'
            , mm_name = '{$mm_name}'
            , mm_auth_num = '{$auth}'
            , mm_email = '{$mm_email}'
            , mm_phone = '{$mm_phone}'
            , mm_regdate = now()";
if(!empty($mm_pwd)){;
    $mm_pwd = hash("sha256", $mm_pwd);
    $set_query .= ", mm_pwd = '{$mm_pwd}'  , mm_pwd_last_updatedate = now() ";
}
if(empty($seq)){
    $query = "insert tbl_manager_member set 
           {$set_query}";
    _MQ_noreturn($query);
    @$seq = $db->lastInsertId();

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type= '관리자 등록 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

}else{
    $query = "update tbl_manager_member set 
            {$set_query}
            where mm_seq = {$seq}";
    _MQ_noreturn($query);

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type= '관리자 수정 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));
}



$query="DELETE FROM tbl_manager_member_ip WHERE mmi_mm_seq=?";
@pdo_query($db,$query,array($seq));

for($i=0;$i<sizeof($mm_ip_arr);$i++){
	$query="INSERT INTO tbl_manager_member_ip SET 
					mmi_mm_seq=?,
					mmi_mm_ip=?,
					mmi_mm_regdate=now() ";
	$ps = pdo_query($db,$query,array($seq,$mm_ip_arr[$i]));
}

$query="DELETE FROM tbl_manager_member_otp WHERE mmo_mmseq=?";
@pdo_query($db,$query,array($seq));

for($i=0;$i<sizeof($mm_otp_arr);$i++){
    if(trim($mm_otp_arr[$i])==''){
        continue;
    }
    $query="INSERT INTO tbl_manager_member_otp SET 
					mmo_mmseq=?,
					mmo_phone=?,
					mmo_rgdate=now() ";
    $ps = pdo_query($db,$query,array($seq,$enc->encrypt(trim($mm_otp_arr[$i]))));
}


$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

