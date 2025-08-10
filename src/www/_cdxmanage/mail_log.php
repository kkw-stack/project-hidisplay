<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?php
if(!admin_auth_check($config['site_auth']['mail_log'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}

$rows = 10;
if(empty($page)){
    $page=1;
}
$query ="select count(*) as cnt from tbl_mail_send_list tml left join tbl_manager_member as tmm on tmm.mm_seq = tml.tms_mmseq ";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select * from tbl_mail_send_list tml left join tbl_manager_member as tmm on tmm.mm_seq = tml.tms_mmseq order by tms_regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);

$mem_arr=array();
for($i=0;$i<sizeof($list);$i++){
    array_push($mem_arr,$list[$i]['tms_seq']);
}
$mem_arr_txt = implode(",",$mem_arr);
$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='메일 로그 조회 || 조회메일 로그 : ".$mem_arr_txt ." ',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

?>
    <!-- end: sidebar -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_header.php'; ?>
<!-- end: header -->

<div class="inner-wrapper">
    <!-- start: sidebar -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_gnb_menu.php'; ?>
    <!-- end: sidebar -->


    <section role="main" class="content-body">

    <header class="page-header">
        <h2>데이터 관리 > 메일 로그 관리</h2>
    </header>
    <div class="row">
        <section class="panel">
            <div class="panel-heading">
                검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?=$data['cnt']?></span> 건
            </div>
            <div class="panel-body">
                <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                    <thead>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">No.</th>
                        <th class="col-sm-3" style="text-align: center !important;">제목</th>
                        <th class="col-sm-3" style="text-align: center !important;">수신인</th>
                        <th class="col-sm-3" style="text-align: center !important;">발송인</th>
                        <th class="col-sm-3" style="text-align: center !important;">일시</th>
                        <th class="col-sm-3" style="text-align: center !important;">수신여부</th>

                    </thead>
                    <tbody>
                    <?if(!empty($list)){?>
                        <?foreach ($list as $val){?>
                            <tr style="max-height: 100px;">
                                <td class="center "><?=$numbering--?></td>
                                <td class="center btn-view" style="cursor: pointer" data-seq=<?= $val['tms_seq'] ?>><?=$val['tms_title']?></td>
                                <td class="center btn-view" style="cursor: pointer" data-seq=<?= $val['tms_seq'] ?>><?=$val['tms_email']?></td>
                                <td class="center"><?=$val['mm_id']?$val['mm_id']:'-'?></td>
                                <td class="center"><?=$val['tms_regdate']?></td>
                                <td class="center" <?if($val['tms_status']=='ERR'){?>style="color: red;"<?}?>><?=$val['tms_status']?></td>
                            </tr>
                        <?}?>
                    <?}else{?>
                        <tr>
                            <td colspan="5" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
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
<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
        <script>
            $('.btn-view').click(function () {
                seq = $(this).data('seq');
                location.href = 'mail_log_view?seq=' + seq;
            });
        </script>

