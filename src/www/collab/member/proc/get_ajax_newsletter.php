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

$query ="select count(*) as cnt from tbl_choice tc join tbl_news tn on tc.tc_tn_seq = tn.tn_seq 
where tc_type = 'N'  and tn_show = 'Y' and status ='Y' and tc_like ='TRUE' and tc_tm_seq = '{$tm_seq}'  and tc_isDel <> 'TRUE'";
$data = _MQ($query);

$total_rows = $data['cnt'];

if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;

$query ="select tc.* from tbl_choice tc join tbl_news tn on tc.tc_tn_seq = tn.tn_seq  where tc_type = 'N' and tc_like ='TRUE' and tc_tm_seq = '{$tm_seq}' 
    and tc_isDel <> 'TRUE' and tn_show = 'Y' and status ='Y' order by tc_seq desc  limit {$from} , {$rows}";
$newsletter_list_scrap = _MQ_assoc($query);
if(!empty($newsletter_list_scrap)){
?>
    <div class="title-area">
        <h3 class="h2">스크랩한 D 이야기</h3>
    </div>
    <article class="list-wrap">
        <ul class="data-list">
            <? foreach($newsletter_list_scrap as $index => $val){
                $query ="select * from tbl_news where tn_seq ='{$val['tc_tn_seq']}' and tn_show = 'Y' and status ='Y' ";
                $data_news = _MQ($query);
                ?>
                <li>
                    <div class="item article">
                        <div class="img-wrap">
                            <img src="<?=$data_news['tn_thumbnail']?>" alt="{news-title}">
                        </div>
                        <div class="detail-wrap">
                            <div class="wrap-top">
                                <div class="flex-between">
                                    <p class="hashtag">
                                        <?if(!empty($data_news['tn_categori'])){?>
                                            <? foreach (explode(',', $data_news['tn_categori']) as $key2 => $val2) { ?>
                                                <span><?= $config['tn_categori'][$val2] ?></span>
                                            <? } ?>
                                        <?}?>
                                        <?if(!empty($data_news['tn_industry'])){?>
                                            <? foreach (explode(',', $data_news['tn_industry']) as $key2 => $val2) { ?>
                                                <span><?= $config['tn_industry'][$val2] ?></span>
                                            <? } ?>
                                        <?}?>
                                        <?if(!empty($data_news['tn_product'])){?>
                                            <? foreach (explode(',', $data_news['tn_product']) as $key2 => $val2) { ?>
                                                <span><?= $config['tn_product'][$val2] ?></span>
                                            <? } ?>
                                        <?}?>
                                    </p>

                                    <button type="button" class="btn bookmark active"  data-type="뉴스" title="북마크" tposeq='<?=$data_news['tn_seq']?>' eq='<?=$index?>'>
                                        <ico class="ico bookmark small"></ico>
                                    </button>
                                </div>

                                <a href="/collab/newsletter/newsletter_view?seq=<?=$val['tc_tn_seq']?>" class="text-wrap">
                                    <p class="title"><?=$data_news['tn_title']?></p>
                                    <p class="text"><?=strip_tags($data_news['tn_content'])?></p>
                                </a>
                            </div>

                            <div class="wrap-bottom">
                                <div class="source"  <?if(!empty($data_news['tn_link'])){?> onclick="window.open('<?=$data_news['tn_link']?>')" style="cursor: pointer"<?}?>>
                                    <span><?= substr($data_news['regdate'], 0, 10) ?></span>
                                    <?if(!empty($data_news['tn_source'])){?>
                                        <span>출처: <?=$data_news['tn_source']?></span>
                                    <?}?>
                                </div>
                                <?if(!empty($data_news['tn_eq_link'])){?>
                                    <div class="btn-area">
                                        <a href="<?=$data_news['tn_eq_link']?>"
                                           class="btn normal small" target="_blank"><?=$config['tn_product'][$data_news['tn_btn_name']]?> 자세히 알아보기</a>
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