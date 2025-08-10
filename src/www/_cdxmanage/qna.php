<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?
if (!admin_auth_check($config['site_auth']['qna'], $_SESSION['admin_info']['mm_auth_num'], $_SESSION['admin_info']['mm_id'])) {
    page_back('접근 권한이 없습니다.');
    exit;
}
@$page = $_REQUEST['page'];
@$searchTitle = $_REQUEST['searchTitle'];
@$bCatagory = $_REQUEST['bCatagory'];
@$tq_type = $_REQUEST['tq_type'];
$tq_status = $_REQUEST['tq_status'];  // 2023-01-31 JJW 관리 검색필터 항목 추가

$rows = 10;
if(empty($page)){
    $page=1;
}

$where=" WHERE 1=1 and tq_isDel='FALSE'";

if(!empty($bCatagory)){
    if($bCatagory=="tq_content"){
        $where.= " and instr( {$bCatagory},'".$searchTitle."') ";
    }else{
        $where.= " and instr( {$bCatagory},'".$enc->encrypt($searchTitle)."') ";
    }
}else{
    $where.= " and ( instr( tq_name,'".$enc->encrypt($searchTitle)."')
    or instr( tq_phone,'".$enc->encrypt($searchTitle)."')
    or instr( tq_email,'".$enc->encrypt($searchTitle)."')
    or instr( tq_content,'".$searchTitle."') )";
}

if(!empty($tq_type)){
    $where.= " and tq_type='{$tq_type}' ";
}

// 2023-01-31 JJW 관리 검색필터 항목 추가
if (!empty($tq_status)) {
    $where .= " AND tq_status='{$tq_status}' ";
}

$query="SELECT COUNT(tq_seq) as cnt FROM tbl_qna ".$where;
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


$query="SELECT * FROM tbl_qna ";
$query.=$where;
$query.=" ORDER BY tq_regdate desc limit ".$from .",".$rows;

// echo('<pre>');print_r($query);echo('</pre>');
$ps = pdo_query($db, $query, array());
$list = array();
$mem_arr=array();

while($data = $ps->fetch(PDO::FETCH_ASSOC)){
    array_push($list, $data);
    array_push($mem_arr,$data['tq_seq']);
}


$mem_arr_txt = implode(",",$mem_arr);


$query="INSERT INTO tbl_manage_log SET
				ml_mm_seq=?,
				ml_act_Type='제휴문의 조회 || 조회제휴문의 : ".$mem_arr_txt ." ',
				ml_act_ip=?,
				ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));



