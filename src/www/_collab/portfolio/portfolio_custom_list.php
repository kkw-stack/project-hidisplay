<?php
$og_title = '설치 사례';
$site_title = '설치 사례';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$type = 1;
$rows = 9;
if(empty($page)){
    $page=1;
}
$where_query = " where tpf.tp_show = 'Y' and tpf.status ='Y' and tp.status = 'Y' and tp.tp_show = 'Y' and tm_isDel ='FALSE'  ";
if(!empty($business)){
    $business_val = implode(',',$business);
    $where_query .= " and tp_business in ({$business_val})";
}
if(!empty($skill)){
    $skill_val = implode(',',$skill);
    $where_query .= " and tp_skill in ({$skill_val})";
}
if(!empty($rental_type)){
    $rental_type_val = implode(',',$rental_type);
    $where_query .= " and tp_rental_type in ({$rental_type_val})";
}

$order_query = ' order by tp_recommend DESC , tp_views desc';
if(!empty($category)){
    if($category =='view'){
        $order_query = ' order by tp_views desc';
    }else if($category == 'new'){
        $order_query = ' order by tpf.regdate desc';
    }else if($category == 'recommend'){
        $order_query = ' order by tp_recommend DESC , tp_views desc';
    }
}
if(!empty($text)){
    $where_query .= " and( tpf.tp_title like '%{$text}%' 
    or tpf.tp_address like '%{$text}%'
    or tpf.tp_client like '%{$text}%'
    or tp.tp_name like '%{$text}%')";
}

$query ="select count(*) as cnt from tbl_portfolio tpf 
join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq
join tbl_member as tm on tp.tp_seq=tm.tm_refPartner  
{$where_query}";
$data = _MQ($query);

$total_rows = $data['cnt'];

if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;

$query ="select *,tpf.tp_thumbnail as thumb, tpf.tp_seq as tpf_seq, tpf.tp_image as tp_image
,(select count(*) from tbl_choice where tc_tpo_seq=tpf.tp_seq and tc_like='TRUE' and tc_type='F') as likeCount
from tbl_portfolio tpf 
join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq  
join tbl_member as tm on tp.tp_seq=tm.tm_refPartner
{$where_query} {$order_query}
";

// var_dump($query);
$list = _MQ_assoc($query);

$subquery = http_build_query($_REQUEST);
unset($_REQUEST['page']);
$nonage_subquery = http_build_query($_REQUEST);

