<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php

@$tm_seq = $_SESSION['tm_seq'];
if(empty($tm_seq)){
    page_move('/collab/member/login','로그인을 해주세요.');
};


$rows = 10;
$page = $_REQUEST['page'];

if(empty($page)){
    $page=1;
}

$type = $_SESSION['member_info']['tm_type'];
if($type=='P'){
    $mseq = $_SESSION['member_info']['tm_refPartner'];
    $where_query = " where tq_pseq = '{$mseq}'";
    $query ="select count(*) as cnt from tbl_quotation_request where tq_pseq = '{$_SESSION['member_info']['tm_refPartner']}' and (tq_step = 1 or tq_step = 3 ) and tq_status='Y'";
}else{
    $mseq = $_SESSION['tm_seq'];
    $where_query = " where tq_mseq = '{$mseq}'";
    $query ="select count(*) as cnt from tbl_quotation_request where tq_mseq = '{$_SESSION['tm_seq']}' and tq_step = 2 and tq_status='Y' ";
}
if(!empty($sch_type)){
    if($sch_type==5){
        $where_query .= " and tq_status = 'N' ";
    }else{
        $where_query .= " and tq_step = {$sch_type} and tq_status = 'Y' ";
    }
}
$quotation_cnt = _MQ($query);
$query ="select count(*) as cnt from tbl_quotation_request {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;

$query ="select * from tbl_quotation_request {$where_query}";

$query = $query." order by tq_status , tq_step, tq_regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
var_dump($query)
?>

    <div id="container" class="container my-page">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
                    <div class="category blind">MY PAGE</div>
                    <h2 class="h2 aside">견적 문의 관리</h2>
                    <div class="notification"> <!-- RE: 텍스트 마크업 수정 -->
                        <i class="ico notice_02"></i>
                        총 <span class="fc-red"><?=$total_rows?></span>건의 견적요청 중 <span class="fc-red"><?=$quotation_cnt['cnt']?></span>건이 답변을<br class="for-mo"> 기다리고 있습니다.
                    </div>
                </div>
            </div>

            <div class="content-primary">
                <div class="primary-wrap">
					<!-- 220622 add -->
					<form class="form">
						<fieldset class="fieldset">
							<div class="sort-area right">
								<select class="select medium light" id="sch_type" name="sch_type">
                                    <?if($type=='P'){?>
                                        <option value="">전체</option>
                                        <option <?if($sch_type=='1'){?>selected<?}?> value="1">견적요청</option>
                                        <option <?if($sch_type=='2'){?>selected<?}?> value="2">진행대기</option>
                                        <option <?if($sch_type=='3'){?>selected<?}?> value="3">진행요청</option>
                                        <option <?if($sch_type=='4'){?>selected<?}?> value="4">견적문의완료</option>
                                        <option <?if($sch_type=='5'){?>selected<?}?> value="5">견적취소</option>
                                    <?}else{?>
                                        <option value="">전체</option>
                                        <option <?if($sch_type=='1'){?>selected<?}?> value="1">견적요청</option>
                                        <option <?if($sch_type=='2'){?>selected<?}?> value="2">견적수신</option>
                                        <option <?if($sch_type=='3'){?>selected<?}?> value="3">진행요청</option>
                                        <option <?if($sch_type=='4'){?>selected<?}?> value="4">견적문의완료</option>
                                        <option <?if($sch_type=='5'){?>selected<?}?> value="5">견적취소</option>
                                    <?}?>
								</select>
							</div>
						</fieldset>
					</form>
					<!-- // 220622 add -->
                    <div class="table-item-wrap <?if($type=='P'){?>col-4<?}else{?>col-3<?}?>">
                        <ul class="title-list for-pc">
                            <li class="ta-l">견적요청 정보</li>
                            <?if($type=='P'){?>
                               <li> 요청고객</li>
                            <?}?>
                            <li>진행상태</li>
                            <li>요청일</li>
                        </ul>
                        <ul class="data-list">
                            <?foreach ($list as $key => $val){?>
                            <li>
                                <div class="item i1">
                                    <?if($type=='P'){?>
                                        <a href="javascript:void(0)"  onclick="location.href='/collab/quotation/quotation_response_step<?=$val['tq_step']?>?seq=<?=$val['tq_seq']?>'">
                                        <span class="ellipsis text">
                                            <?=$val['tq_request_type']==1?$val['tq_ptn_cname']:'개인'?>_<?if($val['tq_order_type'] == 1) { ?>구매<? } else { ?>렌탈<? }?><?if(!empty($val['tq_price'])){?>_<?=$val['tq_price']?>만원<?}?>
                                        </span>
                                    </a>
                                    <?}else{?>
                                        <a href="javascript:void(0)"  onclick="location.href='/collab/quotation/quotation_request_step<?=$val['tq_step']?>?seq=<?=$val['tq_seq']?>'">
                                            <?if(!empty($val['tq_pfseq'])){?>
                                                <?
                                                $query ="select tp_name,tp_title,tp_skill from tbl_partner tp join tbl_portfolio tpf on tp.tp_seq = tpf.tp_partner_seq where tpf.tp_seq = '{$val['tq_pfseq']}'";
                                                $quotation_title = _MQ($query);
                                                ?>
                                            <span class="ellipsis text"><?=$quotation_title['tp_name']."_".$quotation_title['tp_title']."_".$config['tp_skill'][$quotation_title['tp_skill']]?></span>
                                            <?}else{?>
                                                <?
                                                $query ="select tp_name from tbl_partner  where tp_seq = '{$val['tq_pseq']}'";
                                                $quotation_title = _MQ($query);
                                                ?>
                                                <span class="ellipsis text"><?=$quotation_title['tp_name']?></span>
                                            <?}?>
                                        </a>
                                    <?}?>
                                </div>
                                <?if($type=='P'){?>
                                    <div class="item i2">
                                        <span class="text"><?=$val['tq_cl_name']?></span >
                                    </div>
                                <?}?>
                                <div class="item  <?if($type=='P'){?>i3<?}else{?>i2<?}?>">
                                    <span class="progress
                                    <?if($val['tq_step']==1 && $val['tq_status']=='Y'){?>stand-by<?}else if(($val['tq_step']==2 || $val['tq_step']==3)  && $val['tq_status']=='Y'){?>ing<?}else{?>complete<?}?>">
                                        <?if($val['tq_status']=='Y'){?>
                                        <?=$config['tq_step_p'][$val['tq_step']] ?>
                                        <?}else{?>
                                            요청취소
                                        <?}?>
                                    </span>
                                    <!-- [D] 진행상태:
									.progress.stand-by : 답변 대기 , 견적 취소, 진행 대기
									.progress.ing : 진행 요청 , 견적 요청
									.progress.complete : 견적 완료, 견적 문의완료
									-->
                                </div>
                                <div class="item <?if($type=='P'){?>i4<?}else{?>i3<?}?>">
                                    <span class="text"><?=substr($val['tq_regdate'],0,10)?></span >
                                </div>
                            </li>
                            <?}?>
                        </ul>
                        <?=get_page_html_v2($page, $total_rows, $rows,10,$subquery)?>
                    </div>
                </div>
            </div>
