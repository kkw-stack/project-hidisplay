<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

$file_dir = 'news';
$file_data1 = upload_file('tmn_image1',$file_dir,'1');
$file_data2 = upload_file('tmn_image2',$file_dir,'2');
$file_data3 = upload_file('tmn_image3',$file_dir,'3');
$file_data4 = upload_file('tmn_image4',$file_dir,'4');
$file_data5 = upload_file('tmn_image5',$file_dir,'5');
$file_data6 = upload_file('tmn_image6',$file_dir,'6');

$file_query ='';

if(!empty($file_data1)){
    $file_query .= " , tmn_image1 = '{$file_data1['location']}' ";
}

if(!empty($file_data2)){
    $file_query .= " , tmn_image2 = '{$file_data2['location']}' ";
}

if(!empty($file_data3)){
    $file_query .= " , tmn_image3 = '{$file_data3['location']}' ";
}

if(!empty($file_data4)){
    $file_query .= " , tmn_image4 = '{$file_data4['location']}' ";
}

if(!empty($file_data5)){
    $file_query .= " , tmn_image5 = '{$file_data5['location']}' ";
}

if(!empty($file_data6)){
    $file_query .= " , tmn_image6 = '{$file_data6['location']}' ";
}

if(empty($seq)){
    $query = "insert tbl_main_news set 
            tmn_moddate = now()
           , tmn_tnseq1 = '{$tmn_tnseq1}'
           , tmn_tnseq2 = '{$tmn_tnseq2}'
           , tmn_tnseq3 = '{$tmn_tnseq3}'
           , tmn_tnseq4 = '{$tmn_tnseq4}'
           , tmn_tnseq5 = '{$tmn_tnseq5}'
           , tmn_tnseq6 = '{$tmn_tnseq6}'
           {$file_query}";
    _MQ_noreturn($query);
    $query_title = "등록";

    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_main_news set 
            tmn_moddate = now()
           , tmn_tnseq1 = '{$tmn_tnseq1}'
           , tmn_tnseq2 = '{$tmn_tnseq2}'
           , tmn_tnseq3 = '{$tmn_tnseq3}'
           , tmn_tnseq4 = '{$tmn_tnseq4}'
           , tmn_tnseq5 = '{$tmn_tnseq5}'
           , tmn_tnseq6 = '{$tmn_tnseq6}'
           {$file_query}
            where tmn_seq = {$seq}";
    _MQ_noreturn($query);
    $query_title = "수정";
}

$result = array(
    'code'=> true,
    'msg' => '성공적으로 '.$query_title.'되었습니다.'
);

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type= '메인 뉴스 수정',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

echo json_encode($result);
?>

