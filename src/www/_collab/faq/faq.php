<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php

$rows = 6;
$page = $_REQUEST['page'];
$search = $_REQUEST['search'];
$tf_type = $_REQUEST['tf_type'];

 
if(empty($page)){
    $page=1;
}
if(empty($tf_type)){
    $tf_type=1;
}

$query ="select count(*) as cnt from tbl_faq where tf_show = 'Y' and status ='Y' ";
if(!empty($search)){
    $query = $query."and tf_question like '%".$search."%' ";
}
if(!empty($tf_type)){
    $query = $query."and tf_type='{$tf_type}' ";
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

$query ="select * from tbl_faq where tf_show = 'Y' and status ='Y' ";
if(!empty($search)){
    $query = $query."and tf_question like '%".$search."%' ";
}
if(!empty($tf_type)){
    $query = $query."and tf_type='{$tf_type}' ";
}
$query = $query."order by regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
?>

<div id="container" class="container customer faq">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
				<div class="category blind">FAQ</div>
                <h2 class="h2 aside">FAQ</h2>
                <div class="location">
                    <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                    <a href="/collab/faq/faq">고객센터</a>
                    <span class="current">FAQ</span>
                </div>
            </div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <form class="form" id="submitForm">
                    <fieldset class="fieldset">
                        <div class="sort-area right">
                            <select class="select medium light" name="tf_type">
                                <option value="1" <?=selected($tf_type, '1')?>>일반</option>
                                <option value="2" <?=selected($tf_type, '2')?>>회원가입</option>
                                <option value="3" <?=selected($tf_type, '3')?>>파트너</option>
                                <option value="4" <?=selected($tf_type, '4')?>>설치 사례</option>
                                <option value="5" <?=selected($tf_type, '5')?>>견적 의뢰하기</option>
                            </select>
                            <div class="insert light">
                                <input type="search" name="search" class="input-text medium" id="searchInput"
                                    placeholder="검색어를 입력하세요." value=<?=$search?>>
                                <button type="submit" class="btn search"><i class="ico search"><span
                                            class="blind">search</span></i></button>
                            </div>
                        </div>
                    </fieldset>
                </form>
                <!-- FAQ -->
                <? if(!empty($list)){ ?>
                <ul class="data-list accordion">
                    <?
				$i=1;
				foreach ($list as $key => $val){?>
                    <li data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="<?=$i?>00">
                        <div class="question js-accordion-switche"><a href="javascript:void(0);">
                                <span>Q</span>
                                <p><?=$val['tf_question']?></p>
                            </a></div>
                        <div class="answer js-accordion-content">
                            <div class="text-wrap">
                                <span>A</span>
                                <p><?=$val['tf_answer']?>
                                </p>
                            </div>
                        </div>
                    </li>
                    <?
				$i++;	
				}?>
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
                <!-- // FAQ -->

                <!-- PAGINATION -->
                <? 
                    if(!empty($list)){
                        echo get_page_html_v2($page, $total_rows, $rows, 10, $subquery);
                    }
                ?>
                <!-- // PAGINATION -->

                <div class="btn-area faq-btn">
                    <a href="/collab/faq/qna" class="btn normal large">문의하기</a>
                </div>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<script>
// nav
nav.current(5,1);

$('select[name="tf_type"]').change(function() {
    $('#submitForm').submit();
});
</script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>