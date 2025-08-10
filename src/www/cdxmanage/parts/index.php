<?php
Utils::check_admin_permission('parts');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);

    list($data, $total_count) = Container::instance()->resolve(PartService::class)->search(
        array(
            'search' => Utils::get('search', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);

    Utils::add_admin_log('부품업체 조회 || 조회부품업체 : ' . implode(',', array_column($data, 'tp_seq')));
} catch (Exception $e) {
    echo '<pre>ERROR :: ';
    print_r($e);
    echo '</pre>';
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>🔩 부품업체 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>부품업체 관리</span></li>
        </ol>
    </div>
</header>

<div class="row">
    <section class="panel panel-featured col-md-12" style="border:none;">
        <header class="panel-heading">
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
            <h2 class="panel-title">검색</h2>
        </header>
        <div class="panel-body col-md-12" style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <div class="form-group col-md-12">
                    <label class="col-md-1 control-label" style="line-height: 30px;">제목</label>
                    <div class="col-md-3">
                        <div class="input-daterange input-group col-md-12">
                            <input type="text" class="form-control mb-md" name="search" value="<?php echo $pagination->get_param('search'); ?>" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i></button>
                        <a href="/cdxmanage/parts" class="btn btn-default">검색 초기화 <i class="fa fa-refresh"></i></a>
                    </div>

                </div>
            </form>
        </div>
    </section>
</div>

<div class="row">
    <section class="panel">
        <div class="panel-heading">
            검색 결과 : <span style="color:#0d1cfc;font-weight:bold;"><?php echo number_format($pagination->totalCount); ?></span> 건
            <a href="./view" class="btn btn-primary" style="float:right;"><i class="fas fa fa-plus"></i> 신규 부품업체 등록</a>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped table-hover mb-none" style="table-layout:fixed">
                <thead>
                    <tr>
                        <th class="col-sm-1 center">No.</th>
                        <th class="col-sm-2 center">부품업체</th>
                        <th class="col-sm-1 center">대표자</th>
                        <th class="col-sm-3 center">로고</th>
                        <th class="col-sm-1 center">등록일</th>
                        <th class="col-sm-1 center">노출</th>
                        <th class="col-sm-3 center">관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                            $view_link = '/cdxmanage/parts/view' . Utils::get_querystring('?', array_merge($pagination->params, array('seq' => Utils::get('tp_seq', $row))));
                            $detail_link = '/cdxmanage/parts/detail' . Utils::get_querystring('?', array('tp_seq' => Utils::get('tp_seq', $row), 'tp_page' => $pagination->get_param('page'), 'tp_search' => $pagination->get_param('search')));
                            ?>
                            <tr style="max-height: 100px;">
                                <td class="center" style="width:40px;">
                                    <?php echo $pagination->get_num($idx); ?>
                                </td>
                                <td class="center"><?php Utils::the('tp_name', $row); ?></td>
                                <td class="center">
                                    <?php Utils::the('tp_ceo', $row); ?>
                                </td>
                                <td class="center"><img class="onHonverImg" src="<?php Utils::the('tp_logo', $row); ?>" style="max-height: 100px;max-width: 100px;cursor:pointer;"></td>
                                <td class="center">
                                    <?php Utils::the_date('regdate', $row, 'Y-m-d'); ?>
                                </td>
                                <td class="center" style="<?php echo Utils::get('tp_show', $row) == 'Y' ? 'color:blue;' : 'color:red;'; ?>"><?php StatusLabel::the('state', Utils::get('tp_show', $row, 'N')); ?></td>
                                <td class="center">
                                    <a href="<?php echo $view_link; ?>" class="btn btn-xs btn-default"><i class="fas fa fa-edit"></i> 수정하기</a>
                                    <a href="<?php echo $detail_link; ?>" class="btn btn-xs btn-default"><i class="fas fa fa-edit"></i> 부품등록하기</a>
                                    <button type="button" class="btn btn-xs btn-dark btn_delete" data-seq="<?php Utils::the('tp_seq', $row); ?>"><i class="fa fas fa-trash-o"></i> 삭제하기</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="center hidden-xs">검색된 데이터가 없습니다. <br />검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="col-sm-12 col-md-12">
                <div class="row" style="margin-top: 20px;">
                    <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 부품업체 등록</a>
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
        if (confirm('정말로 삭제하시겠습니까?')) {
            var seq = $(this).data('seq');

            if (!seq) {
                alert('잘못된 접근입니다.');
                return false;
            }

            JT.sender.post('/cdxmanage/parts/proc/delete', { seq: seq, }, function (res) {
                alert(res.msg);

                if (res.code) {
                    location.reload();
                }
            });
        }

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
