<?php
Utils::check_admin_permission('faq');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);

    list($data, $total_count) = Container::instance()->resolve(FaqService::class)->search(
        array(
            'show'        => UTils::get('show', $_GET),
            'search_type' => Utils::get('search_type', $_GET, 'question'),
            'search'      => Utils::get('search', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);

    Utils::add_admin_log('FAQ 조회 || 조회FAQ : ' . implode(',', array_column($data, 'id')));
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2> ❓ FAQ 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>FAQ 관리</span></li>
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
            <h2 class="panel-title">질문/답변 검색</h2>
        </header>
        <div class="panel-body col-md-12" style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <div class="form-group col-md-12">
                    <div class="col-md-1">
                        <div class="input-daterange input-group col-md-12">
                            <select class="form-control mb-md" name="show">
                                <option value="">전체</option>
                                <option value="Y" <?php echo Utils::selected($pagination->get_param('show'), 'Y'); ?>>노출</option>
                                <option value="N" <?php echo Utils::selected($pagination->get_param('show'), 'N'); ?>>미노출</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="input-daterange input-group col-md-12">
                            <select class="form-control mb-md" name="search_type">
                                <option value="question" <?php echo Utils::selected($pagination->get_param('search_type'), 'question'); ?>>질문</option>
                                <option value="answer" <?php echo Utils::selected($pagination->get_param('search_type'), 'answer'); ?>>답변</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="input-daterange input-group col-md-12">
                            <input type="text" class="form-control mb-md" name="search" value="<?php echo Utils::get('search', $_GET); ?>" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button tabindex="-1" class="btn btn-primary" type="submit"><i class="fa fa-search"></i> 검색하기</button>
                        <a href="/cdxmanage/faq" class="btn btn-default"><i class="fa fa-refresh"></i> 검색 초기화</a>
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
            <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 FAQ 등록</a>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-1 center">
                            <input type="checkbox" id="all-chk" style="width:18px; height:18px;" />
                        </th>
                        <th class="col-sm-1 center">No.</th>
                        <th class="col-sm-2 center">카테고리</th>
                        <th class="col-sm-5 center">질문</th>
                        <th class="col-sm-5 center">답변</th>
                        <th class="col-sm-1 center">메인노출</th>
                        <th class="col-sm-1 center">노출</th>
                        <th class="col-sm-2 center">등록일</th>
                        <th class="col-sm-3 center">관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                            $detail_link = './view' . Utils::get_querystring('?', array_merge($pagination->params, array('seq' => Utils::get('id', $row))));
                            ?>
                            <tr style="max-height: 100px;">
                                <td class="center">
                                    <input type="checkbox" class="class-chk" seq='<?php Utils::the('id', $row); ?>' main='<?php Utils::the('main', $row); ?>' style="width:18px;height:18px;" />
                                </td>
                                <td class="center">
                                    <?php echo $pagination->get_num($idx); ?>
                                </td>
                                <td class="center">
                                    <?php echo StatusLabel::get('faq_type', Utils::get('type', $row)); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_escape('question', $row); ?>
                                </td>
                                <td class="center" style="height:60px; display:block; overflow:hidden;">
                                    <?php Utils::the('answer', $row); ?>
                                </td>
                                <td class="center" style="<?php echo Utils::get('main', $row) == 'Y' ? 'color:blue;' : 'color:red;'; ?>"><?php echo Utils::get('main', $row) == 'Y' ? '노출' : '미노출'; ?></td>
                                <td class="center" style="<?php echo Utils::get('is_show', $row) == 'Y' ? 'color:blue;' : 'color:red;'; ?>"><?php echo Utils::get('is_show', $row) == 'Y' ? '노출' : '미노출'; ?></td>
                                <td class="center">
                                    <?php Utils::the_date('regdate', $row, 'Y-m-d'); ?>
                                </td>
                                <td class="center">
                                    <a href="<?php echo $detail_link; ?>" class="btn btn-xs btn-default btn-view"><i class="fas fa fa-edit"></i> 수정하기</a>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq="<?php Utils::the('id', $row); ?>" data-show="<?php Utils::the('main', $row); ?>"><i class="fa fas fa-trash-o"></i> 삭제하기</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="center hidden-xs">검색된 데이터가 없습니다. <br />검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="col-sm-12 col-md-12">
                <div class="row" style="margin-top:20px;">
                    <button type="button" class="btn btn-danger btn-show" data-show="Y" style="float:left;">선택 노출</button>
                    <button type="button" class="btn btn-danger btn-show" data-show="N" style="float:left; margin-left:5px;">선택 비노출</button>
                    <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 FAQ 등록</a>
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
    $('#all-chk').click(function () {
        if ($(this).hasClass('active')) {
            $(this).removeClass('active');
            $('.class-chk').prop('checked', false);
            $('.class-chk').attr('checked', false);
        } else {
            $(this).addClass('active');
            $('.class-chk').prop('checked', true);
            $('.class-chk').attr('checked', true);
        }
    });

    $('.class-chk').click(function () {
        if ($(this).is(':checked')) {
            $(this).prop('checked', true);
            $(this).attr('checked', true);
        } else {
            $(this).prop('checked', false);
            $(this).attr('checked', false);
        }
    });

    $('.btn-show').click(function () {
        var data = [];
        var main = [];
        var show = $(this).data('show');

        $('.class-chk:checked').each(function (i, e) {
            data.push($(e).attr('seq'));
            main.push($(e).attr('main'));
        });

        if (($.inArray('Y', main) !== -1) == true) {
            alert('메인 노출 상태인 항목이 있어 비노출 처리 할 수 없습니다.');
            return false;
        }

        if (data.length < 1) {
            alert('최소 하나의 게시물을 선택해주세요.');
            return false;
        }

        if (confirm('해당 게시물들을 노출처리 하시겠습니까?')) {
            JT.sender.post('/cdxmanage/faq/proc/update', { seq: data, show: show, });
        }

        return false;
    });

    $('.btn_delete').click(function () {
        var seq = $(this).data('seq');
        var show = $(this).data('show');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (show == 'Y') {
            alert('메인 노출 상태로 삭제 할 수 없습니다.');
            return false;
        }

        if (confirm('정말로 삭제하시겠습니까?')) {
            JT.sender.post('/cdxmanage/faq/proc/delete', { seq: seq, });
        }
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
