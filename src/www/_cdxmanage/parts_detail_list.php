<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['parts'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$where_query = " where 1 = 1 and status = 'Y' and tpi_tpseq = {$tp_seq} ";
if(!empty($tp_title)){
    $where_query .= " and tpi_title like '%{$tpi_title}%' ";
}
$rows = 10;
if(empty($page)){
    $page=1;
}
$query ="select * from tbl_parts where tp_seq  = {$tp_seq} ";
$parts_title = _MQ($query);
$query ="select count(*) as cnt from tbl_parts_image {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select * from tbl_parts_image {$where_query} order by regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
$subquery = "&tp_title=".urlencode($tp_title);

$mem_arr=array();
for($i=0;$i<sizeof($list);$i++){
    array_push($mem_arr,$list[$i]['tpi_seq']);
}

$mem_arr_txt = implode(",",$mem_arr);
$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='부품 조회 || 조회부품 : ".$mem_arr_txt ." ',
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
                <h2> <?=$parts_title['tp_name']?> 부품</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>부품 관리</span></li>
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
                            <input type="hidden" name="tp_title" value="<?=$tp_title?>">
                            <div class="form-group col-md-12">
                                <label class="col-md-1 control-label " style="line-height: 30px;">제목</label>
                                <div class="col-md-3">
                                    <div class="input-daterange input-group col-md-12"  >
                                        <input type="text"  class="form-control mb-md" name="tpi_title" value="<?=$tpi_title?>">
                                    </div>
                                </div>
                                <div class="col-md-3" >
                                    <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i> </button>
                                    <button  type='button' class="btn" onclick="location.href='/cdxmanage/parts_detail_list?tp_seq=<?=$tp_seq?>&tp_title=<?=$tp_title?>'">검색 초기화 <i class="fa fa-refresh"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
            <div class="row">
                <section class="panel">
                    <div class="panel-heading">
                        검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?=$data['cnt']?></span> 건
                        <button class="btn btn-primary btn-view" data-seq = '' style="float:right;margin-left: 10px"><i class="fas fa fa-plus"></i> 정보 등록</button>
                        <button class="btn btn-default btn_parts" onclick="location.href='/cdxmanage/parts?tp_seq=<?=$tp_seq?>&tp_title=<?=$tp_title?>'" data-seq = '' style="float:right"> 목록으로</button>

                    </div>
            </div>
            <div class="panel-body">
                <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                    <thead>
                    <tr>
                        <th class="col-sm-2" style="text-align: center !important;">No.</th>
                        <th class="col-sm-6" style="text-align: center !important;">타이틀</th>
                        <th class="col-sm-2" style="text-align: center !important;">카테고리</th>
                        <th class="col-sm-6" style="text-align: center !important;">썸네일</th>
                        <th class="col-sm-3" style="text-align: center !important;">등록일</th>
                        <th class="col-sm-2" style="text-align: center !important;">노출</th>
                        <th class="col-sm-2" style="text-align: center !important;">처리</th>

                    </thead>
                    <tbody>
                    <?if(!empty($list)){?>
                        <?foreach ($list as $val){?>
                            <tr>
                                <td style="text-align: center"><?=$numbering--?></td>
                                <td style="text-align: center"><?=$val['tpi_title']?></td>
                                <td style="text-align: center"><?=$val['tpi_category']?></td>
                                <td style="text-align: center"><img class="onHonverImg" src="<?=$val['tpi_image']?>" width="100"></td>
                                <td style="text-align: center"><?=substr($val['regdate'],0,10)?></td>
                                <td style="text-align: center;<?if($val['tpi_show']=='N'){?>color:red<?}?>"><?=$config['state'][$val['tpi_show']]?></td>
                                <td style="text-align: center">
                                    <button type="button" class="btn btn-xs btn-warning btn-view" data-seq=<?=$val['tpi_seq']?>>수정</button>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq=<?=$val['tpi_seq']?>>삭제</button><br>
                                </td>
                            </tr>
                        <?}?>
                    <?}else{?>
                        <tr>
                            <td colspan="8" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <?}?>
                    </tbody>
                </table>
                <div class="col-sm-12 col-md-12">
                    <div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
                        <?=get_page_html_for_admin($page, $total_rows, $rows,10,$subquery)?>
                    </div>
                    <button class="btn btn-primary btn-view" data-seq = '' style="float:right;"><i class="fas fa fa-plus"></i> 정보 등록</button>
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
    jQuery.viewImage({
        'target': '.onHonverImg'
    });
    var tp_seq ="<?=$tp_seq?>";
    var page ="<?=$page?>";
    var subquery = "<?=$subquery?>";
    var p_tp_title = "<?=$tp_title?>";

    $('.btn-view').click(function(){
        seq = $(this).data('seq');
        location.href = '/cdxmanage/parts_detail_view?tp_seq='+tp_seq+'&seq='+seq+'&p_tp_title='+p_tp_title;
    })

    $('.btn_delete').click(function(){
        if(confirm('정말로 삭제하시겠습니까?')){
            seq =$(this).data('seq');
            $.ajax({
                url : '/cdxmanage/proc/delete_parts_detail',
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

    $('.btn_parts_detail').click(function(){
        seq =$(this).data('seq');
        location.href = '/cdxmanage/parts_detail?seq='+seq;
    })
</script>