<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/lib/common.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_model.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);


if($_SESSION['member_info']['tm_type']=='C'){
    $query = "select *,tm2.tm_email as email , tm.tm_name as name from tbl_quotation_master tqm 
        join tbl_member tm on tqm.tq_mseq = tm.tm_seq
        join tbl_member tm2 on tqm.tq_pseq = tm2.tm_refPartner
        where tq_seq = {$tq_seq}";
    $data = _MQ($query);
    if(empty($data)){
        echo json_encode($result);
        exit;
    }
    $title = $config['quotation_type'][$data['tq_type']]."_".$data['name']."_".preg_replace("/[^0-9]*/s", "", $data['tq_regdate']);
    $email = $enc->decrypt($data['email']);
    $content = $title." 표준 계역서(을지) 검토 요청되었습니다. 확인부탁드립니다";
    sendmail_temporary_reassess($email,$email,$content);

}else{
    $query = "select *,tm.tm_email as email , tm.tm_name as name from tbl_quotation_master tqm 
        join tbl_member tm on tqm.tq_mseq = tm.tm_seq
        join tbl_member tm2 on tqm.tq_pseq = tm2.tm_refPartner
        where tq_seq = {$tq_seq}";
    $data = _MQ($query);
    if(empty($data)){
        echo json_encode($result);
        exit;
    }
    $title = $config['quotation_type'][$data['tq_type']]."_".$data['name']."_".preg_replace("/[^0-9]*/s", "", $data['tq_regdate']);
    $email = $enc->decrypt($data['email']);
    $content = $title." 표준 계역서(을지) 검토 요청되었습니다. 확인부탁드립니다";
    sendmail_temporary_reassess($email,$email,$content);
}


$_SESSION['tq_seq']  = $tq_seq;
$result = array(
    'code'=> true,
    'type'=> 'save',
    'msg' => '검토요청이 완료되었습니다.',
    'tq_seq'=> $tq_seq
);
echo json_encode($result);
?>