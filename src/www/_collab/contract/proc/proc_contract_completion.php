<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_model.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/sms/curl_send_sns.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

if(empty($tq_seq)){
    echo json_encode($result);
    exit;
}
//임시저장인지 막아야함
$query ="select * from tbl_quotation_master where tq_seq = {$tq_seq}";
$temp_check_data = _MQ($query);
if($_SESSION['member_info']['tm_type']=='C'){
//    if($temp_check_data['tq_mtemp'] =='Y'){
//        $result = array(
//            'code'=> false,
//            'msg' => '임시저장 상태입니다.'
//        );
//        echo json_encode($result);
//        exit;
//    }
    $query ="select * from tbl_quotation_master where tq_seq = {$tq_seq} and tq_mseq = {$_SESSION['tm_seq']}";
    $confirm_data = _MQ($query);
    if($confirm_data['tq_mcomplete']=='Y'){
        $result = array(
            'code'=> false,
            'msg' => '이미 계약승인 처리 되었습니다.'
        );
        echo json_encode($result);
        exit;
    }
    $query = "update tbl_quotation_master set 
            tq_mcomplete = 'Y'
            where tq_seq = {$tq_seq}";
    _MQ_noreturn($query);
}else{
//    if($temp_check_data['tq_ptemp'] =='Y'){
//        $result = array(
//            'code'=> false,
//            'msg' => '임시저장 상태입니다.'
//        );
//        echo json_encode($result);
//        exit;
//    }
    $query ="select * from tbl_quotation_master where tq_seq = {$tq_seq} and tq_pseq = {$_SESSION['member_info']['tm_refPartner']}";
    $confirm_data = _MQ($query);
    if($confirm_data['tq_pcomplete']=='Y'){
        $result = array(
            'code'=> false,
            'msg' => '이미 계약승인 처리 되었습니다.'
        );
        echo json_encode($result);
        exit;
    }
    $query = "update tbl_quotation_master set 
            tq_pcomplete = 'Y'
            where tq_seq = {$tq_seq}";
    _MQ_noreturn($query);
}

$query ="select * from tbl_quotation_master where tq_seq = {$tq_seq}";
$confirm_data = _MQ($query);
// echo('<pre>');print_r($confirm_data);echo('</pre>');exit;
if($confirm_data['tq_mcomplete']=='Y' && $confirm_data['tq_pcomplete']=='Y'){
    $query = "update tbl_quotation_master set 
            tq_step = '7',
            step7_date = now()
            where tq_seq = {$tq_seq}";
    _MQ_noreturn($query);

    //메일링
    $query = "select * from tbl_quotation_master where tq_seq = {$tq_seq} ";
    $data = _MQ($query);

    $query ="select * from tbl_member where tm_seq ={$data['tq_mseq']} ";
    $client_data = _MQ($query);

    $query="SELECT * FROM tbl_member as tm 
    join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm_refPartner ='{$data['tq_pseq']}' ";
    $partner_data = _MQ($query);

    @$mail_title_text = $config['quotation_type'][$data['tq_type']]."_".$client_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data['tq_regdate']);

    //고객한테
    @$mail_title = '['.$mail_title_text.'] 의 계약이 완료 되었습니다.';
    @$mail_text = '['.$mail_title_text.'] 프로젝트의 계약이 완료 되었습니다. 이후 과정에서도 도움이 필요하신 사항이 있으면 전담 매니저 "솔루몬"에게 연락해 주세요.';
    $name = $client_data['tm_name'];
    $email = $enc->decrypt($client_data['tm_email']);
    sendmail_changeType($mail_title,$name,$email,$mail_text);

    $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
    $ps = pdo_query($db,$query,array($client_data['tm_seq'],'계약 완료', $mail_text,'U' ));

    $phone = $enc->decrypt($client_data['tm_phone']);
    if(!empty($phone)){
        curl_send_sns($mail_text,$phone);
    }

    //파트너한테
    @$mail_title = '['.$mail_title_text.'] 의 계약이 완료 되었습니다.';
    @$mail_text = '['.$mail_title_text.']의 계약이 완료 되었습니다. 계약 내용에 맞춰 프로젝트를 진행해 주시고, 완료 후에는 파라솔에 설치 사례를 등록해 주세요. ';
    $name = $partner_data['tp_name'];
    $email = $enc->decrypt($partner_data['tm_email']);
    sendmail_changeType($mail_title,$name,$email,$mail_text);

    $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
    $ps = pdo_query($db,$query,array($partner_data['tm_seq'],'계약 완료', $mail_text,'U' ));

    $phone = $enc->decrypt($partner_data['tm_snsPhone']);
    curl_send_sns($mail_text,$phone);

    //관리자한테
    @$mail_title = '['.$mail_title_text.'] 의 계약이 완료 되었습니다.';
    @$mail_text = '['.$mail_title_text.'] 의 계약이 완료 되었습니다.';
    $query = "SELECT * FROM tbl_manager_member where status <> 'N' and mm_email != '' ";
    $admin_list = _MQ_assoc($query);
    
    foreach($admin_list as $index => $val){
        $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
        $ps = pdo_query($db,$query,array($val['mm_seq'],'계약 완료', $mail_text,'A' ));

        $name = $val['mm_name'];
        $email = $val['mm_email'];
        sendmail_changeType($mail_title,$name,$email,$mail_text);

        $phone = $val['mm_phone'];
        if(!empty($phone)){
            curl_send_sns($mail_text,$phone);
        }
    }

    // $query="SELECT * FROM tbl_member WHERE tm_seq=? ";
    // $ps = pdo_query($db,$query,array($temp_check_data['tq_mseq']));
    // $data_client = $ps->fetch(PDO::FETCH_ASSOC);
    // $name = $data_client['tm_name'];
    // $email = $enc->decrypt($data_client['tm_email']);
    // $text = $data_client['tm_name']."님 계약이 완료되었습니다.";
    // $title = '[파라솔] 계약완료';
    // sendmail_changeType($title,$name,$email,$text);

    // $query="SELECT * FROM tbl_member WHERE tm_refPartner=? ";
    // $ps = pdo_query($db,$query,array($temp_check_data['tq_pseq']));
    // $data_client = $ps->fetch(PDO::FETCH_ASSOC);
    // $name = $data_client['tm_name'];
    // $email = $enc->decrypt($data_client['tm_email']);
    // $text = $data_client['tm_name']."님 계약이 완료되었습니다.";
    // $title = '[파라솔] 계약완료';
    // sendmail_changeType($title,$name,$email,$text);

}

$_SESSION['tq_seq']  = $tq_seq;
$result = array(
    'code'=> true,
    'type'=> 'complet',
    'msg' => '성공적으로 완료되었습니다.',
    'tq_seq'=> $tq_seq
);
echo json_encode($result);
?>