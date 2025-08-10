<?php
Utils::check_admin_permission('parts');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);
    $part = Container::instance()->resolve(PartService::class)->get_data($_GET['tp_seq']);

    if (empty($part)) {
        throw new Exception('해당 부품업체 정보를 찾을 수 없습니다.');
    }

    list($data, $total_count) = Container::instance()->resolve(PartDetailService::class)->search(
        array(
            'tp_seq'       => Utils::get('tp_seq', $_GET),
            'search'       => Utils::get('search', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp),
    );
    $pagination = new Pagination($total_count, $page, $rpp, $_GET);

    Utils::add_admin_log('부품 조회 || 조회부품 : ' . implode(',', array_column($data, 'tpi_seq')));
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2> <?php echo Utils::get('tp_name', $part); ?> 부품</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>부품 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row">
    <section class="panel panel-featured" style="border:none;">
        <div class="panel-heading">
            <h2 class="panel-title">검색</h2>
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
        </div>
        <div class="panel-body" style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <input type="hidden" name="tp_seq" value="<?php echo $pagination->get_param('tp_seq'); ?>" />
                <input type="hidden" name="tp_search" value="<?php echo $pagination->get_param('tp_search'); ?>" />
                <input type="hidden" name="tp_page" value="<?php echo $pagination->get_param('tp_page'); ?>" />

                <div class="form-group col-md-12">
                    <label class="col-md-1 control-label" style="line-height: 30px;">제목</label>
                    <div class="col-md-3">
                        <div class="input-daterange input-group col-md-12">
                            <input type="text" class="form-control mb-md" name="search" value="<?php echo $pagination->get_param('search'); ?>" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button tabindex="-1" class="btn btn-primary" type="submit">검색하기 <i class="fa fa-search"></i></button>
                        <a href="/cdxmanage/parts/detail/?tp_seq=<?php echo Utils::get('tp_seq', $_GET); ?>" class="btn btn-default">검색 초기화 <i class="fa fa-refresh"></i></a>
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
            <a href="/cdxmanage/parts/detail/view<?php echo Utils::get_querystring('?', $pagination->params); ?>" class="btn btn-primary" style="float:right; margin-left: 10px;">
                <i class="fas fa fa-plus"></i> 신규 부품 등록
            </a>
            <a href="/cdxmanage/parts<?php echo Utils::get_querystring('?', $parts_params); ?>" class="btn btn-default" style="float:right">목록으로</a>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped table-hover mb-none" style="table-layout:fixed">
                <thead>
                    <tr>
                        <th class="col-sm-2 center">No.</th>
                        <th class="col-sm-6 center">타이틀</th>
                        <th class="col-sm-2 center">카테고리</th>
                        <th class="col-sm-6 center">썸네일</th>
                        <th class="col-sm-3 center">등록일</th>
                        <th class="col-sm-2 center">노출</th>
                        <th class="col-sm-2 center">처리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                                $view_link = '/cdxmanage/parts/detail/view' . Utils::get_querystring('?', array_merge($pagination->params, array('seq' => $row['tpi_seq'])));
                            ?>
                            <tr style="<?php echo (Utils::get('tpi_show', $row, 'Y') == 'N' ? 'color:red' : ''); ?>">
                                <td class="center"><?php echo $pagination->get_num($idx); ?></td>
                                <td class="center"><?php Utils::the('tpi_title', $row); ?></td>
                                <td class="center"><?php Utils::the('tpi_category', $row); ?></td>
                                <td class="center"><img class="onHonverImg" src="<?php Utils::the('tpi_image', $row); ?>" width="100" /></td>
                                <td class="center"><?php Utils::the_date('regdate', $row, 'Y-m-d'); ?></td>
                                <td class="center"><?php StatusLabel::the('state', Utils::get('tpi_show', $row, 'N')); ?></td>
                                <td class="center">
                                    <a href="<?php echo $view_link; ?>" class="btn btn-xs btn-warning">수정</a>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq="<?php Utils::the('tpi_seq', $row); ?>">삭제</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="center hidden-xs">등록된 부품이 없습니다. <br/>부품을 등록해주세요.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="col-sm-12 col-md-12">
                <div class="dataTables_paginate paging_bs_normal center">
                    <?php echo $pagination->admin_pagination(); ?>
                </div>
                <a href="/cdxmanage/parts/detail/view<?php echo Utils::get_querystring('?', $pagination->params); ?>" class="btn btn-primary" style="float:right;"><i class="fas fa fa-plus"></i> 신규 부품 등록</a>
            </div>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    $('.btn_delete').on('click', function () {
        var seq = $(this).data('seq');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (confirm('정말로 삭제하시겠습니까?')) {
            JT.sender.post('/cdxmanage/parts/detail/proc/delete', { seq: seq, }, function (res) {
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
