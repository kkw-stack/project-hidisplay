<?php
Utils::check_admin_permission('mail_log');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);
    
    //list($data, $total_count) = Container::instance()->resolve(MailService::class)->search($_GET, array(($page - 1) * $rpp, $rpp));
    list($data, $total_count) = Container::instance()->resolve(MailService::class)->search(
        array(
            'search'            => Utils::get('search', $_GET),
            'search_type'       => Utils::get('search_type', $_GET),
            'search_category'   => Utils::get('search_category', $_GET),
            'period_start'      => Utils::get('period_start', $_GET),
            'period_end'        => Utils::get('period_end', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);

    Utils::add_admin_log('메일 로그 조회 || 조회메일 로그 : ' . implode(',', array_column($data, 'tms_seq')));
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>데이터 관리 > 메일 로그 관리</h2>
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
                            <option value="registration" <?php Utils::selected(Utils::get('period_category', $_GET), 'registration'); ?>>발송일</option>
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
                    <label class="col-md-1 control-label" style="line-height: 30px;">이메일 유형</label>
                    <div class="col-md-2">
                        <div class="input-daterange input-group">
                            <select class="form-control mb-md" name="search_category">
                                    <option value="" <?php Utils::selected(Utils::get('search_category', $_GET), ''); ?>>전체</option>
                                <?php foreach (StatusLabel::get('mail_log_type') as $key => $label): ?>
                                    <option value="<?php echo $key; ?>" <?php Utils::selected(Utils::get('search_category', $_GET), $key); ?>><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="input-daterange input-group">
                            <select class="form-control mb-md" name="search_type">
                            <option value="recipient" <?php Utils::selected(Utils::get('search_type', $_GET), 'recipient'); ?>>수신인</option>
                            <option value="sender" <?php Utils::selected(Utils::get('search_type', $_GET), 'sender'); ?>>발송인</option>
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
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped table-hover mb-none" style="table-layout:fixed">
                <thead>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">No.</th>
                        <th class="col-sm-3" style="text-align: center !important;">제목</th>
                        <th class="col-sm-3" style="text-align: center !important;">수신인</th>
                        <th class="col-sm-3" style="text-align: center !important;">발송인</th>
                        <th class="col-sm-3" style="text-align: center !important;">일시</th>
                        <th class="col-sm-3" style="text-align: center !important;">수신여부</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                                $detail_link = '/cdxmanage/mail_log/view' . Utils::get_querystring('?', array_merge($_GET, array('seq' => $row['tms_seq'])));
                            ?>
                            <tr style="max-height: 100px;">
                                <td class="center "><?php echo $pagination->get_num($idx); ?></td>
                                <td class="center" style="cursor: pointer"><a href="<?php echo $detail_link; ?>"><?php echo $row['tms_title']; ?></a></td>
                                <td class="center" style="cursor: pointer"><a href="<?php echo $detail_link; ?>"><?php echo $row['tms_email']; ?></a></td>
                                <td class="center"><?php echo ($row['mm_id'] ?: '-'); ?></td>
                                <td class="center"><?php echo $row['tms_regdate']; ?></td>
                                <td class="center" style="<?php echo ($row['tms_status'] == 'ERR' ? 'color: red;' : ''); ?>"><?php echo $row['tms_status']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div class="col-sm-12 col-md-12">
                <div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
                    <?php echo $pagination->admin_pagination(); ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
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
