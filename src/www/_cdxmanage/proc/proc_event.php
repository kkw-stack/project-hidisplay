<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$file_dir = 'event';
$file_data = upload_file('te_thumbnail',$file_dir);
$file_data2 = upload_file('te_main_thumbnail',$file_dir);
$file_data3 = upload_file('te_main_m_thumbnail',$file_dir);
$file_query ='';
if(!empty($file_data)){
    $file_query .= " , te_thumbnail = '{$file_data['location']}' ";
}

if(!empty($file_data2)){
    $file_query .= " , te_main_thumbnail = '{$file_data2['location']}' ";
}

if(!empty($file_data3)){
    $file_query .= " , te_main_m_thumbnail = '{$file_data3['location']}' ";
}


$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

if(empty($te_title)){
    $result['msg'] = '제목은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($te_content)){
    $result['msg'] = '내용은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($_FILES['te_thumbnail']['name']) && empty($seq)){
    $result['msg'] = '썸네일은 필수입력입니다.';
    echo json_encode($result);
    exit;
}

$set_query = "te_title = '{$te_title}'
            , te_sdate = '{$te_sdate}'
            , te_edate = '{$te_edate}'
            , te_content = '{$te_content}'
            , te_show = '{$te_show}'
            , te_main_show = '{$te_main_show}'
            , regdate = '{$regdate}'
            {$file_query}";
if(empty($seq)){
    $query = "insert tbl_event set 
           {$set_query}";
    _MQ_noreturn($query);
    $query_title = "등록";

    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_event set 
            {$set_query}
            where te_seq = {$seq}";
    _MQ_noreturn($query);
    $query_title = "수정";
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='이벤트 ".$query_title." || ".$query_title." 이벤트 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

