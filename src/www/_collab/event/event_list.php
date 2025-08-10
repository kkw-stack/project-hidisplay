<?php
$og_title = '이벤트';
$site_title = '이벤트';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php

$rows = 10;
$page = $_REQUEST['page'];
$division = $_REQUEST['division'];
$search = $_REQUEST['search'];

if(empty($page)){
    $page=1;
}

$now=date("Y-m-d");

$query ="select count(*) as cnt from tbl_event where te_show = 'Y' and status ='Y' ";
if($division==1){
    $query = $query."and '{$now}' >= te_sdate and '{$now}' <= te_edate ";
}else if($division==2){
    $query = $query."and '{$now}' > te_edate ";
}
if($search){
    $query = $query."and te_title like '%".$search."%' ";
}


$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;

$query ="select * from tbl_event where te_show = 'Y' and status ='Y' ";
if($division==1){
    $query = $query."and '{$now}' >= te_sdate and '{$now}' <= te_edate ";
}else if($division==2){
    $query = $query."and '{$now}' > te_edate ";
}
if($search){
    $query = $query."and te_title like '%".$search."%' ";
}
$query = $query."order by regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);

$subquery = http_build_query($_REQUEST);
unset($_REQUEST['page']);
$nonage_subquery = http_build_query($_REQUEST);

?>

<div id="container" class="container event">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
				<div class="category blind">이벤트</div>
                <h2 class="h2 aside">이벤트</h2>
                <div class="location">
                    <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                    <span class="current">이벤트</span>
                </div>
            </div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <form class="form" id="view_form">
                    <fieldset class="fieldset">
                        <div class="sort-area right">
                            <select name="division" class="select medium light">
                                <option <?php if($division == null) echo "SELECTED";?> value=0>전체</option>
                                <option <?php if($division == 1) echo "SELECTED";?> value=1>진행중</option>
                                <option <?php if($division == 2) echo "SELECTED";?> value=2>종료</option>
                            </select>
                            <div class="insert light">
                                <input type="search" name="search" class="input-text medium" id="searchInput"
                                       placeholder="검색어를 입력하세요." value='<?=$search?>'>
                                <button type="submit" class="btn search"><i class="ico search"><span
                                            class="blind">search</span></i></button>
                            </div>
                        </div>
                    </fieldset>
                </form>

                <!-- Event List -->
                <? if(!empty($list)){ ?>
                    <ul class="item-list col-2 event">
                        <?foreach ($list as $key => $val){?>
                        <li  data-aos="fade-up"     data-aos-anchor-placement="top-bottom" >
                            <a href="/collab/event/event_view?te_seq=<?=$val['te_seq']?>&<?=$subquery?>" <?if($val['te_seq']==36){?>target="_blank" <?}?> class="item">
                                <div class="thumb"><img src="<?=$val['te_thumbnail']?>" alt=""></div>
                                <div class="text-wrap">
                                    <?if(strtotime(date("Y-m-d"))<strtotime($val['te_sdate'])){
                                        ?><span class="tag small light w-90"><?echo "예정"; 
                                    }else if(strtotime(date("Y-m-d"))<=strtotime($val['te_edate'])){
                                        ?><span class="tag small bdr w-90"><?echo "진행중";
                                    }else{
                                        ?><span class="tag small light w-90"><?echo "종료";
                                    }
                                    ?>
                                        </span>
                                    <h4 class="ellipsis"><?=$val['te_title']?></h4>
                                    <p class="text ellipsis line2"><?=strip_tags($val['te_content'])?></p>
                                    <span class="date"><?=str_replace('-','.',substr($val['te_sdate'],0,10))."~".str_replace('-','.',substr($val['te_edate'],0,10))?></span>
                                </div>
                            </a>
                        </li>
                        <?}?>
                    </ul>
                <?}else{?>
                    <!-- 검색결과 없을 때 210727 추가 -->
                    <div class="no-result">
                        <h3>요청하신 검색 결과가 없습니다.</h3>
                        <p class="text">다른 검색어로 다시 검색해주세요.</p>
                        <!-- <a class="btn normal large" href="javascript:void(0);">문의하기</a> -->
                    </div>
                    <!-- // 검색결과 없을 때 210727 추가 -->
                <?}?>
                <!-- // Event List -->
                <? 
                    if(!empty($list)){
                        echo get_page_html_v3($page, $total_rows, $rows, 10, $nonage_subquery);
                    }
                ?>
                <!-- // PAGINATION -->
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script src="http://pub.hanbom.com/@pub/@resource/js/hanbomIn.js"></script>
<script>	
// nav
nav.current(4,0);

    $('select[name="division"]').change(function(){
        $('#view_form').submit();
    })
    jQuery(function () {
        // accordion(1);
    });
</script>