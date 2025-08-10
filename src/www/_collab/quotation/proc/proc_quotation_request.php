<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
$add_query= '';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

$check = checkDate1($tq_cl_date);
if(!$check && !empty($tq_cl_date)){
    $result = array(
        'code'=> false,
        'msg' => '견적 희망일을 입력해주세요.',
    );
    echo json_encode($result);
    exit;
}

$check = checkDate1($tq_date);
if(!$check && !empty($tq_date)){
    $result = array(
        'code'=> false,
        'msg' => '설치 희망일을 입력해주세요.',
    );
    echo json_encode($result);
    exit;
}

if(!empty($tq_date)){
    $add_query .= " , tq_date = '{$tq_date}' ";
}
if(!empty($tq_cl_date)){
    $add_query .= " , tq_cl_date = '{$tq_cl_date}' ";
}

if(empty($tq_agree1) || $tq_agree1 !=1){
    $result['msg'] = '개인정보 수집 및 이용동의는 필수항목입니다.';
    echo json_encode($result);
    exit;
}

if(empty($tq_agree2) || $tq_agree2 !=1){
    $result['msg'] = '개인정보 제3자 제공은 필수항목입니다.';
    echo json_encode($result);
    exit;
}
$tq_cl_phone = $enc->encrypt($tq_cl_phone);
$tq_cl_email = $enc->encrypt($tq_cl_email);

$file_dir = 'quotation';
$file_data = upload_file('tq_file1',$file_dir,'1');
$file_data2 = upload_file('tq_file2',$file_dir,'2');
$file_query='';
$file_query2='';
if(!empty($file_data)){
    $file_query = " , tq_file1 = '{$file_data['location']}' , tq_file1_name = '{$file_data['org_file_name']}' ";
}
if(!empty($file_data)){
    $file_query2 = " , tq_file2 = '{$file_data2['location']}' , tq_file2_name = '{$file_data2['org_file_name']}' ";
}


$tq_mseq = $_SESSION['tm_seq'];


if(!empty($tq_pfseq)){
    $add_query .= ",tq_pfseq = '{$portfolio_seq}'";
}

$set_query = "
tq_mseq = '{$tq_mseq}'
,tq_pseq = '{$partner_seq}'
{$add_query}
,tq_cl_name = '{$tq_cl_name}'
,tq_cl_phone = '{$tq_cl_phone}'
,tq_cl_email = '{$tq_cl_email}'
,tq_request_type = '{$tq_request_type}'
,tq_ptn_cname = '{$tq_ptn_cname}'
,tq_ptn_type1 = '{$tq_ptn_type1}'
,tq_ptn_type2 = '{$tq_ptn_type2}'
,tq_ptn_business_number = '{$tq_ptn_business_number}'
,tq_ptn_name = '{$tq_ptn_name}'
,tq_price = '{$tq_price}'
,tq_address = '{$tq_address}'
,tq_address_sub = '{$tq_address_sub}'
,tq_type = '{$tq_type}'
,tq_type_etc = '{$tq_type_etc}'
,tq_order_type = '{$tq_order_type}'
,tq_content = '{$tq_content}'
,tq_agree1 = '{$tq_agree1}'
,tq_agree2 = '{$tq_agree2}'
,tq_regdate = now()
{$file_query}
{$file_query2}
";

$query = "insert tbl_quotation_request set 
           {$set_query}";
_MQ_noreturn($query);
@$seq = $db->lastInsertId();

$query =" select tm_name,tp_name,tm_phone,tp_manage_phone from tbl_quotation_request tqr 
 join tbl_member tm on tqr.tq_mseq = tm.tm_seq
 join tbl_partner tp on tqr.tq_pseq = tp.tp_seq where tq_seq  ='{$seq}'";
$data = _MQ($query);

/*
//클라이언트
$msg_clinet = '[하이디플] {client} 고객님 안녕하세요. 고객님께서 작성하신 견적 문의가 {seller} 파트너에게 전달되었습니다. 견적 문의 현황은 마이페이지에서 확인이 가능합니다.';
order_send_sms(str_replace('-','',$enc->decrypt($data['tm_phone'])),$msg_clinet,$data);

//매니저
$msg_manage = '[하이디플] {client} 고객으로부터 {seller} 파트너에게 견적 문의가 제출되었습니다. ';
foreach($manage_phone_number as $key => $val) {
    order_send_sms($val, $msg_manage, $data);
}

//셀러
if($data['tm_otp_type']==2){
    $query = "select * from tbl_otp where to_pseq = '{$data['tp_seq']}'";
    $otp_data = _MQ_assoc($query);
    if(!empty($otp_data)){
        foreach($otp_data as $key => $val){
            $msg_seller = '[하이디플] {seller}님 안녕하세요. {client} 고객님으로부터 견적 문의가 제출되었습니다. 고객 정보와 견적 문의 정보는 마이페이지에서 확인해주세요. ';
            order_send_sms(str_replace('-','',$enc->decrypt($val['to_phone'])),$msg_seller,$data);
        }
    }
}else{
    $msg_seller = '[하이디플] {seller}님 안녕하세요. {client} 고객님으로부터 견적 문의가 제출되었습니다. 고객 정보와 견적 문의 정보는 마이페이지에서 확인해주세요. ';
    order_send_sms(str_replace('-','',$enc->decrypt($data['tp_manage_phone'])),$msg_seller,$data);
}
*/

$result = array(
    'code'=> true,
    'msg' => '성공적으로 요청되었습니다',
);
echo json_encode($result);
?>