?>
<div id="container" class="container portfolio main"> <!-- RE : .main 클래스명 추가 -->
    <div id="content">
        <div class="content-header"> <!-- RE : .weight 클래스명 삭제 -->
            <div class="header-wrap"> 
				<div class="category blind">설치 사례</div>
                <h2 class="h2 aside">설치 사례</h2>
                <div class="location">
                    <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                    <a href="javascript:void(0)">설치 사례</a>
                </div>
            </div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <form class="form" action="/collab/portfolio/portfolio_custom_list" method="get" id="search_form">
                    <input type="hidden" id="inp-searchInput" value="<?=$text?>" name="text">
                    <input type="hidden" id="inp-category" value="<?=$category?>" name="category">
                    <fieldset class="fieldset">
                        <div class="filter-wrap">
							<!-- RE: 필터 텍스트 일괄 수정 (dt, label) -->
                            <dl class="check-wrap">
                                <dt>업종</dt>
                                <?foreach($config['tp_business'] as $key => $val){?>
                                <dd> <!-- color: red >  #c40452 변경 -->
                                    <label <?if(in_array($key, $business)){?>style="color: #c40452"
                                        <?}?> for="business<?=$key?>"><?=$val?><input type="checkbox" <?if(in_array($key,
                                            $business)){?>checked
                                        <?}?> value="<?=$key?>" class="checkbox round" name="business[]" id="business<?=$key?>">
                                    </label>
                                </dd>
                                <?}?>
                            </dl>
                            <dl class="check-wrap">
                                <dt>기술</dt>
                                <?foreach($config['tp_skill'] as $key => $val){?>
                                <dd>
                                    <label <?if(in_array($key, $skill)){?>style="color: #c40452"
                                        <?}?> for="skill<?=$key?>"><?=$val?><input type="checkbox"
                                            <?if(in_array($key, $skill)){?>checked
                                        <?}?> value="<?=$key?>" class="checkbox round" name="skill[]"
                                        id="skill<?=$key?>">
                                    </label>
                                </dd>
                                <?}?>
                            </dl>
                            <dl class="check-wrap">
                                <dt>렌탈</dt> <!-- 220614 용처 > 렌탈 변경  -->
                                <?foreach($config['tp_rental_type'] as $key => $val){?>
                                <dd>
                                    <label <?if(in_array($key, $rental_type)){?>style="color: #c40452"
                                        <?}?> for="rental_type<?=$key?>"><?=$val?><input type="checkbox" <?if(in_array($key,
                                            $rental_type)){?>checked
                                        <?}?> value="<?=$key?>" class="checkbox round" name="rental_type[]"
                                        id="rental_type<?=$key?>">
                                    </label>
                                </dd>
                                <?}?>
                            </dl>
                            <dl class="tag-wrap filter">
                                <dt>선택필터</dt>
                                <div id="search_area">
                                    <?foreach ($business as $key => $val){?>
                                    <dd class="tag medium red"><?=$config['tp_business'][$val]?><button
                                            class="btn remove " data-target="<?='business'.$val?>" title="삭제"><i data-target="<?='business'.$val?>"
                                                class="ico remove btn_remove"></i></button></dd>
                                    <?}?>
                                    <?foreach ($skill as $key => $val){?>
                                    <dd class="tag medium red"><?=$config['tp_skill'][$val]?><button
                                            class="btn remove " data-target="<?='skill'.$val?>" title="삭제"><i data-target="<?='skill'.$val?>"
                                                class="ico remove btn_remove"></i></button></dd>
                                    <?}?>
                                    <?foreach ($rental_type as $key => $val){?>
                                    <dd class="tag medium red"><?=$config['tp_rental_type'][$val]?><button
                                            class="btn remove " data-target="<?='rental_type'.$val?>" title="삭제"><i data-target="<?='rental_type'.$val?>"
                                                class="ico remove btn_remove"></i></button></dd>
                                    <?}?>
                                </div>
                            </dl>
                        </div>
                    </fieldset>


                </form>
                <div class="sort-area">
                    <div class="result-text">총 <strong><?=$data['cnt']?></strong>개의 설치 사례가 검색 되었습니다.</div>
                    <div class="select-wrap">
                        <select class="select medium light" id="search_category">
							<!-- 220622 텍스트 수정 -> 개발 확인필요 -->
                            <option <?if($category=='recommend' ){?>selected
                                <?}?> value="recommend">추천순
                            </option>
                            <option <?if($category=='view'){?>selected
                                <?}?> value="view">조회순 <!-- 220614 인기순 > 스크랩순 변경 -->
                            </option>
							<option <?if($category=='new' ){?>selected
                                <?}?> value="new">최신순
                            </option>
							<!-- // 220622 텍스트 수정 -> 개발 확인필요 -->
                        </select>
                        <!-- 20210716  정렬순 select 삭제 -->
                        <div class="insert light">
                            <input type="search" class="input-text medium" value="<?=$text?>" id="searchInput" placeholder="검색어를 입력하세요."> <!-- RE: placeholder 텍스트 수정 -->
                            <button type="button" class="btn search btn_seacrh"><i class="ico search"><span class="blind">search</span></i></button> <!-- RE: .btn_seacrh 삭제 -->
                        </div>
                    </div>
                </div>
                <?if($data['cnt']>0){?>
                <ul class="item-list col-3 portfolio">
                    <?foreach ($list as $key => $val){?>
                    <li class="btn_view" data-seq="<?=$val['tpf_seq']?>" style="cursor: pointer;"
                        data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="100">
                        <a href="javascript:void(0);" class="item">
                            <div class="thumb">
                                <img src="<?=json_decode($val['tp_image'])[0]?>" alt="">
                                <?if($val['tp_rental_type']==1){?>
                                    <span class="badge">렌탈<br>가능</span> <!-- RE : .badge 마크업 추가 -->
                                <?}?>
                            </div>
                            <div class="text-wrap">
                                <p class="company"><?=$val['tp_client']?></p> <!-- RE : .store 마크업 추가 -->
                                <h4 class="ellipsis"><?=$val['tp_title']?></h4>
                                <div class="tag-wrap">
                                    <span class="tag text"><?=$config['tp_business'][$val['tp_business']]?> </span>
                                    <span class="tag text"><?=$config['tp_skill'][$val['tp_skill']]?></span>
                                </div>
                                <div class="logo-wrap">
                                    <img src="<?=$val['tp_logo']?>" width="50">
                                </div>
                            </div>
                        </a>
                    </li>
                    <?}?>
					<!-- 220614 마크업 수정 -->
                </ul>
                <?}else{?>
                <div class="no-result" >
                    <h3>요청하신 검색 결과가 없습니다.</h3>
                    <p class="text">다른 검색어로 다시 검색해주세요.</p>
                    <!-- <a class="btn normal large" href="javascript:void(0);">문의하기</a> -->
                </div>
                <?}?>
