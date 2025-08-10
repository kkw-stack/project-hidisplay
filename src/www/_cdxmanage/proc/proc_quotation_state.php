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
if(empty($step) || empty($seq)){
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
$text = $data_client['tm_name']."님의 견적(".$config['quotation_type'][$data['tq_type']].") 진행상태가 ".$config['tq_step'][$step]."(으)로 변경되었습니다.";

@$mail_title_text = $config['quotation_type'][$data['tq_type']]."_".$data_client['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data['tq_regdate']);

//파트너
$list_parter = array();
$array_parter = explode(',',$data['tq_quotation_pseq']);
$array_parter_reality = explode(',',$data['tq_reality_pseq']);
$m_seq = $data['tq_mseq'];
$p_seq = $data['tq_pseq'];

foreach($array_parter as $index => $val){
    $query="SELECT * FROM tbl_member WHERE tm_refPartner=? ";
    $ps = pdo_query($db, $query, array($val));
    $data_parter = $ps->fetch(PDO::FETCH_ASSOC);    
    array_push($list_parter, $data_parter);
}
// sendmail_changeType("파라솔 견적요청","김준엽","tislwlstnf9@gmail.com","테스트메일");
if($data['tq_type'] == 1){
    //맞춤형
    if($step == 2){
        if(empty($data['tq_quotation_pseq'])){
            $result['msg'] = '매칭을 먼저 선택해주세요.';
            echo json_encode($result);
            exit;
        }

        // foreach($array_parter as $index => $val){
        //     $query="SELECT * FROM tbl_member as tm 
        //     join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm.tm_refPartner=? ";
        //     $ps = pdo_query($db, $query, array($val));
        //     $data_parter = $ps->fetch(PDO::FETCH_ASSOC);
        //     $text = $data_parter['tp_name']."님 견적 요청을 확인해주세요.";
        //     $title = '[파라솔] 견적요청';
        //     $name = $data_parter['tp_name'];
        //     $email = $enc->decrypt($data_parter['tm_email']);
        //     sendmail_changeType($title,$name,$email,$text);
        // }
    }else if($step == 3){
        //견적안낸애들 취소로
        $cancel_array = array();
        $quotation_array = array();
        foreach($array_parter as $key => $value){
            $query = "select * from tbl_quotation_step4 where tp4_tqseq = {$seq} and tp4_pseq = {$value}";
            $check_qutation = _MQ($query);
            if(empty($check_qutation)){
                array_push($cancel_array,$value);

            }else{
                array_push($quotation_array,$value);
            }
        }
        $cancel_array = array_filter($cancel_array);
        $tq_cancel_quotation_pseq = implode(',',$cancel_array);
        $quotation_array = array_filter($quotation_array);
        $tq_quotation_pseq = implode(',',$quotation_array);
        $query =" update tbl_quotation_master set 
            tq_quotation_pseq = '{$tq_quotation_pseq}' , 
            tq_cancel_quotation_pseq = '{$tq_cancel_quotation_pseq}'  
            where tq_seq = {$seq}";
        _MQ_noreturn($query);

        // $query="SELECT * FROM tbl_member WHERE tm_seq=? ";
        // $ps = pdo_query($db,$query,array($m_seq));
        // $data_client = $ps->fetch(PDO::FETCH_ASSOC);
        // $name = $data_client['tm_name'];
        // $email = $enc->decrypt($data_client['tm_email']);
        // $text = $data_client['tm_name']."님 실사 선택요청을 확인해주세요.";
        // $title = '[파라솔] 실사 선택요청';
        // sendmail_changeType($title,$name,$email,$text);

        //추가 문구 수정 메일링
        $query = "select * from tbl_quotation_master where tq_seq = {$seq} ";
        $data_quotation = _MQ($query);

        $query ="select * from tbl_member where tm_seq ={$data_quotation['tq_mseq']} ";
        $member_data = _MQ($query);
        
        @$mail_title_text = $config['quotation_type'][$data_quotation['tq_type']]."_".$member_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data_quotation['tq_regdate']);
        @$mail_title = '['.$mail_title_text.'] 견적 단계에서 실사 요청 단계로 변경되었습니다.';

        $title = '[파라솔] 실사 선택요청';
        $name = $member_data['tm_name'];
        $email = $enc->decrypt($member_data['tm_email']);
        $text = count($quotation_array)."개 파트너로부터 ".$mail_title_text." 프로젝트의 1차 견적이 도착했습니다. 확인 후 실사 대상 파트너를 선택해주세요.(최대 2개)";
        sendmail_changeType($title,$name,$email,$text);

        $phone = $enc->decrypt($member_data['tm_phone']);
        if(!empty($phone)){
            curl_send_sns($text,$phone);
        }

        $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
		$ps = pdo_query($db,$query,array($member_data['tm_seq'],'실사 선택요청', $text,'U' ));
        

        $query = "SELECT * FROM tbl_manager_member where status <> 'N' and mm_email != '' ";
        $admin_list = _MQ_assoc($query);
        foreach($admin_list as $index => $val){
            $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
		    $ps = pdo_query($db,$query,array($val['mm_seq'],'실사 선택요청', $mail_title,'A' ));

            $name = $val['mm_name'];
            $email = $val['mm_email'];
            sendmail_changeType($mail_title,$name,$email,$mail_title);

            $phone = $val['mm_phone'];
            if(!empty($phone)){
                curl_send_sns($mail_title,$phone);
            }
        }
    }else if($step == 4){

        $cancel_array = array();
        $quotation_array = array();
        foreach($array_parter as $key => $value){
            if (in_array($value, $array_parter_reality)) {
                array_push($quotation_array,$value);
            }else{
                array_push($cancel_array,$value);

            }
        }

        $cancel_array = array_filter($cancel_array);
        $tq_cancel_quotation_pseq = implode(',',$cancel_array);
        $quotation_array = array_filter($quotation_array);
        $tq_quotation_pseq = implode(',',$quotation_array);
        $query =" update tbl_quotation_master set 
            tq_cancel_quotation_pseq = '{$tq_cancel_quotation_pseq}'  
            where tq_seq = {$seq}";
        _MQ_noreturn($query);

        //추가 문구 수정 메일링
        $query = "select * from tbl_quotation_master where tq_seq = {$seq} ";
        $data_quotation = _MQ($query);

        $query ="select * from tbl_member where tm_seq ={$data_quotation['tq_mseq']} ";
        $member_data = _MQ($query);

        // //실사 선택된 파트너들
        // foreach($array_parter_reality as $index => $val){
        //     $query="SELECT * FROM tbl_member as tm 
        //     join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm.tm_refPartner=? ";
        //     $ps = pdo_query($db, $query, array($val));
        //     $data_parter = $ps->fetch(PDO::FETCH_ASSOC);
        //     $text = "[".$member_data['tm_name']."] 프로젝트의 실사 대상으로 선정되셨습니다. 방문 일정에 맞춰 실사 진행 부탁드립니다. 실사 수에 최종 견적을 확정해주세요.";
        //     $title = '[파라솔] 실사 결과';
        //     $name = $data_parter['tp_name'];
        //     $email = $enc->decrypt($data_parter['tm_email']);
        //     sendmail_changeType($title,$name,$email,$text);
        //     $phone = $enc->decrypt($data_parter['tm_snsPhone']);
        //     curl_send_sns($text,$phone);
        // }

        // //실사 탈락된 파트너들
        // foreach($cancel_array as $index => $val){
        //     $query="SELECT * FROM tbl_member as tm 
        //     join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm.tm_refPartner=? ";
        //     $ps = pdo_query($db, $query, array($val));
        //     $data_parter = $ps->fetch(PDO::FETCH_ASSOC);
        //     $text = "안내 드립니다. [".$member_data['tm_name']."]의 프로젝트의 실사 대상으로 선정되지 않으셨습니다. [".$data_parter['tp_name']."]님이 더 좋은 기회를 얻으실 수 있도록 파라솔이 노력하겠습니다.";
        //     $title = '[파라솔] 실사 결과';
        //     $name = $data_parter['tp_name'];
        //     $email = $enc->decrypt($data_parter['tm_email']);
        //     sendmail_changeType($title,$name,$email,$text);
        //     $phone = $enc->decrypt($data_parter['tm_snsPhone']);
        //     curl_send_sns($text,$phone);
        // }
    }else if($step == 5){
        //견적안낸애들 취소로
        $cancel_array = array();
        $reality_array = array();
        foreach($array_parter_reality as $key => $value){
            $query = "select * from tbl_quotation_real_step4 where tpr4_tqseq = {$seq} and tpr4_pseq = {$value}";
            $check_qutation = _MQ($query);
            if(empty($check_qutation)){
                array_push($cancel_array,$value);

            }else{
                array_push($reality_array,$value);
            }
        }
        $cancel_array = array_filter($cancel_array);
        $tq_cancel_reality_pseq = implode(',',$cancel_array);
        $reality_array = array_filter($reality_array);
        $tq_reality_pseq = implode(',',$reality_array);
        $query =" update tbl_quotation_master set 
            tq_reality_pseq = '{$tq_reality_pseq}' , 
            tq_cancel_reality_pseq = '{$tq_cancel_reality_pseq}'  
            where tq_seq = {$seq}";
        _MQ_noreturn($query);


        //추가 문구 수정 메일링
        @$select_partner_name = "";
        foreach($reality_array as $index => $val){
            $query="SELECT * FROM tbl_member as tm 
            join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm.tm_refPartner=? ";
            $ps = pdo_query($db, $query, array($val));
            $data_parter = $ps->fetch(PDO::FETCH_ASSOC);
            if(count($reality_array) == $index+1){
                $select_partner_name .= "[".$data_parter['tp_name']."]";
            }else{
                $select_partner_name .= "[".$data_parter['tp_name']."] , ";
            }
        }


        $query="SELECT * FROM tbl_member WHERE tm_seq=? ";
        $ps = pdo_query($db,$query,array($m_seq));
        $data_client = $ps->fetch(PDO::FETCH_ASSOC);
        $name = $data_client['tm_name'];
        $email = $enc->decrypt($data_client['tm_email']);
        $text = $data_client['tm_name']."님 계약요청을 확인해주세요.";
        $title = '[파라솔] 계약 선택요청';
        @$mail_contents = $select_partner_name."로부터 실사 견적이 도착했습니다. 확인 후 계약할 최종 파트너를 결정해주세요.";
        sendmail_changeType($title,$name,$email,$mail_contents);

        $phone = $enc->decrypt($data_client['tm_phone']);
        if(!empty($phone)){
            curl_send_sns($mail_contents,$phone);
        }

        $query = "select * from tbl_quotation_master where tq_seq = {$seq} ";
        $data_quotation = _MQ($query);

        $query ="select * from tbl_member where tm_seq ={$data_quotation['tq_mseq']} ";
        $member_data = _MQ($query);
        
        @$mail_title_text = $config['quotation_type'][$data_quotation['tq_type']]."_".$member_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data_quotation['tq_regdate']);
        @$mail_title = '['.$mail_title_text.'] 실사 단계에서 계약 요청 단계로 변경되었습니다.';

        $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
		$ps = pdo_query($db,$query,array($data_client['tm_seq'],'계약 선택요청', $mail_contents,'U' ));

        $query = "SELECT * FROM tbl_manager_member where status <> 'N' and mm_email != '' ";
        $admin_list = _MQ_assoc($query);
        foreach($admin_list as $index => $val){
            $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
		    $ps = pdo_query($db,$query,array($val['mm_seq'],'계약 선택요청', $mail_contents,'A' ));
            $name = $val['mm_name'];
            $email = $val['mm_email'];
            sendmail_changeType($mail_title,$name,$email,$mail_title);

            $phone = $val['mm_phone'];
            if(!empty($phone)){
                curl_send_sns($mail_title,$phone);
            }
        }
        
    }else if($step == 6){

        $cancel_array = array();
        $reality_array = array();
        foreach($array_parter_reality as $key => $value){
            if ($value == $p_seq) {
                array_push($reality_array,$value);
            }else{
                array_push($cancel_array,$value);

            }
        }

        $cancel_array = array_filter($cancel_array);
        $tq_cancel_reality_pseq = implode(',',$cancel_array);
        $reality_array = array_filter($reality_array);
        $tq_reality_pseq = implode(',',$reality_array);
        $query =" update tbl_quotation_master set 
            tq_cancel_reality_pseq = '{$tq_cancel_reality_pseq}'  
            where tq_seq = {$seq}";
        _MQ_noreturn($query);

        //추가 문구 수정 메일링
        $query = "select * from tbl_quotation_master where tq_seq = {$seq} ";
        $data_quotation = _MQ($query);

        $query ="select * from tbl_member where tm_seq ={$data_quotation['tq_mseq']} ";
        $member_data = _MQ($query);
        
        @$mail_title_text = $config['quotation_type'][$data_quotation['tq_type']]."_".$member_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data_quotation['tq_regdate']);
        
        //계약 선택된 업체
        @$select_partner_name = "";
        foreach($reality_array as $index => $val){
            $query="SELECT * FROM tbl_member as tm 
            join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm.tm_refPartner=? ";
            $ps = pdo_query($db, $query, array($val));
            $data_parter = $ps->fetch(PDO::FETCH_ASSOC);
            $name = $data_parter['tp_name'];
            $email = $enc->decrypt($data_parter['tm_email']);
            @$mail_title = '[파라솔] 계약요청 결과';
            @$mail_contents = '축하 드립니다. ['.$mail_title_text.'] 프로젝트의 계약 파트너로 확정되셨습니다. 계약서를 작성하여 고객님께 제출해 주세요.';
            sendmail_changeType($mail_title,$name,$email,$mail_contents);
            $phone = $enc->decrypt($data_parter['tm_snsPhone']);
            curl_send_sns($mail_contents,$phone);
        }

        
        //계약 미선택된 업체
        foreach($cancel_array as $index => $val){
            $query="SELECT * FROM tbl_member as tm 
            join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm.tm_refPartner=? ";
            $ps = pdo_query($db, $query, array($val));
            $data_parter = $ps->fetch(PDO::FETCH_ASSOC);
            $name = $data_parter['tp_name'];
            $email = $enc->decrypt($data_parter['tm_email']);
            @$mail_title = '[파라솔] 계약요청 결과';
            @$mail_contents = '안내 드립니다. ['.$mail_title_text.']의 프로젝트의 계약 파트너로 선정되지 않으셨습니다. ['.$data_parter['tp_name'].']님이 더 좋은 기회를 얻으실 수 있도록 파라솔이 노력하겠습니다.';
            sendmail_changeType($mail_title,$name,$email,$mail_contents);
            $phone = $enc->decrypt($data_parter['tm_snsPhone']);
            curl_send_sns($mail_contents,$phone);
        }
        

        // $query="SELECT * FROM tbl_member WHERE tm_seq=? ";
        // $ps = pdo_query($db,$query,array($m_seq));
        // $data_client = $ps->fetch(PDO::FETCH_ASSOC);
        // $name = $data_client['tm_name'];
        // $email = $enc->decrypt($data_client['tm_email']);
        // $text = $data_client['tm_name']."님 계약을 진행해주세요.";
        // $title = '[파라솔] 계약요청';
        // sendmail_changeType($title,$name,$email,$text);

        // $query="SELECT * FROM tbl_member WHERE tm_refPartner=? ";
        // $ps = pdo_query($db,$query,array($p_seq));
        // $data_client = $ps->fetch(PDO::FETCH_ASSOC);
        // $name = $data_client['tm_name'];
        // $email = $enc->decrypt($data_client['tm_email']);
        // $text = $data_client['tm_name']."님 계약을 진행해주세요.";
        // $title = '[파라솔] 계약요청';
        // sendmail_changeType($title,$name,$email,$text);
    }else if($step == 7){
        $result['msg'] = '완료처리는 자동으로 처리됩니다.';
        echo json_encode($result);
        exit;
        // $query="SELECT * FROM tbl_member WHERE tm_seq=? ";
        // $ps = pdo_query($db,$query,array($m_seq));
        // $data_client = $ps->fetch(PDO::FETCH_ASSOC);
        // $name = $data_client['tm_name'];
        // $email = $enc->decrypt($data_client['tm_email']);
        // $text = $data_client['tm_name']."님 계약이 완료되었습니다.";
        // $title = '[파라솔] 계약완료';
        // sendmail_changeType($title,$name,$email,$text);

        // $query="SELECT * FROM tbl_member WHERE tm_refPartner=? ";
        // $ps = pdo_query($db,$query,array($p_seq));
        // $data_client = $ps->fetch(PDO::FETCH_ASSOC);
        // $name = $data_client['tm_name'];
        // $email = $enc->decrypt($data_client['tm_email']);
        // $text = $data_client['tm_name']."님 계약이 완료되었습니다.";
        // $title = '[파라솔] 계약완료';
        // sendmail_changeType($title,$name,$email,$text);
    }
}else if($data['tq_type'] == 2){
    //표준형
    if($step == 2){
        if(empty($data['tq_quotation_pseq'])){
            $result['msg'] = '매칭을 먼저 선택해주세요.';
            echo json_encode($result);
            exit;
        }

        // foreach($array_parter as $index => $val){
        //     $query="SELECT * FROM tbl_member as tm 
        //     join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm.tm_refPartner=? ";
        //     $ps = pdo_query($db, $query, array($val));
        //     $data_parter = $ps->fetch(PDO::FETCH_ASSOC);
        //     $text = $data_parter['tp_name']."님 견적 요청을 확인해주세요.";
        //     $title = '[파라솔] 견적요청';
        //     $name = $data_parter['tp_name'];
        //     $email = $enc->decrypt($data_parter['tm_email']);
        //     sendmail_changeType($title,$name,$email,$text);
        // }
    }else if($step == 5){
        $cancel_array = array();
        $quotation_array = array();
        foreach($array_parter as $key => $value){
            $query = "select * from tbl_real_rental where trr_tqseq = {$seq} and trr_partner_seq = {$value}";
            $check_qutation = _MQ($query);
            if(empty($check_qutation)){
                array_push($cancel_array,$value);

            }else{
                array_push($quotation_array,$value);
            }
        }
        $cancel_array = array_filter($cancel_array);
        $tq_cancel_quotation_pseq = implode(',',$cancel_array);
        $quotation_array = array_filter($quotation_array);
        $tq_quotation_pseq = implode(',',$quotation_array);
        $query =" update tbl_quotation_master set 
            tq_quotation_pseq = '{$tq_quotation_pseq}' , 
            tq_cancel_quotation_pseq = '{$tq_cancel_quotation_pseq}'  
            where tq_seq = {$seq}";
        _MQ_noreturn($query);
        
        //추가 문구 수정 메일링
        $query = "select * from tbl_quotation_master where tq_seq = {$seq} ";
        $data_quotation = _MQ($query);

        $query ="select * from tbl_member where tm_seq ='{$data_quotation['tq_mseq']}' ";
        $member_data = _MQ($query);

        @$select_partner_name = "";
        foreach($quotation_array as $index => $val){
            $query="SELECT * FROM tbl_member as tm 
            join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm.tm_refPartner=? ";
            $ps = pdo_query($db, $query, array($val));
            $data_parter = $ps->fetch(PDO::FETCH_ASSOC);
            if(count($quotation_array) == $index+1){
                $select_partner_name .= "[".$data_parter['tp_name']."]";
            }else{
                $select_partner_name .= "[".$data_parter['tp_name']."] , ";
            }
        }
        
        @$mail_title = '[파라솔] 견적이 도착했습니다';
        @$mail_contents = $select_partner_name.'로부터 견적이 도착했습니다. 확인 후 계약할 최종 파트너를 결정해주세요.';
        $name = $member_data['tm_name'];
        $email = $enc->decrypt($member_data['tm_email']);
        sendmail_changeType($mail_title,$name,$email,$mail_contents);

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
        $ps = pdo_query($db,$query,array($member_data['tm_seq'],'프로젝트 견적 도착', $mail_contents,'U' ));
        
        @$mail_title_text = $config['quotation_type'][$data_quotation['tq_type']]."_".$member_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data_quotation['tq_regdate']);
        @$mail_title = '[파라솔] 견적 단계에서 계약 요청 단계로 변경 되었습니다.';
        @$mail_contents = '['.$mail_title_text.'] 견적 단계에서 계약 요청 단계로 변경 되었습니다. ';

        
        $query = "SELECT * FROM tbl_manager_member where status <> 'N' and mm_email != '' ";
        $admin_list = _MQ_assoc($query);
        foreach($admin_list as $index => $val){
            $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
            $ps = pdo_query($db,$query,array($val['mm_seq'],'견적 단계에서 계약 요청 단계로 변경', $mail_contents,'A' ));

            $name = $val['mm_name'];
            $email = $val['mm_email'];
            sendmail_changeType($mail_title,$name,$email,$mail_contents);

            $phone = $val['mm_phone'];
            if(!empty($phone)){
                curl_send_sns($mail_contents,$phone);
            }
        }

    }else if($step == 6){

        $cancel_array = array();
        $quotation_array = array();
        foreach($array_parter as $key => $value){
            if ($value == $p_seq) {
                array_push($quotation_array,$value);
            }else{
                array_push($cancel_array,$value);

            }
        }

        $cancel_array = array_filter($cancel_array);
        $tq_cancel_quotation_pseq = implode(',',$cancel_array);
        $quotation_array = array_filter($quotation_array);
        $tq_quotation_pseq = implode(',',$quotation_array);
        $query =" update tbl_quotation_master set 
            tq_cancel_quotation_pseq = '{$tq_cancel_quotation_pseq}'  
            where tq_seq = {$seq}";
        _MQ_noreturn($query);

    }else if($step == 7){
        $result['msg'] = '완료처리는 자동으로 처리됩니다.';
        echo json_encode($result);
        exit;
        // $query="SELECT * FROM tbl_member WHERE tm_seq=? ";
        // $ps = pdo_query($db,$query,array($m_seq));
        // $data_client = $ps->fetch(PDO::FETCH_ASSOC);
        // $name = $data_client['tm_name'];
        // $email = $enc->decrypt($data_client['tm_email']);
        // $text = $data_client['tm_name']."님 계약이 완료되었습니다.";
        // $title = '[파라솔] 계약완료';
        // sendmail_changeType($title,$name,$email,$text);

        // $query="SELECT * FROM tbl_member WHERE tm_refPartner=? ";
        // $ps = pdo_query($db,$query,array($p_seq));
        // $data_client = $ps->fetch(PDO::FETCH_ASSOC);
        // $name = $data_client['tm_name'];
        // $email = $enc->decrypt($data_client['tm_email']);
        // $text = $data_client['tm_name']."님 계약이 완료되었습니다.";
        // $title = '[파라솔] 계약완료';
        // sendmail_changeType($title,$name,$email,$text);
    }
}

$query =" update tbl_quotation_master set 
            tq_step = {$step} , 
            step{$step}_date = now()
            where tq_seq = {$seq}";
_MQ_noreturn($query);

$query="INSERT INTO tbl_manage_log SET
                ml_mm_seq=?,
                ml_act_Type='".$mail_title_text." 프로젝트의 진행상태를 ".$config['tq_step'][$step]."(으)로 변경 ',
                ml_act_ip=?,
                ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

