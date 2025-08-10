<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$rows = 9;
if(empty($page)){
    $page=1;
}
$where_query = " where  tpf.status ='Y' and tp_partner_seq = '{$_SESSION['member_info']['tm_refPartner']}'";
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
<li onclick="location.href='/collab/member/partner_portfolio_detail?seq=<?=$val['tpf_seq']?>'" style="cursor: pointer;"
    data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="100">
    <a href="javascript:void(0);" class="item">
        <div class="thumb"><img src="<?=json_decode($val['tp_image'])[0]?>" alt=""></div>
        <div class="text-wrap">
            <h4 class="ellipsis sub"><?=$val['tp_client']?></h4>
            <h4 class="ellipsis"><?=$val['tp_title']?></h4>
            <div class="tag-wrap">
                <span class="tag text"><?=$config['portfolio_use'][$val['tp_use']]?></span>
                <span class="tag text"><?=$config['portfolio_use_where'][$val['tp_use_where']]?></span>
            </div>
        </div>
    </a>
</li>
<?}?>