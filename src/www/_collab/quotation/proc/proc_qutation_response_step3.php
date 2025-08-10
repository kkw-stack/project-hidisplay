<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

foreach ($_REQUEST as $key => $value) {
    ${$key} = $value;
}
$result = array(
    'code' => false,
    'msg' => '잘못된 접근입니다.'
);

$query = "update tbl_quotation_request set 
            tq_step = 4
            where tq_seq = {$tq_seq}";
_MQ_noreturn($query);


$query =" select tm_name,tp_name,tm_phone,tp_manage_phone from tbl_quotation_request tqr 
 join tbl_member tm on tqr.tq_mseq = tm.tm_seq
 join tbl_partner tp on tqr.tq_pseq = tp.tp_seq where tq_seq  ='{$tq_seq}'";
$data = _MQ($query);

/*
//매니저
$msg_manage = '[하이디플] {client} 고객이 {seller} 파트너사에게 요청한 견적이 완료 처리되었습니다.';
foreach($manage_phone_number as $key => $val) {
    order_send_sms($val, $msg_manage, $data);
}
*/

$result = array(
    'code' => true,
    'msg' => '진행을 완료 했습니다.',
    'tq_seq'=> $tq_seq
);
echo json_encode($result);
