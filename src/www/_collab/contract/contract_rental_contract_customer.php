<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
@$tm_seq = $_SESSION['tm_seq'];
if(empty($tm_seq)){
    page_move('/','로그인을 해주세요.');
};
$tq_seq = $_REQUEST['tq_seq']?$_REQUEST['tq_seq']:$_SESSION['tq_seq'];
$query = "select * from (
          (select tsa.*,tm_profile as img from tbl_special_agreement tsa join tbl_member tm on tsa.tsa_mseq = tm.tm_seq  where tsa_tqseq = {$tq_seq} and tsa_type = 'C')
           union
          (select tsa.*,tp_logo as img from tbl_special_agreement tsa join tbl_partner tm on tsa.tsa_pseq = tm.tp_seq  where tsa_tqseq = {$tq_seq} and tsa_type = 'P')
           ) as T order by tsa_regdate desc";
$list = _MQ_assoc($query);

$query = "select * from tbl_quotation_master where tq_seq = {$tq_seq}";
$master_data = _MQ($query);
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/collab/contract/common.php'; ?>
<div id="container" class="container request custom">
    <div id="content">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/collab/contract/menu_common_rental.php'; ?>
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="contract-tab-wrap">
                    <ul class="tabs large normal">
                        <li><a onclick="location.href='/collab/contract/contract_rental_contract_partner?tq_seq=<?=$tq_seq?>'">Step1.  표준 계약서(갑지)</a></li>
                        <li class="current"><a >Step2. 표준 계약서(을지)</a></li>
                    </ul>
                    <div id="tabCon1" class="tab-content">

                    </div>
                    <div id="tabCon2" class="tab-content active">
                        <div class="tab-inner">
                            <div class="aside">
                                <img src="/@resource/images/common/logo_parasol.svg" alt="ParaSol">
                            </div>
                            <div class="title-wrap">
                                <h3 class="h3">특약 사항</h3>
                                <a href="javascript:void(0);" onclick="contract2_download()" class="btn download">표준 계약서(을지) 전문 보기<i class="ico arrow"></i></a>
                            </div>
                            <div class="change-data-wrap">
                                <form action="" class="form" style="flex: 1;">
                                    <fieldset class="fieldset">
                                        <div class="data-wrap normal write">
                                            <h4 class="h4">기재 내용</h4>
                                            <ul class="data-list normal">
                                                <?foreach ($list as $key => $val){?>
                                                    <li>
                                                        <div class="item-wrap">
                                                            <?if($val['tsa_type']=='C'){?>
                                                                <div class="thumb"><img src="<?=$val['img']?>" alt=""></div>
                                                            <?}else{?>
                                                                <div class="thumb"><img src="<?=$val['img']?>" alt=""></div>
                                                            <?}?>
                                                            <div class="text-wrap">
                                                                <div class="title">특약사항<?=$key+1?></div>
                                                                <div class="address"><?=nl2br($val['tsa_content'])?></div>
                                                            </div>
                                                        </div>
                                                        <?if($master_data['tq_step'] ==6 && $master_data['tq_pcomplete']=='N' && $master_data['tq_mcomplete']=='N') {?>
                                                        <div class="insert-wrap">
                                                            <div class="insert">
                                                                <textarea class="textarea" name="" id="tsa_content<?=$val['tsa_seq']?>"></textarea>
                                                            </div>
                                                            <div class="btn-area">
                                                                <button class="btn normal medium btn_modify" data-seq = "<?=$val['tsa_seq']?>">특약사항 수정</button>
                                                            </div>
                                                        </div>
                                                        <?}?>
                                                        <div class="date"><?=str_replace('-',',',substr($val['tsa_regdate'],0,10))?></div>
                                                    </li>
                                                <?}?>
                                            </ul>
                                            <?if($master_data['tq_step'] ==6 && $master_data['tq_pcomplete']=='N' && $master_data['tq_mcomplete']=='N') {?>
                                            <div class="insert-wrap full">
                                                <div class="insert">
                                                    <textarea class="textarea" name="tsa_content" id="tsa_content"></textarea>
                                                </div>
                                                <div class="btn-area">
                                                    <button class="btn normal medium customer_btn_save" type="button">특약사항 등록</button>
                                                </div>
                                            </div>
                                            <?}?>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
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
<!--                        <div class="btn-area">-->
<!--                            <button class="btn normal large" onclick="contract_download()">다운로드</button>-->
<!--                            --><?//if($master_data['tq_step'] ==6 && $master_data['tq_pcomplete']=='N' && $master_data['tq_mcomplete']=='N') {?>
<!--                                <button type="button" class="btn dark large btn_review">검토요청</button>-->
<!--                            --><?//}?>
<!--                                                       <button class="btn dark large">메일 발송</button>-->
<!--                             <button class="btn normal large">재검토 요청</button> -->
<!--                             <button class="btn dark large">계약 완료</button> -->
<!--                        </div>-->
                    </div>
                </div>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
    var tq_seq = '<?=$tq_seq?>';
    var tm_type = '<?=$_SESSION['member_info']['tm_type']?>';
    $('.btn_save').click(function(){
        var form = $('#view_form')[0];
        var data = new FormData(form);
        let btntype = $(this).data('btntype');
        data.append('tq_seq', tq_seq);
        data.append('btntype', btntype);
        data.append('type', 'customer');
        if(confirm('정말로 검토 요청을 하시겠습니까?')){
            fn_ajax("/collab/contract/proc/proc_rental_contract_save", data);
        }
    })

    $('.btn_completion').click(function(){
        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', tq_seq);
        if(confirm('정말로 계약을 완료하시겠습니까?')){
            fn_ajax("/collab/contract/proc/proc_contract_completion", data);
        }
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

    $('.btn_modify').click(function(){
        tsa_seq = $(this).data('seq');
        tsa_content = $('#tsa_content'+tsa_seq).val();
        $.ajax({
            url : '/collab/contract/proc/proc_contract_customer',
            data : {tsa_content:tsa_content,tq_seq:tq_seq,tsa_seq:tsa_seq},
            type : 'post',
            dataType : 'json',
            success : function(data){
                alert(data.msg);
                if(data.code){
                    location.reload();
                }
            }
        })
    })
    $('.btn_review').click(function(){
        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', tq_seq);
        if(confirm('정말로 검토 요청을 하시겠습니까?')){
            fn_ajax("/collab/contract/proc/proc_contract_customer_review", data);
        }
    })


    $('.customer_btn_save').click(function(){
        tsa_content = $('#tsa_content').val();
        $.ajax({
            url : '/collab/contract/proc/proc_contract_customer',
            data : {tsa_content:tsa_content,tq_seq:tq_seq},
            type : 'post',
            dataType : 'json',
            success : function(data){
                alert(data.msg);
                if(data.code){
                    location.reload();
                }
            }
        })
    })

    function contract_download(){
        window.open("https://parasol.business/collab/contract/popup/contract_rental?tq_seq="+tq_seq, "_blank", "width=1050,height=800");
    }

    function contract2_download(){
        window.open("https://parasol.business/collab/contract/popup/pop_rental", "_blank", "width=1050,height=700");
    }

</script>
