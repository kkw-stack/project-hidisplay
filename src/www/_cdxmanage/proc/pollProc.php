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
@$searchTitle = $_REQUEST['searchTitle'];
@$page = $_REQUEST['page'];
@$pTitle = $_REQUEST['pTitle'];
@$pDateLimit =$_REQUEST['pDateLimit'];
@$pShowYn =$_REQUEST['pShowYn'];
@$pDesc =$_REQUEST['pDesc'];
@$edit =$_REQUEST['edit'];
@$pRegdate =$_REQUEST['pRegdate'];
@$pSdate =$_REQUEST['pSdate'];
@$pEdate =$_REQUEST['pEdate'];
if(empty($pRegdate)) $pRegdate=date('Y-m-d');
if(empty($pSdate)) $pSdate = date('Y-m-d');
if(empty($pEdate)) $pEdate = date('Y-m-d');


 $subquery="&searchTitle=".urlencode($searchTitle);


if($pShowYn =='TRUE'){
		$query="UPDATE tbl_poll SET
						pShowYn='FALSE'";
		@pdo_query($db,$query,array());
}


if(empty($pseq)){
	//등록
	$query="INSERT INTO tbl_poll SET
				  pTitle=?,
				  pDesc=?,
				  pNotice=?,
				  pSdate=?,
				  pEdate=?,
				  pDateLimit=?,
				  pShowYn=?,
				  pRegdate=?,
				  pIsDel='FALSE'";
	$ps = pdo_query($db,$query,array($pTitle,$pDesc,$edit,$pSdate,$pEdate,$pDateLimit,$pShowYn,$pRegdate ));
	page_move("/cdxmanage/poll",'설문이 등록 되었습니다.');
}else{
	//수정
	$query="UPDATE  tbl_poll SET
				  pTitle=?,
				  pDesc=?,
				  pNotice=?,
				  pSdate=?,
				  pEdate=?,
				  pDateLimit=?,
				  pShowYn=?,
				  pRegdate=?,
				  pIsDel='FALSE'
				  WHERE pseq=? ";
	$ps = pdo_query($db,$query,array($pTitle,$pDesc,$edit,$pSdate,$pEdate,$pDateLimit,$pShowYn,$pRegdate,$pseq ));
	page_move("/cdxmanage/poll_detail?page=".$page."&seq=".$pseq.$subquery ,'설문정보가 수정 되었습니다.');
	
}



?>