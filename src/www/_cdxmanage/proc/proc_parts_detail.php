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
$file_dir = 'parts';
$file_data = upload_file('tpi_image',$file_dir);

if(!empty($file_data)){
$file_query = " , tpi_image = '{$file_data['location']}' ";
}

if(empty($tpi_title)){
    $result['msg'] = '제목은 필수입력입니다.';
    echo json_encode($result);
    exit;
}

if(empty($tpi_category)){
    $result['msg'] = '케테고리는 필수입력입니다.';
    echo json_encode($result);
    exit;
}
$add_query = '';


if(empty($regdate)){
    $result['msg'] = '등록일은 필수입력입니다.';
    echo json_encode($result);
    exit;
}

if(empty($_FILES['tpi_image']['name']) && empty($seq)){
    $result['msg'] = '이미지는 필수입력입니다.';
    echo json_encode($result);
    exit;
}

$tpi_title = addslashes($tpi_title);

$set_query = "tpi_title = '{$tpi_title}'
            , tpi_tpseq = '{$tp_seq}'
            , tpi_category = '{$tpi_category}'
            , tpi_show = '{$tpi_show}'
            , regdate = '{$regdate}'
            {$file_query}";
if(empty($seq)){
    $query = "insert tbl_parts_image set 
           {$set_query}";
    _MQ_noreturn($query);

    $query_title = "등록";
    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_parts_image set 
            {$set_query}
            where tpi_seq = {$seq}";
    _MQ_noreturn($query);

    $query_title = "수정";
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='부품 ".$query_title." || ".$query_title." 부품 등록 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

