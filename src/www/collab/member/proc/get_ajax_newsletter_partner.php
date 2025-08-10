<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
@$tm_seq = $_SESSION['tm_seq'];
$rows = 3;
if(empty($page)){
    $page=1;
}

$query ="select count(*) as cnt from tbl_news where tn_show = 'Y' and status ='Y' and tn_p_show ='Y'";
$data = _MQ($query);

$total_rows = $data['cnt'];

if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;

$query ="select * from tbl_news where tn_show = 'Y' and status ='Y' and tn_p_show ='Y' order by regdate desc  limit {$from} , {$rows}";
$newsletter_list = _MQ_assoc($query);
if(!empty($newsletter_list)){
?>
    <div class="title-area">
        <h3 class="h2">스크랩한 D 이야기</h3>
    </div>
    <article class="list-wrap">
        <ul class="data-list">
            <? foreach($newsletter_list as $index => $val){
                ?>
                <li>
                    <div class="item article">
                        <div class="img-wrap">
                            <img src="<?=$val['tn_thumbnail']?>" alt="{news-title}">
                        </div>
                        <div class="detail-wrap">
                            <div class="wrap-top">
                                <div class="flex-between">
                                    <p class="hashtag">
                                        <?if(!empty($val['tn_categori'])){?>
                                            <? foreach (explode(',', $val['tn_categori']) as $key2 => $val2) { ?>
                                                <span><?= $config['tn_categori'][$val2] ?></span>
                                            <? } ?>
                                        <?}?>
                                        <?if(!empty($val['tn_industry'])){?>
                                            <? foreach (explode(',', $val['tn_industry']) as $key2 => $val2) { ?>
                                                <span><?= $config['tn_industry'][$val2] ?></span>
                                            <? } ?>
                                        <?}?>
                                        <?if(!empty($val['tn_product'])){?>
                                            <? foreach (explode(',', $val['tn_product']) as $key2 => $val2) { ?>
                                                <span><?= $config['tn_product'][$val2] ?></span>
                                            <? } ?>
                                        <?}?>
                                    </p>
                                </div>

                                <a href="/collab/newsletter/newsletter_view?seq=<?=$val['tn_seq']?>" class="text-wrap">
                                    <p class="title"><?=$val['tn_title']?></p>
                                    <p class="text"><?=strip_tags($val['tn_content'])?></p>
                                </a>
                            </div>

                            <div class="wrap-bottom">
                                <div class="source"  <?if(!empty($val['tn_link'])){?> onclick="window.open('<?=$val['tn_link']?>')" style="cursor: pointer"<?}?>>
                                    <span><?= substr($val['regdate'], 0, 10) ?></span>
                                    <?if(!empty($val['tn_source'])){?>
                                        <span>출처: <?=$val['tn_source']?></span>
                                    <?}?>
                                </div>
                                <?if(!empty($val['tn_eq_link'])){?>
                                    <div class="btn-area">
                                        <a href="<?=$val['tn_eq_link']?>"
                                           class="btn normal small" target="_blank"><?=$config['tn_product'][$val['tn_btn_name']]?> 자세히 알아보기</a>
                                    </div>
                                <?}?>
                            </div>
                        </div>
                    </div>
                </li>
            <?}?>
        </ul>
        <?=get_page_html_v2($page, $total_rows, $rows,10,$subquery)?>
    </article>
<?}?>