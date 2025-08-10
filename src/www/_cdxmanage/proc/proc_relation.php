<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_model.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/sms/curl_send_sns.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);
if(empty($seq)){
    echo json_encode($result);
    exit;
}
$seq = implode(',',$seq);

$query =" update tbl_quotation_master set 
            tq_quotation_pseq = '{$seq}',
            tq_cancel_quotation_pseq = '',
            tq_reality_pseq = '',
            tq_cancel_reality_pseq = '',
            tq_step = 2,
            step2_date = now(),
            tq_pcomplete ='N',
            tq_mcomplete ='N',
            tq_write_auth ='P',
            tq_wirte_step ='1'
            where tq_seq = {$tp_seq}";
_MQ_noreturn($query);


$query = "select * from tbl_quotation_master where tq_seq = {$tp_seq} ";
$data = _MQ($query);

$query ="select * from tbl_member where tm_seq ={$data['tq_mseq']} ";
$member_data = _MQ($query);

if($config['quotation_type'][$data['tq_type']] == "맞춤형"){
    $text = $member_data['tm_name']."의 견적 의뢰가 파트너에게 전달 되었습니다. 입찰 마감일 이후에 견적을 확인하실수 있습니다.";
}else{
    $text = $member_data['tm_name']."의 견적 의뢰가 파트너에게 전달 되었습니다.";
}

$query="INSERT INTO tbl_mail_log SET
            ml_tm_seq=?,
            ml_type=?,
            ml_content=?,
            ml_userType=?,
            ml_regdate=now()";
$ps = pdo_query($db,$query,array($member_data['tm_seq'],'견적 의뢰 전달', $text,'U' ));

$title = '[파라솔] 견적 의뢰 전달';
$name = $member_data['tm_name'];
$email = $enc->decrypt($member_data['tm_email']);
sendmail_changeType($title,$name,$email,$text);

$phone = $enc->decrypt($member_data['tm_phone']);
if(!empty($phone)){
    curl_send_sns($text,$phone);
}

@$project_name = $config['quotation_type'][$data['tq_type']]."_".$member_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data['tq_regdate']);

if($config['quotation_type'][$data['tq_type']] == "맞춤형"){
    $text = $member_data['tm_name']."님으로부터 견적 의뢰가 접수되었습니다. [".$project_name."] 프로젝트의 견적을 ".substr($data['tq_regdate'],0,10)." 내에 제출해 주세요.";
}else{
    $text = $member_data['tm_name']."님으로부터 견적 의뢰가 접수되었습니다. [".$project_name."] 프로젝트의 견적을 제출해 주세요.";
}

$query="INSERT INTO tbl_manage_log SET
                ml_mm_seq=?,
                ml_act_Type='".$project_name." 프로젝트의 파트너를 매칭 ',
                ml_act_ip=?,
                ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$title = '[파라솔] 견적 의뢰 접수';
$array_parter = explode(',',$data['tq_quotation_pseq']);

foreach($array_parter as $index => $val){
    $query="SELECT * FROM tbl_member as tm 
            join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm.tm_refPartner=? ";
    $ps = pdo_query($db, $query, array($val));
    $data_parter = $ps->fetch(PDO::FETCH_ASSOC);

    $query="INSERT INTO tbl_mail_log SET
            ml_tm_seq=?,
            ml_type=?,
            ml_content=?,
            ml_userType=?,
            ml_regdate=now()";
    $ps = pdo_query($db,$query,array($data_parter['tm_seq'],'견적 의뢰 접수', $text,'U' ));
    
    $name = $data_parter['tp_name'];
    $email = $enc->decrypt($data_parter['tm_email']);
    
    $phone = $enc->decrypt($data_parter['tm_snsPhone']);
    sendmail_changeType($title,$name,$email,$text);
    curl_send_sns($text,$phone);
}

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

