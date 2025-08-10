<?php
$og_title = '공지사항';
$site_title = '공지사항';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
$rows = 10;
$page = $_REQUEST['page'];
if(empty($page)){
    $page=1;
}

$query ="select count(*) as cnt from tbl_notice where tn_show = 'Y' and status ='Y'";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;

$query ="select * from tbl_notice where tn_show = 'Y' and status ='Y' order by regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
?>
<div id="container" class="container notice">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
				<div class="category blind">고객센터</div>
                <h2 class="h2 aside">공지사항</h2>
                <div class="location">
                    <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                    <a href="/collab/support/faq">고객센터</a>
                    <span class="current">공지사항</span>
                </div>
            </div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <ul class="data-list col-3 notice">
                    <?
					$i=1;
					foreach ($list as $key => $val){?>
                        <li data-aos="fade-up"     data-aos-anchor-placement="top-bottom"  data-aos-delay="<?=$i?>00">
                        <a href="/collab/support/notice_view?tn_seq=<?=$val['tn_seq']?>" class="item">
                            <div class="title ellipsis line2"><?=$val['tn_title']?></div>
                            <p class="ellipsis line3"><?=strip_tags($val['tn_content'])?></p>
                            <span class="date"><?=str_replace('-','.',substr($val['regdate'],0,10))?></span>
                        </a>
                    </li>
                    <?
						$i++;		
					}?>
                </ul>
                <!-- PAGINATION -->
                <?=get_page_html_v2($page, $total_rows, $rows,10,$subquery)?>
                <!-- // PAGINATION -->
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
// nav
nav.current(5,3);
</script>