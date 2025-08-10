<?php

include_once $_SERVER['DOCUMENT_ROOT'].'/manage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/manage/include/auth_check.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_model.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/sms/curl_send_sns.php';


 $query ="select * from tbl_member";
 $ps = pdo_query($db, $query, array());
 $list = array();
 while($data=$ps->fetch(PDO::FETCH_ASSOC)){
	array_push($list,$data);
 }

for($i=0;$i<sizeof($list);$i++){
	$member_email=$list[$i]['tm_email'];
	if($last_expire_day>=335 && $expire_member=="N" && $expire_send_mail=="N"){
		//proc_send_mail($member_email);
		//proc_expire_mail($member_email);
	}
}

?>