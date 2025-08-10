<?php
$og_title = '뉴스캐스트';
$site_title = '뉴스캐스트';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php

$rows = 10;
$add_order = '';


if (empty($page)) {
    $page = 1;
}

$where_query = " where tn_show = 'Y' and status ='Y'  ";
if (!empty($tn_categori)) {
    $where_query .= "and ( ";
    foreach($tn_categori as $key => $val){
        if($key==0) {
            $where_query .= " tn_categori like '%{$val}%' ";
        }else{
            $where_query .= " or tn_categori like '%{$val}%'";
        }
    }
    $where_query .= " ) ";
}
if (!empty($tn_industry)) {
    $where_query .= "and ( ";
    foreach($tn_industry as $key => $val){
        if($key==0) {
            $where_query .= " tn_industry like '%{$val}%' ";
        }else{
            $where_query .= " or tn_industry like '%{$val}%'";
        }
    }
    $where_query .= " ) ";
}

if (!empty($tn_product)) {
    $where_query .= "and ( ";
    foreach($tn_product as $key => $val){
        if($key==0) {
            $where_query .= " tn_product like '%{$val}%' ";
        }else{
            $where_query .= " or tn_product like '%{$val}%'";
        }
    }
    $where_query .= " ) ";
    echo $where_query;
}

if(!empty($sdate)){
    $where_query.=" and date(regdate) >='".$sdate."'";
}
if(!empty($edate)){
    $where_query.=" and date(regdate) <='".$edate."'";
}

if(!empty($seq)){
//    $add_order = " tn_seq = '{$seq}' desc ,";
}


$query = "select count(*) as cnt from tbl_news {$where_query} ";

$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;

$query = "select * from tbl_news {$where_query} ";
$query = $query . "order by {$add_order} regdate desc , tn_seq desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);

$subquery = http_build_query($_REQUEST);
unset($_REQUEST['page']);
$nonage_subquery = http_build_query($_REQUEST);

?>
    <script src="/@resource/js/lib/jquery-ui.js"></script>
    <div id="container" class="container news">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
                    <div class="category blind">뉴스캐스트</div>
                    <h2 class="h2 aside">뉴스캐스트</h2>
                    <div class="location">
                        <a href="https://mat.lgdisplay.com/dejaview_kr4" class="btn link" target="_blank">구독하기</a>
                    </div>
                </div>
            </div>
            <div class="content-primary">
                <div class="primary-wrap">
                    <form class="form" autocomplete="off" id="search_form">
                        <fieldset class="fieldset">
                            <div class="field">
                                <div class="label">
                                    날짜
                                </div>
                                <div class="insert multiple">
										<span class="option date">
											<input type="text" class="date inp_date" name="sdate" value="<?=$sdate?>" placeholder="날짜 선택하기">
										</span>
                                    <em class="mark">~</em>
                                    <span class="option date">
											<input type="text" class="date inp_date" name="edate" value="<?=$edate?>" placeholder="날짜 선택하기">
										</span>
                                </div>
                            </div>
                            <div class="field">
                                <div class="label">
                                    내용
                                </div>
                                <div class="insert multiple">
                                    <? foreach ($config['tn_categori'] as $key => $val) { ?>
                                        <span class="option">
                                            <input type="checkbox" class="checkbox" name="tn_categori[]"
                                                   id="categori<?= $key ?>" <? if (in_array($key,
                                                $tn_categori)){ ?>checked
                                                    <? } ?> value="<?= $key ?>"><label
                                                    for="categori<?= $key ?>"><?=$val?></label>
                                        </span>
                                    <? } ?>
                                </div>
                            </div>
                            <div class="field">
                                <div class="label">
                                    산업
                                </div>
                                <div class="insert multiple">
                                    <? foreach ($config['tn_industry'] as $key => $val) { ?>
                                        <span class="option">
                                            <input type="checkbox" class="checkbox" name="tn_industry[]"
                                                   id="industry<?= $key ?>" <? if (in_array($key,
                                                $tn_industry)){ ?>checked
                                                    <? } ?> value="<?= $key ?>"><label
                                                    for="industry<?= $key ?>"><?=$val?></label>
                                        </span>
                                    <? } ?>
                                </div>
                            </div>
                            <div class="field">
                                <div class="label">
                                    제품
                                </div>
                                <div class="insert multiple">
                                    <? foreach ($config['tn_product'] as $key => $val) { ?>
                                        <span class="option">
                                            <input type="checkbox" class="checkbox" name="tn_product[]"
                                                   id="product<?= $key ?>" <? if (in_array($key,
                                                $tn_product)){ ?>checked
                                                    <? } ?> value="<?= $key ?>"><label
                                                    for="product<?= $key ?>"><?=$val?></label>
                                        </span>
                                    <? } ?>
                                </div>
                            </div>

                            <div class="btn-area">
                                <button type="button" class="btn bdr small reset double" disabled="disabled">선택해제
                                </button>
