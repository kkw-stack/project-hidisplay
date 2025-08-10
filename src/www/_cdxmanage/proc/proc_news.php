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

//if($type=="노출처리"){
//    //리스트페이지에서 proc호출
//    foreach($seq_array as $index => $val){
//        $query="UPDATE tbl_news SET
//        tn_show = '{$tn_show}'
//        WHERE tn_seq = '{$val}' ";
//        $ps = pdo_query($db,$query,array());
//    }
//    $result['msg'] = $returntext."처리 되었습니다.";
//    $result['code'] = true;
//    echo json_encode($result);
//    exit;
//}



if(empty($tn_title)){
    $result['msg'] = '제목은 필수입력입니다.';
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

if(empty($_FILES['tn_m_thumbnail']['name']) && empty($seq)){
//    $result['msg'] = '모바일 썸네일은 필수입력입니다.';
//    echo json_encode($result);
//    exit;
}


$file_query ='';
$file_dir = 'news';
$file_data1 = upload_file('tn_thumbnail',$file_dir,'1');
$file_data2 = upload_file('tn_m_thumbnail',$file_dir,'2');

if(!empty($tn_categori)){
    $tn_categori = implode(",",$tn_categori);
}

if(!empty($tn_industry)){
    $tn_industry = implode(",",$tn_industry);
}

if(!empty($tn_product)){
    $tn_product = implode(",",$tn_product);
}

if(!empty($file_data1)){
    $file_query .= " , tn_thumbnail = '{$file_data1['location']}' ";
}

if(!empty($file_data2)){
    $file_query .= " , tn_m_thumbnail = '{$file_data2['location']}' ";
}

$regdate = $regdate."  ".date('H:i:s');
$tn_title = addslashes($tn_title);
$set_query = "tn_title = '{$tn_title}'
            , tn_division = '{$tn_division}'
            , tn_type = '{$tn_type}'
            , tn_show = '{$tn_show}'
            , tn_main_show = '{$tn_main_show}'
            , tn_p_show = '{$tn_p_show}'
            , tn_link = '{$tn_link}'
            , tn_source = '{$tn_source}'
            , tn_btn_name = '{$tn_btn_name}'
            , tn_eq_link = '{$tn_eq_link}'
            , tn_categori = '{$tn_categori}'
            , tn_industry = '{$tn_industry}'
            , tn_product = '{$tn_product}'
            , tn_mmseq = '{$_SESSION['admin_idx']}'
            , tn_content = '{$tn_content}'
            , tn_list_content = '{$tn_list_content}'
            , regdate = '{$regdate}'
            {$file_query}";
if(empty($seq)){
    $query = "insert tbl_news set 
           {$set_query}";
    _MQ_noreturn($query);

    $query_title = "등록";
    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_news set 
            {$set_query}
            where tn_seq = {$seq}";
    _MQ_noreturn($query);

    $query_title = "수정";
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='뉴스캐스트 ".$query_title." || ".$query_title." 뉴스캐스트 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

