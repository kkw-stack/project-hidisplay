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
        $query="UPDATE tbl_faq SET
        tf_show = '{$tf_show}'
        WHERE tf_seq = '{$val}' ";
        $ps = pdo_query($db,$query,array());
    }
    $result['msg'] = $returntext."처리 되었습니다.";
    $result['code'] = true;
    echo json_encode($result);
    exit;
}



if(empty($tf_question)){
    $result['msg'] = '질문은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($tf_answer)){
    $result['msg'] = '답변은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($regdate)){
    $result['msg'] = '등록일은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
$tf_question = addslashes($tf_question);
$tf_answer = addslashes($tf_answer);

$set_query = "tf_question = '{$tf_question}'
            , tf_answer = '{$tf_answer}'
            , tf_show = '{$tf_show}'
            , tf_main_show = '{$tf_main_show}'
            , tf_type = '{$tf_type}'
            , regdate = '{$regdate}'";

if(empty($seq)){
    $query = "insert tbl_faq set 
           {$set_query}";
    _MQ_noreturn($query);
    $query_title = "등록";
    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_faq set 
            {$set_query}
            where tf_seq = {$seq}";
    _MQ_noreturn($query);
    $query_title = "수정";
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='FAQ ".$query_title." || ".$query_title." FAQ : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

