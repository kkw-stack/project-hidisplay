<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?
if(!admin_auth_check($config['site_auth']['open_event'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
@$page = $_REQUEST['page'];

$rows = 20;
if(empty($page)){
    $page=1;
}

$where=" WHERE 1=1 ";
$queryTitle = "";

if(!empty($bCatagory)){
    if($bCatagory == "ten_name"){
        $where.= " and instr( {$bCatagory},'".$searchTitle."') ";
        $queryTitle = "이름";
    }else{
        $where.= " and instr( {$bCatagory},'".$enc->encrypt($searchTitle)."') ";
    }

    if($bCatagory == "ten_name"){
        $queryTitle = "이름";
    }else if($bCatagory == "ten_email"){
        $queryTitle = "이메일";
    }else if($bCatagory == "ten_phone"){
        $queryTitle = "연락처";
    }

}

$query="SELECT COUNT(*) as cnt FROM tbl_event_newsletter  {$where}";
$ps = pdo_query($db,$query,array());

$data = $ps->fetch(PDO::FETCH_ASSOC);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}

$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;


$query="SELECT * from tbl_event_newsletter ";
$query.=$where;
$query.=" ORDER BY ten_regdate desc limit ".$from .",".$rows;
// echo('<pre>');print_r($query);echo('</pre>');
$ps = pdo_query($db, $query, array());
$list = array();
$mem_arr=array();
while($data = $ps->fetch(PDO::FETCH_ASSOC)){
    array_push($list, $data);
    array_push($mem_arr,$data['ten_seq']);
}

$mem_arr_txt = implode(",",$mem_arr);

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='뉴스레터 이벤트 조회 || 조회오픈이벤트 : ".$mem_arr_txt ." || 조회항목 : 이름,이메일주소,휴대폰번호',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));


?>
<style>
    .btn-detail {cursor: pointer;}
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
                <h2>🙎‍♂️ 뉴스레터 이벤트</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span> 뉴스레터 이벤트</span></li>
                    </ol>
                </div>
            </header>
            <!-- start: page -->
            <div class="row">
                <section class="panel panel-featured col-md-12 " style="border:none;">
                    <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/event_list.php'; ?>
                    <header class="panel-heading">
                        <div class="panel-actions">
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
                        </div>

                        <h2 class="panel-title">검색</h2>
                    </header>
                    <div class="panel-body  col-md-12 " style="display: block;">
                        <form class="form-horizontal" id="form_proccess" action="<?=$_SERVER['PHP_SELF']?>" method="get">
                            <div class=" input-group col-md-12"  >
                                <div class="form-group col-md-4">
                                    <div class="col-md-4">
                                        <div class="input-group col-md-12">
                                            <select class="form-control mb-md" name="bCatagory">
                                                <option value="ten_name" <?=selected($bCatagory, 'ten_name')?>>이름</option>
                                                <option value="ten_email" <?=selected($bCatagory, 'ten_email')?>>이메일</option>
                                                <option value="ten_phone" <?=selected($bCatagory, 'ten_phone')?>>연락처</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="searchTitle" id="searchTitle" value="<?=$searchTitle?>">
                                    </div>
                                </div>

                                <div class="col-md-6" >
                                    <button tabindex="-1" class="btn btn-primary " type="submit"><i class="fa fa-search"></i>검색하기</button>
                                    <button class="btn" id="btn-re-research">검색 초기화 <i class="fa fa-refresh"></i></button>
                                    <button tabindex="-1" class="btn btn-default"  id="btn-excel-down">엑셀 다운로드 <i class="fa fa-download"></i> </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>
            </div>

            <div class="row">
                <section class="panel">
                    <div class="panel-heading">
                        검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?=number_format($total_rows)?></span> 건
                    </div>
                    <div class="panel-body">
                        <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                            <thead>
                            <tr>
                                <th class="col-sm-1" style="text-align: center !important;">번호</th>
                                <th class="col-sm-2" style="text-align: center !important;">성</th>
                                <th class="col-sm-2" style="text-align: center !important;">이름</th>
                                <th class="col-sm-3" style="text-align: center !important;">이메일주소</th>
                                <th class="col-sm-2" style="text-align: center !important;">연락처</th>
                                <th class="col-sm-2" style="text-align: center !important;">사업종류</th>
                                <th class="col-sm-2" style="text-align: center !important;">활동산업</th>
                                <th class="col-sm-2" style="text-align: center !important;">개인정보 동의</th>
                                <th class="col-sm-2" style="text-align: center !important;">마케팅 동의</th>
                                <th class="col-sm-2" style="text-align: center !important;">제3자 동의</th>
                                <th class="col-sm-2" style="text-align: center !important;">신청일시</th>
                            </tr>
                            </thead>
                            <tbody>
                            <? if(isset($list) && count($list) > 0) {
                                for($i=0;$i<sizeof($list);$i++){?>
                                    <tr>
                                        <td class="center"><?=$numbering?></td>
                                        <td class="center" style="<?if($list[$i]['tm_isDel']=='TRUE'){?>color: red<?}?>"><?=$list[$i]['ten_first_name']?>
                                        <td class="center" style="<?if($list[$i]['tm_isDel']=='TRUE'){?>color: red<?}?>"><?=$list[$i]['ten_last_name']?>
                                        <td class="center" style="<?if($list[$i]['tm_isDel']=='TRUE'){?>color: red<?}?>"><?=$enc->decrypt($list[$i]['ten_email'])?></td>
                                        <td class="center" style="<?if($list[$i]['tm_isDel']=='TRUE'){?>color: red<?}?>"><?=$enc->decrypt($list[$i]['ten_phone'])?></td>
                                        <td class="center" style="<?if($list[$i]['tm_isDel']=='TRUE'){?>color: red<?}?>">
                                            <?=$list[$i]['ten_type1']?>
                                        </td>
                                        <td class="center">
                                            <?=$list[$i]['ten_type2']?>
                                        </td>
                                        <td class="center">
                                            <?if($list[$i]['ten_agree1']=="Y"){?>
                                                동의
                                            <?}else{?>
                                                미동의
                                            <?}?>
                                        </td>
                                        <td class="center">
                                            <?if($list[$i]['ten_agree2']=="Y"){?>
                                                동의
                                            <?}else{?>
                                                미동의
                                            <?}?>
                                        </td>
                                        <td class="center">
                                            <?if($list[$i]['ten_agree3']=="Y"){?>
                                                동의
                                            <?}else{?>
                                                미동의
                                            <?}?>
                                        </td>

                                        <td class="center" style="text-align: center !important;">
                                            <?=$list[$i]['ten_regdate']?>
                                        </td>
                                    </tr>
                                    <?
                                    $numbering--;
                                }
                            }else{?>
                                <tr>
                                    <td colspan="11" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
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
        </section>
    </div>
</section>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
<script>
    var $page ="<?=$page?>";
    var $subquery = "<?=$subquery?>";

    $('.btn-detail').click(function(e){
        e.preventDefault();
        var seq = $(this).attr('seq');
        location.href="/cdxmanage/open_event_detail.php?seq="+seq+"&page="+$page+$subquery;
    });

    $('#btn-re-research').click(function(e){
        e.preventDefault();
        location.href="/cdxmanage/event_newsletter";
    });

    jQuery.viewImage({
        'target': '.onHonverImg'
    });

    $('#btn-excel-down').click(function(e){
        e.preventDefault();
        location.href = '/cdxmanage/excel/excel_event_newsletter?'+ $subquery;
    });

</script>