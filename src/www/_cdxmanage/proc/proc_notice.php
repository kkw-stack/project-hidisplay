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

$file_query ='';
$file_dir = 'notice';
$file_data = upload_file('tn_thumbnail',$file_dir);

if(!empty($file_data)){
$file_query = " , tn_thumbnail = '{$file_data['location']}' ";
}

if(empty($tn_title)){
    $result['msg'] = '제목은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($tn_content)){
    $result['msg'] = '내용은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($regdate)){
    $result['msg'] = '등록일은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($_FILES['tn_thumbnail']['name']) && empty($seq)){
    $result['msg'] = '썸네일은 필수입력입니다.';
    echo json_encode($result);
    exit;
}


$set_query = "tn_title = '{$tn_title}'
            , tn_content = '{$tn_content}'
            , tn_show = '{$tn_show}'
            , regdate = '{$regdate}'
            {$file_query}";
if(empty($seq)){
    $query = "insert tbl_notice set 
           {$set_query}";
    _MQ_noreturn($query);
    @$seq = $db->lastInsertId();
    $query_title = "등록";
}else{
    $query = "update tbl_notice set 
            {$set_query}
            where tn_seq = {$seq}";
    _MQ_noreturn($query);
    $query_title = "수정";
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='공지사항 ".$query_title." || ".$query_title." 공지사항 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

