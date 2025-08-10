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

if(empty($tq_name) || empty($tq_phone) || empty($tq_email)){
    echo json_encode($result);
    exit;
}

$set_query = "tq_name = '{$enc->encrypt($tq_name)}'
            , tq_phone = '{$enc->encrypt($tq_phone)}'
            , tq_email = '{$enc->encrypt($tq_email)}'
            , tq_type = '{$tq_type}'
            , tq_content = '{$tq_content}'
            , tq_regdate = now()";

$query = "insert tbl_qna set 
    {$set_query} ";
$ps = pdo_query($db,$query,array());

$result = array(
    'code'=> true,
    'msg' => '문의가 등록되었습니다.',
);
echo json_encode($result);
?>