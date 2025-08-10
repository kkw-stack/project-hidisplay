<?php

include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_model.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value; 
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

    $tc_construction_date = $tc_construction_date_year."-".$tc_construction_date_month."-".$tc_construction_date_day;
    $tc_due_date = $tc_due_date_year."-".$tc_due_date_month."-".$tc_due_date_day;
    $contract_date = $contract_date_year."-".$contract_date_month."-".$contract_date_day;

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
tc_mseq = {$_SESSION['tm_seq']},       
regdate = now()";

$query = "select * from tbl_contract_temp where tc_tqseq = '{$tq_seq}' and tc_mseq = {$_SESSION['tm_seq']}";
$data = _MQ($query);
if(empty($data)){
    $query = "insert tbl_contract_temp set 
           {$set_query}";
    _MQ_noreturn($query);
}else{
    $query = "update tbl_contract_temp set 
            {$set_query}
            where tc_tqseq = {$tq_seq} and tc_mseq = {$_SESSION['tm_seq']}";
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


$_SESSION['tq_seq'] = $tq_seq;
$result = array(
    'code'=> true,
    'type'=> 'save',
    'alert_msg'=> 2,
    'msg' => '임시 저장이 완료되었습니다.',
    'tq_seq'=> $tq_seq
);
echo json_encode($result);

?>