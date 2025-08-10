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


if($type =='customer'){
    $query = "select * from tbl_contract_temp where tc_tqseq = '{$tq_seq}' and tc_mseq = {$_SESSION['tm_seq']}";
    $data = _MQ($query);
    if(empty($data['tc_title'])){
        $result['msg'] = '공사명은 필수입력입니다.';
        echo json_encode($result);
        exit;
    }

    $set_query = "
tc_title ='{$data['tc_title']}',
tc_tqseq ='{$tq_seq}',
tc_place ='{$data['tc_place']}',
tc_construction_date ='{$data['tc_construction_date']}',
tc_due_date ='{$data['tc_due_date']}',
tc_supply_price ='{$data['tc_supply_price']}',
tc_labor_price ='{$data['tc_labor_price']}',
tc_vat ='{$data['tc_vat']}',
tc_total ='{$data['tc_total']}',
tc_prepayment_per ='{$data['tc_prepayment_per']}',
tc_prepayment ='{$data['tc_prepayment']}',
tc_perpayment_date ='{$data['tc_perpayment_date']}',
tc_partprice_per ='{$data['tc_partprice_per']}',
tc_partprice ='{$data['tc_partprice']}',
tc_partprice_date ='{$data['tc_partprice_date']}',
tc_partprice_cnt ='{$data['tc_partprice_cnt']}',
tc_balance_per ='{$data['tc_balance_per']}',
tc_balance ='{$data['tc_balance']}',
tc_balance_date ='{$data['tc_balance_date']}',
tc_fulfillment_price ='{$data['tc_fulfillment_price']}',
tc_fulfillment_per ='{$data['tc_fulfillment_per']}',
tc_defect_repair_per ='{$data['tc_defect_repair_per']}',
tc_defect_repair_price ='{$data['tc_defect_repair_price']}',
tc_defect_repair_security ='{$data['tc_defect_repair_security']}',
tc_retarded_prize_rate ='{$data['tc_retarded_prize_rate']}',
tc_payment_material_cnt ='{$data['tc_payment_material_cnt']}',
tc_provision_per ='{$data['tc_provision_per']}',
tc_special_agreement ='{$data['tc_special_agreement']}',
contract_date ='{$data['contract_date']}',
order_address ='{$data['order_address']}',
order_reciprocal ='{$data['order_reciprocal']}',
order_name ='{$data['order_name']}',
supply_address ='{$data['supply_address']}',
supply_reciprocal ='{$data['supply_reciprocal']}',
supply_name ='{$data['supply_name']}',
regdate = now()";

}else {

    if(empty($tc_title)){
        $result['msg'] = '공사명은 필수입력입니다.';
        echo json_encode($result);
        exit;
    }


    $tc_construction_date = $tc_construction_date_year . "-" . $tc_construction_date_month . "-" . $tc_construction_date_day;
    $tc_due_date = $tc_due_date_year . "-" . $tc_due_date_month . "-" . $tc_due_date_day;
    $contract_date = $contract_date_year . "-" . $contract_date_month . "-" . $contract_date_day;

    $set_query = "
tc_title ='{$tc_title}',
tc_tqseq ='{$tq_seq}',
tc_place ='{$tc_place}',
tc_construction_date ='{$tc_construction_date}',
tc_due_date ='{$tc_due_date}',
tc_supply_price ='{$tc_supply_price}',
tc_labor_price ='{$tc_labor_price}',
tc_vat ='{$tc_vat}',
tc_total ='{$tc_total}',
tc_prepayment_per ='{$tc_prepayment_per}',
tc_prepayment ='{$tc_prepayment}',
tc_perpayment_date ='{$tc_perpayment_date}',
tc_partprice_per ='{$tc_partprice_per}',
tc_partprice ='{$tc_partprice}',
tc_partprice_date ='{$tc_partprice_date}',
tc_partprice_cnt ='{$tc_partprice_cnt}',
tc_balance_per ='{$tc_balance_per}',
tc_balance ='{$tc_balance}',
tc_balance_date ='{$tc_balance_date}',
tc_fulfillment_price ='{$tc_fulfillment_price}',
tc_fulfillment_per ='{$tc_fulfillment_per}',
tc_defect_repair_per ='{$tc_defect_repair_per}',
tc_defect_repair_price ='{$tc_defect_repair_price}',
tc_defect_repair_security ='{$tc_defect_repair_security}',
tc_retarded_prize_rate ='{$tc_retarded_prize_rate}',
tc_payment_material_cnt ='{$tc_payment_material_cnt}',
tc_provision_per ='{$tc_provision_per}',
tc_special_agreement ='{$tc_special_agreement}',
contract_date ='{$contract_date}',
order_address ='{$order_address}',
order_reciprocal ='{$order_reciprocal}',
order_name ='{$order_name}',
supply_address ='{$supply_address}',
supply_reciprocal ='{$supply_reciprocal}',
supply_name ='{$supply_name}',
regdate = now()";

}
    $query = "select * from tbl_contract where tc_tqseq = '{$tq_seq}'";
    $data = _MQ($query);
    if(empty($data)){
        $query = "insert tbl_contract set 
           {$set_query}";
        _MQ_noreturn($query);
    }else{
        $query = "update tbl_contract set 
            {$set_query}
            where tc_tqseq = {$tq_seq}";
        _MQ_noreturn($query);
    }


    if($_SESSION['member_info']['tm_type']=='C'){
        $query = "select *,tm2.tm_email as email , tm.tm_name as name from tbl_quotation_master tqm 
        join tbl_member tm on tqm.tq_mseq = tm.tm_seq
        join tbl_member tm2 on tqm.tq_pseq = tm2.tm_refPartner
        where tq_seq = {$tq_seq}";
        $data = _MQ($query);
        if(empty($data)){
            echo json_encode($result);
            exit;
        }

        //메일링
        $query = "select * from tbl_quotation_master where tq_seq = {$tq_seq} ";
        $data = _MQ($query);

        $query ="select * from tbl_member where tm_seq ={$data['tq_mseq']} ";
        $client_data = _MQ($query);

        $query="SELECT * FROM tbl_member as tm 
        join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm_refPartner ='{$data['tq_pseq']}' ";
        $partner_data = _MQ($query);

        @$mail_title_text = $config['quotation_type'][$data['tq_type']]."_".$client_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data['tq_regdate']);
        if($btntype=="resave"){
            //재검토
            //파트너한테
            @$mail_title = '['.$mail_title_text.'] 프로젝트의 계약서(갑지) 재검토';
            @$mail_text = '['.$client_data['tm_name'].']님이 '.'['.$mail_title_text.'] 프로젝트의 계약서 재검토를 요청하였습니다. 확인 후 검토 진행해 주세요.';
            $email = $enc->decrypt($partner_data['tm_email']);
            $name = $partner_data['tp_name'];
            // echo('<pre>');print_r($email);echo('</pre>');exit;
            sendmail_changeType($mail_title,$name,$email,$mail_text);

            $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
		    $ps = pdo_query($db,$query,array($partner_data['tm_seq'],'계약서(갑지) 재검토', $mail_text,'U' ));

            $phone = $enc->decrypt($partner_data['tm_snsPhone']);
            curl_send_sns($mail_text,$phone);
            
            //관리자한테
            @$mail_text = '['.$client_data['tm_name'].']님이 '.'['.$mail_title_text.'] 프로젝트의 계약서 재검토를 요청하였습니다.';
            $query = "SELECT * FROM tbl_manager_member where status <> 'N' and mm_email != '' ";
            $admin_list = _MQ_assoc($query);
            foreach($admin_list as $index => $val){
                $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
    		    $ps = pdo_query($db,$query,array($val['mm_seq'],'계약서(갑지) 재검토', $mail_text,'A' ));

                $name = $val['mm_name'];
                $email = $val['mm_email'];
                sendmail_changeType($mail_title,$name,$email,$mail_text);

                $phone = $val['mm_phone'];
                if(!empty($phone)){
                    curl_send_sns($mail_text,$phone);
                }
            }
        }
        
        $query = "update tbl_quotation_master set 
            tq_mcomplete = 'N',
            tq_pcomplete = 'N',
            tq_write_auth = 'P',
            tq_ptemp = 'N',
            tq_mtemp = 'N',
            tq_wirte_step = '2'
            where tq_seq = {$tq_seq}";
        _MQ_noreturn($query);
    }else{
        $query = "select *,tm.tm_email as email , tm.tm_name as name from tbl_quotation_master tqm 
        join tbl_member tm on tqm.tq_mseq = tm.tm_seq
        join tbl_member tm2 on tqm.tq_pseq = tm2.tm_refPartner
        where tq_seq = {$tq_seq}";
        $data = _MQ($query);
        if(empty($data)){
            echo json_encode($result);
            exit;
        }
        
        //메일링
        $query = "select * from tbl_quotation_master where tq_seq = {$tq_seq} ";
        $data = _MQ($query);

        $query ="select * from tbl_member where tm_seq ={$data['tq_mseq']} ";
        $client_data = _MQ($query);

        $query="SELECT * FROM tbl_member as tm 
        join tbl_partner as tp on tm.tm_refPartner=tp.tp_seq WHERE tm.tm_seq ='{$_SESSION['tm_seq']}' ";
        $partner_data = _MQ($query);

        @$mail_title_text = $config['quotation_type'][$data['tq_type']]."_".$client_data['tm_name']."_".preg_replace("/[^0-9]*/s", "", $data['tq_regdate']);
        if($btntype=="resave"){
            //재검토
            //고객한테
            @$mail_title = '['.$mail_title_text.'] 프로젝트의 계약서(갑지) 재검토';
            @$mail_text = '['.$partner_data['tp_name'].']로부터 '.'['.$mail_title_text.'] 프로젝트의 계약서 재검토를 요청하였습니다. 확인 후 검토 진행해 주세요.';
            $email = $enc->decrypt($client_data['tm_email']);
            $name= $client_data['tm_name'];
            sendmail_changeType($mail_title,$name,$email,$mail_text);

            $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
		    $ps = pdo_query($db,$query,array($client_data['tm_seq'],'계약서(갑지) 재검토', $mail_text,'U' ));

            $phone = $enc->decrypt($client_data['tm_phone']);
            if(!empty($phone)){
                curl_send_sns($mail_text,$phone);
            }
            
            //관리자한테
            @$mail_text = '['.$partner_data['tp_name'].']로부터 '.'['.$mail_title_text.'] 프로젝트의 계약서 재검토를 요청하였습니다.';
            $query = "SELECT * FROM tbl_manager_member where status <> 'N' and mm_email != '' ";
            $admin_list = _MQ_assoc($query);
            foreach($admin_list as $index => $val){
                $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
		        $ps = pdo_query($db,$query,array($val['mm_seq'],'계약서(갑지) 재검토', $mail_text,'A' ));   

                $name = $val['mm_name'];
                $email = $val['mm_email'];
                sendmail_changeType($mail_title,$name,$email,$mail_text);

                $phone = $val['mm_phone'];
                if(!empty($phone)){
                    curl_send_sns($mail_text,$phone);
                }
            }
        }else{
            //제출
            //고객한테
            
            @$mail_title = '['.$mail_title_text.'] 프로젝트의 계약서(갑지) 제출';
            @$mail_text = '['.$partner_data['tp_name'].']로부터 '.'['.$mail_title_text.'] 프로젝트의 계약서가 제출 되었습니다. 계약 조건을 확인해 주세요.';
            $email = $enc->decrypt($client_data['tm_email']);
            $name= $client_data['tm_name'];
            sendmail_changeType($mail_title,$name,$email,$mail_text);

            $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
		    $ps = pdo_query($db,$query,array($client_data['tm_seq'],'계약서(갑지) 제출', $mail_text,'U' ));

            $phone = $enc->decrypt($client_data['tm_phone']);
            if(!empty($phone)){
                curl_send_sns($mail_text,$phone);
            }
            
            //관리자한테
            @$mail_text = '['.$partner_data['tp_name'].']로부터 '.'['.$mail_title_text.']의 계약서가 제출 되었습니다.';
            $query = "SELECT * FROM tbl_manager_member where status <> 'N' and mm_email != '' ";
            $admin_list = _MQ_assoc($query);
            foreach($admin_list as $index => $val){
                $query="INSERT INTO tbl_mail_log SET
					ml_tm_seq=?,
					ml_type=?,
					ml_content=?,
                    ml_userType=?,
					ml_regdate=now()";
    		    $ps = pdo_query($db,$query,array($val['mm_seq'],'계약서(갑지) 제출', $mail_text,'A' ));

                $name = $val['mm_name'];
                $email = $val['mm_email'];
                sendmail_changeType($mail_title,$name,$email,$mail_text);

                $phone = $val['mm_phone'];
                if(!empty($phone)){
                    curl_send_sns($mail_text,$phone);
                }
            }
        }

        $query = "update tbl_quotation_master set 
            tq_mcomplete = 'N',
            tq_pcomplete = 'N',
            tq_write_auth = 'C',
            tq_ptemp = 'N',
            tq_mtemp = 'N',
            tq_wirte_step = '2'
            where tq_seq = {$tq_seq}";
        _MQ_noreturn($query);
    }

$_SESSION['tq_seq'] = $tq_seq;
$result = array(
    'code'=> true,
    'type'=> 'save',
    'msg' => '성공적으로 완료되었습니다.',
    'tq_seq'=> $tq_seq
);
echo json_encode($result);

?>