<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?php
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
if (empty($page)) {
    $page = 1;
}

$where = " WHERE 1=1 and tq_isDel='FALSE' ";

if (!empty($bCatagory)) {
    if ($bCatagory == "tq_content") {
        $where .= " AND instr({$bCatagory}, '" . $searchTitle . "') ";
    } else {
        $where.= " AND instr({$bCatagory}, '" . $enc->encrypt($searchTitle) . "') ";
    }
} else {
    $where.= " AND (
        instr(tq_name, '" . $enc->encrypt($searchTitle) . "')
        OR instr(tq_phone, '" . $enc->encrypt($searchTitle) . "')
        OR instr(tq_email, '" . $enc->encrypt($searchTitle) . "')
        OR instr(tq_content, '" . $searchTitle . "')
    ) ";
}

if (!empty($tq_type)) {
    $where .= " AND tq_type='{$tq_type}' ";
}

// 2023-01-31 JJW 관리 검색필터 항목 추가
if (!empty($tq_status)) {
    $where .= " AND tq_status='{$tq_status}' ";
}

$query = "SELECT COUNT(tq_seq) as cnt FROM tbl_qna_2 " . $where;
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


$query = "SELECT * FROM tbl_qna_2 ";
$query .= $where;
$query .= " ORDER BY tq_regdate desc limit " . $from . "," . $rows;

// echo('<pre>');print_r($query);echo('</pre>');
$ps = pdo_query($db, $query, array());
$list = array();
$mem_arr=array();

while ($data = $ps->fetch(PDO::FETCH_ASSOC)) {
    array_push($list, $data);
    array_push($mem_arr,$data['tq_seq']);
}

//echo '<script>console.log(' . json_encode($list) . ' );</script>';


$mem_arr_txt = implode(",", $mem_arr);


$query="    INSERT INTO tbl_manage_log SET
                ml_mm_seq=?,
                ml_act_Type='견적상담하기 조회 || 견적상담하기문의 : " . $mem_arr_txt . "',
                ml_act_ip=?,
                ml_act_date=now()
";
@$ps = pdo_query($db, $query, array($admin_idx, $my_ip));

