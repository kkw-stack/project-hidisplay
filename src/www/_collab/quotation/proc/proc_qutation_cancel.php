<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

if(empty($seq)){
    echo json_encode($result);
    exit;
}

$query="UPDATE tbl_quotation_request SET tq_status = 'N' where tq_seq = {$seq}";
_MQ_noreturn($query);

$query =" select tm_name,tp_name,tm_phone,tp_manage_phone from tbl_quotation_request tqr 
 join tbl_member tm on tqr.tq_mseq = tm.tm_seq
 join tbl_partner tp on tqr.tq_pseq = tp.tp_seq where tq_seq  ='{$seq}'";
$data = _MQ($query);

//매니저
/*
$msg_manage = '[하이디플] {client} 고객이 {seller} 파트너사로부터 제출된 견적을 취소하셨습니다.';
foreach($manage_phone_number as $key => $val) {
    order_send_sms($val, $msg_manage, $data);
}

if($data['tm_otp_type']==2){
    $query = "select * from tbl_otp where to_pseq = '{$data['tp_seq']}'";
    $otp_data = _MQ_assoc($query);
    if(!empty($otp_data)){
        foreach($otp_data as $key => $val){
            $msg_seller = '[하이디플] {seller}님 안녕하세요. {client} 고객이 제출한 견적에 대해 취소하였습니다.';
            order_send_sms(str_replace('-','',$enc->decrypt($val['to_phone'])),$msg_seller,$data);
        }
    }
}else{
    $msg_seller = '[하이디플] {seller}님 안녕하세요. {client} 고객이 제출한 견적에 대해 취소하였습니다.';
    order_send_sms(str_replace('-','',$enc->decrypt($data['tp_manage_phone'])),$msg_seller,$data);
}
*/

$result = array(
    'code'=> true,
    'msg' => '성공적으로 취소되었습니다.'
);

echo json_encode($result);
?>

