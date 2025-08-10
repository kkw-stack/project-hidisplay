<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['partner'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$where_query = " where 1 = 1 and tpf.status = 'Y' and tp.status = 'Y' and tm_isDel ='FALSE'";
if(!empty($tp_title)){
    $where_query .= " and tpf.tp_title like '%{$tp_title}%' ";
}
$rows = 10;
if(empty($page)){
    $page=1;
}

if( isset($sort_field) && !empty($sort_field) && isset($sort_type) && !empty($sort_type) ) {
    $order_query = " order by {$sort_field} {$sort_type} ";
}else{
    $order_query = " order by tp_recommend DESC , tp_views desc ";
}

$query ="select count(*) as cnt from tbl_portfolio tpf 
join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq
join tbl_member as tm on tp.tp_seq=tm.tm_refPartner {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select tpf.* from tbl_portfolio tpf 
join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq
join tbl_member as tm on tp.tp_seq=tm.tm_refPartner {$where_query} {$order_query} limit {$from} , {$rows}";
$list = _MQ_assoc($query);
$subquery = "&tp_title=".urlencode($tp_title);

$sort_array = array();
$sort_array['tp_show_main'] = "desc";
$sort_array['regdate'] = "asc";
$sort_array[$sort_field] = ($sort_type == "asc") ? "desc" : "asc";

$mem_arr=array();
for($i=0;$i<sizeof($list);$i++){
    array_push($mem_arr,$list[$i]['tp_seq']);
}

$mem_arr_txt = implode(",",$mem_arr);
$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='설치 사례 조회 || 조회 설치 사례 : ".$mem_arr_txt ." ',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

?>
<style>
    .onHonverImg{cursor:pointer;}
    /* The Modal (background) */
    .modal {
        display: none; /* Hidden by default */
        position: fixed; /* Stay in place */
        z-index: 999999; /* Sit on top */
        left: 0;
        top: 0;
        width: 100%; /* Full width */
        height: 100%; /* Full height */
        overflow: auto; /* Enable scroll if needed */
        background-color: rgb(0,0,0); /* Fallback color */
        background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
    }

    /* Modal Content/Box */
    .modal-content {
        background-color: #fefefe;
        margin: 15% auto; /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 50%; /* Could be more or less, depending on screen size */
    }
    /* The Close Button */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }
    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
</style>

<section class="body">

    <!-- start: header -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_header.php'; ?>
    <!-- end: header -->

    <div class="inner-wrapper">
        <!-- start: sidebar -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_gnb_menu.php'; ?>
        <!-- end: sidebar -->

        <section role="main" class="content-body">
            <header class="page-header">
                <h2> 설치 사례 리스트</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>설치 사례 관리</span></li>
                    </ol>
                </div>
            </header>
            <!-- start: page -->
            <div class="row ">
                <section class="panel panel-featured col-md-12 " style="border:none;">
                    <header class="panel-heading" >
                        <div class="panel-actions">
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
                        </div>

                        <h2 class="panel-title">검색</h2>
                    </header>
                    <div class="panel-body  col-md-12 " style="display: block;">
                        <form class="form-horizontal" id="form_proccess" action="<?= $_SERVER['PHP_SELF']?>" method="get">
                            <input type="hidden" name="tp_seq" value="<?=$tp_seq?>">
                            <input type="hidden" name="p_tp_title" value="<?=$p_tp_title?>">
                            <input type="hidden" name="sort_field" value="<?=$sort_field?>" />
                            <input type="hidden" name="sort_type" value="<?=$sort_type?>" />
                            <div class="form-group col-md-12">
                                <label class="col-md-1 control-label " style="line-height: 30px;">제목</label>
                                <div class="col-md-3">
                                    <div class="input-daterange input-group col-md-12"  >
                                        <input type="text"  class="form-control mb-md" name="tp_title" value="<?=$tp_title?>">
                                    </div>
                                </div>
                                <div class="col-md-3" >
                                    <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i> </button>
                                    <button  type='button' class="btn" onclick="location.href='/cdxmanage/portfolio_list?tp_seq=<?=$tp_seq?>&p_tp_title=<?=$p_tp_title?>'">검색 초기화 <i class="fa fa-refresh"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
            <div class="row">
                <section class="panel">

            </div>
            <div class="panel-body">
                <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                    <thead>
                    <tr>
                        <th class="col-sm-2" style="text-align: center !important;">No.</th>
                        <th class="col-sm-6" style="text-align: center !important;">타이틀</th>
                        <th class="col-sm-2" style="text-align: center !important;">고객사</th>
                        <th class="col-sm-6" style="text-align: center !important;">썸네일</th>
                        <th class="col-sm-2" style="text-align: center !important;">PV</th>
                        <th class="col-sm-2" style="text-align: center !important;">메인노출
<!--                            <button class="btn_icon" type="button" onclick="order_submit('tp_show_main', '<?//=$sort_array['tp_show_main']?>//');">
//                                <?//if((empty($sort_type) || $sort_type =='desc') && $sort_field=='tp_show_main'){?>
                                   <span>▲</span>-->
<!--                                --><?//}else{?>
<!--                                    <span>▼</span>-->
<!--                                --><?//}?>
<!--                            </button>-->
                        </th>
                        <th class="col-sm-2" style="text-align: center !important;">추천</th>
                        <th class="col-sm-2" style="text-align: center !important;">노출</th>

                        <th class="col-sm-3" style="text-align: center !important;">등록일
                            <button class="btn_icon" type="button" onclick="order_submit('regdate', '<?=$sort_array['regdate']?>');">
                                <?if((empty($sort_type) || $sort_type =='asc') && $sort_field=='regdate'){?>
                                    <span>▲</span>
                                <?}else{?>
                                    <span>▼</span>
                                <?}?>
                            </button>
                        </th>
                        <th class="col-sm-2" style="text-align: center !important;">처리</th>

                    </thead>
                    <tbody>
                    <?if(!empty($list)){?>
                        <?foreach ($list as $val){?>
                            <tr>
                                <td style="text-align: center"><?=$numbering--?></td>
                                <td style="text-align: center"><?=$val['tp_title']?></td>
                                <td style="text-align: center"><?=$val['tp_client']?></td>
                                <td style="text-align: center"><img class="onHonverImg" src="<?=$val['tp_thumbnail']?>" width="100"></td>
                                <td style="text-align: center;"><?=number_format($val['tp_views'])?></td>
                                <td style="text-align: center;<?if($val['tp_show_main']=='N'){?>color:red<?}?>"><?=$config['state'][$val['tp_show_main']]?></td>
                                <td style="text-align: center;<?if($val['tp_recommend']=='Y'){?>color:blue<?}?>"><?=$config['tp_recommend'][$val['tp_recommend']]?></td>
                                <td style="text-align: center;<?if($val['tp_show']=='N'){?>color:red<?}?>"><?=$config['state'][$val['tp_show']]?></td>

                                <td style="text-align: center"><?=substr($val['regdate'],0,10)?></td>
                                <td style="text-align: center">
                                    <button type="button" class="btn btn-xs btn-warning btn-view" data-seq=<?=$val['tp_seq']?>>수정</button>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq=<?=$val['tp_seq']?>>삭제</button><br>
                                </td>
                            </tr>
                        <?}?>
                    <?}else{?>
                        <tr>
                            <td colspan="10" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <?}?>
                    </tbody>
                </table>
                <div class="col-sm-12 col-md-12">
                    <div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
                        <?=get_page_html_for_admin($page, $total_rows, $rows,10,$subquery)?>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div id="myModal" class="modal">

        <!-- Modal content -->
        <div class="modal-content">
            <span class="close">&times;</span>
            <p>팝업테스트</p>
        </div>

    </div>

</section>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
<script>

    function order_submit(sf, st) {
        $('#form_proccess input[name="sort_field"]').val(sf);
        $('#form_proccess input[name="sort_type"]').val(st);
        $('#form_proccess').submit();
    }//end


    jQuery.viewImage({
        'target': '.onHonverImg'
    });
    var tp_seq ="<?=$tp_seq?>";
    var page ="<?=$page?>";
    var subquery = "<?=$subquery?>";
    var p_tp_title = "<?=$p_tp_title?>";

    $('.btn-view').click(function(){
        seq = $(this).data('seq');
        location.href = '/cdxmanage/portfolio_view?tp_seq='+tp_seq+'&seq='+seq+'&p_tp_title='+p_tp_title;
    })

    $('.btn_delete').click(function(){
        if(confirm('정말로 삭제하시겠습니까?')){
            seq =$(this).data('seq');
            $.ajax({
                url : '/cdxmanage/proc/delete_portfolio',
                data : {seq:seq},
                type : 'post',
                dataType : 'json',
                success : function(data){
                    alert(data.msg);
                    if(data.code){
                        $('#form_proccess').submit();
                    }
                }
            })
        }
    })

    $('.btn_portfolio').click(function(){
        seq =$(this).data('seq');
        location.href = '/cdxmanage/portfolio?seq='+seq;
    })
</script>