<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);


$file_dir = 'event';
$file_data = upload_file('tme_circle_image',$file_dir,'1');
$file_data2 = upload_file('tme_pc_image',$file_dir,'2');
$file_data3 = upload_file('tme_mo_image',$file_dir,'3');
$file_query ='';
if(!empty($file_data)){
    $file_query .= " , tme_circle_image = '{$file_data['location']}' ";
}

if(!empty($file_data2)){
    $file_query .= " , tme_pc_image = '{$file_data2['location']}' ";
}

if(!empty($file_data3)){
    $file_query .= " , tme_mo_image = '{$file_data3['location']}' ";
}


if(empty($seq)){
    $query = "insert tbl_main_event set 
            tem_moddate = now()
           , tme_show = '{$tme_show}'
           , tme_circle_url = '{$tme_circle_url}'
           , tme_url = '{$tme_url}'
           {$file_query}";
    _MQ_noreturn($query);
    $query_title = "등록";

    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_main_event set 
            tem_moddate = now()
           , tme_circle_url = '{$tme_circle_url}'
           , tme_url = '{$tme_url}'
           , tme_show = '{$tme_show}'
           {$file_query}
            where tme_seq = {$seq}";
    _MQ_noreturn($query);
    $query_title = "수정";
}

$result = array(
    'code'=> true,
    'msg' => '성공적으로 '.$query_title.'되었습니다.'
);

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type= '메인 이벤트 수정',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

echo json_encode($result);
?>

