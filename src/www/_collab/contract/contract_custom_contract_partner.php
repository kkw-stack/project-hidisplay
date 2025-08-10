<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
@$tm_seq = $_SESSION['tm_seq'];
if(empty($tm_seq)){
    page_move('/','로그인을 해주세요.');
};
$tq_seq = $_REQUEST['tq_seq']?$_REQUEST['tq_seq']:$_SESSION['tq_seq'];
$query = "select * from tbl_contract where tc_tqseq = {$tq_seq}";
$data = _MQ($query);
$query = "select * from tbl_quotation_master where tq_seq = {$tq_seq}";
$master_data = _MQ($query);


$query2 = "select * from tbl_receipt_step1 st1 join tbl_receipt_step2 st2 on tr1_tqseq=tr2_tqseq where tr1_tqseq = {$tq_seq}";
$data2 = _MQ($query2);

if($_SESSION['member_info']['tm_type']=='P'){
    if($master_data['tq_ptemp'] =='Y'){
        $query = "select * from tbl_contract_temp where tc_tqseq = {$tq_seq}  and tc_mseq = {$_SESSION['tm_seq']}";
        $data = _MQ($query);
    }
}else{
    if($master_data['tq_mtemp'] =='Y'){
        $query = "select * from tbl_contract_temp where tc_tqseq = {$tq_seq}  and tc_mseq = {$_SESSION['tm_seq']}";
        $data = _MQ($query);
    }
}

