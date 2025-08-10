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

if($type=="노출처리"){
    //리스트페이지에서 proc호출
    foreach($seq_array as $index => $val){
        $query="UPDATE tbl_popup SET
        tp_show = '{$tp_show}'
        WHERE tp_seq = '{$val}' ";
        $ps = pdo_query($db,$query,array());
    }
    $result['msg'] = $returntext."처리 되었습니다.";
    $result['code'] = true;
    echo json_encode($result);
    exit;
}


$file_query ='';
$file_dir = 'popup';
$file_data = upload_file('tp_thumbnail',$file_dir);

if(!empty($file_data)){
$file_query = " , tp_thumbnail = '{$file_data['location']}' ";
}

if(empty($tp_title)){
    $result['msg'] = '제목은 필수입력입니다.';
    echo json_encode($result);
    exit;
}

if(empty($tp_sdate)){
    $result['msg'] = '시작일자 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($tp_edate)){
    $result['msg'] = '종료일자 필수입력입니다.';
    echo json_encode($result);
    exit;
}
$add_query = '';
if($tp_type=='OUT'){
    $add_query = ", tp_link = '{$tp_link}' ";
    if(empty($tp_link)){
        $result['msg'] = '링크는 필수입력입니다.';
        echo json_encode($result);
        exit;
    }
}else{
    $add_query = ", tp_content = '{$tp_content}' ";
    if(empty($tp_content)){
        $result['msg'] = '내용은 필수입력입니다.';
        echo json_encode($result);
        exit;
    }
}

if(empty($regdate)){
    $result['msg'] = '등록일은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($_FILES['tp_thumbnail']['name']) && empty($seq)){
    $result['msg'] = '썸네일은 필수입력입니다.';
    echo json_encode($result);
    exit;
}

$tp_title = addslashes($tp_title);

$set_query = "tp_title = '{$tp_title}'
            , tp_type = '{$tp_type}'
            , tp_show = '{$tp_show}'
            , tp_link = '{$tp_link}'
            , tp_sdate = '{$tp_sdate}'
            , tp_edate = '{$tp_edate}'
            , regdate = '{$regdate}'
            {$add_query}
            {$file_query}";
if(empty($seq)){
    $query = "insert tbl_popup set 
           {$set_query}";
    _MQ_noreturn($query);

    $query_title = "등록";
    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_popup set 
            {$set_query}
            where tp_seq = {$seq}";
    _MQ_noreturn($query);

    $query_title = "수정";
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='팝업 ".$query_title." || ".$query_title." 팝업 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

