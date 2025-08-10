<?


?><?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

// echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

$add_query = '';

if($agree2==1){
    $add_query .= " , tq_agree2 = '{$agree2}' ";
}

if(!empty($tq_mnum)){
    $add_query .= " , tq_mnum = '{$tq_mnum}' ";
}

$set_query = "tq_name = '{$enc->encrypt($tq_name)}'
            , tq_phone = '{$enc->encrypt($tq_phone)}'
            , tq_email = '{$enc->encrypt($tq_email)}'
            , tq_type = '{$tq_type}'
            , tq_content = '{$tq_content}'
            {$add_query}
            , tq_regdate = now()";

$query = "insert tbl_qna set 
    {$set_query} "; 
$ps = pdo_query($db,$query,array());

//$msg_clinet = '작성하신 문의가 등록 되었습니다. 담당자가 확인한 후, 답변 드리도록 하겠습니다. 감사합니다.';
//order_send_sms($tq_phone,$msg_clinet);

/*
foreach($manage_qna_phone_number as $key => $val){
    order_send_sms($val,$site_name.$tq_name.'으로부터 고객센터 문의가 등록되었습니다.  ',$msg_clinet);
}
*/


$result = array(
    'code'=> true,
    'msg' => '문의가 등록되었습니다.',
);
echo json_encode($result);
?>