<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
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
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/collab/contract/common.php'; ?>
<div id="container" class="container request rental">
    <div id="content">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/collab/contract/menu_common_rental.php'; ?>
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="contract-tab-wrap">
                    <ul class="tabs large normal">
                        <li class="current"><a href="#tabCon1">Step1.   표준 계약서(갑지)</a></li>
                        <li><a href="#" id="save_move_customer">Step2.  표준 계약서(을지)</a></li>
                    </ul>
                    <div id="tabCon1" class="tab-content active">
                        <form class="form" id="view_form">
                            <fieldset class="fieldset">
                                <div class="tab-inner">
                                    <div class="aside">
                                        <img src="/@resource/images/common/logo_parasol.svg" alt="ParaSol">
                                    </div>
                                    <div class="title-wrap">
                                        <h3 class="h3">장비 임대 계약서(갑지)</h3>
                                        <!--
										<button type="button" class="btn open-pop"
                                                pop-target="#popupFileUpload"><i class="ico upload" title="업로드"></i></button> -->
                                    </div>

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
                                                            <input type="text" class="input-text small" name="trc_place"  value="<?= empty($data['trc_place'])||$data['trc_place']==''?$enc->decrypt($data2['trr_location'])." ".$enc->decrypt($data2['trr_location_detail']):$data['trc_place'] ?>" placeholder="">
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
                                            <div class="field-line">
                                                <div class="field">
                                                    <span class="label">공급가액</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="trc_supply_price" value="<?=$data['trc_supply_price']?>"
                                                                   oninput="cal()" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">부가가치세</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="trc_vat" value="<?=$data['trc_vat']?>"
                                                                   oninput="cal()" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <span class="label">총액</span>
                                                    <div class="insert">
                                                        <div class="input-wrap with-text">
                                                            <span class="title">￦</span>
                                                            <input type="text" class="input-text small ta-r" name="trc_total" value="<?=$data['trc_total']?>"
                                                                   oninput="cal()" maxlength="10">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field-wrap">
                                            <h3 class="h3">대금지급방법</h3>
                                            <div class="field-line">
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
                                                             oninput="cal()" maxlength="10">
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
                                                             oninput="cal()" maxlength="10">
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
                                        <p class="form-info">위 내용을 임차인과 임대인이 협의하여 계약을 체결하고 신의에 따라 성실히 계약상의 의무를 이행할 것을 확약하며,<br>이 계약의 증거로서 계약문서를 2통 작성하여 각 1통씩 보관한다.</p>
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
                                            <div class="field-wrap left">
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
                                                        <div class="input-wrap">
                                                            <input type="text" class="input-text small" name="order_name"  value="<?=$data['order_name']?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="field-wrap right">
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


    function cal() {

        text = document.getElementsByName("trc_supply_price")[0].value;
        document.getElementsByName("trc_supply_price")[0].value = inputNumberFormat(text);
            text = document.getElementsByName("trc_vat")[0].value;
        document.getElementsByName("trc_vat")[0].value = inputNumberFormat(text);
            text = document.getElementsByName("trc_total")[0].value;
        document.getElementsByName("trc_total")[0].value = inputNumberFormat(text);
        text = document.getElementsByName("trc_prepayment")[0].value;
        document.getElementsByName("trc_prepayment")[0].value = inputNumberFormat(text);
            text = document.getElementsByName("trc_balance")[0].value;
        document.getElementsByName("trc_balance")[0].value = inputNumberFormat(text);
    }

    var tq_seq = '<?=$tq_seq?>';
    var tm_type = '<?=$_SESSION['member_info']['tm_type']?>';
    $('.btn_save').click(function(){
        let tp1 = $('input[name="trc_supply_price"]').val();
        let tp2 = $('input[name="trc_vat"]').val();
        let tp3 = $('input[name="trc_total"]').val();
        let tp4 = $('input[name="trc_prepayment"]').val();
        let tp5 = $('input[name="trc_balance"]').val();

        $('input[name="trc_supply_price"]').val(uncomma(tp1));
        $('input[name="trc_vat"]').val(uncomma(tp2));
        $('input[name="trc_total"]').val(uncomma(tp3));
        $('input[name="trc_prepayment"]').val(uncomma(tp4));
        $('input[name="trc_balance"]').val(uncomma(tp5));
        
        var form = $('#view_form')[0];
        var data = new FormData(form);
        let btntype = $(this).data('btntype');
        data.append('tq_seq', tq_seq);
        data.append('btntype', btntype);
        if(confirm('정말로 검토 요청을 하시겠습니까?')){
         fn_ajax("/collab/contract/proc/proc_rental_contract_save", data);
        }
    })
    $('.btn_temporarily').click(function(){
        let tp1 = $('input[name="trc_supply_price"]').val();
        let tp2 = $('input[name="trc_vat"]').val();
        let tp3 = $('input[name="trc_total"]').val();
        let tp4 = $('input[name="trc_prepayment"]').val();
        let tp5 = $('input[name="trc_balance"]').val();

        $('input[name="trc_supply_price"]').val(uncomma(tp1));
        $('input[name="trc_vat"]').val(uncomma(tp2));
        $('input[name="trc_total"]').val(uncomma(tp3));
        $('input[name="trc_prepayment"]').val(uncomma(tp4));
        $('input[name="trc_balance"]').val(uncomma(tp5));

        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', tq_seq);
        fn_ajax("/collab/contract/proc/proc_rental_contract_save_temp", data);
    })
    $('.btn_completion').click(function(){
        let tp1 = $('input[name="trc_supply_price"]').val();
        let tp2 = $('input[name="trc_vat"]').val();
        let tp3 = $('input[name="trc_total"]').val();
        let tp4 = $('input[name="trc_prepayment"]').val();
        let tp5 = $('input[name="trc_balance"]').val();

        $('input[name="trc_supply_price"]').val(uncomma(tp1));
        $('input[name="trc_vat"]').val(uncomma(tp2));
        $('input[name="trc_total"]').val(uncomma(tp3));
        $('input[name="trc_prepayment"]').val(uncomma(tp4));
        $('input[name="trc_balance"]').val(uncomma(tp5));

        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', tq_seq);
        if(confirm('정말로 계약을 완료하시겠습니까?')){
            fn_ajax("/collab/contract/proc/proc_contract_completion", data);
        }
    })
    $('#save_move_customer').click(function(){
        let tp1 = $('input[name="trc_supply_price"]').val();
        let tp2 = $('input[name="trc_vat"]').val();
        let tp3 = $('input[name="trc_total"]').val();
        let tp4 = $('input[name="trc_prepayment"]').val();
        let tp5 = $('input[name="trc_balance"]').val();

        $('input[name="trc_supply_price"]').val(uncomma(tp1));
        $('input[name="trc_vat"]').val(uncomma(tp2));
        $('input[name="trc_total"]').val(uncomma(tp3));
        $('input[name="trc_prepayment"]').val(uncomma(tp4));
        $('input[name="trc_balance"]').val(uncomma(tp5));

        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', tq_seq);
        fn_ajax("/collab/contract/proc/proc_rental_contract_save_temp", data);
        location.href='/collab/contract/contract_rental_contract_customer?tq_seq=<?=$tq_seq?>';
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
                    location.href='/collab/quotation_response/quotation_response_rental_state_list';
                }else{
                    location.href='/collab/quotation_request/quotation_request_rental_state_list';
                }
            }
            if(data.type=='reassess'){
                location.reload();
            }
        }
    }
    function contract_download(){
        window.open("https://parasol.business/collab/contract/popup/contract_rental?tq_seq="+tq_seq, "_blank", "width=1050,height=800");
    }

    //var tq_seq = '<?//=$tq_seq?>//';
    //$('.btn_save').click(function(){
    //    var form = $('#view_form')[0];
    //    var data = new FormData(form);
    //    data.append('tq_seq', tq_seq);
    //    fn_ajax("/collab/contract/proc/proc_rental_contract_save", data);
    //})
</script>
