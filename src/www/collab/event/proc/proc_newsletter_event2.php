<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

foreach ($_REQUEST as $key => $value) {
    ${$key} = $value;
}
$result = array(
    'code' => false,
    'msg'  => '잘못된 접근입니다.'
);

if ($_COOKIE['news_event'] == 'Y') {
    $result['msg'] = '중복 지원이 불가합니다.';
    echo json_encode($result);
    exit;
}

$query = " select * from tbl_event_newsletter2 where ten_email = '{$enc->encrypt($email)}' ";
if (!empty(_MQ($query))) {
    $result['msg'] = '이미 신청된 이메일입니다.';
    echo json_encode($result);
    exit;
}

$query = " select * from tbl_event_newsletter2 where ten_phone = '{$enc->encrypt($phone)}' ";
if (!empty(_MQ($query))) {
    $result['msg'] = '이미 신청된 휴대전화 번호입니다.';
    echo json_encode($result);
    exit;
}

$add_query = '';

$type1 = implode(',', $type1);
$add_query .= " , ten_type1 = '{$type1}' ";
$type2 = implode(',', $type2);
$add_query .= " , ten_type2 = '{$type2}' ";

if ($agree1 == 'Y') {
    $add_query .= " , ten_agree1 = '{$agree1}' ";
}

if ($agree2 == 'Y') {
    $add_query .= " , ten_agree2 = '{$agree2}' ";
}

if ($agree3 == 'Y') {
    $add_query .= " , ten_agree3 = '{$agree3}' ";
}
$ten_name = $first_name . "" . $last_name;
$set_query = "ten_email = '{$enc->encrypt($email)}'
            , ten_name = '{$ten_name}'
            , ten_first_name = '{$first_name}'
            , ten_last_name = '{$last_name}'
            , ten_phone = '{$enc->encrypt($phone)}'
            , ten_regdate = now()
            {$add_query}";

$query = "insert tbl_event_newsletter2 set
    {$set_query} ";

setcookie("news_event", "Y", time() + 600000, "/");

_MQ_noreturn($query);


$result = array(
    'code' => true,
    'msg'  => '구독 신청이 완료되었습니다.',
);

echo json_encode($result);
