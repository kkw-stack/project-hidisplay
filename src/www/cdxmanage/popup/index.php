<?php
Utils::check_admin_permission('popup');

$arrCategory = array(
    'tp_title'      => '제목',
    'tp_content'    => '내용',
);

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);

    list($data, $total_count) = Container::instance()->resolve(PopupService::class)->get_search(
        array(
            'search_type' => Utils::get('search_type', $_GET),
            'search'      => Utils::get('search', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);

    Utils::add_admin_log('팝업 조회 || 조회번호 : ' . implode(',', array_column($data, 'tp_seq')));
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2> 📺 팝업 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>팝업 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel panel-featured col-md-12" style="border:none;">
        <header class="panel-heading">
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
            <h2 class="panel-title">검색</h2>
        </header>
        <div class="panel-body col-md-12" style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <div class=" input-group col-md-12">
                    <div class="form-group col-md-4">
                        <div class="col-md-4">
                            <div class="input-group col-md-12">
                                <select class="form-control mb-md" name="search_type">
                                    <?php foreach ($arrCategory as $key => $label): ?>
                                        <option value="<?php echo $key; ?>" <?php Utils::selected($pagination->get_param('search_type'), $key); ?>><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="search" value="<?php echo $pagination->get_param('search'); ?>" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <button tabindex="-1" class="btn btn-primary" type="submit"><i class="fa fa-search"></i> 검색하기</button>
                        <a href="/cdxmanage/popup" class="btn btn-default"><i class="fa fa-refresh"></i> 검색 초기화</a>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<div class="row">
    <section class="panel">
        <div class="panel-heading">
            검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?php echo $pagination->totalCount; ?></span> 건
            <a href="./view" class="btn btn-primary" style="float:right;"><i class="fas fa fa-plus"></i> 신규 팝업 등록</a>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped table-hover mb-none" style="table-layout:fixed">
                <thead>
                    <tr>
                        <!-- <th class="col-sm-1" style="text-align: center !important;">
                            <input type="checkbox" id="all-chk" style="width:18px;height:18px;" />
                        </th> -->
                        <th class="col-sm-1" style="text-align: center !important;">No.</th>
                        <th class="col-sm-7" style="text-align: center !important;">제목</th>
                        <th class="col-sm-2" style="text-align: center !important;">타입</th>
                        <th class="col-sm-2" style="text-align: center !important;">썸네일</th>
                        <th class="col-sm-2" style="text-align: center !important;">노출 시작</th>
                        <th class="col-sm-2" style="text-align: center !important;">노출 종료</th>
                        <th class="col-sm-2" style="text-align: center !important;">노출</th>
                        <th class="col-sm-2" style="text-align: center !important;">등록일</th>
                        <th class="col-sm-3" style="text-align: center !important;">관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <tr style="max-height: 100px;">
                                <!-- <td class="center">
                                    <input type="checkbox" class="class-chk" data-seq="<?php echo $row['tp_seq']; ?>" style="width:18px;height:18px;" />
                                </td> -->
                                <td class="center"><?php echo $pagination->get_num($idx); ?></td>
                                <td class="center"><?php Utils::the('tp_title', $row); ?></td>
                                <td class="center"><?php echo (Utils::get('tp_type', $row) == 'OUT' ? '새창' : '링크이동'); ?></td>
                                <td class="center">
                                    <img class="onHonverImg" src="<?php Utils::the('tp_thumbnail', $row); ?>" style="max-height: 60px; max-width: 60px;" />
                                </td>
                                <td class="center"><?php Utils::the_date('tp_sdate', $row, 'Y-m-d'); ?></td>
                                <td class="center"><?php Utils::the_date('tp_edate', $row, 'Y-m-d'); ?></td>
                                <td class="center" style="<?php echo (Utils::get('tp_show', $row) == 'N' ? 'color:red;' : 'color:blue;'); ?>">
                                    <?php StatusLabel::the('state', Utils::get('tp_show', $row, 'N')); ?>
                                </td>
                                <td class="center"><?php Utils::the_date('regdate', $row, 'Y-m-d'); ?></td>
                                <td class="center">
                                    <a href="/cdxmanage/popup/view<?php echo Utils::get_querystring('?', array_merge($_GET, array('seq' => Utils::get('tp_seq', $row)))); ?>" class="btn btn-xs btn-default">
                                        <i class="fas fa fa-edit"></i> 수정하기
                                    </a>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq="<?php Utils::the('tp_seq', $row); ?>">
                                        <i class="fa fas fa-trash-o"></i> 삭제하기
                                    </button>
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
                    <!-- <button class="btn btn-default btn-show" data-type="노출" style="float:left;">선택 노출 처리</button> -->
                    <!-- <button class="btn btn-danger btn-show" data-type="비노출" style="float:left; margin-left: 14px;">선택 비노출 처리</button> -->
                    <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 팝업 등록</a>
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
    /*
    $('#all-chk').on('change', function () {
        var $this = $(this);
        var $wrapper = $this.closest('table');

        $wrapper.find('input:checkbox[data-seq]').prop('checked', this.checked);
    });

    $('input:checkbox[data-seq]').on('change', function () {
        var $wrapper = $(this).closest('table');
        var total = $wrapper.find('input:checkbox[data-seq]').length;
        var total_checked = $wrapper.find('input:checkbox[data-seq]:checked').length;

        $('#all-chk').prop('checked', total === total_checked);
    });

    $('.btn-show').on('click', function() {
        var type = $(this).data('type');
        var targets = $('input:checkbox[data-seq]:checked').map(function () {
            return $(this).data('seq');
        }).get();

        if (targets.length < 1) {
            alert('최소 하나의 게시물을 선택해주세요.');
            return false;
        }

        if (confirm('해당 게시물들을 ' + type + '처리 하시겠습니까?')) {
            $.ajax({
                url: '/cdxmanage/popup/proc/status',
                data: {
                    tp_show: (type == '노출' ? 'Y' : 'N'),
                    seq_array: targets,
                    returntext: type,
                },
                type: 'post',
                dataType: 'json',
                success: function (data) {
                    alert(data.msg);

                    if (data.code) {
                        location.reload();
                    }
                },
            });
        }
    });
    */

    $('.btn_delete').click(function () {
        var seq = $(this).data('seq');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (confirm('정말로 삭제하시겠습니까?')) {
            $.ajax({
                url: '/cdxmanage/popup/proc/delete',
                data: {
                    seq: seq,
                },
                type: 'post',
                dataType: 'json',
                success: function (data) {
                    alert(data.msg);

                    if (data.code) {
                        location.reload();
                    }
                },
            });
        }
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
