<?php
Utils::check_admin_permission('portfolio');

try {
    $page = Utils::get_page($_GET);
    $rpp = 10;

    list($data, $total_count) = Container::instance()->resolve(PortfolioService::class)->search(
        array(
            'search'        => Utils::get('search', $_GET),
            'period_start'  => Utils::get('period_start', $_GET),
            'period_end'    => Utils::get('period_end', $_GET),
            'author'        => Utils::get('tp_seq', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);

    Utils::add_admin_log('설치사례 조회 || 조회 설치사례 : ' . implode(',', array_column($data, 'id')));
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>💶 설치사례 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>설치사례 관리</span></li>
        </ol>
    </div>
</header>

<div class="row ">
    <section class="panel panel-featured col-md-12" style="border:none;">
        <header class="panel-heading">
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
            <h2 class="panel-title">검색</h2>
        </header>
        <div class="panel-body  col-md-12" style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <input type="hidden" name="sort_type" value="<?php echo $pagination->get_param('sort_type'); ?>" />
                <input type="hidden" name="sort_field" value="regdate" />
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

                <div class="form-group col-md-12">
                    <label class="col-md-1 control-label" style="line-height: 30px;">제목</label>
                    <div class="col-md-3">
                        <div class="input-daterange input-group col-md-12">
                            <input type="text" class="form-control mb-md" name="search" value="<?php echo $pagination->get_param('search'); ?>" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button tabindex="-1" class="btn btn-primary" type="submit"><i class="fa fa-search"></i> 검색하기</button>
                        <a href="/cdxmanage/portfolio" class="btn btn-default"><i class="fa fa-refresh"></i> 검색 초기화</a>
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
            <a href="./view<?php echo UTils::get_querystring('?', $pagination->params); ?>" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;">
                <i class="fas fa fa-plus"></i> 신규 설치사례 등록
            </a>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-2 center">No.</th>
                        <th class="col-sm-6 center">제목</th>
                        <th class="col-sm-3 center">파트너스</th>
                        <th class="col-sm-2 center">고객사</th>
                        <th class="col-sm-2 center">조회수</th>
                        <th class="col-sm-2 center">메인 노출</th>
                        <th class="col-sm-2 center">추천 노출</th>
                        <th class="col-sm-2 center">노출</th>
                        <th class="col-sm-2 center">등록일</th>
                        <th class="col-sm-2 center">관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                            $view_link = '/cdxmanage/portfolio/view' . UTils::get_querystring('?', array_merge($pagination->params, array('seq' => Utils::get('id', $row))));
                            ?>
                            <tr>
                                <td class="center">
                                    <?php echo $pagination->get_num($idx); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_escape('title', $row); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_escape('partner_name', $row, '-'); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_escape('client', $row, '-'); ?>
                                </td>
                                <td class="center">
                                    <?php echo number_format(Utils::get('page_view', $row, 0)); ?>
                                </td>
                                <td class="center" style="<?php echo (Utils::get('main', $row, 'N') == 'Y' ? 'color:blue;' : 'color:red;'); ?>"><?php StatusLabel::the('state', Utils::get('main', $row)); ?></td>
                                <td class="center" style="<?php echo (Utils::get('recommend', $row, 'N') == 'Y' ? 'color:blue;' : 'color:red;'); ?>"><?php StatusLabel::the('state', Utils::get('recommend', $row)); ?></td>
                                <td class="center" style="<?php echo (Utils::get('is_show', $row, 'N') == 'N' ? 'color:red;' : 'color:blue;'); ?>"><?php StatusLabel::the('state', Utils::get('is_show', $row)); ?></td>
                                <td class="center">
                                    <?php Utils::the_date('regdate', $row, 'Y-m-d'); ?>
                                </td>
                                <td class="center">
                                    <a href="<?php echo $view_link; ?>" class="btn btn-xs btn-warning">수정</a>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq="<?php Utils::the('id', $row); ?>" data-main="<?php Utils::the('main', $row); ?>">삭제</button><br>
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
                    <a href="./view<?php echo UTils::get_querystring('?', $pagination->params); ?>" class="btn btn-primary" style="float:right; position: relative; bottom: 5px;">
                        <i class="fas fa fa-plus"></i> 신규 설치사례 등록
                    </a>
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
    $('.btn_delete').on('click', function () {
        var seq = $(this).data('seq');
        var main = $(this).data('main');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (main == 'Y') {
            alert('메인 노출 상태로 삭제 할 수 없습니다.');
            return false;
       }

        if (confirm('정말로 삭제하시겠습니까?')) {
            JT.sender.post('/cdxmanage/portfolio/proc/delete', { seq: seq, }, function (res) {
                alert(res.msg);

                if (res.code) {
                    location.reload();
                }
            });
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
