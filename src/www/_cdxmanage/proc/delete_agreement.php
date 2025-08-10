<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';


$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);


foreach($seq_array as $index => $val){
    $query="UPDATE tbl_agreement SET
        status = 'N'
        WHERE ta_seq = '{$val}' ";
    $ps = pdo_query($db,$query,array());

    $query ="select ta_type from tbl_agreement ta  WHERE ta_seq = '{$val}'";
    $data = _MQ($query);

    if($data['ta_type']==1){
        $log_title = '이용 약관';
    }else if($data['ta_type']==2){
        $log_title = '개인정보처리방침 약관';
    }else if($data['ta_type']==3){
        $log_title = '이메일 무단 수집 거부 약관';
    }

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='{$log_title} 삭제 || 삭제 {$log_title} : ".$val ." ',
					ml_act_ip=?,
					ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));
}


$result = array(
    'code'=> true,
    'msg' => '성공적으로 삭제되었습니다.'
);

echo json_encode($result);
?>

