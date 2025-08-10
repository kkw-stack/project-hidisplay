<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$rows = 9;
if(empty($page)){
    $page=1;
}
$where_query = " where  tpf.status ='Y' and tp_partner_seq = '{$_SESSION['member_info']['tm_refPartner']}'";

if(!empty($show)){
    $where_query .= " and tpf.tp_show = '{$show}'";
}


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
            $where_query .= " tp_price  <= 30000000 and tp_price not in(0,'') ";
        }
        if($val == 2){
            if(!$check){
                $where_query .= ' or ';
            }
            $check= false;
            $where_query .= " (tp_price  >= 30000000 and tp_price <= 50000000) and tp_price not in(0,'') ";
        }
        if($val == 3){
            if(!$check){
                $where_query .= ' or ';
            }
            $check= false;
            $where_query .= " (tp_price  >= 50000000 and tp_price <= 100000000) and tp_price not in(0,'') ";
        }
        if($val == 4){
            if(!$check){
                $where_query .= ' or ';
            }
            $check= false;
            $where_query .= " tp_price  >= 100000000 and tp_price not in(0,'') ";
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
    }else if($cate == 'new'){
        $order_query = ' order by tpf.regdate desc';
    }else if($cate == 'scrap'){
        $order_query = ' order by likeCount desc';
    }
}
if(!empty($text)){
    $where_query .= " and( tp_title like '%{$text}%' or tpf.tp_address like '%{$text}%' or tp_name like '%{$text}%' )";
}

$query ="select count(*) as cnt from tbl_portfolio tpf join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq  {$where_query}";
$data = _MQ($query);

$total_rows = $data['cnt'];

if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;

$query ="select tpf.*,tpf.tp_thumbnail as thumb, tpf.tp_seq as tpf_seq, tpf.tp_image as tp_image
,(select count(*) from tbl_choice where tc_tpo_seq=tpf.tp_seq and tc_like='TRUE' and tc_type='F') as likeCount
from tbl_portfolio tpf 
join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq  
join tbl_member as tm on tp.tp_seq=tm.tm_refPartner
{$where_query} {$order_query} limit {$from} , {$rows}
";

// var_dump($query);
$list = _MQ_assoc($query);
?>
<div id="container" class="container portfolio">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
				<div class="category blind">MY PAGE</div>
                <h2 class="h2 aside">설치 사례</h2>
				<button type="button" class="btn detail search btn_seacrh" onclick="location.href='/collab/member/partner_portfolio_detail?show=<?=$show?>'">신규 설치 사례 등록<i class="ico arrow"></i></button>
            </div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
				
				<!--	RE : .sort-area  삭제
                <div class="sort-area">
                    <div class="result-text">총 <strong><?=$data['cnt']?></strong>개의 설치 사례가 검색 되었습니다.</div>

                    <div class="select-wrap">
                        <div class="insert light">
                            <button type="button" class="btn search btn_seacrh" onclick="location.href='/collab/member/partner_portfolio_detail'">+신규 설치 사례 등록</button>
                        </div>
                    </div>
                </div>
				-->
				<?if(!empty($list)){?>
				<ul class="item-list col-3 portfolio">
                    <?foreach ($list as $key => $val){?>
                            <li>
								<div class="item <?if($val['tp_show']=='N'){?>private<?}?>"> <!-- // 비공개 private 추가 -->
									<div class="thumb">
										<img src="<?=json_decode($val['tp_image'])[0]?>" alt="">
                                        <?if($val['tp_show']=='Y'){?>
										    <span class="badge">공개</span>
                                        <?}else{?>
                                            <span class="badge">비공개</span>
                                        <?}?>
									</div>
									<a href="/collab/member/partner_portfolio_detail?seq=<?=$val['tpf_seq']?>" class="text-wrap">
										<div class="company"><?=$val['tp_client']?></div>
										<h4 class="ellipsis"><?=$val['tp_title']?></h4>
										<div class="tag-wrap">
                                            <span class="tag text"><?=$config['tp_business'][$val['tp_business']]?> </span>
                                            <span class="tag text"><?=$config['tp_skill'][$val['tp_skill']]?></span>
										</div>
										<div class="date"><?=substr($val['regdate'],0,16)?></div>
									</a>
									<a href="/collab/member/partner_portfolio_detail?seq=<?=$val['tpf_seq']?>" class="btn normal small">수정하기</a>
								</div>
							</li>
                          <?}?>
						</ul>
						<!-- pagination -->
                <?=get_page_html_v2($page, $total_rows, $rows,10,$subquery)?>
                <?}else{?>
                    <div class="no-result" >
                        <h3>등록된 설치 사례가 없습니다.</h3>
                        <p class="text">설치 사례를 등록해주세요.</p>
                        <!-- <a class="btn normal large" href="javascript:void(0);">문의하기</a> -->
                    </div>

                <?}?>
					    <!-- // pagination -->

                <!-- <ul class="item-list col-2 portfolio">
                </ul> -->
               <!--  <div class="btn-area ta-c">
                    <button class="btn more btn_add" title="더보기"><i class="ico plus"></i></button>
                </div> -->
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
            url: '/collab/member/proc/get_portfolio_ajax_list',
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
</script>