//Param set
$subquery = "&bCatagory=" . $bCatagory . "&tq_type=" . $tq_type . "&searchTitle=" . urlencode($searchTitle);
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
                <h2>📝 견적 상담하기 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>견적 상담하기 관리</span></li>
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
                        <form class="form-horizontal" id="form_proccess" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">

                            <div class="input-group col-md-12"  >
                                <div class="form-group col-md-3">
                                    <div class="col-md-4">
                                        <div class="input-group col-md-12">
                                            <select class="form-control mb-md" name="bCatagory">
                                                <option value="">전체</option>
                                                <option value="tq_name" <?php echo selected($bCatagory, 'tq_name'); ?>>이름</option>
                                                <option value="tq_phone" <?php echo selected($bCatagory, 'tq_phone'); ?>>휴대폰 번호</option>
                                                <option value="tq_email" <?php echo selected($bCatagory, 'tq_email'); ?>>이메일</option>
                                                <option value="tq_content" <?php echo selected($bCatagory, 'tq_content'); ?>>내용</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="searchTitle" id="searchTitle" value="<?php echo $searchTitle; ?>">
                                    </div>
                                </div>

                                <div class="form-group col-md-3">
                                    <label class="col-md-4 control-label" style="line-height: 20px; text-align: center;">문의유형</label>
                                    <div class="col-md-4" style="padding: 0;">
                                        <select class="form-control mb-md select-search" name="tq_type">
                                            <option value="">전체</option>
                                            <?php foreach($get_tq_type2 as $index => $val): ?>
                                                <option value="<?php echo $index; ?>" <?php echo selected($tq_type, $index); ?>><?php echo $val; ?></option>
                                            <?php endforeach; ?>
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

                            <div class=" input-group col-md-12"></div>
                        </form>
                    </div>
                </section>
            </div>

            <div class="row">
                <section class="panel">
                    <div class="panel-heading">
                        검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?php echo number_format($total_rows); ?></span> 건
                    </div>
                    <div class="panel-body">
                        <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                            <thead>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">No.</th>
                                    <th class="col-sm-1" style="text-align: center !important;">이름</th>
                                    <th class="col-sm-1" style="text-align: center !important;">휴대폰번호</th>
                                    <th class="col-sm-2" style="text-align: center !important;">이메일주소</th>
                                    <th class="col-sm-1" style="text-align: center !important;">전화상담일정</th>
                                    <th class="col-sm-1" style="text-align: center !important;">기업명</th>
                                    <th class="col-sm-1" style="text-align: center !important;">문의유형</th>
                                    <th class="col-sm-1" style="text-align: center !important;">문의일시</th>
                                    <th class="col-sm-1" style="text-align: center !important;">제3자 제공동의</th>
                                    <th class="col-sm-1" style="text-align: center !important;">관리</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($list) && count($list) > 0): ?>
                                    <?php for ($i = 0; $i < sizeof($list); $i++): ?>
                                        <tr>
                                            <td class="center" seq="<?php echo $list[$i]['tq_seq']; ?>"><?php echo $numbering--; ?></td>
                                            <td class="center" seq="<?php echo $list[$i]['tq_seq']; ?>"><?php echo htmlspecialchars($enc->decrypt($list[$i]['tq_name']), ENT_QUOTES); ?></td>
                                            <td class="center" seq="<?php echo $list[$i]['tq_seq']; ?>"><?php echo htmlspecialchars($enc->decrypt($list[$i]['tq_phone']), ENT_QUOTES); ?></td>
                                            <td class="center" seq="<?php echo $list[$i]['tq_seq']; ?>"><?php echo htmlspecialchars($enc->decrypt($list[$i]['tq_email']), ENT_QUOTES); ?></td>
                                            <td class="center" seq="<?php echo $list[$i]['tq_seq']; ?>"><?php echo $list[$i]['tq_date'] ? $list[$i]['tq_date'] : '-'?></td>
                                            <td class="center" seq="<?php echo $list[$i]['tq_seq']; ?>"><?php echo $list[$i]['tq_company'] ? htmlspecialchars($list[$i]['tq_company'], ENT_QUOTES) : '-'?></td>
                                            <td class="center" seq="<?php echo $list[$i]['tq_seq']; ?>"><?php echo $get_tq_type2[$list[$i]['tq_type']]; ?></td>
                                            <td class="center" seq="<?php echo $list[$i]['tq_seq']; ?>"><?php echo substr($list[$i]['tq_regdate'], 0, 16); ?></td>
                                            <td class="center" style="text-align: center !important;"><?php echo '동의'; //($list[$i]['tq_agree2'] == 1 ? '동의' : '미동의'); ?></td>
                                            <td class="center">
                                                <select seq="<?php echo $list[$i]['tq_seq']; ?>" class="select-option <?php echo $getColor_tq_status[$list[$i]['tq_status']]; ?>" >
                                                    <option class="<?php echo $getColor_tq_status['N']; ?>" value="N" <?php echo selected($list[$i]['tq_status'], 'N'); ?>>미완료</option>
                                                    <option class="<?php echo $getColor_tq_status['I']; ?>" value="I" <?php echo selected($list[$i]['tq_status'], 'I'); ?>>처리중</option>
                                                    <option class="<?php echo $getColor_tq_status['C']; ?>" value="C" <?php echo selected($list[$i]['tq_status'], 'C'); ?>>처리완료</option>
                                                </select>
                                                <button class="btn btn-defualt btn-detail" seq="<?php echo $list[$i]['tq_seq']; ?>"><i class="fa fa-edit"></i> 상세보기</button>
                                            </td>
                                        </tr>
                                        <?php
                                            // $numbering--;
                                        ?>
                                    <?php endfor; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <div class="col-sm-12 col-md-12">
                            <div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
                                <?php echo get_page_html_for_admin($page, $total_rows, $rows,10,$subquery); ?>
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
var $page ="<?php echo $page; ?>";
var $subquery = "<?php echo $subquery; ?>";

$('.select-option').change(function () {
    let text;
    let seq = $(this).attr('seq');
    let $value = $(this).val();

    if ($value == "N") {
        text = "미완료";
    } else if ($value == "I") {
        text="처리중";
    } else if ($value=="C") {
        text = "처리완료";
    }

    $.ajax({
        url: "/cdxmanage/proc/proc_qna2",
        type: "post",
        data: {
            type: "업데이트",
            tq_seq: seq,
            tq_status: $value,
            text: text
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

$('#btn_remove').click(function (e) {
    e.preventDefault();
    let seq = $(this).attr('seq');
    $.ajax({
        url: "/cdxmanage/proc/proc_qna2",
        type: "post",
        data: {
            type: "삭제",
            tq_seq: seq,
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

$('.btn-detail').click(function (e) {
    e.preventDefault();
    var seq = $(this).attr('seq');
    location.href = "/cdxmanage/qnaDetail2.php?seq=" + seq + "&page=" + $page + $subquery;
});

$('#btn-re-research').click(function (e) {
    e.preventDefault();
    location.href = "/cdxmanage/qna2";
});

jQuery.viewImage({
    target: '.onHonverImg',
});
</script>
