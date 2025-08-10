<?
header("Content-Type: text/html; charset=UTF-8");
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
// echo('<pre>');print_r($_SERVER);echo('</pre>');

@$tm_seq = $_SESSION['tm_seq'];
if (empty($tm_seq)) {
    exit;
};

$tq_seq = $_REQUEST['tq_seq']?$_REQUEST['tq_seq']:$_SESSION['tq_seq'];
$query ="select * from tbl_contract where tc_tqseq = {$tq_seq}";
$data = _MQ($query);
$query ="select * from tbl_quotation_master where tq_seq = {$tq_seq}";
$master_data = _MQ($query);


$query2 ="select * from tbl_receipt_step1 st1 join tbl_receipt_step2 st2 on tr1_tqseq=tr2_tqseq where tr1_tqseq = {$tq_seq}";
$data2 = _MQ($query2);

 $checks = false;
 if($_SESSION['member_info']['tm_type'] =='P'){
     if(!empty($tq_seq)){
         $query ="select * from tbl_quotation_master where tq_seq = {$tq_seq} and (tq_pseq = {$_SESSION['member_info']['tm_refPartner']} or FIND_IN_SET('{$_SESSION['member_info']['tm_refPartner']}',tq_quotation_pseq) )";
         $check_page = _MQ($query);
         if(empty($check_page)){
             $checks = true;
         }
     }
 }else{
     if(!empty($tq_seq)){
         $query ="select * from tbl_quotation_master where tq_seq = {$tq_seq} and tq_mseq = {$_SESSION['tm_seq']}";
         $check_page = _MQ($query);
         if(empty($check_page)){
             $checks = true;
         }
     }
 }

 if($checks){
	exit;
 }

$query ="select * from (
          (select tsa.*,tm_profile as img from tbl_special_agreement tsa join tbl_member tm on tsa.tsa_mseq = tm.tm_seq  where tsa_tqseq = {$tq_seq} and tsa_type = 'C')
           union
          (select tsa.*,tp_logo as img from tbl_special_agreement tsa join tbl_partner tm on tsa.tsa_pseq = tm.tp_seq  where tsa_tqseq = {$tq_seq} and tsa_type = 'P')
           ) as T order by tsa_regdate desc";
$list = _MQ_assoc($query);

