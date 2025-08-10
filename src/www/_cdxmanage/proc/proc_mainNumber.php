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


$set_query = "tmn_customer = '{$tmn_customer}'
            , tmn_partner = '{$tmn_partner}'
            , tmn_request = '{$tmn_request}'";

$query = "update tbl_mainNumber set 
        {$set_query}
        where tmn_seq = 1";
_MQ_noreturn($query);

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='활성화 숫자 수정',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

