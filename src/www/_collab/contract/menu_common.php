<?php
$query ="select * from tbl_quotation_master where tq_seq = '{$tq_seq}'";
$step_check = _MQ($query);
?>
<div class="content-header weight">
    <div class="header-wrap">
        <h2 class="h2 aside">맞춤형 견적 의뢰 <?if($_SESSION['member_info']['tm_type']=='P'){?>받기<?}else{?>하기<?}?></h2>
        <div class="location">
            <?if($_SESSION['member_info']['tm_type']=='P'){?>
                <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                <a href="/collab/quotation_response/quotation_response_state_list">견적 의뢰받기</a>
            <?}else{?>
                <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                <a href="/collab/quotation_request/quotation_request_main">견적 의뢰하기</a>
            <?}?>
            <span class="current">맞춤형</span>
        </div>
    </div>
    <ol class="tabs large line">
        <?if($_SESSION['member_info']['tm_type']=='P'){?>
            <li onclick="location.href='/collab/quotation_response/quotation_response_receipt?tq_seq=<?=$tq_seq?>'"><a href="javascript:void(0)">STEP1. 접수</a></li>
            <li onclick="location.href='/collab/quotation_response/quotation_response_quotation1?tq_seq=<?=$tq_seq?>'" ><a href="javascript:void(0)">STEP2. 견적</a></li>
            <li onclick="location.href='/collab/quotation_response/quotation_response_reality?tq_seq=<?=$tq_seq?>'" ><a href="javascript:void(0)">STEP3. 실사</a></li>
            <li onclick="location.href='/collab/contract/contract_custom_contract_partner?tq_seq=<?=$tq_seq?>'" class="only-pc"><a href="javascript:void(0)">STEP4. 계약</a></li>
        <?}else{?>
            <li  onclick="location.href='/collab/quotation_request/quotation_request_custom_submit_step1?tq_seq=<?=$tq_seq?>'"><span class="nonclick">STEP1. 제출</span></li>
            <li <?if($step_check['tq_step'] >= 3){?>onclick="location.href='/collab/quotation_request/quotation_request_custom_quotation?tq_seq=<?=$tq_seq?>'"<?}?>><span class="nonclick">STEP2. 견적</span></li>
            <li <?if($step_check['tq_step'] >= 5){?>onclick="location.href='/collab/quotation_request/quotation_request_custom_reality?tq_seq=<?=$tq_seq?>'"<?}?>><span class="nonclick">STEP3. 실사</span></li>
            <li <?if($step_check['tq_step'] >= 6){?>onclick="location.href='/collab/contract/contract_custom_contract_partner?tq_seq=<?=$tq_seq?>'"<?}?> class="only-pc"><span  class="nonclick">STEP4. 계약</span></li>
        <?}?>
     </ol>
</div>

<script>
    let $pathname = location.pathname;
    if($pathname.indexOf('step1') > 0){
        $('.tabs.large.line li').eq(0).addClass('current');
    }else if($pathname.indexOf('step2')> 0){
        $('.tabs.large.line li').eq(0).addClass('current');
    }else if($pathname.indexOf('step3')> 0){
        $('.tabs.large.line li').eq(0).addClass('current');
    }else if($pathname.indexOf('reality')> 0){
        $('.tabs.large.line li').eq(2).addClass('current');
    }else if($pathname.indexOf('contract')> 0){
        $('.tabs.large.line li').eq(3).addClass('current');
    }else{
        $('.tabs.large.line li').eq(1).addClass('current');
    }
</script>