<?php
Utils::check_admin_permission('event');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);

    list($data, $total_count) = Container::instance()->resolve(EventService::class)->search(
        array(
            'search' => Utils::get('search', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);

    Utils::add_admin_log('이벤트 조회 || 조회이벤트 : ' . implode(',', array_column($data, 'te_seq')));
} catch (Exception $e) {
    echo '<pre>ERROR :: ';
    print_r($e);
    echo '</pre>';
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2> 🎉 이벤트 관리</h2>
    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>이벤트 관리</span></li>
        </ol>
    </div>
</header>

<div class="row">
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
                    <label class="col-md-1 control-label" style="line-height: 30px;">제목</label>
                    <div class="col-md-3">
                        <div class="input-daterange input-group col-md-12">
                            <input type="text" class="form-control mb-md" name="search" value="<?php echo $pagination->get_param('search'); ?>" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i> </button>
                        <a href="/cdxmanage/event" class="btn btn-default">검색 초기화 <i class="fa fa-refresh"></i></a>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<div class="row">
    <section class="panel">
        <div class="panel-heading">
            검색 결과 : <span style="color:#0d1cfc;font-weight:bold;"><?php echo $pagination->totalCount; ?></span> 건
            <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 이벤트 등록</a>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-1 center">번호</th>
                        <th class="col-sm-3 center">이벤트 제목</th>
                        <th class="col-sm-1 center">이벤트 기간</th>
                        <th class="col-sm-1 center">진행상태</th>
                        <th class="col-sm-1 center">썸네일</th>
                        <th class="col-sm-1 center">노출여부</th>
                        <th class="col-sm-1 center">관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <tr>
                                <td class="center">
                                    <?php echo $pagination->get_num($idx); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the('te_title', $row); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_date('te_sdate', $row, 'Y-m-d'); ?> ~
                                    <?php Utils::the_date('te_edate', $row, 'Y-m-d'); ?>
                                </td>
                                <?php if (strtotime(date('Y-m-d')) < strtotime(Utils::get('te_sdate', $row))): ?>
                                    <td class="center" style="color:green;">예정</td>
                                <?php elseif (strtotime(date("Y-m-d")) <= strtotime(Utils::get('te_edate', $row))): ?>
                                    <td class="center" style="color:blue;">진행중</td>
                                <?php else: ?>
                                    <td class="center" style="color:red;">종료</td>
                                <?php endif; ?>
                                <td class="center">
                                    <img src="<?php Utils::the('te_thumbnail', $row); ?>" class="onHonverImg" style="max-height: 60px;max-width: 60px;cursor:pointer;" />
                                </td>
                                <td class="center" style="<?php echo (Utils::get('te_show', $row) == 'N' ? 'color: red;' : 'color:blue;'); ?>">
                                    <?php echo (Utils::get('te_show', $row) == 'Y' ? '노출' : '미노출'); ?>
                                </td>
                                <td class="center">
                                    <a href="./view<?php echo Utils::get_querystring('?', array_merge($_GET, array('seq' => Utils::get('te_seq', $row)))); ?>" class="btn btn-xs btn-default"><i class="fas fa fa-edit"></i> 수정하기</a>
                                    <button type="button" class="btn btn-xs btn-dark btn_delete" data-seq="<?php Utils::the('te_seq', $row); ?>"><i class="fa fas fa-trash-o"></i> 삭제하기</button>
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
                    <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 이벤트 등록</a>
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
            $.ajax({
                url: '/cdxmanage/event/proc/delete',
                data: {
                    seq: seq,
                },
                type: 'post',
                dataType: 'json',
                success: function (data) {
                    alert(data.msg);

                    if (data.code) {
                        $('#form_proccess').submit();
                    }
                },
            });
        }
    })
</script>

<?php Template::load('layout/admin/footer.php'); ?>
