<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

foreach ($_REQUEST as $key => $value) {
    ${$key} = $value;
}
$result = array(
    'code' => false,
    'msg' => '잘못된 접근입니다.'
);
if(empty($tsa_content)){
    $result['msg'] = '특약사항을 입력해주세요.';
    echo json_encode($result);
    exit;
}
$set_query = "tsa_tqseq = {$tq_seq},
tsa_content = '{$tsa_content}',
tsa_regdate = now()";
if($_SESSION['member_info']['tm_type']=='C'){
    $set_query .= " , tsa_mseq = {$_SESSION['tm_seq']} , tsa_type = 'C'";
}else{
    $set_query .= " , tsa_pseq = {$_SESSION['member_info']['tm_refPartner']} , tsa_type = 'P'";
}
if(empty($tsa_seq)){
    $query = "insert tbl_special_agreement set 
           {$set_query}";
    _MQ_noreturn($query);
    $result = array(
        'code' => true,
        'msg' => '등록을 완료했습니다.',
        'tq_seq'=> $tq_seq
    );
}else{
    $query = "update tbl_special_agreement set 
           {$set_query}
           where tsa_seq = {$tsa_seq}";
    _MQ_noreturn($query);
    $result = array(
        'code' => true,
        'msg' => '수정 완료했습니다.',
        'tq_seq'=> $tq_seq
    );
}


echo json_encode($result);
