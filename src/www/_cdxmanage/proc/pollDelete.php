<?php 
session_start();
if(empty($_SESSION['admin_info'])){
	page_move('/cdxmanage/login.php');
	exit;
}

include $_SERVER['DOCUMENT_ROOT'].'/lib/config.php';
include $_SERVER['DOCUMENT_ROOT'].'/lib/lib.php';

$db=db_con($_cfg['dsn']);
$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->exec("set names utf8");


@$pseq = $_REQUEST['pseq'];

$result['code']='FALSE';
$result['msg']='잘못된 접근입니다.';

if(empty($pseq)){
	echo json_encode($result);
	exit;
}

if(!is_numeric($pseq) ){
	echo json_encode($result);
	exit;
}

$query="UPDATE tbl_poll SET
				pIsDel='TRUE'
				WHERE pseq=?";
$ps = pdo_query($db,$query,array($pseq));



$result['code']='TRUE';
$result['msg']='';
echo json_encode($result);

?>