<!--                <div class="btn-area ta-c">-->
<!--                    <button class="btn more btn_add" title="더보기"><i class="ico plus"></i></button>-->
<!--                </div>-->
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
var page = '<?=$page?>';
var total_page = '<?=$total_page?>';
var type = '<?=$type?>';
var subquery = '<?=$subquery?>';
$('.btn_add').click(function(e) {
    $('#search_form').submit();
})

$('dd').click(function(e) {
    $('#search_form').submit();
})

$(document).on('click','.btn_view',function () {
    seq = $(this).data('seq');
   location.href= "/collab/portfolio/portfolio_view?seq="+seq+"&"+subquery;
});

$('#search_category').change(function(e) {
    $('#inp-category').val($("#search_category").val());
    $('#search_form').submit();
})
$('.btn_seacrh').click(function(e) {
    $('#inp-searchInput').val($("#searchInput").val());
    $('#search_form').submit();
})
$('#searchInput').keypress(function(e) {
    if (e.which == 13) {
        $('#inp-searchInput').val($(this).val());
        $('#search_form').submit();
    }
});
$('.btn_remove,.remove').click(function(e) {
    e.preventDefault();
    value = $(this).data('target');
    $('#' + value).prop('checked', false);
    $('#search_form').submit();
})
// $('.btn_add').click(function() {
//     return false;
//     cate = $('#search_category').val();
//     text = $('#searchInput').val();
//     business = $('[name="business[]"]');
//     skill = $('[name="skill[]"]');
//     rental_type = $('[name="rental_type[]"]');
//     var business_data = [];
//     var skill_data = [];
//     var rental_type_data = [];
//     business_key = 0;
//     $(business).each(function(i) {
//         if ($(this).is(':checked')) {
//             business_data[business_key] = $(this).val();
//             business_key++;
//         }
//     })
//     skill_key = 0;
//     $(skill).each(function(i) {
//         if ($(this).is(':checked')) {
//             skill_data[skill_key] = $(this).val();
//             skill_key++;
//         }
//     })
//     rental_type_key = 0;
//     $(rental_type).each(function(i) {
//         if ($(this).is(':checked')) {
//             rental_type_data[rental_type_key] = $(this).val();
//             rental_type_key++;
//         }
//     })
//     $.ajax({
//         url: '/collab/portfolio/proc/get_ajax_list',
//         data: {
//             business: business_data,
//             skill: skill_data,
//             rental_type: rental_type_data,
//             page: page,
//             type: type,
//             cate: cate,
//             text: text
//         },
//         type: 'post',
//         dataType: 'html',
//         success: function(data) {
//             if($.trim(data)==''){
//                 $('.no-result').show();
//             }else{
//                 $('.no-result').hide();
//                 $('.item-list.portfolio').append(data);
//                 console.log(total_page + ' : ' + page);
//                 if (total_page == page) {
//                     $('.btn_add').hide();
//                 }
//                 page++;
//             }
//         }
//     });
// })
// $(document).ready(function() {
//     $('.btn_add').trigger('click');
//     $('.btn_add').css('display','none');
// })

// nav
nav.current(1,0);
</script>