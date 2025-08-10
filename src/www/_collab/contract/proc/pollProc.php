<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';


$result['code']='FALSE';
$result['msg']='잘못된 접근입니다.';
$tq_seq = $_REQUEST['tq_seq'];


if(empty($_SESSION['tm_seq'])){
	echo json_encode($result);
	exit;
}

/*
if(!empty($tq_seq)){
    $query = "select * from tbl_quotation_master where tq_seq = {$tq_seq} and tq_mseq = {$_SESSION['tm_seq']}";
    $check_page = _MQ($query);
    if(empty($check_page)){
       echo json_encode($result);
		exit;
    }
}
*/

if(empty($tq_seq)) $tq_seq=0;


$poll_request_0 =   $_REQUEST['poll_request_0'];
$poll_request_1 =   $_REQUEST['poll_request_1'];
$poll_request_2 =   $_REQUEST['poll_request_2'];
$poll_request_3 =   $_REQUEST['poll_request_3'];
$poll_request_4 =   $_REQUEST['poll_request_4'];
$poll_request_5 =   $_REQUEST['poll_request_5'];
$poll_request_6 =   $_REQUEST['poll_request_6'];
$poll_request_7 =   $_REQUEST['poll_request_7'];
$poll_request_8 =   $_REQUEST['poll_request_8'];
$poll_request_9 =   $_REQUEST['poll_request_9'];
$poll_request_10 =   $_REQUEST['poll_request_10'];
$poll_request_11 =   $_REQUEST['poll_request_11'];
$poll_request_12 =   $_REQUEST['poll_request_12'];
$poll_request_13 =   $_REQUEST['poll_request_13'];
$poll_request_14 =   $_REQUEST['poll_request_14'];
$poll_request_15 =   $_REQUEST['poll_request_15'];
$poll_request_16 =   $_REQUEST['poll_request_16'];
$poll_request_17 =   $_REQUEST['poll_request_17'];
$poll_request_18 =   $_REQUEST['poll_request_18'];
$poll_request_19 =   $_REQUEST['poll_request_19'];
$poll_request_20 =   $_REQUEST['poll_request_20'];
$poll_request_21 =   $_REQUEST['poll_request_21'];
$poll_request_22 =   $_REQUEST['poll_request_22'];
$poll_request_23 =   $_REQUEST['poll_request_23'];



$poll_request_1  = implode(",",$poll_request_1);
$poll_request_4  = implode(",",$poll_request_4);
$poll_request_7  = implode(",",$poll_request_7);
$poll_request_10  = implode(",",$poll_request_10);
$poll_request_14  = implode(",",$poll_request_14);
$poll_request_15  = implode(",",$poll_request_15);
$poll_request_16  = implode(",",$poll_request_16);
$poll_request_17  = implode(",",$poll_request_17);
$poll_request_22  = implode(",",$poll_request_22);
$poll_request_23  = implode(",",$poll_request_23);
$poll_request_25  = implode(",",$poll_request_25);


$query="INSERT INTO tbl_poll_response SET
			 prpdseq = ?,
			 prmseq=?,
			 prAnswer=?,
			 qNum=?,
			 prRegdate=now();";



for($i=0;$i<24;$i++){
	$val = ${'poll_request_'. $i};
	if($val!="" && $val!="0"){
		@pdo_query($db,$query,array($tq_seq,$_SESSION['tm_seq'],$val,$i));
	}
}


$query="UPDATE tbl_quotation_master SET
			 tq_poll_yn = 'Y'
			 WHERE tq_seq=?";
@pdo_query($db,$query,array($tq_seq));

$result['code']='TRUE';
$result['msg']='';
echo json_encode($result);




?>
