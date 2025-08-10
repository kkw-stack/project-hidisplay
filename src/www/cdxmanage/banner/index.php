<?php
Utils::check_admin_permission('banner');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);

    list($data, $total_count) = Container::instance()->resolve(BannerService::class)->search(
        array(
            'search_show' => Utils::get('search_show', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp),
    );
    $pagination = new Pagination($total_count, $page, $rpp, $_GET);

    Utils::add_admin_log('배너 조회 || 조회 배너 : ' . implode(',', array_column($data, 'id')));
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2> 📺 메인 비주얼 관리</h2>
    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>메인 비주얼 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel panel-featured col-md-12 " style="border:none;">
        <header class="panel-heading">
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>

            <h2 class="panel-title">검색</h2>
        </header>
        <div class="panel-body col-md-12" style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <input type="hidden" name="search_show" value="<?php echo $pagination->get_param('search_show'); ?>" />

                <div class="form-group col-md-12">
                    <label class="col-md-1 control-label" style="line-height: 30px;">노출 검색</label>
                    <div class="col-md-1">
                        <div class="input-daterange input-group col-md-12">
                            <select class="form-control mb-md search_show">
                                <option value="" >전체</option>
                                <option value="Y" <?php echo Utils::selected($pagination->get_param('search_show'), 'Y'); ?>>노출</option>
                                <option value="N" <?php echo Utils::selected($pagination->get_param('search_show'), 'N'); ?>>미노출</option>
                            </select>
                        </div>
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
            <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 배너 등록</a>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-2 center">No.</th>
                        <th class="col-sm-6 center">WEB</th>
                        <th class="col-sm-6 center">MOBILE</th>
                        <th class="col-sm-3 center">등록일</th>
                        <th class="col-sm-2 center">노출</th>
                        <th class="col-sm-3 center">처리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                                $detail_link = './view' . Utils::get_querystring('?', array_merge($pagination->params, array('seq' => Utils::get('id', $row))));
                            ?>
                            <tr style="max-height: 100px;">
                                <input type="hidden" class="show" show='<?php Utils::the('is_show', $row); ?>' />

                                <td class="center"><?php echo $pagination->get_num($idx); ?></td>
                                <td class="center">
                                    <?php if (strpos(Utils::get('thumbnail_pc', $row), '.mp4') !== false): ?>
                                        <video width="100" autoplay loop muted>
                                            <source src="<?php Utils::the('thumbnail_pc', $row); ?>" type="video/mp4" />
                                        </video>
                                    <?php else: ?>
                                        <img class="onHonverImg" src="<?php Utils::the('thumbnail_pc', $row); ?>" width="100" />
                                    <?php endif; ?>
                                </td>
                                <td class="center">
                                    <?php if (strpos(Utils::get('thumbnail_mobile', $row), '.mp4') !== false): ?>
                                        <video width="100" autoplay loop muted>
                                            <source src="<?php Utils::the('thumbnail_mobile', $row); ?>" type="video/mp4" />
                                        </video>
                                    <?php else: ?>
                                        <img class="onHonverImg" src="<?php Utils::the('thumbnail_mobile', $row); ?>" width="100" />
                                    <?php endif; ?>
                                </td>
                                <td class="center"><?php Utils::the_date('created', $row, 'Y-m-d'); ?></td>
                                <td class="center" style="<?php echo Utils::get('is_show', $row) == 'Y' ? 'color:blue;' : 'color:red;'; ?>"><?php echo Utils::get('is_show', $row) == 'Y' ? '노출' : '미노출'; ?></td>
                                <td style="text-align: center !important;">
                                    <a href="<?php echo $detail_link; ?>" class="btn btn-xs btn-default btn-view"><i class="fas fa fa-edit"></i> 수정하기</a>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq="<?php Utils::the('id', $row); ?>" data-show="<?php Utils::the('main', $row); ?>"><i class="fa fas fa-trash-o"></i> 삭제하기</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="col-sm-12 col-md-12">
                <div class="row" style="margin-top:20px;">
                    <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 배너 등록</a>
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
    $('.search_show').on('change', function () {
        var $form = $('#form_proccess');
        $('[name="search_show"]', $form).val($(this).val());

        $form.trigger('submit');
    });


    $('.btn_delete').click(function () {
        var seq = $(this).data('seq');
        var show = [];

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        $('.show').each(function (i, e) {
            show.push($(e).attr('show'));
        });

        if (show.filter(count => count === 'Y').length < 1) {
            alert('최소 한개 이상 노출되어야 삭제가능합니다.');
            return false;
        }

        if (confirm('정말로 삭제하시겠습니까?')) {
            JT.sender.post('/cdxmanage/banner/proc/delete', { seq: seq, });
        }
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
