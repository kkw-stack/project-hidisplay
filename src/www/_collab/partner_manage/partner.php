<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/partner_manage_header.php';
// echo('<pre>');print_r($_SESSION);echo('</pre>');
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$tm_seq = $_SESSION['member_info']['tm_refPartner'];
if(empty($tm_seq)){
    page_move('/','로그인을 해주세요.');
};
$where_query = " where 1 = 1 and status = 'Y' and tp_seq='{$_SESSION['member_info']['tm_refPartner']}' ";

$rows = 10;
if(empty($page)){
    $page=1;
}
$query ="select count(*) as cnt from tbl_partner {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select * from tbl_partner {$where_query} order by tp_seq desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
$subquery = "&tp_title=".urlencode($tp_title);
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
    <!-- end: header -->

        <!-- start: sidebar -->
        <!-- end: sidebar -->

        <section role="main" class="panel-body" style="height: 100vh;">
            <!-- start: page -->
            <div class="row">
                <section class="panel">
            <div class="panel-body">
                <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                    <thead>
                    <tr>
                        <th class="col-sm-2" style="text-align: center !important;">파트너</th>
                        <th class="col-sm-1" style="text-align: center !important;">대표자</th>
                        <th class="col-sm-3" style="text-align: center !important;">썸네일</th>
                        <th class="col-sm-1" style="text-align: center !important;">등록일</th>
                        <th class="col-sm-5" style="text-align: center !important;">처리</th>

                    </thead>
                    <tbody>
                    <?if(!empty($list)){?>
                        <?foreach ($list as $val){?>
                            <tr style="max-height: 100px;">
                                <td class="center"><?=$val['tp_name']?></td>
                                <td class="center"><?=$val['tp_ceo']?></td>
                                <td class="center"><img class="onHonverImg" src="<?=$val['tp_thumbnail']?>" style="max-height: 100px;max-width: 100px;cursor:pointer;"></td>
                                <td class="center" ><?=substr($val['regdate'],0,10)?></td>
                                <td style="text-align: center !important;">
                                    <button type="button" class="btn btn-xs btn-default btn-view" data-seq=<?=$val['tp_seq']?>><i class="fas fa fa-edit"></i> 수정하기</button>
                                    <button type="button" class="btn btn-xs btn-default btn_portfolio" data-seq=<?=$val['tp_seq']?> style="margin-top: 2px"><i class="fas fa fa-image"></i> 설치 사례 보기</button>
                                    <button type="button" class="btn btn-xs btn-default btn_rental" data-seq=<?=$val['tp_seq']?> style="margin-top: 2px"><i class="fas fa fa-image"></i> 렌탈 상품 보기</button>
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
            </div>
        </section>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/include/partner_manage_footer.php'; ?>
</section>
<script>
    var page ="<?=$page?>";
    var subquery = "<?=$subquery?>";
    var tp_title = "<?=$tp_title?>";
    jQuery.viewImage({
    'target': '.onHonverImg'
    });

    $('.btn-view').click(function(){
        seq = $(this).data('seq');
        location.href = './partner_view';
    })

    $('.btn_portfolio').click(function(){
        seq =$(this).data('seq');
        location.href = './portfolio?p_tp_title='+tp_title;
    })
    
    $('.btn_rental').click(function(){
        seq =$(this).data('seq');
        location.href = './rental?p_tr_title='+tp_title;
    })
</script>