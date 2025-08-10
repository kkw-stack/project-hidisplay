<?php
Utils::check_admin_permission('member');

$member_Category = array(
    'tm_name'   => '이름',
    'tm_email'  => '이메일',
    'tm_phone'  => '연락처',
);

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);
    $period_start = Utils::get('period_start', $_GET);
    $period_end =  Utils::get('period_end', $_GET);

    $general_member_count = Container::instance()->resolve(MemberService::class)->get_general_member_count(
        array(
            'search_category'   => UTils::get('search_category', $_GET),
            'search'            => Utils::get('search', $_GET),
            'period_category'   => Utils::get('period_category', $_GET),
            'period_start'      => $period_start,
            'period_end'        => $period_end,
        )
    );
    
    list($data, $total_count) = Container::instance()->resolve(MemberService::class)->search(
        array(
            'menu_type'         => 'member',
            'search_category'   => UTils::get('search_category', $_GET),
            'search'            => Utils::get('search', $_GET),
            'period_category'   => Utils::get('period_category', $_GET),
            'period_start'      => $period_start,
            'period_end'        => $period_end,
            'secret'            => Utils::get('secret', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);
    $queryTitle = $member_Category[$pagination->get_param('search_category', 'tm_name')];

    Utils::add_admin_log("고객 관리 조회 : {$queryTitle} || 조회 고객 관리 : " . implode(',', array_column($data, 'tm_seq')) . " || 조회항목 : 이름,이메일주소,휴대폰번호");
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>🙎‍♂️ 고객 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span> 고객 관리</span></li>
        </ol>
    </div>
</header>

<div class="row">
    <section class="panel panel-featured col-md-12 " style="border:none;">
        <p class="panel-heading-count">회원 수 : <span style="color:#0d1cfc;font-weight:bold;"><?php echo  $general_member_count; ?></span> 명</p>

        <header class="panel-heading">
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
            <h2 class="panel-title">검색</h2>
        </header>
        <div class="panel-body  col-md-12 " style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <input type="hidden" name="period_all" value="<?php Utils::the('period_all', $_GET); ?>" />
                <input type="hidden" name="secret" value="<?php echo $pagination->get_param('secret'); ?>" />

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
                            <option value="registration" <?php Utils::selected(Utils::get('period_category', $_GET), 'registration'); ?>>회원 가입일</option>
                            <option value="lately" <?php Utils::selected(Utils::get('period_category', $_GET), 'lately'); ?>>최근 로그인</option>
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

                <div class=" input-group col-md-12"  >
                    <div class="form-group col-md-4">
                        <div class="col-md-4">
                            <div class="input-group col-md-12">
                                <select class="form-control mb-md" name="search_category">
                                    <?php foreach ($member_Category as $key => $label): ?>
                                        <option value="<?php echo $key; ?>" <?php echo Utils::selected($pagination->get_param('search_category'), $key); ?>><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="search" id="search" value="<?php echo $pagination->get_param('search'); ?>">
                        </div>
                    </div>
                    <div class="col-md-6" >
                        <button tabindex="-1" class="btn btn-primary " type="submit"><i class="fa fa-search"></i> 검색하기</button>
                        <a href="/cdxmanage/member" class="btn btn-default"><i class="fa fa-refresh"></i> 검색 초기화</a>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<div class="row">
    <section class="panel">
        <div class="panel-heading">
            검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?php echo number_format($pagination->totalCount); ?></span> 건
            <input type="checkbox" class="secret-chk" value="Y" <?php Utils::checked($pagination->get_param('secret'), 'Y'); ?> /> 숨김 데이터 보기
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">번호</th>
                        <th class="col-sm-2" style="text-align: center !important;">상태</th>
                        <th class="col-sm-2" style="text-align: center !important;">이름</th>
                        <th class="col-sm-3" style="text-align: center !important;">이메일주소</th>
                        <th class="col-sm-2" style="text-align: center !important;">연락처</th>
                        <th class="col-sm-1" style="text-align: center !important;">로그인</th>
                        <th class="col-sm-2" style="text-align: center !important;">회원가입 일시</th>
                        <th class="col-sm-2" style="text-align: center !important;">최근 로그인</th>
                        <th class="col-sm-2" style="text-align: center !important;">관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $idx => $row): ?>
                            <?php
                                $detail_link = '/cdxmanage/member/view' . Utils::get_querystring('?', array_merge($pagination->params, array('seq' => Utils::get('tm_seq', $row))));
                            ?>
                            <tr style="<?php echo (Utils::get('tm_isDel', $row, 'FALSE') == 'TRUE' ? 'color: red;' : ''); ?>">
                                <td class="center"><?php echo $pagination->get_num($idx); ?></td>
                                <td class="center"><?php StatusLabel::the('member_status', Utils::get('tm_isDel', $row, 'FALSE')); ?></td>
                                <td class="center"><?php echo Utils::masking('N', Utils::get('tm_name', $row)); ?></td>
                                <td class="center"><?php echo Utils::masking('E', Utils::get('tm_email', $row)); ?></td>
                                <td class="center"><?php echo Utils::masking('P', Utils::get('tm_phone', $row)); ?></td>
                                <td class="center"><?php StatusLabel::the('member_site', Utils::get('tm_site', $row)); ?></td>
                                <td class="center"><?php Utils::the_date('regdate', $row, 'Y-m-d H:i:s'); ?></td>
                                <td class="center"><?php Utils::the_date('tm_lastLogin', $row, 'Y-m-d H:i:s'); ?></td>
                                <td class="center">
                                    <a href="<?php echo $detail_link; ?>" class="btn btn-xs btn-default">
                                        <i class="fas fa fa-edit"></i> 회원 상세
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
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

    $('.secret-chk').on('change', function () {
        var $form = $('#form_proccess');
        
        if($('.secret-chk').is(":checked")){
            $('[name="secret"]', $form).val($(this).val());
        } else {
            $('[name="secret"]', $form).val('');
        }

        $form.trigger('submit');
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
