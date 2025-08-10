<?php
Utils::check_admin_permission('news');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);

    if (Utils::get('period_category', $_GET) == 'registration' || empty(Utils::get('period_category', $_GET))) {
        $period_start = Utils::get('period_start', $_GET);
        $period_end = Utils::get('period_end', $_GET);
    }

    list($data, $total_count) = Container::instance()->resolve(NewsService::class)->search(
        array(
            'serach_type'   => Utils::get('search_type', $_GET, 'title'),
            'search'        => Utils::get('search', $_GET),
            'period_start'  => Utils::get('period_start', $_GET),
            'period_end'    => Utils::get('period_end', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);

    Utils::add_admin_log('D 이야기 조회 || 조회번호 : ' . implode(',', array_column($data, 'id')));
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2> 📺 D 이야기 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>D 이야기 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel panel-featured col-md-12 " style="border:none;">
        <header class="panel-heading">
            <h2 class="panel-title">검색</h2>
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
        </header>
        <div class="panel-body  col-md-12 " style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <input type="hidden" name="period_all" value="<?php Utils::the('period_all', $_GET); ?>" />

                <div class="form-group col-md-12">
                    <label class="col-md-1 control-label">기간 필터</label>

                    <div class="col-md-2 mb-xs" style="font-size: 0;">
                        <label class="pr-sm" style="width: 60px">
                            <input type="checkbox" class="period_chk"
                                <?php echo (Utils::get('period_all', $_GET) != 'N' ? 'checked' : ''); ?>
                            />
                            <span class="text-sm ml-xs">전체</span>
                        </label>
                        
                        <select name="period_category" class="text-sm" style="width: calc(100% - 60px); height: 34px;" 
                            <?php echo (Utils::get('period_all', $_GET) != 'N' ? 'disabled' : '') ?> 
                        >
                            <option value="registration" <?php Utils::selected(Utils::get('period_category', $_GET), 'registration'); ?>>등록일</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-xs" style="font-size: 0;">
                        <div class="input-daterange input-group col-md-4" data-plugin-datepicker="" data-date-today-highlight="true" data-date-format="yyyy-mm-dd" style="display: inline-table; vertical-align: middle; max-width: 47%;">
                            <span class="input-group-addon" style="border-width:1px;">
                                <i class="fa fa-calendar" aria-hidden="true"></i>
                            </span>
                            <input type="text" class="form-control" name="period_start" placeholder="시작일" readonly 
                                <?php echo (Utils::get('period_all', $_GET) != 'N' ? 'disabled' : '') ?> 
                                value="<?php echo (empty(Utils::get('period_start', $_GET)) ? date("Y-m-d", mktime(0, 0, 0, intval(date('m')), 1, intval(date('Y')))) : Utils::get('period_start', $_GET)); ?>"
                            />
                        </div>

                        <span class="text-sm" style="display: inline-block; vertical-align: middle; width: 6%; text-align: center;">~</span>

                        <div class="input-daterange input-group col-md-4" data-plugin-datepicker="" data-date-today-highlight="true" data-date-format="yyyy-mm-dd" style="display: inline-table; vertical-align: middle; max-width: 47%;">
                            <span class="input-group-addon" style="border-width:1px;">
                                <i class="fa fa-calendar" aria-hidden="true"></i>
                            </span>
                            <input type="text" class="form-control" name="period_end" placeholder="종료일" readonly 
                                <?php echo (Utils::get('period_all', $_GET) != 'N' ? 'disabled' : '') ?> 
                                value="<?php echo (empty(Utils::get('period_end', $_GET)) ? date("Y-m-d") : Utils::get('period_end', $_GET));?>"
                            />
                        </div>
                    </div>
                </div>

                <div class=" input-group col-md-12">
                    <div class="form-group col-md-4">
                        <div class="col-md-4">
                            <div class="input-group col-md-12">
                                <select class="form-control mb-md" name="search_type">
                                    <option value="title" <?php Utils::selected($pagination->get_param('search_type'), 'title'); ?>>제목</option>
                                    <option value="content" <?php Utils::selected($pagination->get_param('search_type'), 'content'); ?>>내용</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="search" value="<?php echo $pagination->get_param('search'); ?>" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <button tabindex="-1" class="btn btn-primary" type="submit"><i class="fa fa-search"></i> 검색하기</button>
                        <a href="/cdxmanage/news" class="btn btn-default"><i class="fa fa-refresh"></i> 검색 초기화</a>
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
            <a href="./view" class="btn btn-primary" style="float:right;"><i class="fas fa fa-plus"></i> 신규 뉴스 등록</a>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-1 center">No.</th>
                        <th class="col-sm-6 center">제목</th>
                        <th class="col-sm-2 center">카테고리</th>
                        <th class="col-sm-1 center">조회수</th>
                        <th class="col-sm-1 center">메인 노출</th>
                        <th class="col-sm-1 center">추천 노출</th>
                        <th class="col-sm-1 center">노출</th>
                        <th class="col-sm-3 center">등록자</th>
                        <th class="col-sm-2 center">등록일</th>
                        <th class="col-sm-3 center">관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                            $view_link = '/cdxmanage/news/view' . $pagination->get_querystring('?', array('seq' => Utils::get('id', $row)));
                            ?>
                            <tr style="max-height: 100px;">
                                <td class="center">
                                    <?php echo $pagination->get_num($idx); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_escape('title', $row); ?>
                                </td>
                                <td class="center">
                                    <?php echo (Utils::get('type', $row) == 'S' ? '기획기사' : '뉴스기사-' . Utils::get_escape('category_name', $row)); ?>
                                </td>
                                <td class="center">
                                    <?php echo number_format(Utils::get('page_view', $row)); ?>
                                </td>
                                <td class="center" style="<?php echo (Utils::get('main', $row, 'N') == 'N' ? 'color:red;' : 'color:blue;'); ?>"><?php StatusLabel::the('state', Utils::get('main', $row, 'N')); ?></td>
                                <?php if (Utils::get('type', $row) == 'S'): ?>
                                <td class="center" style="<?php echo (Utils::get('recommend', $row, 'N') == 'N' ? 'color:red;' : 'color:blue;'); ?>">
                                    <?php StatusLabel::the('state', Utils::get('recommend', $row, 'N')); ?>
                                </td>
                                <?php else: ?>
                                    <td class="center" style="#000">-</td>
                                <?php endif; ?>
                                <td class="center" style="<?php echo (Utils::get('is_show', $row, 'N') == 'N' ? 'color:red;' : 'color:blue;'); ?>"><?php StatusLabel::the('state', Utils::get('is_show', $row)); ?></td>
                                <td class="center">
                                    <?php Utils::the_escape('mm_id', $row, '-'); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_date('regdate', $row, 'Y-m-d'); ?>
                                </td>
                                <td class="center">
                                    <a href="<?php echo $view_link; ?>" class="btn btn-xs btn-default"><i class="fas fa fa-edit"></i> 수정하기</a>
                                    <button type="button" class="btn btn-xs btn-dark btn_delete" data-seq="<?php Utils::the('id', $row); ?>"><i class="fa fas fa-trash-o"></i> 삭제하기</button>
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
                <div class="row" style="margin-top: 20px;">
                    <a href="./view" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 신규 뉴스 등록</a>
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
            JT.sender.post('/cdxmanage/news/proc/delete', { seq: seq, });
        }
    });

    // 기간 필터
    $('.period_chk').on('change', function(){
    var $form = $('#form_proccess');
    var $this = $(this);

    if( $this.prop('checked') ){
        $('[name="period_all"]', $form).val('Y');
        $('[name="period_category"]', $form).prop('disabled', true);
        $('[name="period_start"]', $form).prop('disabled', true);
        $('[name="period_end"]', $form).prop('disabled', true);

        $form.submit();
    } else {
        $('[name="period_all"]', $form).val('N');
        $('[name="period_category"]', $form).prop('disabled', false);
        $('[name="period_start"]', $form).prop('disabled', false);
        $('[name="period_end"]', $form).prop('disabled', false);
    }
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
