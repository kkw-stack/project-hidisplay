<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$result = array(
    'code'=> false,
    'msg' => '내용을 입력해주세요.'
);
if(empty($text)){
    echo json_encode($result);
    exit;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

if(empty($seq)){
    echo json_encode($result);
    exit;
}
$query="SELECT * FROM tbl_receipt_step3 WHERE tr3_tqseq=? ";
$ps = pdo_query($db,$query,array($seq));
$data1 = $ps->fetch(PDO::FETCH_ASSOC);

$query="SELECT * FROM tbl_rental_receipt WHERE trr_tqseq=? ";
$ps = pdo_query($db,$query,array($seq));
$data2 = $ps->fetch(PDO::FETCH_ASSOC);

$query="SELECT * FROM tbl_quotation_step1 WHERE tp1_tqseq = '{$seq}' and tp1_pseq='{$pseq}' ";
$ps = pdo_query($db,$query,array());
$data3 = $ps->fetch(PDO::FETCH_ASSOC);

$query="SELECT * FROM tbl_real_rental WHERE trr_tqseq = '{$seq}' and trr_partner_seq='{$pseq}' ";
$ps = pdo_query($db,$query,array());
$data4 = $ps->fetch(PDO::FETCH_ASSOC);

//맞춤형 고객 요규
if($type==1){
    $query = "update tbl_receipt_step3 set 
            tr3_etc = '{$text}'
           where tr3_tqseq = {$seq}";
    _MQ_noreturn($query);

    $query = "select * from tbl_quotation_master where tq_seq = '{$data1['tr3_tqseq']}' ";
    $data_quotation = _MQ($query);
    $targetUser = '고객';
}
//표준형 고객 요규
if($type==2){
    $query = "update tbl_rental_receipt set 
            trr_opinion = '{$text}'
           where trr_tqseq = {$seq}";
    _MQ_noreturn($query);

    $query = "select * from tbl_quotation_master where tq_seq = '{$data2['trr_tqseq']}' ";
    $data_quotation = _MQ($query);
    $targetUser = '고객';
}
//맞춤형 파트너 요규
if($type==3){
    if(empty($pseq)){
        echo json_encode($result);
        exit;
    }
    $query = "update tbl_quotation_step1 set 
            tp1_opinion = '{$text}'
           where tp1_tqseq = {$seq} and tp1_pseq={$pseq}";
    _MQ_noreturn($query);

    $query = "select * from tbl_quotation_master where tq_seq = '{$data3['tp1_tqseq']}' ";
    $data_quotation = _MQ($query);
    $targetUser = '파트너';
}
//표준형 파트너 요규
if($type==4){
    if(empty($pseq)){
        echo json_encode($result);
        exit;
    }
    $query = "update tbl_real_rental set 
            trr_opinion = '{$text}'
           where trr_tqseq = {$seq} and trr_partner_seq={$pseq}";
    _MQ_noreturn($query);

    $query = "select * from tbl_quotation_master where tq_seq = '{$data4['trr_tqseq']}' ";
    $data_quotation = _MQ($query);
    $targetUser = '파트너';
}


$query ="select * from tbl_member where tm_seq = '{$data_quotation['tq_mseq']}' ";
$member_data = _MQ($query);

@$mail_title_text = $config['quotation_type'][$data_quotation['tq_type']]."_".$member_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data_quotation['tq_regdate']);

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='".$mail_title_text."프로젝트의 요구사항(".$targetUser.")을 수정',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

