<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/lib/common.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_model.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

$trc_construction_date = $trc_construction_date_year."-".$trc_construction_date_month."-".$trc_construction_date_day;
$trc_due_date = $trc_due_date_year."-".$trc_due_date_month."-".$trc_due_date_day;
$contract_date = $contract_date_year."-".$contract_date_month."-".$contract_date_day;


    $set_query = "
trc_tqseq = '{$tq_seq}',
trc_title = '{$trc_title}',
trc_place = '{$trc_place}',
trc_construction_date = '{$trc_construction_date}',
trc_due_date = '{$trc_due_date}',
trc_supply_price = '{$trc_supply_price}',
trc_vat = '{$trc_vat}',
trc_total = '{$trc_total}',
trc_prepayment_per = '{$trc_prepayment_per}',
trc_prepayment = '{$trc_prepayment}',
trc_perpayment_date = '{$trc_perpayment_date}',
trc_balance_per = '{$trc_balance_per}',
trc_balance = '{$trc_balance}',
trc_balance_date = '{$trc_balance_date}',
trc_special_agreement = '{$trc_special_agreement}',
contract_date = '{$contract_date}',
order_address = '{$order_address}',
order_reciprocal = '{$order_reciprocal}',
order_name = '{$order_name}',
supply_address = '{$supply_address}',
supply_reciprocal = '{$supply_reciprocal}',
supply_name = '{$supply_name}', 
trc_mseq = {$_SESSION['tm_seq']},          
regdate = now()
";


    $query = "select * from tbl_rental_contract_temp where trc_tqseq = '{$tq_seq}' and trc_mseq = {$_SESSION['tm_seq']}";
    $data = _MQ($query);
    if(empty($data)){
        $query = "insert tbl_rental_contract_temp set 
           {$set_query}";
        _MQ_noreturn($query);
    }else{
        $query = "update tbl_rental_contract_temp set 
            {$set_query}
            where trc_tqseq = {$tq_seq} and trc_mseq = {$_SESSION['tm_seq']}";
        _MQ_noreturn($query);
    }

if($_SESSION['member_info']['tm_type']=='C'){

    $query = "update tbl_quotation_master set 
            tq_mtemp = 'Y'
            where tq_seq = {$tq_seq}";
    _MQ_noreturn($query);
}else{

    $query = "update tbl_quotation_master set 
            tq_ptemp = 'Y'
            where tq_seq = {$tq_seq}";
    _MQ_noreturn($query);
}

$_SESSION['tq_seq']  = $tq_seq;
$result = array(
    'code'=> true,
    'type'=> 'save',
    'alert_msg'=> 2,
    'msg' => '임시 저장이 완료되었습니다.',
    'tq_seq'=> $tq_seq
);
echo json_encode($result);
?>