//Param set
$subquery="&bCatagory=".$bCatagory."&tq_type=".$tq_type."&searchTitle=".urlencode($searchTitle);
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
                <h2>📝 문의 하기 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>문의 하기 관리</span></li>
                    </ol>
                </div>
            </header>
            <!-- start: page -->
            <div class="row">
                <section class="panel panel-featured col-md-12 " style="border:none;">
                    <header class="panel-heading">
                        <div class="panel-actions">
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
                        </div>

                        <h2 class="panel-title">검색</h2>
                    </header>
                    <div class="panel-body  col-md-12 " style="display: block;">
                        <form class="form-horizontal" id="form_proccess" action="<?=$_SERVER['PHP_SELF']?>" method="get">

                            <div class=" input-group col-md-12"  >
                                <div class="form-group col-md-3">
                                    <div class="col-md-4">
                                        <div class="input-group col-md-12">
                                            <select class="form-control mb-md" name="bCatagory">
                                                <option value="">전체</option>
                                                <option value="tq_name" <?=selected($bCatagory, 'tq_name')?>>이름</option>
                                                <option value="tq_phone" <?=selected($bCatagory, 'tq_phone')?>>휴대폰 번호</option>
                                                <option value="tq_email" <?=selected($bCatagory, 'tq_email')?>>이메일</option>
                                                <option value="tq_content" <?=selected($bCatagory, 'tq_content')?>>내용</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="searchTitle" id="searchTitle" value="<?=$searchTitle?>">
                                    </div>

                                </div>
                                <div class="form-group col-md-3">
                                    <label class="col-md-4 control-label" style="line-height: 20px; text-align: center;">문의유형</label>
                                    <div class="col-md-6" style="padding: 0;">
                                        <select class="form-control mb-md select-search" name="tq_type">
                                            <option value="">전체</option>
                                            <?
                                            foreach($get_tq_type as $index => $val){
                                                ?>
                                                <option value="<?=$index?>" <?=selected($tq_type, $index)?>><?=$val?></option>
                                            <?}?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group col-md-3">
                                    <label class="col-md-4 control-label" style="line-height: 20px; text-align: center;">관리</label>
                                    <div class="col-md-4" style="padding: 0;">
                                        <select class="form-control mb-md select-search" name="tq_status">
                                            <option value="">전체</option>
                                            <?php foreach($get_tq_status as $index => $val): ?>
                                                <option value="<?php echo $index; ?>" <?php echo selected($tq_status, $index); ?>><?php echo $val; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <button tabindex="-1" class="btn btn-primary " type="submit"><i class="fa fa-search"></i>검색하기</button>
                                    <button class="btn " id="btn-re-research">검색 초기화 <i class="fa fa-refresh"></i></button>
                                </div>
                            </div>

                            <div class=" input-group col-md-12"  >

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
                                <th class="col-sm-1" style="text-align: center !important;">No.</th>
                                <th class="col-sm-1" style="text-align: center !important;">이름</th>
                                <th class="col-sm-1" style="text-align: center !important;">휴대폰번호</th>
                                <th class="col-sm-1" style="text-align: center !important;">이메일주소</th>
                                <th class="col-sm-1" style="text-align: center !important;">문의유형</th>
                                <th class="col-sm-1" style="text-align: center !important;">문의일시</th>
                                <th class="col-sm-1" style="text-align: center !important;">제3자 제공동의</th>
                                <th class="col-sm-1" style="text-align: center !important;">관리</th>
                            </tr>
                            </thead>
                            <tbody>
                            <? if(isset($list) && count($list) > 0) {
                                for($i=0;$i<sizeof($list);$i++){?>
                                    <tr>
                                        <td class="center" seq="<?=$list[$i]['tq_seq']?>"><?=$numbering?></td>
                                        <td class="center" seq="<?=$list[$i]['tq_seq']?>"><?=$enc->decrypt($list[$i]['tq_name'])?></td>
                                        <td class="center" seq="<?=$list[$i]['tq_seq']?>"><?=$enc->decrypt($list[$i]['tq_phone'])?></td>
                                        <td class="center" seq="<?=$list[$i]['tq_seq']?>"><?=$enc->decrypt($list[$i]['tq_email'])?></td>
                                        <td class="center" seq="<?=$list[$i]['tq_seq']?>"><?=$get_tq_type[$list[$i]['tq_type']]?></td>
                                        <td class="center" seq="<?=$list[$i]['tq_seq']?>"><?=substr($list[$i]['tq_regdate'],0,16)?></td>
                                        <td class="center" style="text-align: center !important;">
                                            <?if($list[$i]['tq_agree2']==1){?>
                                                동의
                                            <?}else{?>
                                                미동의
                                            <?}?>
                                        </td>
                                        <td class="center">
                                            <select seq="<?=$list[$i]['tq_seq']?>" class="select-option <?=$getColor_tq_status[$list[$i]['tq_status']]?>" >
                                                <option class="<?=$getColor_tq_status['N']?>" value="N" <?=selected($list[$i]['tq_status'], 'N')?>>미완료</option>
                                                <option class="<?=$getColor_tq_status['I']?>" value="I" <?=selected($list[$i]['tq_status'], 'I')?>>처리중</option>
                                                <option class="<?=$getColor_tq_status['C']?>" value="C" <?=selected($list[$i]['tq_status'], 'C')?>>처리완료</option>
                                            </select>
                                            <button class="btn btn-defualt btn-detail" seq="<?=$list[$i]['tq_seq']?>"><i class="fa fa-edit"></i> 상세보기</button>
                                        </td>
                                    </tr>
                                    <?
                                    $numbering--;
                                }
                            }else{?>
                                <tr>
                                    <td colspan="7" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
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

    $('.select-option').change(function(){
        let text;
        let seq = $(this).attr('seq');
        let $value = $(this).val();
        if($value=="N"){
            text="미완료";
        }else if($value=="I"){
            text="처리중";
        }else if($value=="C"){
            text="처리완료";
        }
        $.ajax({
            url: "/cdxmanage/proc/proc_qna",
            type: "post",
            data: {
                type: "업데이트",
                tq_seq: seq,
                tq_status : $value,
                text : text
            },
            dataType: "json",
            contentType: "application/x-www-form-urlencoded; charset=UTF-8",
            success: function (result, textStatus, data) {
                alert(result.msg);
                location.reload();
            },
            error: function (xhr, errorName, error) {
                alert("에러입니다." + xhr.statusText);
            },
        });
    });

    $('#btn_remove').click(function(e){
        e.preventDefault();
        let seq = $(this).attr('seq');
        $.ajax({
            url: "/cdxmanage/proc/proc_qna",
            type: "post",
            data: {type: "삭제",tq_seq:seq},
            dataType: "json",
            contentType: "application/x-www-form-urlencoded; charset=UTF-8",
            success: function (result, textStatus, data) {
                alert(result.msg);
                location.reload();
            },
            error: function (xhr, errorName, error) {
                alert("에러입니다." + xhr.statusText);
            },
        });
    });

    $('.btn-detail').click(function(e){
        e.preventDefault();
        var seq = $(this).attr('seq');
        location.href="/cdxmanage/qnaDetail.php?seq="+seq+"&page="+$page+$subquery;
    });

    $('#btn-re-research').click(function(e){
        e.preventDefault();
        location.href="/cdxmanage/qna";
    });

    jQuery.viewImage({
        'target': '.onHonverImg'
    });

</script>