<?php
Utils::check_admin_permission('partner');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);

    if (Utils::get('period_category', $_GET) == 'registration' || empty(Utils::get('period_category', $_GET))) {
        $period_start = Utils::get('period_start', $_GET);
        $period_end = Utils::get('period_end', $_GET);
    }

    list($data, $total_count) = Container::instance()->resolve(PartnerService::class)->search(
        array(
            'search_name'       => Utils::get('search', $_GET),
            'period_start'      => $period_start,
            'period_end'        => $period_end,
            'sort'              => 'recent',
        ),
        array(($page - 1) * $rpp, $rpp)
    );

    $pagination = new Pagination($total_count, $page, $rpp);

    Utils::add_admin_log('파트너 조회 || 조회파트너 : ' . implode(',', array_column($data, 'tp_seq')));
} catch (Exception $e) {
    echo '<pre>ERROR :: ';
    print_r($e);
    echo '</pre>';
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>🧑‍🤝‍🧑 파트너스 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>파트너스 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel panel-featured" style="border:none;">
        <header class="panel-heading">
            <h2 class="panel-title">검색</h2>
        </header>
        <div class="panel-body col-md-12" style="display: block;">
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
                            <option value="count" <?php Utils::selected(Utils::get('period_category', $_GET), 'count'); ?>>카운트</option>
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
                    <label class="col-md-1 control-label" style="line-height: 30px;">파트너스 명 검색</label>
                    <div class="col-md-3 mb-xs">
                        <div class="input-daterange input-group col-md-12">
                            <input type="text" class="form-control" name="search" value="<?php echo Utils::get('search', $_GET); ?>" />
                        </div>
                    </div>
                    <div class="col-md-5">
                        <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> 적용/검색하기</button>
                        <a href="/cdxmanage/partner" class="btn btn-default"><i class="fa fa-refresh"></i> 초기화</a>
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
            <a href="./create" class="btn btn-primary" style="float:right;"><i class="fas fa fa-plus"></i> 신규 파트너 등록</a>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-1 center">No.</th>
                        <th class="col-sm-2 center">파트너스 명</th>
                        <th class="col-sm-1 center">대표자</th>
                        <th class="col-sm-1 center">다운로드<br>(회사 소개서)</th>
                        <th class="col-sm-1 center">이메일 클릭</th>
                        <th class="col-sm-1 center">노출</th>
                        <th class="col-sm-1 center">비밀번호 설정</th>
                        <th class="col-sm-1 center">등록일</th>
                        <th class="col-sm-3 center">관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php 
                                $search_count_data = array (
                                    'seq'   => Utils::get('tp_seq', $row),
                                    'start' => Utils::get('period_start', $_GET),
                                    'end'   => Utils::get('period_end', $_GET)
                                );

                                $mail_click_count = Container::instance()->resolve(PartnerService::class)->get_click_count($search_count_data);
                                $company_download_count = Container::instance()->resolve(PartnerService::class)->get_download_count($search_count_data);
                            ?>
                            <tr style="max-height: 100px;">
                                <td class="center" style="width:40px;">
                                    <?php echo $pagination->get_num($idx); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_escape('tp_name', $row); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_escape('tp_ceo', $row); ?>
                                </td>
                                <td class="center">
                                    <?php echo number_format($company_download_count); ?>
                                </td>
                                <td class="center">
                                    <?php echo number_format($mail_click_count); ?>
                                </td>
                                <td class="center" style="<?php echo Utils::get('tp_show', $row) == 'Y' ? 'color:blue;' : 'color:red;'; ?>">
                                    <?php StatusLabel::the('state', Utils::get('tp_show', $row, 'N')); ?>
                                </td>
                                <td class="center" style="<?php echo ($row['tm_password'] != '' && $row['tm_password'] != 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855' ? 'color:blue;' : 'color:red;'); ?>">
                                    <?php echo ($row['tm_password'] != '' && $row['tm_password'] != 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855' ? '설정완료' : '미설정'); ?>
                                </td>
                                <td class="center">
                                    <?php Utils::the_date('regdate', $row, 'Y-m-d'); ?>
                                </td>
                                <td style="text-align: center !important;">
                                    <a href="./view<?php echo Utils::get_querystring('?', array_merge($pagination->params, array('seq' => $row['tp_seq']))); ?>" class="btn btn-xs btn-default btn-view">
                                        <i class="fas fa fa-edit"></i> 수정하기
                                    </a>
                                    <a href="/cdxmanage/portfolio?tp_seq=<?php Utils::the('tp_seq', $row); ?>&p_tp_title=<?php echo $tp_title; ?>" class="btn btn-xs btn-default btn_portfolio" style="margin-top: 2px">
                                        <i class="fas fa fa-image"></i> 설치 사례
                                    </a>
                                    <button type="button" class="btn btn-xs btn-default btn_update_mail" data-seq="<?php Utils::the('tp_seq', $row); ?>">
                                        <i class="fa fas fa-send"></i>계정설정 메일전송
                                    </button>
                                    <button type="button" class="btn btn-xs btn-dark btn_delete" data-seq="<?php Utils::the('tp_seq', $row); ?>" data-partner="<?php Utils::the('tp_name', $row); ?>" data-security="<?php Utils::the('tp_security_number', $row); ?>">
                                        <i class="fa fas fa-trash-o"></i> 삭제하기
                                    </button>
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
                <div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
                    <?php echo $pagination->admin_pagination(); ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    $('.btn_update_mail').click(function () {
        var seq = $(this).data('seq');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (confirm('정말로 메일을 전송하시겠습니까?')) {
            $.ajax({
                url: '/cdxmanage/partner/proc/send_mail',
                data: {
                    seq: seq,
                },
                type: 'post',
                dataType: 'json',
                success: function (res) {
                    alert(res.msg);

                    if (res.code) {
                        location.reload();
                    }
                },
            });
        }
    });

    $('.btn_delete').click(function () {
        var seq = $(this).data('seq');
        var partner = $(this).data('partner');
        var security = $(this).data('security');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (security) {
            alert('안심번호가 매핑되어 있습니다.\n안심번호 서비스 업체가 제공하는 관리자에서\n' + partner + ' 파트너스의 안심번호를 해제해 주시기 바랍니다.');
            return false;
        }

        if (confirm('정말로 삭제하시겠습니까?')) {
            $.ajax({
                url: '/cdxmanage/partner/proc/delete',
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
