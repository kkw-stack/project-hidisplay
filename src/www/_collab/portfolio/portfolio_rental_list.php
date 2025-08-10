<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$type = 2;$rows = 9;
if(empty($page)){
    $page=1;
}
$where_query = " where tpf.tp_show = 'Y' and tpf.status ='Y' and tp_type={$type} ";
if(!empty($use)){
    $use_val = implode(',',$use);
    $where_query .= " and tp_use in ({$use_val})";
}
if(!empty($use_where)){
    $use_where_val = implode(',',$use_where);
    $where_query .= " and tp_use_where in ({$use_where_val})";
}
if(!empty($price)){
    $check  = true;
    $where_query .= ' and (';
    foreach($price as $key => $val){
        if($val == 1){
            if(!$check){
                $where_query .= ' or ';
            }
            $check= false;
            $where_query .= " tp_price  <= 2000000 and tp_price not in(0,'') ";
        }
        if($val == 2){
            if(!$check){
                $where_query .= ' or ';
            }
            $check= false;
            $where_query .= " (tp_price  >= 2000000 and tp_price <= 5000000) and tp_price not in(0,'') ";
        }
        if($val == 3){
            if(!$check){
                $where_query .= ' or ';
            }
            $check= false;
            $where_query .= " (tp_price  >= 5000000 and tp_price <= 10000000) and tp_price not in(0,'') ";
        }
        if($val == 4){
            if(!$check){
                $where_query .= ' or ';
            }
            $check= false;
            $where_query .= " tp_price  >= 10000000 and tp_price not in(0,'')";
        }
        if($val == 5){
            if(!$check){
                $where_query .= ' or ';
            }
            $check= false;
            $where_query .= " tp_price in(0,'') ";
        }
    }
    $where_query .= ' )';
}
$order_query = ' order by tpf.regdate desc ';
if(!empty($cate)){
    if($cate =='view'){
        $order_query = ' order by tp_views desc';
    }else if($category == 'new'){
        $order_query = ' order by tpf.regdate desc';
    }else if($category == 'scrap'){
        $order_query = ' order by likeCount desc';
    }
}
if(!empty($text)){
    $where_query .= " and( tp_title like '%{$text}%' or tpf.tp_address like '%{$text}%' or tp_name like '%{$text}%' )";
}
$query ="select count(*) as cnt from  tbl_portfolio tpf join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq  {$where_query}";
$data = _MQ($query);

$total_rows = $data['cnt'];

if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}

