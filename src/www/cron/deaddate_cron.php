<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/manage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/manage/include/auth_check.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_model.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/sms/curl_send_sns.php';

/**
 * 입찰마감일 자동 메일링
 * 
 */

//맞춤형
$query = "SELECT trs2.tr2_deaddate,tqm.tq_seq,tqm.tq_quotation_pseq FROM tbl_quotation_master as tqm 
join tbl_receipt_step2 as trs2 on tqm.tq_seq = trs2.tr2_tqseq 
where tqm.tq_cancel_yn='Y' 
and tqm.tq_mail_use <> 'T' 
and trs2.tr2_deaddate =  str_to_date(now(), '%Y-%m-%d')
and trs2.tr2_deaddate is not null 
and trs2.tr2_deaddate != '' ";
$list = _MQ_assoc($query);

foreach($list as $index => $val){
    $query =" update tbl_quotation_master set 
        tq_mail_use = 'T' 
        where tq_seq = {$val['tq_seq']}";
    _MQ_noreturn($query);

    //추가 문구 수정 메일링
    $query = "select * from tbl_quotation_master where tq_seq = {$val['tq_seq']} ";
    $data_quotation = _MQ($query);

    $query ="select * from tbl_member where tm_seq ={$data_quotation['tq_mseq']} ";
    $member_data = _MQ($query);

    $query ="select * from tbl_member where tm_refPartner in (".$val['tq_quotation_pseq'].") ";
    $partner_data = _MQ_assoc($query);
    
    @$mail_title_text = $config['quotation_type'][$data_quotation['tq_type']]."_".$member_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data_quotation['tq_regdate']);
    @$mail_title = '['.$mail_title_text.'] 프로젝트의 입찰 마감일 입니다.';
    @$mail_contents = '['.$mail_title_text.'] 프로젝트의 입찰 마감일 입니다.';

    //파트너한테
    foreach($partner_data as $index => $val){
        $name = $val['tm_name'];
        $email = $enc->decrypt($val['tm_email']);
        sendmail_changeType($mail_title,$name,$email,$mail_contents);
        $phone = $enc->decrypt($data_parter['tm_snsPhone']);
        curl_send_sns($mail_contents,$phone);

        $query="INSERT INTO tbl_mail_log SET
            ml_tm_seq=?,
            ml_type=?,
            ml_content=?,
            ml_userType=?,
            ml_regdate=now()";
        $ps = pdo_query($db,$query,array($val['tm_seq'],'입찰 마감일', $mail_contents,'U' ));
    }
    
    //관리자한테
    $query = "SELECT * FROM tbl_manager_member where status <> 'N' and mm_email != '' ";
    $admin_list = _MQ_assoc($query);
    foreach($admin_list as $index => $val){
        $name = $val['mm_name'];
        $email = $val['mm_email'];
        sendmail_changeType($mail_title,$name,$email,$mail_contents);

        $phone = $val['mm_phone'];
        if(!empty($phone)){
            curl_send_sns($mail_contents,$phone);
        }
    }
}

//표준형

?>