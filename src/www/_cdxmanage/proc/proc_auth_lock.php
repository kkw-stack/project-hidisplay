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

if(empty($type) || empty($seq)){
    echo json_encode($result);
    exit;
}

$query="UPDATE tbl_manager_member SET mm_lock = '{$type}' , mm_wrong_cnt = 0  where mm_seq = {$seq}";
_MQ_noreturn($query);
$result = array(
    'code'=> true,
    'msg' => '성공적으로 처리되었습니다.'
);
if($type=='Y'){
    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type= '잠금 해제 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));
}else{
    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type= '잠금 처리: ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));
}
echo json_encode($result);
?>

