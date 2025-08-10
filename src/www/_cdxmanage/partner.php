<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['partner'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
$query_string=getenv("QUERY_STRING");
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$where_query = ' where 1 = 1 and status = "Y" and tm_isDel = "FALSE" ';
if(!empty($tp_title)){
    $where_query .= " and tp_name like '%{$tp_title}%' ";
}
$rows = 10;
if(empty($page)){
    $page=1;
}
$query ="select count(*) as cnt from tbl_partner tp join tbl_member tm on tp.tp_seq = tm.tm_refPartner {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select * from tbl_partner tp join tbl_member tm on tp.tp_seq = tm.tm_refPartner {$where_query} order by tm.regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
$subquery = "&tp_title=".urlencode($tp_title);

$mem_arr=array();
for($i=0;$i<sizeof($list);$i++){
    array_push($mem_arr,$list[$i]['tp_seq']);
}

$mem_arr_txt = implode(",",$mem_arr);
$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='파트너 조회 || 조회파트너 : ".$mem_arr_txt ." ',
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
                <h2> 🧑‍🤝‍🧑 파트너 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>파트너 관리</span></li>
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
                            <div class="form-group col-md-12">
                                <label class="col-md-1 control-label " style="line-height: 30px;">제목</label>
                                <div class="col-md-3">
                                    <div class="input-daterange input-group col-md-12"  >
                                        <input type="text"  class="form-control mb-md" name="tp_title" value="<?=$tp_title?>">
                                    </div>
                                </div>
                                <div class="col-md-3" >
                                    <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i> </button>
                                    <button  type='button' class="btn" onclick="location.href='news'">검색 초기화 <i class="fa fa-refresh"></i></button>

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
                        <button class="btn btn-primary btn-view btn-sm" data-seq = '' style="float:right;"><i class="fas fa fa-plus"></i> 신규 파트너 등록</button>

                    </div>

            <div class="panel-body">
                <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                    <thead>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">No.</th>
                        <th class="col-sm-2" style="text-align: center !important;">파트너</th>
                        <th class="col-sm-1" style="text-align: center !important;">대표자</th>
                        <th class="col-sm-3" style="text-align: center !important;">썸네일</th>
                        <th class="col-sm-1" style="text-align: center !important;">등록일</th>
                        <th class="col-sm-1" style="text-align: center !important;">노출</th>
                        <th class="col-sm-1" style="text-align: center !important;">비밀번호 설정</th>
                        <th class="col-sm-5" style="text-align: center !important;">처리</th>

                    </thead>
                    <tbody>
                    <?if(!empty($list)){?>
                        <?foreach ($list as $val){?>
                            <tr style="max-height: 100px;">
                                <td class="center" style="width:40px;"><?=$numbering--?></td>
                                <td class="center"><?=$val['tp_name']?></td>
                                <td class="center"><?=$val['tp_ceo']?></td>
                                <td class="center"><img class="onHonverImg" src="<?=$val['tp_thumbnail']?>" style="max-height: 100px;max-width: 100px;cursor:pointer;"></td>
                                <td class="center" ><?=substr($val['regdate'],0,10)?></td>
                                <td class="center" ><?=$config['state'][$val['tp_show']]?></td>
                                <td class="center" ><?if($val['tm_password']!='' && $val['tm_password']!='e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855'){?>설정완료<?}else{?>미설정 <?}?></td>
                                <td style="text-align: center !important;">
                                    <button type="button" class="btn btn-xs btn-default btn-view" data-seq=<?=$val['tp_seq']?>><i class="fas fa fa-edit"></i> 수정하기</button>
                                    <button type="button" class="btn btn-xs btn-default btn_portfolio" data-seq=<?=$val['tp_seq']?> style="margin-top: 2px"><i class="fas fa fa-image"></i> 설치 사례 보기</button>
<!--                                    <button type="button" class="btn btn-xs btn-default btn_rental" data-seq=--><?//=$val['tp_seq']?><!-- style="margin-top: 2px"><i class="fas fa fa-image"></i> 렌탈 상품 보기</button>-->
                                    <br>
									<button type="button" class="btn btn-xs btn-dark btn_delete" data-seq=<?=$val['tp_seq']?>><i class="fa fas fa-trash-o"></i> 삭제하기</button>
                                    <button type="button" class="btn btn-xs btn-default btn_update_mail" data-seq=<?=$val['tp_seq']?>><i class="fa fas fa-send"></i>계정설정 메일전송</button>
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
                    <button class="btn btn-primary btn-view btn-sm" data-seq = '' style="float:right;"><i class="fas fa fa-plus"></i> 신규 파트너 등록</button>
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
    var page ="<?=$page?>";
    var subquery = "<?=$subquery?>";
    var tp_title = "<?=$tp_title?>";
    jQuery.viewImage({
    'target': '.onHonverImg'
    });

    $('.btn-view').click(function(){
        seq = $(this).data('seq');
        location.href = '/cdxmanage/partner_view?seq='+seq;
    })

    $('.btn_update_mail').click(function(){
        seq = $(this).data('seq');
        if(seq=='' || seq ==undefined){
            alert('잘못된 접근입니다.');
            return false;
        }
        if(confirm('정말로 메일을 전송하시겠습니까?')){
            $.ajax({
                url: '/cdxmanage/proc/proc_partner_send_mail.php',
                data: {
                    seq: seq,
                },
                type: 'post',
                dataType: 'json',
                success: function (data) {
                    if (data.status=='OK') {
                        alert('메일 전송에 성공하였습니다.');
                        location.reload();
                    }else{
                        alert(data.msg);
                    }
                }
            })
        }

    })

    $('.btn_delete').click(function(){
        if(confirm('정말로 삭제하시겠습니까?')){
            seq =$(this).data('seq');
            $.ajax({
                url : '/cdxmanage/proc/delete_partner',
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
        location.href = '/cdxmanage/portfolio?tp_seq='+seq+"&p_tp_title="+tp_title;
    })
    
    $('.btn_rental').click(function(){
        seq =$(this).data('seq');
        location.href = '/cdxmanage/rental?tp_seq='+seq+"&p_tr_title="+tp_title;
    })
</script>