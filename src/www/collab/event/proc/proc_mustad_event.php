<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

foreach ($_REQUEST as $key => $value) {
    ${$key} = $value;
}

$result = array(
    'code' => false,
    'msg'  => '잘못된 접근입니다.'
);

@$tm_seq = $_SESSION['tm_seq'];
if (empty($tm_seq)) {
    $result['msg'] = '로그인을 해주세요.';
    echo json_encode($result);
    exit;
}
if ($_COOKIE['mustad_event'] == 'Y') {
    $result['msg'] = '중복 지원이 불가합니다.';
    echo json_encode($result);
    exit;
}

if (empty($storeName) || empty($storeMap)) {
    echo json_encode($result);
    exit;
}

$query = " select * from tbl_event_mustad where tem_store_name = '{$storeName}' ";
if (!empty(_MQ($query))) {
    $result['msg'] = '이미 신청된 매장입니다.';
    echo json_encode($result);
    exit;
}

if ($agree == 'Y') {
    $add_query .= " , tem_agree = '{$agree}' ";
}

$ip = getRealClientIp();


$set_query = "tem_store_name = '{$storeName}'
            , tem_ip = '{$ip}'
            ,tem_store_location = '{$storeMap}'
            ,tem_store_location_detail = '{$storeMap_detail}'
            , tem_tmseq = '{$tm_seq}'
            , tem_regdate = now()
            {$add_query}";

$query = "insert tbl_event_mustad set
    {$set_query} ";

setcookie("mustad_event", "Y", time() + 600000, "/");

_MQ_noreturn($query);


$result = array(
    'code' => true,
    'msg'  => '이벤트 응모가 완료되었습니다.',
);

echo json_encode($result);