?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <link rel="shortcut icon" type="image/x-icon" href="/@resource/favi(64x64).png" />
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no" />
    <meta name="format-detection" content="telephone=no">


	<title>파라솔 |  도급계약서</title>
	 <link type="text/css" href="/@resource/css/parasol.css?t=202108021020" rel="stylesheet" />
	 <script src="/@resource/js/lib/jquery-3.2.1.min.js"></script>
	 <script src="/@resource/js/jQuery.print.js"></script>
	 <style type="text/css" media="print">
		@page {
			size: auto;  /* auto is the initial value */
			margin: 15mm 9mm;  /* this affects the margin in the printer settings */
            /* padding: 30px 60px 0 60px; */
		}
        .contract-form-wrap .input-wrap .input-text{background-color:#fafafa;}
		.contract-form-wrap .field .insert .textarea{background-color:#fafafa;}
		.content-primary {padding-top: 0;}
        .title-wrap,#page_print_2 {border: 1px solid #333; padding: 0 10px 10px 10px;}
		#page_print_area .contract-form-wrap {margin-top: 0;}
		#page_print_area .field {padding-top: 16px; min-height: auto;}
		#page_print_area .field > .insert {margin-top: 0;}
		#page_print_area .field-wrap .h3 {margin-top: 0; font-size: 1.8rem;}
		#page_print_area .title-wrap .text {padding-top: 0;}
		#page_print_area .contract-form-wrap .field-line .field {padding-right: 2.5px; padding-left: 2.5px;}
		#page_print_area .contract-form-wrap .field-line .field:first-child {padding-right: 5px; padding-left: 0;}
		#page_print_area .contract-form-wrap .field-line .field:last-child {padding-left: 5px; padding-right: 0;}
		#page_print_area .contract-form-wrap .field-wrapper {margin-top: 0;}
		#page_print_area .contract-form-wrap .field-wrapper .h3 {margin-top: 0;}
		#page_print_area .contract-form-wrap .field-wrapper .field-wrap.left,
		#page_print_area .contract-form-wrap .field-wrapper .field-wrap.right {margin-top: 10px;}
		#page_print_2{page-break-before:always;}
        
	</style>

	 <style>
	 	/* .content-primary{padding: 30px 60px 0 60px;}
		.content-primary .primary-wrap{max-width:980px}
		.content-primary .primary-wrap{margin:0px;}
		.contract-form-wrap .input-wrap .input-text{background-color:#fafafa;}
		.contract-form-wrap .field .insert .textarea{background-color:#fafafa;}
		#page_print_area{padding-left:20px;padding-right:20px;}

		.contract-form-wrap .field-line .field:last-child{padding-left:0px;}
		.contract-form-wrap{margin-top:2.1rem;}
		.field{padding-top:0.2rem;}
		.field > .insert{margin-top:0.8rem;}
		.field-line{margin-top:0.3rem;}
		.contract-form-wrap .field-wrap .label{font-size:1.3rem;}
		.contract-form-wrap .field-wrap .h3{font-size:1.3rem;}
		.contract-form-wrap .input-wrap.with-text .input-text{padding-top:8px !important;}
		.contract-form-wrap .input-wrap.with-text{background-color:#fafafa;} */
	 </style>
	 <script>
	 $(document).ready(function(){
		$('#page_print_area').print({
			globalStyles: true,
        	mediaPrint: false,
        	stylesheet: null,
        	noPrintSelector:".no-print",
        	iframe: true,
        	append: null,
        	prepend: null,
        	manuallyCopyFormValues: true,
        	deferred: $.Deferred(),
        	timeout: 750,
        	title: null,
        	doctype: '<!doctype html>'
		});
	 });
	 </script>
<head>
<body>
	 <div class="content-primary">
            <div class="primary-wrap" id="page_print_area">
				 <div class="title-wrap">
								 <div  id="page_print_1">
                                     <h3 class="h3" style="text-align:center;margin-bottom:20px;">도급 계약서</h3>
									 <hr>
                                       <!--
										<button type="button" class="btn open-pop" pop-target="#popupFileUpload"><i
                                                class="ico upload" title="업로드"></i></button> -->
                                    </div>
                                    <div class="contract-form-wrap">
                                        <div class="field-wrap">
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">공사명</span>
                                                    <div class="insert">
                                                        <div class="input-wrap">
                                                            <input type="text" class="input-text small" name="tc_title" value="<?=$data['tc_title']?>"
                                                                   placeholder="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">공사장소</span>
                                                    <div class="insert">
                                                        <div class="input-wrap">
                                                            <input type="text" class="input-text small" name="tc_place"  value="<?= empty($data['tc_place'])||$data['tc_place']==''?$enc->decrypt($data2['tr1_address']):$data['tc_place'] ?>" placeholder="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field-wrap">
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">공사 착공일</span>
                                                    <div class="insert multi">
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r" name="tc_construction_date_year" value="<?=substr($data['tc_construction_date'],0,4)?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="4">
                                                            <span class="text">년</span>
                                                        </div>
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r" name="tc_construction_date_month" value="<?=substr($data['tc_construction_date'],5,2)?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="2">
                                                            <span class="text">월</span>
                                                        </div>
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r" name="tc_construction_date_day" value="<?=substr($data['tc_construction_date'],8,2)?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="2">
                                                            <span class="text">일</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">공사 준공(예정)일</span>
                                                    <div class="insert multi">
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r" name="tc_due_date_year" value="<?=substr($data['tc_due_date'],0,4)?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="4">
                                                            <span class="text">년</span>
                                                        </div>
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r" name="tc_due_date_month" value="<?=substr($data['tc_due_date'],5,2)?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="2">
                                                            <span class="text">월</span>
                                                        </div>
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r" name="tc_due_date_day" value="<?=substr($data['tc_due_date'],8,2)?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="2">
                                                            <span class="text">일</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field-wrap">
                                            <h3 class="h3">계약금액</h3>
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">공급가액</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_supply_price" value="<?=number_format($data['tc_supply_price'])?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <div class="field">
                                                    <span class="label">노무비</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="number" class="input-text small ta-r" name="tc_labor_price" value="<?=number_format($data['tc_labor_price'])?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <div class="field">
                                                    <span class="label">부가가치세</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_vat" value="<?=number_format($data['tc_vat'])?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">총액</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_total" value="<?=number_format($data['tc_total'])?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
											<div class="field">
												<span class="label">노무비</span>
												<div class="insert">
													<div class="input-wrap with-text">
														<span class="title">￦</span>
														<input type="text" class="input-text small ta-r" name="tc_labor_price" value="<?=number_format($data['tc_labor_price'])?>"
															   oninput="maxLengthCheck(this)" maxlength="10">
													</div>
												</div>
											</div>
                                            <p class="sub-info" style="font-size:12px;">정보통신공사법 제71조의 2에 의하여 노임부분은 압류할 수 없으므로 추후 공사대금이
                                                압류될 경우 압류금지 부분에 대하여 명확하게 하기 위함.</p>
                                        </div>
                                        <div class="field-wrap">
                                            <h3 class="h3">대금지급방법</h3>
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">선급금</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r" name="tc_prepayment_per" value="<?=$data['tc_prepayment_per']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_prepayment" value="<?=number_format($data['tc_prepayment'])?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <div class="insert">
                                                        <div class="input-wrap with-text large">
                                                            <span class="title">계약체결 후</span>
                                                            <input type="number" class="input-text small ta-r" name="tc_perpayment_date" value="<?=$data['tc_perpayment_date']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">일 이내 지급</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">기성부분금</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r" name="tc_partprice_per" value="<?=$data['tc_partprice_per']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_partprice" value="<?=number_format($data['tc_partprice'])?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <div class="insert multi text">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">공사진행 중</span>
                                                            <input type="number" class="input-text small ta-r" name="tc_partprice_date" value="<?=$data['tc_partprice_date']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                        <div class="input-wrap with-text">
                                                            <span class="title">일마다(</span>
                                                            <input type="number" class="input-text small ta-r" name="tc_partprice_cnt" value="<?=$data['tc_partprice_cnt']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">회)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">잔금</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r" name="tc_balance_per" value="<?=$data['tc_balance_per']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_balance" value="<?=number_format($data['tc_balance'])?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <div class="insert">
                                                        <div class="input-wrap with-text large">
                                                            <span class="title">공사완료 또는 준공 후</span>
                                                            <input type="number" class="input-text small ta-r" name="tc_balance_date" value="<?=$data['tc_balance_date']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">일 이내 지급</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field-wrap">
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">계약이행보증금</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_fulfillment_price" value="<?=number_format($data['tc_fulfillment_price'])?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">계약금액의</span>
                                                            <input type="number" class="input-text small ta-r" name="tc_fulfillment_per" value="<?=$data['tc_fulfillment_per']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field-wrap">
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">하자보수보증금율</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_defect_repair_price" value="<?=number_format($data['tc_defect_repair_price'])?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">계약금액의</span>
                                                            <input type="number" class="input-text small ta-r" name="tc_defect_repair_per" value="<?=$data['tc_defect_repair_per']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="field-wrap">
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">하자담보책임기간</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">준공일로부터</span>
                                                            <input type="number" class="input-text small ta-r" name="tc_defect_repair_security" value="<?=$data['tc_defect_repair_security']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">년</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">지체상금율</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">매 지체일수마다 계약금액의</span>
                                                            <input type="number" class="input-text small ta-r" name="tc_retarded_prize_rate" value="<?=$data['tc_retarded_prize_rate']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field-wrap">
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">지급자재의 품목 및 수량</span>
                                                    <div class="insert">
                                                        <div class="input-wrap">
                                                            <textarea style="height: 150px;" type="text" class="textarea" name="tc_payment_material_cnt" ><?=$data['tc_payment_material_cnt']?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field" style="align-self: center;">
                                                    <span class="label">대가지급 지연 이자율</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r" name="tc_provision_per" value="<?=$data['tc_provision_per']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                            <span class="text">%</span>
                                                        </div>
                                                    </div>
                                                    <span class="label" style="margin-top: 4.25rem;">기타 특약사항</span>
                                                    <div class="insert">
                                                        <div class="input-wrap">
                                                            <textarea style="height: 150px;" type="text" class="textarea" name="tc_special_agreement" ><?=$data['tc_special_agreement']?></textarea>
                                                            <!-- <input type="text" style="height: 200px;"  class="input-text small" name="tc_special_agreement"  value="<?=$data['tc_special_agreement']?>"> -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="field-wrap">
                                            <div class="field">
                                                <span class="label">기타 특약사항</span>
                                                <div class="insert">
                                                    <div class="input-wrap">
                                                        <input type="text" class="input-text small" name="tc_special_agreement"  value="<?=$data['tc_special_agreement']?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                        <p class="sub-info">위 내용을 발주자와 수급인이 협의하여 계약을 체결하고 신의에 따라 성실히 계약상의 의무를 이행할 것을 확약하며,이 계약의 증거로서 계약문서를 2통 작성하여 각 1통씩 보관한다.</p>
                                        <div class="field-wrapper">
                                            <div class="field-wrap right">
                                                <div class="field">
                                                    <div class="insert multi">
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r"
                                                                   oninput="maxLengthCheck(this)" maxlength="4" name="contract_date_year" value="<?=substr($data['contract_date'],0,4)?>">
                                                            <span class="text">년</span>
                                                        </div>
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r"
                                                                   oninput="maxLengthCheck(this)" maxlength="2" name="contract_date_month" value="<?=substr($data['contract_date'],5,2)?>">
                                                            <span class="text">월</span>
                                                        </div>
                                                        <div class="input-wrap with-text">
                                                            <input type="number" class="input-text small ta-r"
                                                                   oninput="maxLengthCheck(this)" maxlength="2" name="contract_date_day" value="<?=substr($data['contract_date'],8,2)?>">
                                                            <span class="text">일</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field-wrapper">
                                            <div class="field-wrap left">
                                                <h3 class="h3">발주자</h3>
                                                <div class="field">
                                                    <span class="label">주소</span>
                                                    <div class="insert">
                                                        <div class="input-wrap">
                                                            <input type="text" class="input-text small" name="order_address"  value="<?=$data['order_address']?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">상호</span>
                                                    <div class="insert">
                                                        <div class="input-wrap">
                                                            <input type="text" class="input-text small" name="order_reciprocal"  value="<?=$data['order_reciprocal']?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">대표자</span>
                                                    <div class="insert">
                                                          <div class="input-wrap with-text">
                                                            <input type="text" class="input-text small" name="order_name"  value="<?=$data['order_name']?>">
															 <span class="text"> (인)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="field-wrap right">
                                                <h3 class="h3">수급인</h3>
                                                <div class="field">
                                                    <span class="label">주소</span>
                                                    <div class="insert">
                                                        <div class="input-wrap">
                                                            <input type="text" class="input-text small" name="supply_address"  value="<?=$data['supply_address']?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">상호</span>
                                                    <div class="insert">
                                                        <div class="input-wrap">
                                                            <input type="text" class="input-text small" name="supply_reciprocal"  value="<?=$data['supply_reciprocal']?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">대표자</span>
                                                    <div class="insert">
                                                         <div class="input-wrap with-text">
                                                            <input type="text" class="input-text small" name="supply_name"  value="<?=$data['supply_name']?>">
															 <span class="text"> (인)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
									</div>
								</div>
									<div id="page_print_2">
											<h3 class="h3" style="margin-top:20px;"><br/> 정보통신공사 표준 도급 계약서 (을지) </h3>
											<p style="margin-top: 20px;">
제1조(총칙) 이 계약은 정보통신공사업법에 따라 발주자가 법 제4조에 따른 정보 통신 공사업을 등록한 자에게 도급한 정보통신공사 업무수행에 필요한 상호간의 권리와 의무 등을 정함을 목적으로 하며, 발주자와 수급인은 대등한 입장에서 서로 협력하여 신의에 따라 성실히 계약을 이행한다.
<br><br>
제2조(보증인) 이 계약에 보증인을 세우는 경우에 이 보증인은 당사자의 계약 불이행으로 인한 손해에 대하여 당사자와 연대하여 책임을 진다.
<br><br>
제3조(공사감독원)<br>
&nbsp;&nbsp;①발주자는 자신을 대리하여 다음 각 호의 사항을 행하는 자(이하 “공사감독원”이라 한다)를 선임할 수 있다.<br>
&nbsp;&nbsp;1. 시공일반에 대하여 감독하고 입회하는 일<br>
&nbsp;&nbsp;2. 공사의 재료와 시공에 대한 검사 또는 시험에 입회하는 일<br>
&nbsp;&nbsp;3. 공사의 기성부분 검사, 준공검사 또는 공사목적물의 인도에 입회하는 일<br>
&nbsp;&nbsp;4. 기타 공사감독에 관하여 발주자가 위임하는 일<br>
&nbsp;&nbsp;②발주자는 제1항의 규정에 의하여 공사감독원을 선임한 때에는 그 사실을 즉시 수급인에게에게 통지하여야 한다.<br>
&nbsp;&nbsp;③수급인은 공사감독원의 감독 또는 지시사항이 공사수행에 현저히 부당하다고 인정할 때에는 발주자에게 그 사유를 명시하여 필요한 조치를 요구할 수 있다.<br><br>

&nbsp;"공사의 규모가 일정규모 이상일 경우에는 대부분 발주자가 직접 나서는 것이 아니라 공사감독원이 발주자를 대리하여 공사에 대한 전반적인 감독을 하게 되므로 공사 감독원의 권한의 범위 및 수급인과의 관계를 정하는 것이 바람직함"
 <br><br>
제4조(현장대리인의 배치)<br>
&nbsp;&nbsp;①수급인은 착공전에 정보통신공사업법령에서 정한 바에 따라 당해 공사의 주된 공종에 상응하는 정보통신기술자를 현장에 배치하고, 현장대리 인으로 선임한 후 발주자에게 통지하여야 하며, 현장대리인의 변동이 생긴 경우에도 즉시 발주자에게 통지하여야 한다.<br>
&nbsp;&nbsp;②제1항의 현장대리인은 법령의 규정 또는 발주자가 동의한 경우를 제외하고는 현장에 상주하여 시공에 관한 일체의 사항에 대하여 수급인을 대리하며 도급받은 공사의 시공관리 기타 기술상의 관리를 담당한다.<br><br>
  
&nbsp;"정보통신공사업법 제33조에 의하여 정보통신기술자를 현장에 배치하고 발주자에게 통지하여야 함"
<br><br>
제5조(선금)<br>
&nbsp;&nbsp;①발주자는 선금을 지급한 경우 수급인은 이를 계약목적 외에 사용할 수 없으며, 노임지급 및 자재확보에 우선 사용하여야 한다.<br>
&nbsp;&nbsp;②선금은 기성부분의 대가를 지급할 때마다 다음과 같은 방법으로 정산한다. 선금 정산액 = 선금액 ×기성부분의 대가/계약금액
<br><br>
제6조(재료의 검사 등)<br>
&nbsp;&nbsp;①공사에 사용할 재료중에서 발주자가 품목을 지정하여 검사를 요구하는 경우에는 수급인은 사용전에 발주자의 검사를 받아야 하며, 설계도서와 상이하거나 품질이 저하되어 불합격된 재료는 발주자와 협의하여 다시 검사를 받아야한다.<br>
&nbsp;&nbsp;②수급인은 재료의 검사에 소요되는 비용을 부담하여야 하며, 검사 또는 재검사 등을 이유로 계약기간의 연장을 요구할 수 없다.<br>
&nbsp;&nbsp;③공사에 사용하는 재료 중 조립 또는 시험을 요하는 것은 발주자의 요구가 있을 경우 발주자의 입회하에 그 조립 또는 시험을 할 수 있다.<br><br>
  
&nbsp;"정보통신공사는 주로 건축물 내부에서 이루어지기 때문에 재료를 직접 볼 수 없는 경우가 많으므로 발주자의 요구가 있을 경우 재료를 확인시켜 주는 것이 바람직함"
 <br><br>
제7조(지급재료와 대여품)<br>
&nbsp;&nbsp;①계약에 의하여 발주자가 지급하는 재료와 대여품은 공사 예정 공정표에 의한 공사 일정에 지장이 없도록 적기에 인도되어야 하며, 그 인도 장소는 시방서 등에 따로 정한 바가 없으면 공사현장으로 한다.<br>
&nbsp;&nbsp;②수급인은 지급재료 및 대여품의 품질 또는 규격이 시공에 적당하지 아니하다고 인정할 때에는 즉시 발주자에게 이를 통지하고 그 대체를 요구할 수 있다.<br>
&nbsp;&nbsp;③재료지급의 지연으로 공사가 지연될 우려가 있을 때에는 수급인은 발주자의 서면 승낙을 얻어 자기가 보유한 재료를 대체 사용할 수 있다. 이 경우 발주자는 현품 또는 사용당시의 가격을 지체 없이 수급인에게 지급하여야 한다.<br>
&nbsp;&nbsp;④수급인은 발주자가 지급한 재료와 기계,기구 등 대여품을 선량한 관리자의 주의로 관리하여야 하며, 계약의 목적 수행에만 사용하여야 한다.<br>
&nbsp;&nbsp;⑤수급인은 공사내용의 변경으로 인하여 필요 없게 된 지급재료 또는 사용 완료된 대여품을 지체 없이 발주자에게 반환하여야 한다.
<br><br>
제8조(안전관리비 계상 등)<br>
&nbsp;&nbsp;①수급인은 산업재해를 예방하기 위하여 안전시설의 설치 및 보험의 가입 등 적정한 조치를 하여야 하며, 발주자는 산업안전보건법에 제30조에 따라 산업재해를 예방하기 위해 산업안전보건관리비를 계약금액에 계상한다.<br>
&nbsp;&nbsp;②공사현장에서 발생한 산업재해에 대한 책임은 수급인에게 있다. 다만, 설계상의 하자 또는 발주자의 요구에 의한 작업으로 인한 재해에 대하여는 그러하지 아니하다.<br>
&nbsp;&nbsp;③발주자는 「고용보험 및 산업재해보상보험의 보험료 징수 등에 관한 법률」제14조, 「국민연금법」제88조, 「국민건강보험법」제65조,「노인장기요양보험법」제9조에 의한 보험료 등 당해 공사와 관련, 관계 법령에 의하여 의무적으로 부담하여야 하는 비용을 산업통상자원부장관이 고시하는 비율에 따라 계약금액에 계상하도록 하며,수급인은 산출내역서에 이를 반영하여 명시하도록 한다.<br>
&nbsp;&nbsp;④발주자는 「건설근로자의 고용개선 등에 관한 법률」제10조 및 제10조의3에 따라건설근로자퇴직공제에 가입하여야 하는 공사인 경우에는 건설근로자 퇴직 공제가입에소요되는 비용을 계약금액에 계상하도록 한다.<br>
&nbsp;&nbsp;⑤발주자는 제1항부터 제4항에서 규정한 의무적 부담 비용에 대하여 준공대가를 지급할 때 실제로 지출된 금액여부에 따라 정산할 수 있다.
<br><br>
&nbsp;"설계에 반영된 노무량과 실제 투입된 노무량과의 차이가 발생할 수 있으므로 산업안전보건관리비, 4대보험료 등에 관하여 사후 정산할 수 있도록 명확히 하여야 함"
<br><br>
제9조(응급조치)<br>
&nbsp;&nbsp;①수급인은 재해방지 및 긴급한 복구 등을 위하여 특히 필요하다고 인정될 때에는 미리 긴급조치를 취하고 즉시 이를 발주자에게 통지하여야 한다.<br>
&nbsp;&nbsp;②발주자는 재해방지 기타 정보통신공사의 시공상 긴급 부득이 하다고 인정할 때에는 수급인에게 긴급조치를 요구할 수 있다.<br>
&nbsp;&nbsp;③제1항 및 제2항의 응급조치에 소요된 경비는 실비를 기준으로 발주자와 수급인이 협의하여 부담한다.
<br><br>
제10조(공사기간의 연장)<br>
&nbsp;&nbsp;①발주자의 책임 있는 사유 또는 천재지변, 불가항력의 사태 등 수급인의의 책임이 아닌 사유로 공사수행이 지연되는 경우 수급인은 공사기간의 연장을 발주자에게 요구할 수 있다.<br>
&nbsp;&nbsp;②제1항의 규정에 의거 공사기간이 연장되는 경우 이에 따라 발생하는 현장관리비 등 간접비를 포함한 추가경비는 제14조의 규정을 적용하여 조정한다.
<br><br>
&nbsp;"수급인의 책임으로 공사기간이 연장될 경우 수급인은 지체상금을 물어야 되므로, 책임의 사유를 명확히 하고 수급인의 귀책사유가 없는 공사기간 연장에 대하여는 발주자가 실비를 보상하는 것이 타당함"
<br><br>
제11조(부적합한 공사)<br>
&nbsp;&nbsp;①발주자는 수급인이 시공한 공사 중 설계도서에 적합하지 아니한 부분이 있을 때에는 이의 시정을 요구할 수 있으며, 수급인은 지체 없이 이에 응하여야 한다.<br>
&nbsp;&nbsp;②제1항의 경우 설계도서에 적합하지 아니한 공사가 발주자·공사감독원 또는 감리자의 요구 또는 지시에 의하거나 기타 수급인의 책임으로 돌릴 수 없는 사유로 인한 때에는 수급인은 그 책임을 지지 아니한다.
<br><br>
제12조(설계변경으로 인한 계약금액의 조정)<br>
&nbsp;&nbsp;①설계서의 내용이 공사현장의 상태와 일치하지 않거나 불분명, 누락, 오류가 있을 때 또는 시공에 관하여 예기하지 못한 상태가 발생되거나 사업계획이 변경된 때에는 설계를 변경한다.<br>
&nbsp;&nbsp;②제1항의 설계변경으로 인하여 공사량의 증감이 발생한 때에는 다음 각 호의 기준에 의하여 계약금액을 조정한다.<br>
&nbsp;&nbsp;1. 증감된 공사의 단가는 공사가격 내역서상의 단가를 기준으로 한다.<br>
&nbsp;&nbsp;2. 공사가격 내역서에 포함되어 있지 아니한 신규비목의 단가는 설계변경 당시를 기준으로 산정한 단가로 한다.<br>
&nbsp;&nbsp;3. 증감된 공사에 대한 일반관리비 및 이윤은 계약체결 당시의 비율에 의한다.<br>
&nbsp;&nbsp;③발주자가 설계변경을 요구한 경우(수급인의 책임 없는 사유로 인한 경우를 포함한다.)에는 제2항의 규정에도 불구하고 증가된 물량의 단가는 설계 변경당시를 기준으로산정한 단가로 한다.
<br><br>
&nbsp;"설계변경 사유에 따라 단가 결정 기준시점이 달라짐"
<br><br>
제13조(물가변동으로 인한 계약금액의 조정)<br>
&nbsp;&nbsp;①계약 체결 후 90일 이상 경과한 경우에 잔여공사에 대하여 공사가격 내역서에 포함되어 있는 품목 또는 비목의 가격 등의 변동으로 인한 등락액이 잔여공사에 해당하는 계약금액의 100분의 3 이상인 때에는 계약금액을 조정한다.<br>
&nbsp;&nbsp;②제1항의 규정에 의한 계약금액의 조정은 물가 변동 후에 반입되었거나 제공된 재료 및 역무의 대가에 적용하되, 물가변동이 있는 날 이전에 이미 계약이행이 완료되어야 할 부분에 대하여는 적용하지 아니한다. 다만, 발주자의 책임이 있는 사유 또는천재지변 등 불가항력으로 인하여 지연된 경우에는 그러하지 아니하다.<br>
&nbsp;&nbsp;③제1항의 규정에도 불구하고 특정 규격의 자재별 가격변동이 계약체결일을 기준으로 100분의 15이상 증감이 있는 경우에 그 자재에 한하여 계약금액을 조정할 수 있다.
<br><br>
제14조(기타 계약내용의 변동으로 인한 계약 금액의 조정)제12조 및 제13조에 의한 경우 이외에 계약 내용의 변경으로 계약 금액을 조정하여야 할 필요가 있는 경우에는 그 변경된 내용에 대한 실비를 기준으로 당사자간의 합의에 의하여 조정한다.
<br><br>
제15조(기성 부분급) <br>
&nbsp;&nbsp;①계약서에 기성 부분급에 관하여 명시한 때에는 수급인은 이에 따라 기성부분에 대한 검사를 요청할 수 있으며, 이때 발주자는 지체 없이 검사를 하여 수급인에게 통지하여야 하며, 14일 이내에 통지가 없는 경우에는 검사에 합격한 것으로 본다.<br>
&nbsp;&nbsp;②수급인은 제1항의 검사 결과와 공사가격 내역서의 단가에 의하여 산출한 기성금액을 요구할 수 있으며, 발주자는 계약서에 명시한 바에 따라 지급하여야 한다.<br>
&nbsp;&nbsp;③발주자가 제2항의 규정에 의한 기성금액의 지급을 지연하는 경우에는 제17조 제3항의 규정을 준용한다.
<br><br>  
제16조(준공) <br>
&nbsp;&nbsp;①수급인은 공사를 완성한 때에는 발주자에게 통지하여야 하며 발주자는 통지를 받은 후 지체 없이 수급인의 입회하에 검사를 하여야 하며, 14일 이내에 검사 결과를 통지하지 아니한 경우에는 14일이 경과한 날에 검사에 합격한 것으로 본다.<br>
&nbsp;&nbsp;②수급인은 제1항의 검사에 합격하지 못한 때에는 지체 없이 이를 보수 또는 개조하여 다시 검사를 받아야 한다.<br>
&nbsp;&nbsp;③수급인은 검사의 결과에 이의가 있을 때에는 재검사를 요구할 수 있으며, 발주자는 이에 응하여야 한다.
<br><br>  
제17조(대금지급) <br>
&nbsp;&nbsp;①수급인은 발주자의 준공검사에 합격한 후 즉시 잉여자재, 폐물, 가설물 등을 철거, 반출하는 등 공사 현장을 정리하고 공사대금의 지급을 발주자에게 청구할 수 있다.<br>
&nbsp;&nbsp;②발주자는 특약이 없는 한 계약의 목적물을 인도받음과 동시에 공사대금을 지급하여야 한다.<br>
&nbsp;&nbsp;③발주자는 공사대금을 지급기한내에 지급하지 못하는 경우에는 그 미지급금액에 대하여 지급기한의 다음날부터 지급하는 날까지의 일수에 계약서에서 정한 지연 이자율을 적용하며, 별도의 정함이 없을 경우에는 시중은행의 일반대출시 적용되는 연체 이자율을 적용하여 산출한 이자를 지급하여야 한다.
<br><br>  
&nbsp;"대금지급 시기와 미지급시의 관계 명확화"
<br><br>
제18조(이행지체) <br>
&nbsp;&nbsp;①수급인은 준공 기한 내에 공사를 완공하지 아니한 때에는 매 지체일수마다 지체 상금을 계약 금액에 곱하여 산출한 금액(이하 “지체상금”이라 한다)을 발주자에게 납부하여야 한다. 다만, 천재지변, 전쟁, 항만봉쇄, 전염병 방역을 위한 출입제한, 기타 수급인의 책임으로 돌릴 수 없는 사유로 지체된 경우에는 그러하지 아니하다.<br>
&nbsp;&nbsp;②제1항의 경우에 성질상 분할 할 수 있는 공사의 완성 부분으로서 발주자가 검사를 거쳐 인수한 부분에 상당하는 금액은 계약 금액에서 공제한다.<br>
&nbsp;&nbsp;③발주자는 수급인에게 지급하여야 할 공사대금에서 지체 상금을 공제할 수 있다.
<br><br>  
제19조(하자담보) <br>
&nbsp;&nbsp;①수급인은 계약서에서 정한 하자보수 보증금율을 계약금액에 곱하여 산출한 금액(이하 “하자 보수 보증금”이라 한다)을 준공검사 후 그 공사의 대가를 지급할 때까지 현금 또는 다음 각 호의 증서로서 발주자에게 납부하여야 한다.<br>
&nbsp;&nbsp;1. 정보 통신 공사 공제 조합의 보증서<br>
&nbsp;&nbsp;2. 보증 보험 증권<br>
&nbsp;&nbsp;②수급인은 준공검사를 마친 날로부터 계약서에 정한 하자 담보 책임 기간 중 당해공사에 발생하는 일체의 하자를 보수하여야 한다. 다만, 공사 목적물의 인도 후 천재지변 등 불가항력이나 수급인의 책임이 아닌 사유로 인하여 발생한 것일 때에는 그러하지 아니하다.<br>
&nbsp;&nbsp;③수급인이 발주자로부터 제2항의 규정에 의한 하자 보수의 요구를 받고 이에 응하지 아니하는 경우 발주자는 수급인의 부담으로 직접 하자보수를 행할 수 있다. 이때 발생하는 비용은 하자 보수 보증금으로 우선 충당하며, 부족액이 있는 경우에는 수급인에 이를 청구할 수 있다.<br>
&nbsp;&nbsp;④제1항의 규정에 의한 하자 보수 보증금은 하자 담보 책임 기간이 종료한 후 수급인의 청구에 의하여 반환한다. 다만, 제3항의 규정에 의하여 발주자가 직접 이행한 하자 보수 비용은 공제한다.<br>
&nbsp;&nbsp;⑤수급인이 시공한 공사의 하자 담보 책임 기간은 정보 통신 공사업법 시행령 제37조에 따라 정한다.
<br><br>  
&nbsp;"하자 담보 책임에 따른 비용 지급 관계 및 하자 담보 책임기간을 명확하게 명시하여 분쟁을 줄임"
<br><br>
제20조(하도급) <br>
&nbsp;&nbsp;①수급인이 하도급을 하고자 하는 경우에는 정보 통신 공사업법에서 정한 바에 따라 하도급하여야 하며, 하수급인의 선정, 하도급 계약의 체결 및 이행 등에 있어 관계법령의 제규정을 준수하여야 한다.<br>
&nbsp;&nbsp;②발주자는 제1항의 규정에 의하여 통지 받은 하수급인이 해당 정보 통신 공사를 하는것이 부적당하다고 인정되는 경우에는 수급인에게 그 사유를 명시하여 공사업자의 변경을 요구할 수 있다.
<br><br>  
&nbsp;"정보 통신 공사업법 제31조에 따른 하도급 제한 규정을 계약상에 명확히 정하여 위법한 하도급을 제한하고 위법·부적절한 하도급이 있을 경우 발주자의 계약 해제를 보장"
<br><br>
제21조(발주자의 계약 해제 등) <br>
&nbsp;&nbsp;①발주자가 다음 각 호의 1에 해당하는 경우에는 계약의 전부 또는 일부를 해제 또는 해지할 수 있다.<br>
&nbsp;&nbsp;1. 수급인이 정당한 이유 없이 약정한 착공 기일을 경과하고도 공사에 착공하지 아니한 경우<br>
&nbsp;&nbsp;2. 수급인이 책임 있는 사유로 인하여 준공 기일 내에 공사를 완성할 가능성이 없음이 명백한 경우<br>
&nbsp;&nbsp;3. 기타 수급인의 중대한 계약 조건 위반으로 인하여 계약의 목적을 달성할 수 없다고 인정되는 경우<br>
&nbsp;&nbsp;4. 제20조 제2항의 요구에도 불구하고 수급인이 하수급인을 변경하지 않거나, 하도급을 할 경우 정보 통신 공사 결과에 중대한 영향을 초래할 우려가 있다고 인정되는 경우<br>
&nbsp;&nbsp;②제1항의 규정에 의한 계약의 해제 또는 해지는 그 이유를 명시하여 수급인에게 통지함으로써 효력이 발생한다.<br>
&nbsp;&nbsp;③수급인은 제2항의 규정에 의한 통지를 받은 때에는 다음의 사항을 준수하여야 한다.<br>
&nbsp;&nbsp;1. 당해 공사를 지체 없이 중지하고 모든 공사기구들은 공사장으로부터 철거한다.<br>
&nbsp;&nbsp;2. 제8조의 규정에 의한 지급 재료의 잔여분과 대여품은 지체 없이 발주자에게 반환한다.<br>
<br><br>
제22조(수급인의 계약해제 등) <br>
&nbsp;&nbsp;①수급인은 다음 각 호의 1에 해당하는 경우에는 계약의 전부 또는 일부를 해제 또는 해지할 수 있다.<br>
&nbsp;&nbsp;1. 공사 내용을 변경함으로써 계약 금액이 100분의 40이상 감소된 때<br>
&nbsp;&nbsp;2. 발주자의 책임 있는 사유에 의한 공사의 정지기간이 90일을 초과하거나 계약서상의 공사 기간의 100분의 50을 초과한 때<br>
&nbsp;&nbsp;3. 발주자가 정당한 이유 없이 계약 내용을 이행하지 아니함으로써 공사의 적정 이행이 불가능하다고 명백히 인정되는 때<br>
&nbsp;&nbsp;4. 제15조 제2항에 의한 기성금액의 지급이 현저히 지연되는 경우<br>
&nbsp;&nbsp;②제1항의 규정에 의한 계약의 해제 또는 해지는 그 사유를 명시하여 발주자에게 통지함으로써 효력이 발생한다.
<br><br>
&nbsp;"민법상의 도급 계약 해지의 경우 계약 해지에 따른 책임 관계가 명확하게 규정된 것이 아니므로 발주자와 수급인이 도급 계약 해지를 할 수 있는 경우와 그에 대한 책임을 정함.기성 대금 미지급이나 추가 공사비 관련 분쟁으로 인하여 수급인은 공사를 중단하고 버티는 경우가 많고 발주자는 계약 해지 통보도 없이 타 업체에게 나머지 공사를 진행시키는 등의 경우가 종종 발생하고 있으므로 그 경우 책임 관계를 명확히 할 필요가 있음."
<br><br>
제23조(손해배상 등)<br>
&nbsp;&nbsp;①제21조 및 제22조의 규정에 의하여 계약이 해지된 때에는 발주자와 수급인은 지체 없이 기성부분의 공사금액을 정산하여야 한다.<br>
&nbsp;&nbsp;②제21조 및 제22조의 규정에 의한 계약의 해제 또는 해지로 인하여 손해가 발생한 때에는 상대방에게 그에 대한 배상을 청구할 수 있다.
<br><br>
제24조(채권양도) <br>
&nbsp;&nbsp;①수급인은 이 공사의 이행을 위한 목적 이외에는 이 계약에 의하여 발생한 채권(공사대금 청구권)을 제3자에게 양도하지 못한다.<br>
&nbsp;&nbsp;②수급인이 채권양도를 하고자 하는 경우에는 미리 보증기관(연대보증인이 있는 경우 연대 보증인을 포함한다)의 동의를 얻어 발주자의 서면 승인을 받아야 한다.<br>
&nbsp;&nbsp;③발주자는 제2항의 규정에 의한 수급인의 채권양도 승인 요청에 대하여 승인 여부를 서면으로 수급인과 그 채권을 양수하고자 하는 자에게 통지하여야 한다.
<br><br>
제25조(분쟁의 해결) <br>
&nbsp;&nbsp;①계약이행 중 발생하는 분쟁은 계약 당사자가 합의에 의하여 해결한다.<br>
&nbsp;&nbsp;②제1항의 합의가 이루어지지 아니할 때에는 중재법에 의한 중재 기관에 중재를 신청할 수 있다.
<br><br>
제26조(특약사항) 기타 이 계약에서 정하지 아니한 사항에 대하여는 발주자와 수급인이 합의하여 별도의 특약을 정할 수 있다.
</p>
<h3 class="h3"><br>특약사항</h3>
<br>
<?foreach ($list as $key => $val){?>
    <span style=" word-break: break-word;"><?=nl2br($val['tsa_content'])."<br><br>"?></span>
<?}?>

										</div>
                                    </div><!-- 계약서 작성 폼 -->
			</div>
	</div><!-- // #wrap -->
    <script>
        
    </script>
</body>
</html>