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

if(empty($tb_title)){
//    $result['msg'] = '배너명은 필수입력입니다.';
//    echo json_encode($result);
//    exit;
}
if(empty($tb_url)){
//    $result['msg'] = '배너URL은 필수입력입니다.';
//    echo json_encode($result);
//    exit;
}

if(empty($_FILES['tb_thumb_web']['name']) && empty($seq)){
    $result['msg'] = 'WEB 이미지는 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($_FILES['tb_thumb_mobile']['name']) && empty($seq)){
    $result['msg'] = "MOBILE 이미지는 필수입력입니다.";
    echo json_encode($result);
    exit;
}

$file_dir = 'banner';
$file_query1="";
$file_query2="";
$file_data1 = upload_file_video('tb_thumb_web',$file_dir,"1");
$file_data2 = upload_file_video('tb_thumb_mobile',$file_dir,"2");

if(!empty($file_data1)){
    $file_query1 = " , tb_thumb_web = '{$file_data1['location']}' ";
}

if(!empty($file_data2)){
$file_query2 = " , tb_thumb_mobile = '{$file_data2['location']}' ";
}

$set_query = "tb_title = '{$tb_title}'
            , tb_sub_title = '{$tb_sub_title}'
            , tb_button_title = '{$tb_button_title}'
            , tb_show = '{$tb_show}'
            , tb_url = '{$tb_url}'
            , regdate = '{$regdate}'
            {$file_query1}
            {$file_query2}";


if(empty($seq)){
    $query = "insert tbl_banner set 
           {$set_query}";
    _MQ_noreturn($query);
    $banner_title = "등록";
    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_banner set 
            {$set_query}
            where tb_seq = {$seq}";
    _MQ_noreturn($query);
    $banner_title = "수정";
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='베너 ".$banner_title." || ".$banner_title." 베너 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>


