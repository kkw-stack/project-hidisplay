<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

foreach ($_REQUEST as $key => $value) {
    ${$key} = $value;
}
$result = array(
    'code' => false,
    'msg' => '잘못된 접근입니다.'
);

if(empty($ts1_price)){
    $result = array(
        'code' => false,
        'msg' => '총견적을 입력해주세요.'
    );
    echo json_encode($result);
    exit;
}
$ts1_price = str_replace(',','',$ts1_price);
$file_dir = 'quotation';
$file_data = upload_file('ts1_file', $file_dir,1);

$file_query = '';

if (!empty($file_data)) {
    $file_query = " , ts1_file = '{$file_data['location']}', ts1_file_name = '{$file_data['org_file_name']}' ";
}

$set_query = " ts1_tqseq = '{$tq_seq}' 
            , ts1_type = '{$ts1_type}' 
            , ts1_content = '{$ts1_content}' 
            , ts1_price = '{$ts1_price}' 
            , ts1_regdate = now() 
            {$file_query}";

$query = "select * from tbl_quotation_request_step1 where ts1_tqseq = '{$tq_seq}'";
$data = _MQ($query);
if(!empty($data)){
    $query = "update tbl_quotation_request_step1 set 
           {$set_query} where ts1_tqseq ='{$tq_seq}'";
}else{
    $query = "insert tbl_quotation_request_step1 set 
           {$set_query}";
}

_MQ_noreturn($query);

$query = "update tbl_quotation_request set 
            tq_step = 2
            where tq_seq = {$tq_seq}";
_MQ_noreturn($query);


$query =" select tm_name,tp_name,tm_phone,tp_manage_phone from tbl_quotation_request tqr 
 join tbl_member tm on tqr.tq_mseq = tm.tm_seq
 join tbl_partner tp on tqr.tq_pseq = tp.tp_seq where tq_seq  ='{$tq_seq}'";
$data = _MQ($query);

//클라이언트
/*
$msg_clinet = ' [하이디플] {client} 고객님 안녕하세요. {seller} 파트너로부터 요청하신 견적서가 제출되었습니다. 견적서는 마이페이지에서 확인이 가능합니다.';
order_send_sms(str_replace('-','',$enc->decrypt($data['tm_phone'])),$msg_clinet,$data);

//매니저
$msg_manage = '[하이디플] {seller} 파트너로부터 {client} 고객에게 견적서가 제출되었습니다. ';
foreach($manage_phone_number as $key => $val) {
    order_send_sms($val, $msg_manage, $data);
}
*/

$result = array(
    'code' => true,
    'msg' => '견적을 전달했습니다.',
    'tq_seq'=> $tq_seq
);
echo json_encode($result);