// print_x($data2);
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/collab/contract/common.php'; ?>
<div id="container" class="container request custom">
    <div id="content">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/collab/contract/menu_common.php'; ?>
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="contract-tab-wrap">
                    <ul class="tabs large normal">
                        <li class="current"><a >Step1. 표준 계약서(갑지)</a></li>
                        <li><span  id="save_move_customer" >Step2. 표준 계약서(을지)</span></li>
                    </ul>
                    <div id="tabCon1" class="tab-content active">
                        <form class="form" id="view_form">
                            <fieldset class="fieldset">
                                <div class="tab-inner">
                                    <div class="aside">
                                        <img src="/@resource/images/common/logo_parasol.svg" alt="ParaSol">
                                    </div>
                                    <div class="title-wrap">
                                        <h3 class="h3">파라솔 표준 도급 계약서</h3>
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
                                                            <input type="text" class="input-text small" name="tc_place"  value="<?= empty($data['tc_place'])||$data['tc_place']==''?$enc->decrypt($data2['tr1_address'])." ".$enc->decrypt($data2['tr1_address_detail']):$data['tc_place'] ?>" placeholder="">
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
                                                            <input type="text" class="input-text small ta-r" name="tc_supply_price" value="<?=$data['tc_supply_price']?>"
                                                                   oninput="cal()" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <div class="field">
                                                    <span class="label">노무비</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="number" class="input-text small ta-r" name="tc_labor_price" value="<?=$data['tc_labor_price']?>"
                                                                   oninput="maxLengthCheck(this)" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <div class="field">
                                                    <span class="label">부가가치세</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_vat" value="<?=$data['tc_vat']?>"
                                                                   oninput="cal()" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">총액</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_total" value="<?=$data['tc_total']?>"
                                                                   oninput="cal()" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">노무비</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="tc_labor_price" value="<?=$data['tc_labor_price']?>"
                                                                   oninput="cal()" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="sub-info">정보통신공사법 제71조의 2에 의하여 노임부분은 압류할 수 없으므로 추후 공사대금이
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
                                                            <input type="text" class="input-text small ta-r" name="tc_prepayment" value="<?=$data['tc_prepayment']?>"
                                                                   oninput="cal()" maxlength="10">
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
                                                            <input type="text" class="input-text small ta-r" name="tc_partprice" value="<?=$data['tc_partprice']?>"
                                                                   oninput="cal()" maxlength="10">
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
                                                            <input type="text" class="input-text small ta-r" name="tc_balance" value="<?=$data['tc_balance']?>"
                                                                   oninput="cal()" maxlength="10">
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
                                                            <input type="text" class="input-text small ta-r" name="tc_fulfillment_price" value="<?=$data['tc_fulfillment_price']?>"
                                                                   oninput="cal()" maxlength="10">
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
                                                            <input type="text" class="input-text small ta-r" name="tc_defect_repair_price" value="<?=$data['tc_defect_repair_price']?>"
                                                                   oninput="cal()" maxlength="10">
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
                                                            <textarea style="height: 300px;" type="text" class="textarea" name="tc_payment_material_cnt" ><?=$data['tc_payment_material_cnt']?></textarea>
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
                                                            <input type="text" class="input-text small" name="tc_special_agreement"  value="<?=$data['tc_special_agreement']?>">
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
                                        <p class="form-info">위 내용을 발주자와 수급인이 협의하여 계약을 체결하고 신의에 따라 성실히 계약상의 의무를 이행할 것을 확약하며,<br>이 계약의 증거로서 계약문서를 2통 작성하여 각 1통씩 보관한다.</p>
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
                                                        <div class="input-wrap">
                                                            <input type="text" class="input-text small" name="order_name"  value="<?=$data['order_name']?>">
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
                                                        <div class="input-wrap">
                                                            <input type="text" class="input-text small" name="supply_name"  value="<?=$data['supply_name']?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- 계약서 작성 폼 -->
                                </div>

                                <?if(($master_data['tq_step'] ==6 || empty($master_data)) && ($master_data['tq_mcomplete']=='N' || $master_data['tq_pcomplete']=='N') ){?>
                                <div class="btn-area">
                                    <?if($master_data['tq_wirte_step']==1){?>
                                        <?if($_SESSION['member_info']['tm_type']=='P'){?>
                                            <button type="button" class="btn dark large btn_save">검토요청</button>
                                        <?}?>
                                    <?}else{?>
                                        <?if($_SESSION['member_info']['tm_type']=='P'){?>
                                            <?if($master_data['tq_write_auth']=='P'){?>
                                                <button type="button" class="btn dark large btn_save" data-btntype="resave">재검토 요청</button>
                                            <?}?>
                                            <?if($master_data['tq_mcomplete']=='Y'){?>
                                            <button type="button" class="btn dark large btn_completion">계약 완료</button>
                                            <?}?>
                                        <?}else{?>
                                            <?if($master_data['tq_write_auth']=='C' && $master_data['tq_mcomplete']=='N'){?>
                                                <button type="button" class="btn dark large btn_save" data-btntype="resave">재검토 요청</button>
                                                <button type="button" class="btn dark large btn_completion">계약 완료</button>
                                            <?}?>
                                        <?}?>
                                    <?}?>
                                    <button type="button" class="btn normal large" onclick="contract_download()">다운로드</button>
                                </div>
                                <?}else{?>
                                <div class="btn-area">
                                    <button type="button" class="btn normal large" onclick="contract_download()">다운로드</button>
                                </div>
                                <?}?>
                            </fieldset>
                        </form>
                    </div>
                    <div id="tabCon2" class="tab-content">

                    </div>
                </div>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
    let tp1 = $('input[name="tc_supply_price"]').val();
    let tp2 = $('input[name="tc_vat"]').val();
    let tp3 = $('input[name="tc_total"]').val();
    let tp4 = $('input[name="tc_labor_price"]').val();
    let tp5 = $('input[name="tc_prepayment"]').val();
    let tp6 = $('input[name="tc_partprice"]').val();
    let tp7 = $('input[name="tc_balance"]').val();
    let tp8 = $('input[name="tc_fulfillment_price"]').val();
    let tp9 = $('input[name="tc_defect_repair_price"]').val();

    $('input[name="tc_supply_price"]').val(comma(tp1));
    $('input[name="tc_vat"]').val(comma(tp2));
    $('input[name="tc_total"]').val(comma(tp3));
    $('input[name="tc_labor_price"]').val(comma(tp4));
    $('input[name="tc_prepayment"]').val(comma(tp5));
    $('input[name="tc_partprice"]').val(comma(tp6));
    $('input[name="tc_balance"]').val(comma(tp7));
    $('input[name="tc_fulfillment_price"]').val(comma(tp8));
    $('input[name="tc_defect_repair_price"]').val(comma(tp9));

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


    function cal() {

        text = document.getElementsByName("tc_supply_price")[0].value;
            document.getElementsByName("tc_supply_price")[0].value = inputNumberFormat(text);
        text = document.getElementsByName("tc_vat")[0].value;
            document.getElementsByName("tc_vat")[0].value = inputNumberFormat(text);
        text = document.getElementsByName("tc_total")[0].value;
            document.getElementsByName("tc_total")[0].value = inputNumberFormat(text);
        text = document.getElementsByName("tc_labor_price")[0].value;
            document.getElementsByName("tc_labor_price")[0].value = inputNumberFormat(text);
        text = document.getElementsByName("tc_prepayment")[0].value;
            document.getElementsByName("tc_prepayment")[0].value = inputNumberFormat(text);
        text = document.getElementsByName("tc_partprice")[0].value;
            document.getElementsByName("tc_partprice")[0].value = inputNumberFormat(text);
        text = document.getElementsByName("tc_balance")[0].value;
            document.getElementsByName("tc_balance")[0].value = inputNumberFormat(text);
        text = document.getElementsByName("tc_fulfillment_price")[0].value;
            document.getElementsByName("tc_fulfillment_price")[0].value = inputNumberFormat(text);
        text = document.getElementsByName("tc_defect_repair_price")[0].value;
            document.getElementsByName("tc_defect_repair_price")[0].value = inputNumberFormat(text);
    }

    var tq_seq = '<?=$tq_seq?>';
    var tm_type = '<?=$_SESSION['member_info']['tm_type']?>';
    $('.btn_save').click(function(){
        let tp1 = $('input[name="tc_supply_price"]').val();
        let tp2 = $('input[name="tc_vat"]').val();
        let tp3 = $('input[name="tc_total"]').val();
        let tp4 = $('input[name="tc_labor_price"]').val();
        let tp5 = $('input[name="tc_prepayment"]').val();
        let tp6 = $('input[name="tc_partprice"]').val();
        let tp7 = $('input[name="tc_balance"]').val();
        let tp8 = $('input[name="tc_fulfillment_price"]').val();
        let tp9 = $('input[name="tc_defect_repair_price"]').val();

        $('input[name="tc_supply_price"]').val(uncomma(tp1));
        $('input[name="tc_vat"]').val(uncomma(tp2));
        $('input[name="tc_total"]').val(uncomma(tp3));
        $('input[name="tc_labor_price"]').val(uncomma(tp4));
        $('input[name="tc_prepayment"]').val(uncomma(tp5));
        $('input[name="tc_partprice"]').val(uncomma(tp6));
        $('input[name="tc_balance"]').val(uncomma(tp7));
        $('input[name="tc_fulfillment_price"]').val(uncomma(tp8));
        $('input[name="tc_defect_repair_price"]').val(uncomma(tp9));

        var form = $('#view_form')[0];
        var data = new FormData(form);
        let btntype = $(this).data('btntype');
        data.append('tq_seq', tq_seq);
        data.append('btntype', btntype);
        if(confirm('정말로 검토 요청을 하시겠습니까?')){
        fn_ajax("/collab/contract/proc/proc_contract_save", data);
        }
    })
    $('.btn_temporarily').click(function(){
        let tp1 = $('input[name="tc_supply_price"]').val();
        let tp2 = $('input[name="tc_vat"]').val();
        let tp3 = $('input[name="tc_total"]').val();
        let tp4 = $('input[name="tc_labor_price"]').val();
        let tp5 = $('input[name="tc_prepayment"]').val();
        let tp6 = $('input[name="tc_partprice"]').val();
        let tp7 = $('input[name="tc_balance"]').val();
        let tp8 = $('input[name="tc_fulfillment_price"]').val();
        let tp9 = $('input[name="tc_defect_repair_price"]').val();

        $('input[name="tc_supply_price"]').val(uncomma(tp1));
        $('input[name="tc_vat"]').val(uncomma(tp2));
        $('input[name="tc_total"]').val(uncomma(tp3));
        $('input[name="tc_labor_price"]').val(uncomma(tp4));
        $('input[name="tc_prepayment"]').val(uncomma(tp5));
        $('input[name="tc_partprice"]').val(uncomma(tp6));
        $('input[name="tc_balance"]').val(uncomma(tp7));
        $('input[name="tc_fulfillment_price"]').val(uncomma(tp8));
        $('input[name="tc_defect_repair_price"]').val(uncomma(tp9));

        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', tq_seq);
        fn_ajax("/collab/contract/proc/proc_contract_save_temp", data);
    })
    $('.btn_completion').click(function(){
        let tp1 = $('input[name="tc_supply_price"]').val();
        let tp2 = $('input[name="tc_vat"]').val();
        let tp3 = $('input[name="tc_total"]').val();
        let tp4 = $('input[name="tc_labor_price"]').val();
        let tp5 = $('input[name="tc_prepayment"]').val();
        let tp6 = $('input[name="tc_partprice"]').val();
        let tp7 = $('input[name="tc_balance"]').val();
        let tp8 = $('input[name="tc_fulfillment_price"]').val();
        let tp9 = $('input[name="tc_defect_repair_price"]').val();

        $('input[name="tc_supply_price"]').val(uncomma(tp1));
        $('input[name="tc_vat"]').val(uncomma(tp2));
        $('input[name="tc_total"]').val(uncomma(tp3));
        $('input[name="tc_labor_price"]').val(uncomma(tp4));
        $('input[name="tc_prepayment"]').val(uncomma(tp5));
        $('input[name="tc_partprice"]').val(uncomma(tp6));
        $('input[name="tc_balance"]').val(uncomma(tp7));
        $('input[name="tc_fulfillment_price"]').val(uncomma(tp8));
        $('input[name="tc_defect_repair_price"]').val(uncomma(tp9));

        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', tq_seq);
        if(confirm('정말로 계약을 완료하시겠습니까?')){
            fn_ajax("/collab/contract/proc/proc_contract_completion", data);
        }
    })
    $('.btn_reassess').click(function(){
        let tp1 = $('input[name="tc_supply_price"]').val();
        let tp2 = $('input[name="tc_vat"]').val();
        let tp3 = $('input[name="tc_total"]').val();
        let tp4 = $('input[name="tc_labor_price"]').val();
        let tp5 = $('input[name="tc_prepayment"]').val();
        let tp6 = $('input[name="tc_partprice"]').val();
        let tp7 = $('input[name="tc_balance"]').val();
        let tp8 = $('input[name="tc_fulfillment_price"]').val();
        let tp9 = $('input[name="tc_defect_repair_price"]').val();

        $('input[name="tc_supply_price"]').val(uncomma(tp1));
        $('input[name="tc_vat"]').val(uncomma(tp2));
        $('input[name="tc_total"]').val(uncomma(tp3));
        $('input[name="tc_labor_price"]').val(uncomma(tp4));
        $('input[name="tc_prepayment"]').val(uncomma(tp5));
        $('input[name="tc_partprice"]').val(uncomma(tp6));
        $('input[name="tc_balance"]').val(uncomma(tp7));
        $('input[name="tc_fulfillment_price"]').val(uncomma(tp8));
        $('input[name="tc_defect_repair_price"]').val(uncomma(tp9));

        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', tq_seq);
        if(confirm('정말로 재검토 요청을하시겠습니까?')){
            fn_ajax("/collab/contract/proc/proc_contract_reassess", data);
        }
    })
    $('#save_move_customer').click(function(){
        let tp1 = $('input[name="tc_supply_price"]').val();
        let tp2 = $('input[name="tc_vat"]').val();
        let tp3 = $('input[name="tc_total"]').val();
        let tp4 = $('input[name="tc_labor_price"]').val();
        let tp5 = $('input[name="tc_prepayment"]').val();
        let tp6 = $('input[name="tc_partprice"]').val();
        let tp7 = $('input[name="tc_balance"]').val();
        let tp8 = $('input[name="tc_fulfillment_price"]').val();
        let tp9 = $('input[name="tc_defect_repair_price"]').val();

        $('input[name="tc_supply_price"]').val(uncomma(tp1));
        $('input[name="tc_vat"]').val(uncomma(tp2));
        $('input[name="tc_total"]').val(uncomma(tp3));
        $('input[name="tc_labor_price"]').val(uncomma(tp4));
        $('input[name="tc_prepayment"]').val(uncomma(tp5));
        $('input[name="tc_partprice"]').val(uncomma(tp6));
        $('input[name="tc_balance"]').val(uncomma(tp7));
        $('input[name="tc_fulfillment_price"]').val(uncomma(tp8));
        $('input[name="tc_defect_repair_price"]').val(uncomma(tp9));

        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', tq_seq);
        fn_ajax("/collab/contract/proc/proc_contract_save_temp", data);
        location.href='/collab/contract/contract_custom_contract_customer?tq_seq=<?=$tq_seq?>'
    })
    function fn_callBack(data){
        if(data.alert_msg!=2){
            alert(data.msg);
        }
        if(data.code){
            if(data.type =='save'){
                location.reload();
            }
            if(data.type=='complet'){
                if(tm_type=='P'){
                    location.href='/collab/quotation_response/quotation_response_state_list';
                }else{
                    location.href='/collab/quotation_request/quotation_request_custom_state_list';
                }
            }
            if(data.type=='reassess'){
                location.reload();
            }
        }
    }

    function contract_download(){
        window.open("https://parasol.business/collab/contract/popup/contract_normal?tq_seq="+tq_seq, "_blank", "width=1050,height=800");
    }
</script>
