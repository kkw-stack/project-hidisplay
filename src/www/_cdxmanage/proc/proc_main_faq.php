<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);


if(empty($seq)){
    $query = "insert tbl_main_faq set 
            tmf_updatedate = now()
           , tmf_tfseq1 = '{$tmf_tfseq1}'
           , tmf_tfseq2 = '{$tmf_tfseq2}'
           , tmf_tfseq3= ' {$tmf_tfseq3}'
           , tmf_tfseq4 = '{$tmf_tfseq4}'
           , tmf_tfseq5 = '{$tmf_tfseq5}'";
    _MQ_noreturn($query);
    $query_title = "등록";

    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_main_faq set 
             tmf_updatedate = now()
           , tmf_tfseq1 = '{$tmf_tfseq1}'
           , tmf_tfseq2 = '{$tmf_tfseq2}'
           , tmf_tfseq3= ' {$tmf_tfseq3}'
           , tmf_tfseq4 = '{$tmf_tfseq4}'
           , tmf_tfseq5 = '{$tmf_tfseq5}'
            where tmf_seq = {$seq}";
    _MQ_noreturn($query);
    $query_title = "수정";
}

$result = array(
    'code'=> true,
    'msg' => '성공적으로 '.$query_title.'되었습니다.'
);

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type= '메인 FAQ 수정',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

echo json_encode($result);
?>

