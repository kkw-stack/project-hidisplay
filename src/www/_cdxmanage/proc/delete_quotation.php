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
$query="SELECT * FROM tbl_quotation_master WHERE tq_seq=? ";
$ps = pdo_query($db,$query,array($seq));
$data = $ps->fetch(PDO::FETCH_ASSOC);

//클라이언트
$query="SELECT * FROM tbl_member WHERE tm_seq=? ";
$ps = pdo_query($db,$query,array($data['tq_mseq']));
$data_client = $ps->fetch(PDO::FETCH_ASSOC);

$name = $data_client['tm_name'];
$email = $enc->decrypt($data_client['tm_email']);
$text = $data_client['tm_name']."님의 견적(".$config['quotation_type'][$data['tq_type']].")이 취소되었습니다.";
// echo('<pre>');print_r($email);echo('</pre>');exit;




if($data['tq_type'] == 1){
    //맞춤형

    //추가 문구 수정 메일링
    $query = "select * from tbl_quotation_master where tq_seq = {$seq} ";
    $data_quotation = _MQ($query);

    $query ="select * from tbl_member where tm_seq ={$data_quotation['tq_mseq']} ";
    $member_data = _MQ($query);
    
    @$mail_title_text = $config['quotation_type'][$data_quotation['tq_type']]."_".$member_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data_quotation['tq_regdate']);
    @$mail_contents = '['.$mail_title_text.'] 프로젝트가 취소 되었습니다.';

    $query="INSERT INTO tbl_manage_log SET
                ml_mm_seq=?,
                ml_act_Type='".$mail_title_text." 프로젝트를 취소 ',
                ml_act_ip=?,
                ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

    //고객한테
    $name = $member_data['tm_name'];
    $email = $enc->decrypt($member_data['tm_email']);
    sendmail_cancleQuotation($name,$email,$mail_contents);

    $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
    $ps = pdo_query($db,$query,array($member_data['tm_seq'],'프로젝트 취소', $mail_contents,'U' ));

    $phone = $enc->decrypt($member_data['tm_phone']);

    
    if(!empty($phone)){
        curl_send_sns($mail_contents,$phone);
    }

    //관리자한테
    $query = "SELECT * FROM tbl_manager_member where status <> 'N' and mm_email != '' ";
    $admin_list = _MQ_assoc($query);
    foreach($admin_list as $index => $val){
        $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
        $ps = pdo_query($db,$query,array($val['mm_seq'],'프로젝트 취소', $mail_contents,'A' ));
        
        $name = $val['mm_name'];
        $email = $val['mm_email'];
        sendmail_cancleQuotation($name,$email,$mail_contents);

        $phone = $val['mm_phone'];
        if(!empty($phone)){
            curl_send_sns($mail_contents,$phone);
        }
    }

    if($data['tq_step'] == 2 || $data['tq_step'] == 3){
        //파트너
        $array_parter = explode(',',$data['tq_quotation_pseq']);

        foreach($array_parter as $index => $val){
            $query="SELECT * FROM tbl_member WHERE tm_refPartner=? ";
            $ps = pdo_query($db, $query, array($val));
            $data_parter = $ps->fetch(PDO::FETCH_ASSOC);    
            
            $name = $data_parter['tm_name'];
            $email = $enc->decrypt($data_parter['tm_email']);
            sendmail_cancleQuotation($name,$email,$mail_contents);

            $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
            $ps = pdo_query($db,$query,array($data_parter['tm_seq'],'프로젝트 취소', $mail_contents,'U' ));

            $phone = $enc->decrypt($data_parter['tm_snsPhone']);
            if(!empty($phone)){
                curl_send_sns($mail_contents,$phone);
            }
        }        
    }else if($data['tq_step'] == 4 || $data['tq_step'] == 5){
        $array_parter = explode(',',$data['tq_reality_pseq']);

        foreach($array_parter as $index => $val){
            $query="SELECT * FROM tbl_member WHERE tm_refPartner=? ";
            $ps = pdo_query($db, $query, array($val));
            $data_parter = $ps->fetch(PDO::FETCH_ASSOC);    
            
            $name = $data_parter['tm_name'];
            $email = $enc->decrypt($data_parter['tm_email']);
            sendmail_cancleQuotation($name,$email,$mail_contents);

            $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
            $ps = pdo_query($db,$query,array($data_parter['tm_seq'],'프로젝트 취소', $mail_contents,'U' ));

            $phone = $enc->decrypt($data_parter['tm_snsPhone']);
            if(!empty($phone)){
                curl_send_sns($mail_contents,$phone);
            }

        }
    }else if($data['tq_step'] == 6 || $data['tq_step'] == 7){
        $array_parter = explode(',',$data['tq_pseq']);

        foreach($array_parter as $index => $val){
            $query="SELECT * FROM tbl_member WHERE tm_refPartner=? ";
            $ps = pdo_query($db, $query, array($val));
            $data_parter = $ps->fetch(PDO::FETCH_ASSOC);    
            
            $name = $data_parter['tm_name'];
            $email = $enc->decrypt($data_parter['tm_email']);
            sendmail_cancleQuotation($name,$email,$mail_contents);

            $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
            $ps = pdo_query($db,$query,array($data_parter['tm_seq'],'프로젝트 취소', $mail_contents,'U' ));

            $phone = $enc->decrypt($data_parter['tm_snsPhone']);
            if(!empty($phone)){
                curl_send_sns($mail_contents,$phone);
            }
        }
    }

   
}else if($data['tq_type'] == 2){
    //표준형
    
    //추가 문구 수정 메일링
    $query = "select * from tbl_quotation_master where tq_seq = {$seq} ";
    $data_quotation = _MQ($query);

    $query ="select * from tbl_member where tm_seq ={$data_quotation['tq_mseq']} ";
    $member_data = _MQ($query);
    
    @$mail_title_text = $config['quotation_type'][$data_quotation['tq_type']]."_".$member_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data_quotation['tq_regdate']);
    @$mail_contents = '['.$mail_title_text.'] 프로젝트가 취소 되었습니다.';

    $query="INSERT INTO tbl_manage_log SET
                ml_mm_seq=?,
                ml_act_Type='".$mail_title_text." 프로젝트를 취소 ',
                ml_act_ip=?,
                ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

    //고객한테
    $name = $member_data['tm_name'];
    $email = $enc->decrypt($member_data['tm_email']);
    sendmail_cancleQuotation($name,$email,$mail_contents);

    $phone = $enc->decrypt($member_data['tm_phone']);
    if(!empty($phone)){
        curl_send_sns($mail_contents,$phone);
    }

    $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
    $ps = pdo_query($db,$query,array($member_data['tm_seq'],'프로젝트 취소', $mail_title_text,'U' ));
    
    //관리자한테
    $query = "SELECT * FROM tbl_manager_member where status <> 'N' and mm_email != '' ";
    $admin_list = _MQ_assoc($query);
    foreach($admin_list as $index => $val){
        $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
        $ps = pdo_query($db,$query,array($val['mm_seq'],'프로젝트 취소', $mail_title_text,'A' ));

        $name = $val['mm_name'];
        $email = $val['mm_email'];
        sendmail_cancleQuotation($name,$email,$mail_contents);

        $phone = $val['mm_phone'];
        if(!empty($phone)){
            curl_send_sns($mail_contents,$phone);
        }
    }
    
    if($data['tq_step'] == 2 || $data['tq_step'] == 3){
        //파트너
        $array_parter = explode(',',$data['tq_quotation_pseq']);

        foreach($array_parter as $index => $val){
            $query="SELECT * FROM tbl_member WHERE tm_refPartner=? ";
            $ps = pdo_query($db, $query, array($val));
            $data_parter = $ps->fetch(PDO::FETCH_ASSOC);    
            
            $name = $data_parter['tm_name'];
            $email = $enc->decrypt($data_parter['tm_email']);
            sendmail_cancleQuotation($name,$email,$mail_contents);

            $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
            $ps = pdo_query($db,$query,array($data_parter['tm_seq'],'프로젝트 취소', $mail_title_text,'U' ));

            $phone = $enc->decrypt($data_parter['tm_snsPhone']);
            if(!empty($phone)){
                curl_send_sns($mail_contents,$phone);
            }
        }        
    }else if($data['tq_step'] == 4 || $data['tq_step'] == 5){
        $array_parter = explode(',',$data['tq_reality_pseq']);
        foreach($array_parter as $index => $val){
            if(!empty($val)){
                $query="SELECT * FROM tbl_member WHERE tm_refPartner=? ";
                $ps = pdo_query($db, $query, array($val));
                $data_parter = $ps->fetch(PDO::FETCH_ASSOC);    
                
                $name = $data_parter['tm_name'];
                $email = $enc->decrypt($data_parter['tm_email']);
                sendmail_cancleQuotation($name,$email,$mail_contents);
    
                $query="INSERT INTO tbl_mail_log SET
                        ml_tm_seq=?,
                        ml_type=?,
                        ml_content=?,
                        ml_userType=?,
                        ml_regdate=now()";
                $ps = pdo_query($db,$query,array($data_parter['tm_seq'],'프로젝트 취소', $mail_title_text,'U' ));
    
                $phone = $enc->decrypt($data_parter['tm_snsPhone']);
                if(!empty($phone)){
                    curl_send_sns($mail_contents,$phone);
                }
            }
        }
    }
}

$query =" update tbl_quotation_master set 
        tq_cancel_yn = 'N' 
        where tq_seq = {$seq}";
_MQ_noreturn($query);

$result = array(
    'code'=> true,
    'msg' => '취소되었습니다.'
);

echo json_encode($result);
?>

