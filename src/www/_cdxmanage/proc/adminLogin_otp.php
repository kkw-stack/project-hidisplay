<?php
/*************************
파일명 : login_proc.php
기 능  : 로그인 처리
**************************/
header("Content-Type: text/html; charset=UTF-8");
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';

session_start();
foreach($_SESSION as $key => $val) {
    $_SESSION[$key] = '';
}

$result['code']='FALSE';
$result['msg']='잘못된 접근입니다.';

$mm_seq = $_REQUEST['mm_seq'];
$phone = $_REQUEST['phone'];

if(empty($mm_seq) || empty($phone)){
    echo json_encode($result);
    exit;
}


$is_id_check = false;
$mm_wrong_cnt=0;
$mm_id ="";

$query="SELECT COUNT(*) as cnt,mem.mm_id,mem.mm_wrong_cnt
        FROM tbl_manager_member as mem
        WHERE mem.mm_seq=? ";
$ps = pdo_query($db,$query,array($mm_seq));
$data = $ps->fetch(PDO::FETCH_ASSOC);
if($data['cnt']>0){
    $is_id_check=true;
    $mm_id = $data['mm_id'];
    $mm_wrong_cnt=$data['mm_wrong_cnt'];

    $query="UPDATE tbl_manager_member SET
                mm_last_ip=?
                WHERE mm_id=?";
    @$ps = pdo_query($db,$query,array( $my_ip,$mm_id));
}

$query="SELECT COUNT(*) as cnt,mem.*
        FROM tbl_manager_member as mem
        WHERE mem.mm_seq=? ";
$ps = pdo_query($db,$query,array($mm_seq));
$data = $ps->fetch(PDO::FETCH_ASSOC);

if($data['mm_lock']=='N'){
    $result['msg']='잠금된 계정입니다. 관리자에게 문의해주세요.';
    echo json_encode($result);
    exit;
}
if($data['status']=='N'){
    $result['msg']='삭제된 계정입니다. 관리자에게 문의해주세요.';
    echo json_encode($result);
    exit;
}
if($data['cnt']<1){
    if($is_id_check){
        if($mm_wrong_cnt>=9 && $data['mm_master_yn']=="N"){
            //5회 이상 틀린경우 차단
            $query="UPDATE tbl_manager_member SET	mm_lock='N' , mm_wrong_cnt=0  WHERE mm_id=?  ";
            $ps = pdo_query($db,$query,array($mm_id));
        }else{
            $query="update tbl_manager_member SET mm_wrong_cnt=mm_wrong_cnt+1 WHERE mm_id=?  ";
            $ps = pdo_query($db,$query,array($mm_id));
        }
    }
    $result['msg']='일치하는 정보가 없습니다.';
    echo json_encode($result);
    exit;
}

$query="select count(*) as cnt from tbl_manager_member_otp where mmo_phone = '{$enc->encrypt($phone)}'";
$otp_cnt = _MQ($query);
if($otp_cnt['cnt'] < 1){

    $query="INSERT INTO tbl_manage_log SET
                ml_act_Type=' 핸드폰 인증 실패 || ID : ".$data['mm_id'] ." ',
                ml_act_ip=?,
                ml_act_date=now()";
    @$ps = pdo_query($db,$query,array( $my_ip ));

    $result['msg']='잘못된 접근입니다. 유효한 휴대폰번호가 아닙니다.';
    echo json_encode($result);
    exit;
}


$_SESSION['admin_idx'] = $data['mm_seq'];
$_SESSION['admin_name'] = $data['mm_name'];
$_SESSION['mm_auth_num'] = $data['mm_auth_num'];
$_SESSION['admin_info'] = $data;



$query="UPDATE tbl_manager_member SET mm_wrong_cnt = 0 WHERE mm_id=?  ";
$ps = pdo_query($db,$query,array($mm_id));

$query="INSERT INTO tbl_manage_log SET
                ml_mm_seq=?,
                ml_act_Type='관리자 로그인',
                ml_act_ip=?,
                ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $data['mm_seq'], $my_ip  ));

$query="INSERT INTO tbl_manage_log SET
                ml_mm_seq=?,
                ml_act_Type='관리자 로그인',
                ml_act_ip=?,
                ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $data['mm_seq'], $my_ip  ));

$result['code']='TRUE';
$result['msg'] =$data['mm_name']."님 환영합니다.";
echo json_encode($result);
