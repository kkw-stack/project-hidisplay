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


@$pdseq = $_REQUEST['pdseq'];
@$pseq = $_REQUEST['pseq'];
@$searchTitle = $_REQUEST['searchTitle'];
@$page = $_REQUEST['page'];
@$pdTitle = $_REQUEST['pdTitle'];
@$pdContent =$_REQUEST['edit'];
@$pdType =$_REQUEST['pdType'];
@$pdAnswerCnt =$_REQUEST['pdAnswerCnt'];

@$pdChoice1 =$_REQUEST['pdChoice1'];
@$pdChoice2 =$_REQUEST['pdChoice2'];
@$pdChoice3 =$_REQUEST['pdChoice3'];
@$pdChoice4 =$_REQUEST['pdChoice4'];
@$pdChoice5 =$_REQUEST['pdChoice5'];
@$pdChoice6 =$_REQUEST['pdChoice6'];
@$pdChoice7 =$_REQUEST['pdChoice7'];
@$pdChoice8 =$_REQUEST['pdChoice8'];

@$pdRegdate =$_REQUEST['pdRegdate'];


if(empty($pdRegdate)) $pdRegdate=date('Y-m-d');


 $subquery="&searchTitle=".urlencode($searchTitle);


if(empty($pdseq)){
	//등록
	$query="INSERT INTO tbl_poll_data SET
				  pdpseq=?,
				  pdTitle=?,
				  pdType=?,
				  pdAnswerCnt=?,
				  pdChoice1=?,
				  pdChoice2=?,
				  pdChoice3=?,
				  pdChoice4=?,
				  pdChoice5=?,
				  pdChoice6=?,
				  pdChoice7=?,
				  pdChoice8=?,
				  pdContent=?,
				  pdRegdate=?,
				  pdIsDel='FALSE'";
	$ps = pdo_query($db,$query,array($pseq,$pdTitle,$pdType,$pdAnswerCnt,$pdChoice1,$pdChoice2,$pdChoice3,$pdChoice4,$pdChoice5,$pdChoice6,$pdChoice7,$pdChoice8,$pdContent,$pdRegdate ));

	page_move("/cdxmanage/poll_data?pseq=".$pseq,'문항이 등록 되었습니다.');
}else{
	//수정
	$query="UPDATE tbl_poll_data SET
				  pdpseq=?,
				  pdTitle=?,
				  pdType=?,
				  pdAnswerCnt=?,
				  pdChoice1=?,
				  pdChoice2=?,
				  pdChoice3=?,
				  pdChoice4=?,
				  pdChoice5=?,
				  pdChoice6=?,
				  pdChoice7=?,
				  pdChoice8=?,
				  pdContent=?,
				  pdRegdate=?
				WHERE pdseq=?";
	$ps = pdo_query($db,$query,array($pseq,$pdTitle,$pdType,$pdAnswerCnt,$pdChoice1,$pdChoice2,$pdChoice3,$pdChoice4,$pdChoice5,$pdChoice6,$pdChoice7,$pdChoice8,$pdContent,$pdRegdate,$pdseq ));
	//page_move("/cdxmanage/poll_data.php?pseq=".$pseq,'문항이 수정 되었습니다.');
	page_move("/cdxmanage/poll_data_detail?pseq=".$pseq."&page=".$page."&seq=".$pdseq.$subquery ,'문항 정보가 수정 되었습니다.');
	
}



?>