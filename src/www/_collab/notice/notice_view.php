<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
$tn_seq = $_REQUEST['tn_seq'];
if(empty($tn_seq)){
    page_back('잘못된 접근입니다.');
}
$query ="select *  from tbl_notice where tn_show = 'Y' and status ='Y' and tn_seq = {$tn_seq}";
$data = _MQ($query);
if(empty($data)){
    page_back('삭제된 게시물입니다.');
}
?>
    <div id="container" class="container news board-view">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
					<div class="category blind">공지사항</div>
                    <h2 class="h2 ellipsis line2"><?=$data['tn_title']?></h2>
                    <span class="board-info"><?=str_replace('-','.',substr($data['regdate'],0,10))?></span>
                </div>
            </div>
            <div class="content-primary">
                <div class="primary-wrap">
                    <div class="board-contents">
                        <div class="img-wrap">
                            <img src="<?=$data['tn_thumbnail']?>" alt="">
                        </div>
                       <?=$data['tn_content']?>
                    </div>

                    <div class="btn-area">
                        <a class="btn normal large" onclick="location.href='/collab/support/notice'">목록가기</a>
                    </div>
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
// nav
nav.current(5,3);
</script>