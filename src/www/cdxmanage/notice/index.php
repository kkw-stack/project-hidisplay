<?php
Utils::check_admin_permission('notice');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);

    list($data, $total_count) = Container::instance()->resolve(NoticeService::class)->search(
        array(
            'search' => Utils::get('search', $_GET),
            'search_type' => 'title',
        ),
        array(($page - 1) * $rpp, $rpp),
    );
    $pagination = new Pagination($total_count, $page, $rpp, $_GET);

    Utils::add_admin_log('공지사항 조회 || 조회 공지사항 : ' . implode(',', array_column($data, 'id')));
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2> 📡 공지사항 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>공지사항 관리</span></li>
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
                <div class="form-group col-md-12">
                    <label class="col-md-1 control-label" style="line-height: 30px;">제목 검색</label>
                    <div class="col-md-3">
                        <div class="input-daterange input-group col-md-12">
                            <input type="text" class="form-control mb-md" name="search" value="<?php echo $pagination->get_param('search'); ?>" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button tabindex="-1" class="btn btn-primary" type="submit"><i class="fa fa-search"></i> 검색하기</button>
                        <a href="/cdxmanage/notice" class="btn btn-default"><i class="fa fa-refresh"></i> 검색 초기화</a>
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
            <a href="./view" class="btn btn-primary" style="float:right;"><i class="fas fa fa-plus"></i> 신규 공지 등록</a>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">No.</th>
                        <th class="col-sm-5" style="text-align: center !important;">제목</th>
                        <th class="col-sm-5" style="text-align: center !important;">내용</th>
                        <th class="col-sm-1" style="text-align: center !important;">등록일</th>
                        <th class="col-sm-1" style="text-align: center !important;">노출</th>
                        <th class="col-sm-2" style="text-align: center !important;">처리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                            $detail_link = './view' . Utils::get_querystring('?', array_merge($pagination->params, array('seq' => Utils::get('id', $row))));
                            ?>
                            <tr style="max-height: 100px;">
                                <td class="center" style="width:40px;">
                                    <?php echo $pagination->get_num($idx); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_escape('title', $row); ?>
                                </td>
                                <td class="center" style="height:100px; overflow:hidden; display:block;">
                                    <?php echo strip_tags(Utils::get('content', $row)); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_date('regdate', $row, 'Y-m-d'); ?>
                                </td>
                                <td class="center" style="<?php echo Utils::get('is_show', $row) == 'N' ? 'color:red;' : 'color:blue;'; ?>">
                                    <?php echo Utils::get('is_show', $row) == 'Y' ? '노출' : '미노출'; ?>
                                </td>
                                <td style="text-align: center !important;">
                                    <a href="<?php echo $detail_link; ?>" class="btn btn-xs btn-default btn-view"><i class="fas fa fa-edit"></i> 수정하기</a>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq="<?php Utils::the('id', $row); ?>"><i class="fa fas fa-trash-o"></i> 삭제하기</button>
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
                    <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 공지 등록</a>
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
            JT.sender.post('/cdxmanage/notice/proc/delete', { seq: seq, });
        }
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
