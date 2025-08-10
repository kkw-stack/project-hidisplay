<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php



$tn_seq = $_REQUEST['tn_seq'];
if(empty($tn_seq)){
    page_back('잘못된 접근입니다.');
}
$query ="select *  from tbl_news where tn_show = 'Y' and status ='Y' and tn_seq = {$tn_seq}";
$data = _MQ($query);
if(empty($data)){
    page_back('삭제된 게시물입니다.');
}
?>
<div id="container" class="container news board-view">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
				<?
					// print_r($config['news_category']);
				?>
				<!-- 220614
					[D] $config['news_category'] Array 변경
						[1] 컴포넌트 > Component
						[2] 산업동향 > 정책동향
				-->
				<div class="category blind">뉴스캐스트</div>
                <span class="category"><?=$config['news_category'][$data['tn_division']]?></span>
                <h2 class="h2 ellipsis line2"><?=$data['tn_title']?></h2>
                <span class="board-info"><?=str_replace('-','.',substr($data['regdate'],0,10))?></span>
            </div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="board-contents">
                   <!--
					<div class="img-wrap">
                        <img src="<?=$data['tn_thumbnail']?>" alt="">
                    </div>
					-->
                    <p class="text"><?=($data['tn_content'])?></p>
                </div>

                <div class="btn-area">
                    <a class="btn normal large" onclick="history.back();">목록가기</a>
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