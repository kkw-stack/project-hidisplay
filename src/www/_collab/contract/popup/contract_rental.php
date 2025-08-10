<?
header("Content-Type: text/html; charset=UTF-8");
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php'; ?>
<?php
@$tm_seq = $_SESSION['tm_seq'];
if(empty($tm_seq)){
    page_move('/','로그인을 해주세요.');
};
 $tq_seq = $_REQUEST['tq_seq']?$_REQUEST['tq_seq']:$_SESSION['tq_seq'];

$query = "select * from tbl_rental_contract where trc_tqseq = {$tq_seq}";
$data = _MQ($query);

$query = "select * from tbl_quotation_master where tq_seq = {$tq_seq}";
$master_data = _MQ($query);


$query2 = "select * from tbl_rental_receipt where trr_tqseq = {$tq_seq}";
$data2 = _MQ($query2);
if($_SESSION['member_info']['tm_type']=='P'){
    if($master_data['tq_ptemp'] =='Y'){
        $query = "select * from tbl_rental_contract_temp where trc_tqseq = {$tq_seq}  and trc_mseq = {$_SESSION['tm_seq']}";
        $data = _MQ($query);
    }
}else{
    if($master_data['tq_mtemp'] =='Y'){
        $query = "select * from tbl_rental_contract_temp where trc_tqseq = {$tq_seq}  and trc_mseq = {$_SESSION['tm_seq']}";
        $data = _MQ($query);
    }
}
$query = "select * from (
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


	<title>파라솔 |  장비 임대 계약서</title>
	 <link type="text/css" href="/@resource/css/parasol.css?t=202108021020" rel="stylesheet" />
	 <script src="/@resource/js/lib/jquery-3.2.1.min.js"></script>
	 <script src="/@resource/js/jQuery.print.js"></script>
	 <style type="text/css" media="print">
		@page {
			size: auto;  /* auto is the initial value */
			margin: 15mm 9mm;  /* this affects the margin in the printer settings */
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

		

	 </style>
	 <script>
	 $(document).ready(function(){
		$('#page_print_area').print({
			globalStyles: true,
        	mediaPrint: false,
        	stylesheet: null,
        	noPrintSelector: ".no-print",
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
                    <h3 class="h3" style="text-align:center;margin-bottom:30px;">장비 임대 계약서</h3>
                        <!-- 
                        <button type="button" class="btn open-pop" pop-target="#popupFileUpload"><i
                                class="ico upload" title="업로드"></i></button> -->
                    <div class="contract-form-wrap">
                        <div class="field-wrap">
                            <div class="field-line">
                                <div class="field">
                                    <span class="label">내용</span>
                                    <div class="insert">
                                        <div class="input-wrap">
                                            <input type="text" class="input-text small" name="trc_title" value="<?=$data['trc_title']?>"
                                            placeholder="" >
                                        </div>
                                    </div>
                                </div>
                                <div class="field">
                                    <span class="label">임대장소</span>
                                    <div class="insert">
                                        <div class="input-wrap">
                                            <input type="text" class="input-text small" name="trc_place"  value="<?= empty($data['trc_place'])||$data['trc_place']==''?$enc->decrypt($data2['trr_location']):$data['trc_place'] ?>" placeholder="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="field-wrap">
                            <div class="field-line">
                                <div class="field">
                                    <span class="label">임대기간 설치일</span>
                                    <div class="insert multi">
                                    <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" name="trc_construction_date_year" value="<?= empty($data['trc_construction_date'])||$data['trc_construction_date']=='0000-00-00 00:00:00'?substr($data2['trr_s_rental'],0,4):substr($data['trc_construction_date'],0,4) ?>"
                                                    oninput="maxLengthCheck(this)" maxlength="4">
                                            <span class="text">년</span>
                                        </div>
                                        <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" name="trc_construction_date_month" value="<?= empty($data['trc_construction_date'])||$data['trc_construction_date']=='0000-00-00 00:00:00'?substr($data2['trr_s_rental'],5,2):substr($data['trc_construction_date'],5,2) ?>"
                                                    oninput="maxLengthCheck(this)" maxlength="2">
                                            <span class="text">월</span>
                                        </div>
                                        <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" name="trc_construction_date_day" value="<?= empty($data['trc_construction_date'])||$data['trc_construction_date']=='0000-00-00 00:00:00'?substr($data2['trr_s_rental'],8,2):substr($data['trc_construction_date'],8,2) ?>"
                                                    oninput="maxLengthCheck(this)" maxlength="2">
                                            <span class="text">일</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="field">
                                    <span class="label">임대기간 반납(예정)일</span>
                                    <div class="insert multi">
                                        <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" name="trc_due_date_year" value="<?= empty($data['trc_due_date'])||$data['trc_due_date']=='0000-00-00 00:00:00'?substr($data2['trr_e_rental'],0,4):substr($data['trc_due_date'],0,4) ?>"
                                                    oninput="maxLengthCheck(this)" maxlength="4">
                                            <span class="text">년</span>
                                        </div>
                                        <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" name="trc_due_date_month" value="<?= empty($data['trc_due_date'])||$data['trc_due_date']=='0000-00-00 00:00:00'?substr($data2['trr_e_rental'],5,2):substr($data['trc_due_date'],5,2) ?>"
                                                    oninput="maxLengthCheck(this)" maxlength="2">
                                            <span class="text">월</span>
                                        </div>
                                        <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" name="trc_due_date_day" value="<?= empty($data['trc_due_date'])||$data['trc_due_date']=='0000-00-00 00:00:00'?substr($data2['trr_e_rental'],8,2):substr($data['trc_due_date'],8,2) ?>"
                                                    oninput="maxLengthCheck(this)" maxlength="2">
                                            <span class="text">일</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="field-wrap">
                            <h3 class="h3">계약금액</h3>
                            <div class="field-line" style="margin-top:1.5rem;">
                                <div class="field">
                                    <span class="label">공급가액</span>
                                    <div class="insert">
                                        <div class="input-wrap with-text">
                                            <span class="title">￦</span>
                                            <input type="text" class="input-text small ta-r" name="trc_supply_price" value="<?=$data['trc_supply_price']?>"
                                                    oninput="maxLengthCheck(this)" maxlength="10">
                                        </div>
                                    </div>
                                </div>
                                <div class="field">
                                    <span class="label">부가가치세</span>
                                    <div class="insert">
                                        <div class="input-wrap with-text">
                                            <span class="title">￦</span>
                                            <input type="text" class="input-text small ta-r" name="trc_vat" value="<?=$data['trc_vat']?>"
                                                    oninput="maxLengthCheck(this)" maxlength="10">
                                        </div>
                                    </div>
                                </div>
                                <div class="field">
                                    <span class="label">총액</span>
                                    <div class="insert">
                                        <div class="input-wrap with-text">
                                            <span class="title">￦</span>
                                            <input type="text" class="input-text small ta-r" name="trc_total" value="<?=$data['trc_total']?>"
                                                    oninput="maxLengthCheck(this)" maxlength="10">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="field-wrap">
                            <h3 class="h3">대금지급방법</h3>
                            <div class="field-line" style="margin-top:1.5rem;">
                                <div class="field">
                                    <span class="label">선불</span>
                                    <div class="insert">
                                        <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" name="trc_prepayment_per" value="<?=$data['trc_prepayment_per']?>"
                                            oninput="maxLengthCheck(this)" maxlength="10">
                                            <span class="text">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="field">
                                    <div class="insert">
                                        <div class="input-wrap with-text">
                                            <span class="title">￦</span>
                                            <input type="text" class="input-text small ta-r" name="trc_prepayment" value="<?=$data['trc_prepayment']?>"
                                                oninput="maxLengthCheck(this)" maxlength="10">
                                        </div>
                                    </div>
                                </div>
                                <div class="field">
                                    <div class="insert">
                                        <div class="input-wrap with-text large">
                                            <span class="title">계약체결 후</span>
                                            <input type="number" class="input-text small ta-r" name="trc_perpayment_date" value="<?=$data['trc_perpayment_date']?>"
                                                oninput="maxLengthCheck(this)" maxlength="10">
                                            <span class="text">일 이내 지급</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="field-line">
                                <div class="field">
                                    <span class="label">후불</span>
                                    <div class="insert">
                                        <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" name="trc_balance_per" value="<?=$data['trc_balance_per']?>"
                                                oninput="maxLengthCheck(this)" maxlength="10">
                                            <span class="text">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="field">
                                    <div class="insert">
                                        <div class="input-wrap with-text">
                                            <span class="title">￦</span>
                                            <input type="text" class="input-text small ta-r" name="trc_balance" value="<?=$data['trc_balance']?>"
                                                oninput="maxLengthCheck(this)" maxlength="10">
                                        </div>
                                    </div>
                                </div>
                                <div class="field">
                                    <div class="insert">
                                        <div class="input-wrap with-text large">
                                            <span class="title">대여완료 후</span>
                                            <input type="number" class="input-text small ta-r" name="trc_balance_date" value="<?=$data['trc_balance_date']?>"
                                                oninput="maxLengthCheck(this)" maxlength="10">
                                            <span class="text">일 이내 지급</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="field-wrap">
                            <div class="field">
                                <span class="label">기타 특약사항</span>
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text small" name="trc_special_agreement"  value="<?=$data['trc_special_agreement']?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="form-info" style="font-size:14px;margin-top:0.5rem;">위 내용을 임차인과 임대인이 협의하여 계약을 체결하고 신의에 따라 성실히 계약상의 의무를 이행할 것을 확약하며,<br>이 계약의 증거로서 계약문서를 2통 작성하여 각 1통씩 보관한다.</p>
                        <div class="field-wrapper">
                            <div class="field-wrap right">
                                <div class="field">
                                    <!-- <span class="label">공사 착공일</span> -->
                                    <div class="insert multi">
                                        <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" oninput="maxLengthCheck(this)" maxlength="4" name="contract_date_year" value="<?=substr($data['contract_date'],0,4)?>">
                                            <span class="text">년</span>
                                        </div>
                                        <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" oninput="maxLengthCheck(this)" maxlength="2" name="contract_date_month" value="<?=substr($data['contract_date'],5,2)?>">
                                            <span class="text">월</span>
                                        </div>
                                        <div class="input-wrap with-text">
                                            <input type="number" class="input-text small ta-r" oninput="maxLengthCheck(this)" maxlength="2" name="contract_date_day" value="<?=substr($data['contract_date'],8,2)?>">
                                            <span class="text">일</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="field-wrapper">
                            <div class="field-wrap left" style="margin-top:30px;">
                                <h3 class="h3">임대인</h3>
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
                            <div class="field-wrap right" style="margin-top:30px;">
                                <h3 class="h3">임차인</h3>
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
            </div>
            <div style="margin-top:50px;" id="page_print_2">
                <h3 class="h3" ><br/> 장비 임대차 계약서 (을지)<br> <br> </h3>
                <p>
                    1.다음 장비의 임대차에 관하여 임차인을“갑”이라 칭하고 임대인을“을”이라 칭하여 다음과 같이 장비 임대차 계약을 체결한다.<br><br>
                    2. 운반비 : 장비 운반비는“을”이 부담한다.<br><br>
                    3. 경 비 : 장비가동에 소요되는 비용은“갑”이 부담한다.<br><br>
                    4. 임대료 공제 : 천재 지변과 장비 고장일이 연 3일 이상은 임대료에서 공제하거나 무상 연장한다.<br><br>
                    5. 보상 책임 : 사용 기간 중 천재 지변을 제외한 제반 사고 및 운전원의 부주의한 취급에 따른 손상에 대하여는“갑”이 민, 형사상 책임 및 손해 배상의 책임을 진다.<br><br>
                    6. 계약 갱신 : 계약 기간의 연장을 원할 때“갑”은 계약 기간 만료 2일전까지 장비 임대 기간 갱신 신청을 합의하에 재 계약을 체결 하여야 하며 재 계약서를 작성하지 않고 연장하였을 시는 본 계약서로서 대체 한다.<br><br>
                    7. 계약의 해지 :“을”이 계약을 불이행하거나“갑”이 계약을 해지코자 할 시 2일전에 “을”에게 통보 후 계약을 해지할 수 있다.<br><br>
                    8. 수리비 : 수리비는“갑”의 취급 부주의로 인한 경우“갑”이 부담하고 장비의 결함이 원인일 경우는“을”이 부담한다. 단“갑”의 취급 부주의가 원인임이 밝혀지지 않을 시는 “을”이 부담한다.<br><br>
                    9. 기타 명시되지 않는 사항에 대해서는 일반상 관례에 따라“갑”,“을” 합의하에 결정키로 한다.
                </p>
                <h3 class="h3"><br>특약사항<br><br> </h3>
                <?foreach ($list as $key => $val){?>
                    <span style=" word-break: break-word;"><?=nl2br($val['tsa_content'])."<br><br>"?></span>
                <?}?>
            </div>
        </div><!-- 계약서 작성 폼 -->
	</div><!-- // #wrap -->
    <script>
        let tp1 = $('input[name="trc_supply_price"]').val();
        let tp2 = $('input[name="trc_vat"]').val();
        let tp3 = $('input[name="trc_total"]').val();
        let tp4 = $('input[name="trc_prepayment"]').val();
        let tp5 = $('input[name="trc_balance"]').val();

        $('input[name="trc_supply_price"]').val(comma(tp1));
        $('input[name="trc_vat"]').val(comma(tp2));
        $('input[name="trc_total"]').val(comma(tp3));
        $('input[name="trc_prepayment"]').val(comma(tp4));
        $('input[name="trc_balance"]').val(comma(tp5));


        function inputNumberFormat(text) {
            // if(text==''){
            //     text= 0;
            // }
            return comma(uncomma(text));
        }

        function comma(str) {
            str = String(str);
            return str.replace(/(\d)(?=(?:\d{3})+(?!\d))/g, '$1,');
        }

        function uncomma(str) {
            str = String(str);
            return str.replace(/[^\d]+/g, '');
        }
    </script>
</body>
</html>
					
						