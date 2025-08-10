<?

/*******************************************
	파 일 명 : /cdxmanage/proc/reportUpdate.php
	파일 설명 : 기업 처리 페이지
 ********************************************/
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';


	$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='관리자 로그아웃',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array( $_SESSION['admin_idx'] , $my_ip  ));


session_unset();


page_move('/cdxmanage/login.php', '로그아웃되었습니다.');


?>