<!--            <div class="content-primary">-->
<!--                <div class="primary-wrap">-->
<!--                    <div class="contract-tab-wrap">-->
<!--                        <div id="tabCon2" class="tab-content active">-->
<!--                            <div class="tab-inner" style="padding: 0">-->
<!--                                <div class="change-data-wrap">-->
<!--                                    <form action="" class="form" style="flex: 1;">-->
<!--                                        <fieldset class="fieldset">-->
<!--                                            <div class="data-wrap normal write">-->
<!--                                                <ul class="data-list normal">-->
<!--                                                    <li >-->
<!--                                                        <div class="item-wrap" style="width: 100%">-->
<!--                                                            -->
<!--                                                            <div class="text-wrap" >-->
<!--                                                                <div style="width: 200px; display: inline-block"><span class="title" >번호</span></div>-->
<!--                                                                <div style="width: 200px; display: inline-block"><span class="title" >견적요청 정보</span></div>-->
<!--                                                                <div style="width: 200px; display: inline-block"><span class="title" >진행상태</span></div>-->
<!--                                                                <div style="width: 200px; display: inline-block"><span class="title" >요청일</span></div>-->
<!--                                                            </div>-->
<!--                                                        </div>-->
<!--                                                    </li>-->
<!--                                                    --><?//foreach ($list as $key => $val){?>
<!--                                                    <li>-->
<!--                                                        <div class="item-wrap" style="width: 100%">-->
<!--                                                            <div class="text-wrap">-->
<!--                                                                <div style="width: 200px; display: inline-block"> <span  class="title">--><?//=$numbering--?><!--</span></div>-->
<!--                                                                --><?//if($type=='P'){?>
<!--                                                                    <div style="width: 200px; display: inline-block"> <span class="title" style="cursor: pointer" onclick="location.href='/collab/quotation/quotation_response_step--><?//= $val['tq_step']?><?//=$val['tq_seq']?><?//=$val['tq_content']?><!--</span></div>-->
<!--                                                                    <div style="width: 200px; display: inline-block"><span class="title">--><?//=$config['tq_step_p'][$val['tq_step']] ?><!--</span></div>-->
<!--                                                                --><?//}else{?>
<!--                                                                    <div style="width: 200px; display: inline-block"> <span class="title" style="cursor: pointer" onclick="location.href='/collab/quotation/quotation_request_step--><?//= $val['tq_step']?><?//=$val['tq_seq']?><?//=$val['tq_content']?><!--</span></div>-->
<!--                                                                    <div style="width: 200px; display: inline-block"> <span class="title">--><?//=$config['tq_step_c'][$val['tq_step']] ?><!--</span></div>-->
<!--                                                                --><?//}?>
<!--                                                                <div style="width: 200px; display: inline-block"><span class="address">--><?//=str_replace('-',',',substr($val['tq_regdate'],0,10))?><!--</span></div>-->
<!--                                                            </div>-->
<!--                                                        </div>-->
<!--                                                    </li>-->
<!--                                                    --><?//}?>
<!--                                                </ul>-->
<!--                                            </div>-->
<!--                                        </fieldset>-->
<!--                                    </form>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!---->
<!--                    --><?//=get_page_html_v2($page, $total_rows, $rows,10,$subquery)?>
<!--                </div>-->
<!--            </div>-->
        </div><!-- // #content -->
    </div><!-- // #container -->

    <script>
        $('select[name="sch_type"]').change(function(){
            sch_type = $('#sch_type').val();
            location.href = '/collab/quotation/quotation_list?sch_type='+sch_type;
        })

    </script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>