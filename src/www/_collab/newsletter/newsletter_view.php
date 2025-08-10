<?php

include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
if(empty($seq)){
    page_back('잘못된 접근입니다.');
}
$query ="select *  from tbl_news where tn_show = 'Y' and status ='Y' and tn_seq = {$seq}";
$data = _MQ($query);
if(empty($data)){
    page_back('삭제된 게시물입니다.');
}

$og_title = $data['tn_title'];
$site_title = $data['tn_title'];
$og_description = '뉴스캐스트 상세 내용 바로 보기';
$og_image = $data['tn_thumbnail'];

$query ="update tbl_news set tn_pv = tn_pv +1  where tn_seq = {$seq}";
_MQ_noreturn($query);

$where_query = " where tn_show = 'Y' and status ='Y'  ";
if(!empty($tn_categori)){
    $tn_categori_val = implode(',',$tn_categori);
    $where_query .= " and tn_categori in ({$tn_categori_val})";
}
if(!empty($tn_industry)){
    $tn_industry_val = implode(',',$tn_industry);
    $where_query .= " and tn_industry in ({$tn_industry_val})";
}

if(!empty($tn_product)){
    $tn_product_val = implode(',',$tn_product);
    $where_query .= " and tn_product in ({$tn_product_val})";
}

if(!empty($sdate)){
    $where_query.=" and date(regdate) >='".$sdate."'";
}
if(!empty($edate)){
    $where_query.=" and date(regdate) <='".$edate."'";
}
$query = "select * from tbl_news {$where_query}  and regdate <= '{$data['regdate']}' and tn_seq <> {$data['tn_seq']}  order by  regdate desc, tn_seq desc limit 1";
$prev_data = _MQ($query);
$query = "select * from tbl_news {$where_query} and regdate >= '{$data['regdate']}' and tn_seq <> {$data['tn_seq']}  order by regdate asc , tn_seq asc  limit 1";
$next_data = _MQ($query);
unset($_REQUEST['seq']);
$subquery = http_build_query($_REQUEST);
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<div id="container" class="container news detail">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
                <div class="category blind">뉴스캐스트</div>
                <h2 class="h2">뉴스캐스트<br></h2>
                <!-- <span class="category">Component</span>
                <h2 class="h2 ellipsis line2">김해련 태경그룹 회장"그린뉴딜 신소재로 50개국</h2>
                <span class="board-info">2019.01.31</span> -->
            </div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="detail-wrap">
                    <div class="detail-header">
                        <div class="flex-both">
                            <p class="hashtag">
                                <?if(!empty($data['tn_categori'])){?>
                                <?foreach(explode(',',$data['tn_categori']) as $key2 => $val2){?>
                                    <span><?=$config['tn_categori'][$val2]?></span>
                                <?}?>
                                <?}?>
                                <?if(!empty($data['tn_industry'])){?>
                                <?foreach(explode(',',$data['tn_industry']) as $key2 => $val2){?>
                                    <span><?=$config['tn_industry'][$val2]?></span>
                                <?}?>
                                <?}?>
                                <?if(!empty($data['tn_product'])){?>
                                <?foreach(explode(',',$data['tn_product']) as $key2 => $val2){?>
                                    <span><?=$config['tn_product'][$val2]?></span>
                                <?}?>
                                <?}?>
                            </p>
                            </p>
                        </div>
                        <div class="text-wrap">
                            <h3 class="h3"> <?=$data['tn_title']?></h3>
                            <div class="date"><?=substr($data['regdate'],0,10)?></div>
                        </div>
                    </div>
                    <div class="detail-body">
                      <?=$data['tn_content']?>
                    </div>
                    <div class="view-pagination">
                        <button type="button" onclick="location.href='/collab/newsletter/newsletter_view?seq=<?=$prev_data['tn_seq']?>&<?=$subquery?>'"  class="prev" <?if(empty($prev_data)){?>disabled <?}?>><!--[D] 이전(또는 다음) 글 없는 경우 disabled 활성화  -->
                            <i class="ico page-arr"></i>이전
                        </button>
                        <button type="button" onclick="location.href='/collab/newsletter/newsletter_view?seq=<?=$next_data['tn_seq']?>&<?=$subquery?>'"  class="next" <?if(empty($next_data)){?>disabled<?}?>>다음<i class="ico page-arr" ></i></button>
						<!-- 220916 수정 -->
                        <a href="/collab/newsletter/newsletter_list?<?=$subquery?>" class="btn large normal">
							목록가기
							<!-- <i class="ico list-menu"><span class="blind">목록</span></i> -->
                        </a>
						<!-- // 220916 수정 -->
                    </div>
                </div>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
// nav
nav.current(3,0);
</script>