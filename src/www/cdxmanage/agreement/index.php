<?php
Utils::check_admin_permission('agreement');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);
    $tab_type = Utils::get('type', $_GET);
    $tab_title = StatusLabel::get('agreement_tab', Utils::get('type', $_GET));

    if (empty($tab_type)) {
        $tab_title = '약관 관리';
    }

    list($data, $total_count) = Container::instance()->resolve(AgreementService::class)->search(
        array(
            'type' => Utils::get('type', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp),
    );
    $pagination = new Pagination($total_count, $page, $rpp, $_GET);

    Utils::add_admin_log($tab_title . ' 조회 || 조회번호 : ' . implode(',', array_column($data, 'id')));
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>약관 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>약관 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row">
    <section class="panel panel-featured  col-md-6" style="border:none;">
        <?php foreach (StatusLabel::get('agreement_tab') as $key => $label): ?>
            <div class="form-group col-md-4">
                <div style="height: 60px; display: flex;">
                    <button class="btn <?php echo Utils::get('type', $_GET) == $key ? 'btn-success' : 'btn-default'; ?>"
                            style="width: 100%" onclick="location.href='/cdxmanage/agreement?type=<?php echo $key; ?>'">
                        <?php echo $label; ?>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>

<form class="form-horizontal" id="form_proccess" method="get">
    <input type="hidden" name="type" value="<?php echo $pagination->get_param('type'); ?>" />
</form>

<div class="row">
    <section class="panel">
        <div class="panel-heading">
            검색 결과 : <span style="color:#0d1cfc;font-weight:bold;"><?php echo number_format($pagination->totalCount); ?></span> 건
            <a href="./view" class="btn btn-primary" style="float:right;"><i class="fas fa fa-plus"></i> 신규 약관 등록</a>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">No.</th>
                        <th class="col-sm-2" style="text-align: center !important;">작성자</th>
                        <th class="col-sm-3" style="text-align: center !important;">아이디</th>
                        <th class="col-sm-2" style="text-align: center !important;">등록일</th>
                        <th class="col-sm-1" style="text-align: center !important;">버전</th>
                        <th class="col-sm-1" style="text-align: center !important;">노출여부</th>
                        <th class="col-sm-2" style="text-align: center !important;">관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                                $detail_link = './view' . Utils::get_querystring('?', array_merge($pagination->params, array('seq' => Utils::get('id', $row))));
                            ?>
                            <tr style="max-height: 100px;">
                                <td class="center" style="width:40px;"><?php echo $pagination->get_num($idx); ?></td>
                                <td class="center"><?php Utils::the('mm_id', $row); ?></td>
                                <td class="center"><?php Utils::the('mm_email', $row); ?></td>
                                <td class="center"><?php Utils::the_date('regdate', $row, 'Y-m-d'); ?></td>
                                <td class="center"><?php Utils::the('version', $row); ?></td>
                                <td class="center" style="<?php echo Utils::get('is_show', $row) == 'N' ? 'color:red;' : 'color:blue;'; ?>"><?php echo Utils::get('is_show', $row) == 'Y' ? '노출' : '미노출'; ?></td>
                                <td style="text-align: center !important;">
                                    <a href="<?php echo $detail_link; ?>" class="btn btn-xs btn-default btn-view"><i class="fas fa fa-edit"></i> 수정하기</a>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq="<?php Utils::the('id', $row); ?>"><i class="fa fas fa-trash-o"></i> 삭제하기</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="col-sm-12 col-md-12">
                <div class="row" style="margin-top: 20px;">
                    <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 약관 등록</a>
                </div>
                <div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
                    <?php echo $pagination->admin_pagination(); ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    $('.btn_delete').click(function () {
        var seq = $(this).data('seq');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (confirm('정말로 삭제하시겠습니까?')) {
            JT.sender.post('/cdxmanage/agreement/proc/delete', { seq: seq, });
        }
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
