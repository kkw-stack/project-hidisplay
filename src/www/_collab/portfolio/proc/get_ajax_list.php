<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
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
if(!empty($cate)){
    if($cate =='view'){
        $order_query = ' order by tp_views desc';
    }else if($cate == 'new'){
        $order_query = ' order by tpf.regdate desc';
    }else if($cate == 'recommend'){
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
foreach ($list as $key => $val){?>
<!-- 220614 기존 마크업 -->
<!-- <li onclick="location.href='/collab/portfolio/portfolio_view?seq=<?=$val['tpf_seq']?>'" style="cursor: pointer;"
    data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="100">
    <a href="javascript:void(0);" class="item">
        <div class="thumb"><img src="<?=json_decode($val['tp_image'])[0]?>" alt=""></div>
        <div class="text-wrap">
            <h4 class="ellipsis sub"><?=$val['tp_client']?> | <?=$config['tp_rental_type'][$val['tp_rental_type']]?></h4>
            <h4 class="ellipsis"><?=$val['tp_title']?></h4>
            <div class="tag-wrap">
                <span class="tag text"><img src="<?=$val['tp_logo']?>" width="50"></span>
                <span class="tag text"><?=$config['tp_business'][$val['tp_business']]?>  <?=$config['tp_skill'][$val['tp_skill']]?></span>
            </div>
        </div>
    </a>
</li> -->
<!-- // 220614 기존 마크업 -->

<!-- 220614 마크업 변경 -->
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
<!-- // 220614 마크업 변경 -->
<?}
?>