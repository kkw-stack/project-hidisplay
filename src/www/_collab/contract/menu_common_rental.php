<?php
$query ="select * from tbl_quotation_master where tq_seq = '{$tq_seq}'";
$step_check = _MQ($query);
?>

<div class="content-header weight">
    <div class="header-wrap">
        <h2 class="h2 aside">표준형(렌탈) 견적 의뢰 <?if($_SESSION['member_info']['tm_type']=='P'){?>받기<?}else{?>하기<?}?></h2>
        <div class="location">
            <?if($_SESSION['member_info']['tm_type']=='P'){?>
                <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                <a href="/collab/quotation_response/quotation_response_rental_state_list">견적 의뢰받기</a>
            <?}else{?>
                <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                <a href="/collab/quotation_request/quotation_request_main">견적 의뢰하기</a>
            <?}?>
            <span class="current">표준형(렌탈)</span>
        </div>
    </div>
    <ol class="tabs large line">
        <?if($_SESSION['member_info']['tm_type']=='P'){?>

            <li onclick="location.href='/collab/quotation_response/quotation_response_rental_receipt?tq_seq=<?=$tq_seq?>'"><span>STEP1. 접수</span></li>
            <li <?if($step_check['tq_step'] >= 2){?>onclick="location.href='/collab/quotation_response/quotation_response_rental_quotation?tq_seq=<?=$tq_seq?>'"<?}?>><span>STEP2. 견적</span></li>
            <li <?if($step_check['tq_step'] >= 6){?>onclick="location.href='/collab/contract/contract_rental_contract_partner?tq_seq=<?=$tq_seq?>'"<?}?> class="only-pc"><span>STEP3. 계약</span></li>
        <?}else{?>
            <li onclick="location.href='/collab/quotation_request/quotation_request_rental_submit?tq_seq=<?=$tq_seq?>'"><span>STEP1. 제출</span></li>
            <li <?if($step_check['tq_step'] >= 5){?>onclick="location.href='/collab/quotation_request/quotation_request_rental_quotation?tq_seq=<?=$tq_seq?>'"<?}?>><span>STEP2. 견적</span></li>
            <li <?if($step_check['tq_step'] >= 6){?>onclick="location.href='/collab/contract/contract_rental_contract_partner?tq_seq=<?=$tq_seq?>'"<?}?> class="only-pc"><span>STEP3. 계약</span></li>
        <?}?>
    </ol>
</div>
<script>
    let $pathname = location.pathname;
    if($pathname.indexOf('submit') > 0){
        $('.tabs.large.line li').eq(0).addClass('current');
    }else if($pathname.indexOf('quotation')> 0){
        $('.tabs.large.line li').eq(1).addClass('current');
    }else{
        $('.tabs.large.line li').eq(2).addClass('current');
    }
</script>