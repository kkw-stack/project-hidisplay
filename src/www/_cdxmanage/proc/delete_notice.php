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

if(empty($seq)){
    echo json_encode($result);
    exit;
}

$query="UPDATE tbl_notice SET status = 'N' where tn_seq = {$seq}";
_MQ_noreturn($query);

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='공지사항 삭제 || 삭제 공지사항 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 삭제되었습니다.'
);

echo json_encode($result);
?>

