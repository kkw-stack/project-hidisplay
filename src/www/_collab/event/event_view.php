<?php

include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
$te_seq = $_REQUEST['te_seq'];

if($te_seq==36){
    page_move('/collab/event/open_event');
}

if(empty($te_seq)){
    page_back('잘못된 접근입니다.');
}
$query ="select *  from tbl_event where te_show = 'Y' and status ='Y' and te_seq = {$te_seq}";
$data = _MQ($query);
if(empty($data)){
    page_back('삭제된 게시물입니다.');
}

$og_title = $data['te_title'];
$site_title = $data['te_title'];
$og_image = $data['te_thumbnail'];
$og_description = '이벤트 상세 내용 바로보기';

unset($_REQUEST['te_seq']);
$subquery = http_build_query($_REQUEST);
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<style>
    .board-contents img {width: 100%;}
</style>
<div id="container" class="container event board-view">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
				<div class="category blind">이벤트</div>
                <h2 class="h2"><?=$data['te_title']?></h2>
                <span class="board-info"><?=str_replace('-','.',substr($data['te_sdate'],0,10))."~".str_replace('-','.',substr($data['te_edate'],0,10))?></span>
            </div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="board-contents">
                    <div class="img-wrap">
                        <a href="javascript:void(0)">
                           <!--
							<picture>
                                <source srcset="<?=$data['te_thumbnail']?>" media="(max-width: 768px)" />
                                <img src="<?=$data['te_thumbnail']?>" alt="<?=$data['te_title']?>">
                            </picture>
							-->
                        </a>
                    </div>
					<?=$data['te_content']?>
                </div>

                <div class="btn-area">
                    <a class="btn normal large" onclick="location.href='/collab/event/event_list?<?=$subquery?>';">목록가기</a>
                </div>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>


<script>
	// nav
	nav.current(4,0);

    jQuery(function() {
        accordion(1);
    });
</script>