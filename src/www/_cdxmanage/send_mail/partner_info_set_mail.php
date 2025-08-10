<?php

include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/auth_check.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_daum.php';
/*
$tp_seq = $_REQUEST['tp_seq'];
$query  = "select * from tbl_member where tm_refPartner  = '{$tp_seq}'";
$data = _MQ($query);
$email = $enc->decrypt($data['tm_email']);
$email = 'wjdwngh733@naver.com';
$result_mail = send_mail_daum('admin@wedisplay.solutions','하이디플','asdasd',$email,'계정메일수정','ㅇㅇㅇ','','');
print_x($result_mail);
*/
?>