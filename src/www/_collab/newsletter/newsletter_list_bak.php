<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php


$rows = 10;
$page = $_REQUEST['page'];
$division = $_REQUEST['division'];
$search = $_REQUEST['search'];


if(empty($page)){
    $page=1;
}

$query ="select count(*) as cnt from tbl_news where tn_show = 'Y' and status ='Y' ";
if($division==1){
    $query = $query."and tn_division=1 ";
}else if($division==2){
    $query = $query."and tn_division=2 ";
}else if($division==3){
    $query = $query."and tn_division=3 ";
}
if($search){
    $query = $query."and tn_title like '%".$search."%' ";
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

$query ="select * from tbl_news where tn_show = 'Y' and status ='Y' ";
if($division==1){
    $query = $query."and tn_division=1 ";
}else if($division==2){
    $query = $query."and tn_division=2 ";
}else if($division==3){
    $query = $query."and tn_division=3 ";
}
if($search){
    $query = $query."and tn_title like '%".$search."%' ";
}
$query = $query."order by regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
?>

    <div id="container" class="container news">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
                    <div class="category blind">뉴스캐스트</div>
                    <h2 class="h2 aside">뉴스캐스트</h2>
                    <div class="location">
                        <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                        <span class="current">뉴스캐스트</span>
                    </div>
                </div>
            </div>
            <div class="content-primary">
                <div class="primary-wrap">
                    <form class="form" id="view_form">
                        <!-- <input type="hidden" name="division" value=<?=$division?>/> -->
                        <fieldset class="fieldset">
                            <div class="sort-area right">
                                <select name="division" class="select medium light ">
                                    <!-- 220614 명칭 변경
                                        컴포넌트 > Component
                                        산업동향 > 정책동향

                                        순서 변경
                                        기존 option 순서 value = 0 > 3 > 1 > 2
                                    -->
                                    <option <?php if($division == null) echo "SELECTED";?> value=0>전체</option>
                                    <option <?php if($division == 1) echo "SELECTED";?> value=1>Component</option>
                                    <option <?php if($division == 2) echo "SELECTED";?> value=2>정책동향</option>
                                    <option <?php if($division == 3) echo "SELECTED";?> value=3>우수사례</option>
                                </select>
                                <div class="insert light">
                                    <input name="search" type="search" class="input-text medium" id="searchInput"
                                           value="<?=$search?>" placeholder="검색어를 입력하세요.">
                                    <button type="submit" class="btn search"><i class="ico search"><span
                                                    class="blind">search</span></i></button>
                                </div>
                            </div>
                        </fieldset>
                    </form>

                    <!-- List -->
                    <ul class="item-list news">
                        <?
                        if(!empty($list)){
                            $i=2;
                            foreach ($list as $key => $val){?>
                                <?
                                $query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='N' and tc_tn_seq='{$val['tn_seq']}' and tc_tm_seq='{$_SESSION['tm_seq']}' ";
                                $data_like = _MQ($query);
                                ?>
                                <li data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="<?=$i?>00">

                                    <?if($val['tn_type']=='OUT'){?>
                                    <a href="<?=$val['tn_link']?>" target="_blank" class="item">
                                        <?}else{?>
                                        <a href="/collab/newsletter/newsletter_view?tn_seq=<?=$val['tn_seq']?>" class="item">
                                            <?}?>
                                            <div class="text-wrap">
                                        <span class="category">
											<!-- 220614
												[D] $config['news_category'] Array 변경
													[1] 컴포넌트 > Component
													[2] 산업동향 > 정책동향
											-->
                                            <?=$config['news_category'][$val['tn_division']]?>
											<!-- 220614
												좋아요 버튼 확인 필요 마크업에 없어 주석처리
											-->
                                            <!-- <button tcseq='<?=$data_like['tc_seq']?>' seq="<?=$val['tn_seq']?>" class="btn like <?if($data_like['cnt']>0 && $data_like['tc_like']=="TRUE"){ echo "active";};?>" title="좋아요"><ico class="ico like"></ico></button> -->
                                        </span>
                                                <h4 class="ellipsis"><?=$val['tn_title']?></h4>
                                                <p class="text ellipsis line2"><?=strip_tags($val['tn_content'])?></p>
                                                <span class="date"><?=str_replace('-','. ',substr($val['regdate'],0,10))?></span>
                                            </div>
                                            <div class="thumb"><img src="<?=$val['tn_thumbnail']?>" alt=""></div>
                                        </a>
                                </li>
                                <?
                                $i++;
                            }}else{?>

                            <!-- 검색결과 없을 때 210727 추가 -->
                            <div class="no-result">
                                <h3>요청하신 검색 결과가 없습니다.</h3>
                                <p class="text">다른 검색어로 다시 검색해주세요.</p>
                                <!-- <a class="btn normal large" href="javascript:void(0);">문의하기</a> -->
                            </div>
                            <!-- // 검색결과 없을 때 210727 추가 -->
                        <?}?>
                    </ul>

                    <!-- PAGINATION -->
                    <?=get_page_html_v2($page, $total_rows, $rows,10,$subquery)?>
                    <!--
                        [D] pagination 변경 요청 -->
                    <!-- <div class="pagination">
                        <button type="button" class="btn prev" title="이전"><i class="ico prev"></i></button>
                        <a href="javascript:void(0);">1</a>
                        <a href="javascript:void(0);">2</a>
                        <a href="javascript:void(0);" class="active">3</a>
                        <a href="javascript:void(0);">4</a>
                        <a href="javascript:void(0);">5</a>
                        <span>...</span>
                        <a href="javascript:void(0);">50</a>
                        <button type="button" class="btn next" title="다음"><i class="ico next"></i></button>
                    </div>	 -->
                    <!-- // PAGINATION -->
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->
<script>
	// nav
	nav.current(3,0);

    $('select[name="division"]').change(function(){
        $('#view_form').submit();
    })

    $(document).on('click',".btn.like",function(e){
        e.preventDefault();
        let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
        let $tc_tn_seq = $(this).attr('seq');
        if($tc_tm_seq == ""){
            alert('로그인을 해주세요.');
            location.href="/collab/member/login";
            $('.btn.like').addClass('hide');
        }else{
            let $tc_seq = $(this).attr('tcseq');
            let $flag="FALSE";
            if(!$(this).hasClass('active')){
                $flag="TRUE";
            }
            $.ajax({
                url : '/collab/partner/proc/proc_partner',
                data : {
                    type: "뉴스",
                    tc_seq: $tc_seq,
                    flag: $flag,
                    tc_tm_seq: $tc_tm_seq,
                    tc_tn_seq: $tc_tn_seq,
                },
                type : 'post',
                dataType : 'json',
                success : function(data){

                }
            });
        }
    });

</script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>