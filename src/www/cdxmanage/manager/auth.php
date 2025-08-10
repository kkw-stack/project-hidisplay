<?php
Utils::check_admin_permission();

try {
    $rpp = 10;
    $page = Utils::get_page($_GET);

    list($data, $total_count) = Container::instance()->resolve(AdminAuthService::class)->search(
        array(
            'search' => Utils::get('search', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2> <i class="fas fa fa-map-signs"></i> 권한 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>권한 관리</span></li>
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
        <div class="panel-body  col-md-12" style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <div class="form-group col-md-12">
                    <label class="col-md-1 control-label" style="line-height: 30px;">이름</label>
                    <div class="col-md-3">
                        <div class="input-daterange input-group col-md-12">
                            <input type="text" class="form-control mb-md" name="search" value="<?php echo $pagination->get_param('search'); ?>" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i> </button>
                        <a href="/cdxmanage/admin_auth" class="btn btn-default">검색 초기화 <i class="fa fa-refresh"></i></a>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<div class="row">
    <section class="panel">
        <div class="panel-heading">
            검색 결과 : <span style="color:#0d1cfc;font-weight:bold;">
                <?php echo number_format($pagination->totalCount); ?>
            </span> 건
            <button class="btn btn-primary btn-view" data-type="edit" style="float:right;margin-top:-5px;"><i class="fas fa fa-plus"></i> 정보 등록</button>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed">
                <thead>
                    <tr>
                        <th class="col-sm-1 center">No.</th>
                        <th class="col-sm-2 center">이름</th>
                        <th class="col-sm-1 center">계정권한</th>
                        <th class="col-sm-3 center">아이디</th>
                        <th class="col-sm-4 center">관리</th>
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
                                    <?php Utils::the('mm_name', $row); ?>
                                </td>
                                <td class="center">
                                    <button type="button" class="btn btn-xs btn-default btn-view" data-seq="<?php echo $row['mm_seq']; ?>" data-type="view">권한보기</button>
                                </td>
                                <td class="center">
                                    <?php Utils::the('mm_id', $row); ?>
                                </td>
                                <td class="center">
                                    <button type="button" class="btn btn-xs btn-warning btn-view" data-seq="<?php Utils::the('mm_seq', $row); ?>" data-type="edit">수정</button>
                                    <?php if ($row['mm_lock'] == 'Y'): ?>
                                        <button type="button" class="btn btn-xs btn-default btn-lock" data-seq="<?php Utils::the('mm_seq', $row); ?>" data-type="N" data-text="잠금">잠금</button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-xs btn-dark btn-lock" data-seq="<?php Utils::the('mm_seq', $row); ?>" data-type="Y" data-text="잠금 해제">잠금 해제</button>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq="<?php Utils::the('mm_seq', $row); ?>">삭제</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="center hidden-xs">검색된 데이터가 없습니다. <br />검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="col-sm-12 col-md-12">
                <div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
                    <?php echo $pagination->admin_pagination(); ?>
                </div>
                <button class="btn btn-primary btn-view" data-type="edit" style="float:right;"><i class="fas fa fa-plus"></i> 정보 등록</button>
            </div>
        </div>
    </section>
</div>

<div id="myModal" class="modal"></div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    $('.btn-view').on('click', function () {
        var seq = $(this).data('seq');
        var type = $(this).data('type') || 'view';



        JT.sender.post('/cdxmanage/manager/proc/auth_pop', { seq: seq, type: type, }, function (res) {
            if (res.code) {
                $('#myModal').html(res.html).show();
            } else {
                alert(res.msg);
            }
        });
    });

    $(document).on('submit', '#auth_form', function () {
        var data = new FormData(this);

        try {
            JT.validator.email(data.get('mm_email'));

            if (data.get('mm_pwd')) {
                JT.validator.password(data.get('mm_pwd'), data.get('mm_pwd_confirm'));
            }

            JT.sender.post('/cdxmanage/manager/proc/auth', data, function (res) {
                alert(res.msg);

                if (res.code) {
                    location.reload();
                }
            });
        } catch (e) {
            alert(e.message);
            return false;
        }

        return false;
    });

    $('.btn-lock').on('click', function () {
        var text = $(this).data('text');
        var type = $(this).data('type');
        var seq = $(this).data('seq');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (confirm('선택하신 계정을 ' + text + '처리를 하시겠습니까?')) {
            JT.sender.post(
                '/cdxmanage/manager/proc/auth_lock',
                {
                    text: text,
                    type: type,
                    seq: seq,
                },
                function (res) {
                    alert(res.msg);

                    if (res.code) {
                        location.reload();
                    }
                }
            );
        }

        return false;
    });

    $('.btn_delete').on('click', function () {
        var seq = $(this).data('seq');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (confirm('정말로 삭제하시겠습니까?')) {
            JT.sender.post('/cdxmanage/manager/proc/delete', { seq: seq, }, function (res) {
                alert(res.msg);

                if (res.code) {
                    location.reload();
                }
            });
        }

        return false;
    });

    $(document).on('click', '.close, .btn_close', function () {
        $('#myModal').hide();
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
