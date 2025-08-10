<?php
Utils::check_admin_permission('quotation');

$search_category = array(
    'name'    => '이름',
    'phone'   => '휴대폰 번호',
    'email'   => '이메일',
    'content' => '내용',
    'company' => '기업명',
);

try {
    $rpp = 10;
    $page = Utils::get_page($_GET);

    list($data, $total_count) = Container::instance()->resolve(QuotationService::class)->search(
        array(
            'search'            => Utils::get('search', $_GET),
            'secret'            => Utils::get('secret', $_GET),
            'search_category'   => Utils::get('search_category', $_GET),
            'search_status'     => Utils::get('search_status', $_GET),
            'period_start'      => Utils::get('period_start', $_GET),
            'period_end'        => Utils::get('period_end', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);

    Utils::add_admin_log('견적상담 조회 || 조회 견적상담 : ' . implode(',', array_column($data, 'id')));
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<style>
    .search_result_select {
        display: inline-block;
        position: relative;
        margin: 5px;
        bottom: 10px;
    }

    .table-striped > tbody > tr:nth-of-type(odd), .table-striped > tbody > tr:nth-of-type(even) {
        background-color: #fff;
    }
</style>

<header class="page-header">
    <h2>📝 견적상담 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>견적상담 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel panel-featured" style="border:none;">
        <header class="panel-heading">
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
            <h2 class="panel-title">검색</h2>
        </header>
        <div class="panel-body col-md-12" style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <input type="hidden" name="search_status" value="<?php echo $pagination->get_param('search_status'); ?>" />
                <input type="hidden" name="secret" value="<?php echo $pagination->get_param('secret'); ?>" />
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
                    <label class="col-md-1 control-label" style="line-height: 30px;">문의자</label>
                    <div class="col-md-2">
                        <div class="input-daterange input-group">
                            <select class="form-control mb-md" name="search_category">
                                <?php foreach ($search_category as $key => $label): ?>
                                    <option value="<?php echo $key; ?>" <?php Utils::selected($pagination->get_param('search_category'), $key); ?>><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="input-daterange input-group col-md-12">
                            <input type="text" class="form-control mb-md" name="search" value="<?php echo $pagination->get_param('search'); ?>" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button tabindex="-1" class="btn btn-primary" type="submit"><i class="fa fa-search"></i> 검색하기</button>
                        <a href="/cdxmanage/quotation" class="btn btn-default"><i class="fa fa-refresh"></i> 검색 초기화</a>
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
            <input type="checkbox" class="secret-chk" value="Y" <?php Utils::the_checked('secret', $pagination->params, '', 'Y'); ?> /> 숨김 데이터 보기
            <div style="float: right;">
                <div class="search_result_select">
                    상태 :
                    <select class="select_status">
                        <option value="" <?php Utils::selected($pagination->get_param('search_status'), ''); ?>>전체</option>
                        <option value="W" <?php Utils::selected($pagination->get_param('search_status'), 'W'); ?>>미완료</option>
                        <option value="I" <?php Utils::selected($pagination->get_param('search_status'), 'I'); ?>>처리중</option>
                        <option value="D" <?php Utils::selected($pagination->get_param('search_status'), 'D'); ?>>처리완료</option>
                        <option value="S" <?php Utils::selected($pagination->get_param('search_status'), 'S'); ?>>숨김</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-1 center">No.</th>
                        <th class="col-sm-1 center">이름</th>
                        <th class="col-sm-2 center">휴대폰 번호</th>
                        <th class="col-sm-2 center">이메일</th>
                        <th class="col-sm-1 center">기업명</th>
                        <th class="col-sm-1 center">첨부파일</th>
                        <th class="col-sm-1 center">제3자 제공동의</th>
                        <th class="col-sm-1 center">문의일시</th>
                        <th class="col-sm-1 center">파트너 연결 일시</th>
                        <th class="col-sm-1 center">상태</th>
                        <th class="col-sm-2 center">관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                            $detail_link = './view' . Utils::get_querystring('?', array_merge($pagination->params, array('seq' => $row['id'])));
                            $partner_link = './partner' . Utils::get_querystring('?', array_merge($pagination->params, array('seq' => $row['id'])));
                            ?>
                            <tr style="max-height: 100px;  <?php echo (Utils::get('status', $row) == 'D' ? 'background-color: rgba(196,4,82,0.03);' : ''); ?>">
                                <td class="center" style="width:40px;">
                                    <?php echo $pagination->get_num($idx); ?>
                                </td>
                                <td class="center">
                                    <?php echo Utils::masking('N', Utils::get_escape('name', $row)); ?>
                                </td>
                                <td class="center">
                                    <?php echo Utils::masking('P', Utils::get_escape('phone', $row)); ?>
                                </td>
                                <td class="center">
                                    <?php echo Utils::masking('E', Utils::get_escape('email', $row)); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_escape('company', $row, '-'); ?>
                                </td>
                                <td class="center">
                                    <?php echo (!empty(Utils::get('files', $row)) ? 'O' : ''); ?>
                                </td>
                                <td class="center" style="<?php echo (Utils::get('agreement_provide', $row) == 'N' ? 'color: red;' : 'color:blue;'); ?>">
                                    <?php StatusLabel::the('agreement_provide', Utils::get('agreement_provide', $row, 'Y')); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_date('created', $row, 'Y-m-d (H:i)'); ?>
                                </td>
                                <td class="center">
                                    <?php 
                                        $partner_date = Container::instance()->resolve(QuotationService::class)->get_data($row['id']);
                                        if (!empty($partner_date['partners'])) {
                                            Utils::the_date('created', $partner_date['partners'][0], 'Y-m-d (H:i)');
                                        } else {
                                            echo '-';
                                        }
                                    ?>
                                </td>
                                <td class="center">
                                    <select class="form-control mb-md status" data-seq="<?php Utils::the('id', $row); ?>">
                                        <?php foreach (StatusLabel::get('quotation_status') as $key => $label): ?>
                                            <option value="<?php echo $key; ?>" <?php Utils::selected($row['status'], $key); ?>><?php echo $label; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td class="center">
                                    <a href="<?php echo $detail_link; ?>" class="btn btn-xs btn-default"><i class="fas fa fa-edit"></i> 상세보기</a>
                                    <?php if (Utils::get('answered', $row)): ?>
                                    <a href="<?php echo $partner_link; ?>" class="btn btn-xs btn-default"><i class="fas fa fa-edit"></i> 파트너스 연결</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="center hidden-xs">검색된 데이터가 없습니다. <br />검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="col-sm-12 col-md-12">
                <div class="dataTables_paginate paging_bs_normal center">
                    <?php echo $pagination->admin_pagination(); ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    $('.select_status').on('change', function () {
        var $form = $('#form_proccess');
        $('[name="search_status"]', $form).val($(this).val());

        $form.trigger('submit');
    });

    $('.status').change(function () {
        var seq = $(this).data('seq');
        var status = $(this).val();

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (confirm('처리상태를 변경 하시겠습니까?')) {
            JT.sender.post('/cdxmanage/quotation/proc/update', { seq: seq, status: status, });
        }
    });

    $('.secret-chk').on('change', function () {
        var $form = $('#form_proccess');
        
        if($('.secret-chk').is(":checked")){
            $('[name="secret"]', $form).val($(this).val());
        } else {
            $('[name="secret"]', $form).val('');
        }

        $form.trigger('submit');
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
