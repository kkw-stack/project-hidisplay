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
$where_query = " where tq_mnum = '{$_SESSION['tm_seq']}'";

$query ="select count(*) as cnt from tbl_qna {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;

$query ="select * from tbl_qna {$where_query}";

$query = $query." order by tq_status != 'C' desc ,  tq_regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
?>
<style>
    .data-list.accordion li .question.noafter a::after{content:none;}
</style>
    <div id="container" class="container my-page">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
					<div class="category blind">MY PAGE</div>
                    <h2 class="h2 aside">내 문의 리스트</h2>
                </div>
            </div>
            <div class="content-primary">
                <div class="primary-wrap">
					<ul class="data-list accordion">
                        <?foreach ($list as $key => $val){?>
						<li>
							<div class="question js-accordion-switche <?if(empty($val['tq_reContent'])){?>noafter<?}?>">
                                <a href="javascript:void(0);">
									<span class="category"><?=$get_tq_type[$val['tq_type']]?></span>
									<p><?=$val['tq_content']?></p>
									<span class="state <?if($val['tq_status']=='C'){?>complete<?}?>">
                                        <?if($val['tq_status']=='C'){?>
                                            답변완료
                                        <?}else{?>
                                            답변대기
                                        <?}?>
                                    </span> <!-- // 220622 추가 - 답변완료 일 경우  <span class="state complete">답변완료</span> -->
									<span class="date">
                                        <?=str_replace('-','-',substr($val['tq_regdate'],0,10))?>
                                    </span>
								</a>
							</div>
                            <?if(!empty($val['tq_reContent'])){?>
							<div class="answer js-accordion-content">
								<div class="text-wrap">
									<p class="text">
                                        <?=$val['tq_reContent']?>
									</p>
								</div>
							</div>
                            <?}?>
						</li>
                        <?}?>
					</ul>

                    <!-- PAGINATION -->
                    <?=get_page_html_v2($page, $total_rows, $rows,10,$subquery)?>
                    <!-- // PAGINATION -->
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->
    <script>
        $('select[name="division"]').change(function(){
            $('.form').submit();
        })
    </script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>