<!--                                <button  type="submit" class="btn bdr small double" role="button">검색하기</button>-->
                            </div>
                        </fieldset>
                    </form>

                    <article class="list-wrap">
                        <? if(!empty($list)){ ?>
                        <ul class="data-list">
                            <? foreach ($list as $key => $val) { ?>
                                <?
                                $query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='N' and tc_tn_seq='{$val['tn_seq']}' and tc_tm_seq='{$_SESSION['tm_seq']}' ";
                                $data_like = _MQ($query,$db);
                                ?>
                                <li  <?if($val['tn_seq']==$seq){?>class="scroll<?=$val['tn_seq']?>"<?}?> >
                                    <div class="item article">
                                        <div class="img-wrap">
                                            <img src="<?= $val['tn_thumbnail'] ?>"
                                                 alt="{news-title}">
                                        </div>
                                        <div class="detail-wrap">
                                            <div class="wrap-top">
                                                <div class="flex-both">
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
                                                    <?if($_SESSION['member_info']['tm_type']!="P"){?>
                                                    <button type="button" tcseq='<?=$data_like['tc_seq']?>' seq="<?=$val['tn_seq']?>" class="btn bookmark <?if($data_like['cnt']>0 && $data_like['tc_like']=="TRUE"){ echo "active";}?>"  title="좋아요">
                                                        <i class="ico bookmark"><span class="blind">북마크</span></i>
                                                    </button>
                                                    <?}?>
                                                </div>
                                                <?if($val['tn_type']==1){?>
                                                <a href="/collab/newsletter/newsletter_view?seq=<?= $val['tn_seq'].'&'.$subquery ?>"
                                                   class="text-wrap">
                                                    <?}else{?>
                                                    <a href="<?= $val['tn_link'] ?>" target="_blank" class="text-wrap">
                                                    <?}?>
                                                    <p class="title"><?= $val['tn_title'] ?></p>
                                                    <p class="text">
                                                        <?if(!empty($val['tn_list_content'])){?>
                                                            <?= nl2br($val['tn_list_content']) ?>
                                                        <?}else{?>
                                                            <?= strip_tags($val['tn_content']) ?>
                                                        <?}?>
                                                    </p>
                                                </a>
                                            </div>

                                            <div class="wrap-bottom">

                                                <?if($val['tn_type']==1){?>
                                                <div class="source" onclick="location.href='/collab/newsletter/newsletter_view?seq=<?= $val['tn_seq'].'&'.$subquery ?>'" style="cursor: pointer">
                                                    <?}else{?>
                                                <div class="source"  <?if(!empty($val['tn_link'])){?> onclick="window.open('<?=$val['tn_link']?>')" style="cursor: pointer"<?}?>>
                                                    <?}?>
                                                    <p><?= substr($val['regdate'], 0, 10) ?></p>
                                                    <?if(!empty($val['tn_source'])){?>
                                                        <p>출처: <?=$val['tn_source']?></p>
                                                    <?}?>
                                                </div>
                                                <?if(!empty($val['tn_eq_link'])){?>
                                                    <div class="btn-area">
                                                        <a href="<?=$val['tn_eq_link']?>"
                                                           class="btn bdr small" target="_blank"><?=$config['tn_product'][$val['tn_btn_name']]?> 자세히 알아보기</a>
                                                    </div>
                                                <?}?>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <? } ?>
                        </ul>
                            <?=get_page_html_v3($page, $total_rows, $rows,10,$nonage_subquery)?>
                        <?}else{?>
                            <!-- 검색결과 없을 때 210727 추가 -->
                            <div class="no-result">
                                <h3>요청하신 검색 결과가 없습니다.</h3>
                                <p class="text">다른 검색어로 다시 검색해주세요.</p>
                                <!-- <a class="btn normal large" href="javascript:void(0);">문의하기</a> -->
                            </div>
                            <!-- // 검색결과 없을 때 210727 추가 -->
                        <?}?>
                        <!-- PAGINATION -->
                        <!-- // PAGINATION -->
                    </article>
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->
    <script>

        seq = '<?=$seq?>'
        $(document).ready(function(){
            if(seq != ''){
                var offset = $(".scroll"+seq).offset();
                var winH = $(window).height(); $('html, body').animate({scrollTop : (offset.top - winH/2)}, 400);
            }
        })

        // nav
        nav.current(3, 0);

        $(document).on('click', ".btn.bookmark", function (e) {
            e.preventDefault();
            let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
            let $tc_tn_seq = $(this).attr('seq');
            if ($tc_tm_seq == "") {
                alert('로그인을 해주세요.');
                <?if(strpos($_SERVER['REQUEST_URI'],'?')){?>
                location.href = "/collab/member/login?link="+"<?=urlencode($_SERVER['REQUEST_URI']."&seq=")?>"+$tc_tn_seq;
                <?}else{?>
                location.href = "/collab/member/login?link="+"<?=urlencode($_SERVER['REQUEST_URI']."?seq=")?>"+$tc_tn_seq;
                <?}?>
                return false;
            } else {
                let $tc_seq = $(this).attr('tcseq');
                let $flag = "FALSE";
                if ($(this).hasClass('active')) {
                    $flag = "TRUE";
                }
                $.ajax({
                    url: '/collab/partner/proc/proc_partner',
                    data: {
                        type: "뉴스",
                        tc_seq: $tc_seq,
                        flag: $flag,
                        tc_tm_seq: $tc_tm_seq,
                        tc_tn_seq: $tc_tn_seq,
                    },
                    type: 'post',
                    dataType: 'json',
                    success: function (data) {
                        console.log(data);
                    }
                });
            }
        });



        jQuery(function(){

            datePicker();
            checkboxLength();

            $('.inp_date').change(function(){
                $('#search_form').submit();
            })


            $('.btn.reset').on('click', function () {
                location.href= "/collab/newsletter/newsletter_list";
            });

            $('input:checkbox').click(function () {
                $('#search_form').submit();
            });
            function checkboxLength() {
                if ($('input:checkbox:checked').length > 0  || $('[name="sdate"]').val() != '' || $('[name="edate"]').val() != '') {
                    $('form').addClass('checking');
                    $('.btn.reset').removeAttr('disabled');
                } else {
                    $('form').removeClass('checking');
                    $('.btn.reset').prop('disabled',true);
                }
            }
        });
    </script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>