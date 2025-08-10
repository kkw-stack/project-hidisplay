<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);


if(empty($seq)){
    $query = "insert tbl_main_portfolio set 
            tmp_updatedate = now()
           , tmp_tpseq1 = '{$tmp_tpseq1}'
           , tmp_tpseq2 = '{$tmp_tpseq2}'
           , tmp_tpseq3= ' {$tmp_tpseq3}'
           , tmp_tpseq4 = '{$tmp_tpseq4}'
           , tmp_tpseq5 = '{$tmp_tpseq5}'
           , tmp_tpseq6 = '{$tmp_tpseq6}'
           , tmp_tpseq7 = '{$tmp_tpseq7}'
           , tmp_tpseq8 = '{$tmp_tpseq8}'
           , tmp_tpseq9 = '{$tmp_tpseq9}'";
    _MQ_noreturn($query);
    $query_title = "등록";

    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_main_portfolio set 
             tmp_updatedate = now()
           , tmp_tpseq1 = '{$tmp_tpseq1}'
           , tmp_tpseq2 = '{$tmp_tpseq2}'
           , tmp_tpseq3= ' {$tmp_tpseq3}'
           , tmp_tpseq4 = '{$tmp_tpseq4}'
           , tmp_tpseq5 = '{$tmp_tpseq5}'
           , tmp_tpseq6 = '{$tmp_tpseq6}'
           , tmp_tpseq7 = '{$tmp_tpseq7}'
           , tmp_tpseq8 = '{$tmp_tpseq8}'
           , tmp_tpseq9 = '{$tmp_tpseq9}'
            where tmp_seq = {$seq}";
    _MQ_noreturn($query);
    $query_title = "수정";
}

$result = array(
    'code'=> true,
    'msg' => '성공적으로 '.$query_title.'되었습니다.'
);

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type= '메인 설치사례 수정',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

echo json_encode($result);
?>