?>
<div id="container" class="container portfolio">
    <div id="content">
        <div class="content-header weight">
            <div class="header-wrap">
				<div class="category blind">설치 사례</div>
                <h2 class="h2 aside">설치 사례</h2>
                <div class="location">
                    <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                    <a href="javascript:void(0)">설치 사례</a>
                    <span class="current">맞춤형 설치 사례</span>
                </div>
            </div>
            <ul class="tabs large line">
                <li> <span onclick="location.href='/collab/portfolio/portfolio_custom_list'"
                        style="cursor: pointer">맞춤형 설치 사례</span></li>
                <li class="current"><span style="cursor: pointer;">표준형(렌탈) 설치 사례</span></li>
            </ul>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <form class="form" action="/collab/portfolio/portfolio_rental_list" method="get" id="search_form">
                    <input type="hidden" id="inp-searchInput" value="<?=$text?>" name="text">
                    <input type="hidden" id="inp-category" value="<?=$category?>" name="category">
                    <fieldset class="fieldset">
                        <div class="filter-wrap">
                            <dl class="check-wrap">
                                <dt>용도</dt>
                                <?foreach($config['portfolio_use'] as $key => $val){?>
                                <dd>
                                    <label <?if(in_array($key, $use)){?>style="color: red"
                                        <?}?> for="use<?=$key?>"><?=$val?><input type="checkbox" <?if(in_array($key,
                                            $use)){?>checked
                                        <?}?> value="<?=$key?>" class="checkbox round" name="use[]" id="use<?=$key?>">
                                    </label>
                                </dd>
                                <?}?>
                            </dl>
                            <dl class="check-wrap">
                                <dt>용처</dt>
                                <?foreach($config['portfolio_use_where'] as $key => $val){?>
                                <dd>
                                    <label <?if(in_array($key, $use_where)){?>style="color: red"
                                        <?}?> for="use_where<?=$key?>"><?=$val?><input type="checkbox"
                                            <?if(in_array($key, $use_where)){?>checked
                                        <?}?> value="<?=$key?>" class="checkbox round" name="use_where[]"
                                        id="use_where<?=$key?>">
                                    </label>
                                </dd>
                                <?}?>
                            </dl>
                            <dl class="check-wrap">
                                <dt>예산범위</dt>
                                <?foreach($config['portfolio_rental_price'] as $key => $val){?>
                                <dd>
                                    <label <?if(in_array($key, $price)){?>style="color: red"
                                        <?}?> for="price<?=$key?>"><?=$val?><input type="checkbox" <?if(in_array($key,
                                            $price)){?>checked
                                        <?}?> value="<?=$key?>" class="checkbox round" name="price[]"
                                        id="price<?=$key?>">
                                    </label>
                                </dd>
                                <?}?>
                            </dl>
                            <dl class="tag-wrap filter">
                                <dt>선택필터</dt>
                                <div id="search_area">
                                    <?foreach ($use as $key => $val){?>
                                    <dd class="tag medium red"><?=$config['portfolio_use'][$val]?><button
                                            class="btn remove " data-target="<?='use'.$val?>" title="삭제"><i data-target="<?='use'.$val?>"
                                                class="ico remove btn_remove"></i></button></dd>
                                    <?}?>
                                    <?foreach ($use_where as $key => $val){?>
                                    <dd class="tag medium red"><?=$config['portfolio_use_where'][$val]?><button
                                            class="btn remove " data-target="<?='use_where'.$val?>" title="삭제"><i data-target="<?='use_where'.$val?>"
                                                class="ico remove btn_remove"></i></button></dd>
                                    <?}?>
                                    <?foreach ($price as $key => $val){?>
                                    <dd class="tag medium red"><?=$config['portfolio_rental_price'][$val]?><button
                                            class="btn remove " data-target="<?='price'.$val?>" title="삭제"><i data-target="<?='price'.$val?>"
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
                            <option <?if($category=='all' ){?>selected
                                <?}?> value="all">전체
                            </option>
							<!-- 220622 텍스트 수정 -> 개발 확인필요 -->
                            <option <?if($category=='view' ){?>selected
                                <?}?> value="view">추천순
                            </option>
                            <option <?if($category=='new' ){?>selected
                                <?}?> value="scrap">조회순
                            </option>
                            <option <?if($category=='scrap' ){?>selected
                                <?}?> value="new">최신순
                            </option>
							<!-- // 220622 텍스트 수정 -> 개발 확인필요 -->
                        </select>
                        <!-- 20210716  정렬순 select 삭제 -->
                        <div class="insert light">
                            <input type="search" class="input-text medium" value="<?=$text?>" id="searchInput"
                                placeholder="지역 /설치 장소/ 파트너사 를 입력해 보세요">
                            <button type="button" class="btn search btn_seacrh"><i class="ico search"><span
                                        class="blind">search</span></i></button>
                        </div>
                    </div>
                </div>
                <ul class="item-list col-3 portfolio">
                </ul>
                <div class="btn-area ta-c">
                    <button class="btn more btn_add" title="더보기"><i class="ico plus"></i></button>
                </div>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
var page = '<?=$page?>';
var total_page = '<?=$total_page?>';
var type = '<?=$type?>';
$('dd').click(function(e) {
    $('#search_form').submit();
})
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
$('.btn_add').click(function() {
    cate = $('#search_category').val();
    text = $('#searchInput').val();
    use = $('[name="use[]"]');
    use_where = $('[name="use_where[]"]');
    price = $('[name="price[]"]');
    var use_data = [];
    var use_where_data = [];
    var price_data = [];
    use_key = 0;
    $(use).each(function(i) {
        if ($(this).is(':checked')) {
            use_data[use_key] = $(this).val();
            use_key++;
        }
    })
    use_where_key = 0;
    $(use_where).each(function(i) {
        if ($(this).is(':checked')) {
            use_where_data[use_where_key] = $(this).val();
            use_where_key++;
        }
    })
    price_key = 0;
    $(price).each(function(i) {
        if ($(this).is(':checked')) {
            price_data[price_key] = $(this).val();
            price_key++;
        }
    })
    $.ajax({
        url: '/collab/portfolio/proc/get_ajax_rentalList',
        data: {
            use: use_data,
            use_where: use_where_data,
            price: price_data,
            page: page,
            type: type,
            cate: cate,
            text: text
        },
        type: 'post',
        dataType: 'html',
        success: function(data) {
            $('.item-list.portfolio').append(data);
            console.log(total_page + ' : ' + page);
            if (total_page == page) {
                $('.btn_add').hide();
            }
            page++;
        }
    });
})
$(document).ready(function() {
    $('.btn_add').trigger('click');
    $('.btn_add').css('display','none');
})

// nav
nav.current(1,0);
</script>