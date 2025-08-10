<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

$_SESSION['tm_seq'] = '';
$_SESSION['member_info'] = '';
$result = array(
    'code'=> true,
);
echo json_encode($result);
?>

