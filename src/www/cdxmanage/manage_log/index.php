<?php
Utils::check_admin_permission('manage_log');

try {
    $rpp  = 10;
    $page = Utils::get_page($_GET);
    
    list($data, $total_count) = Container::instance()->resolve(AdminLoggerService::class)->search(
        array(
            's_date' => UTils::get('s_date', $_GET),
            'e_date' => Utils::get('e_date', $_GET),
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}

//echo '<pre>'; print_r($data); echo '</pre>';
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>🧑‍🤝‍🧑 관리자 접속로그 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>관리자 접속로그 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel panel-featured col-md-12 " style="border:none;">
        <header class="panel-heading" >
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
            <h2 class="panel-title">검색</h2>
        </header>

        <div class="panel-body  col-md-12" style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <div class="form-group col-md-5">
                    <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:600px;">
                        <span class="input-group-addon" style="border-width:1px;">
                            <i class="fa fa-calendar"></i>
                        </span>
                        <input type="text" readonly="" class="form-control" name="s_date" value="<?php echo $pagination->get_param('s_date'); ?>" id="s_date" placeholder="시작일자" />
                        <span class="input-group-addon"> ~ </span>
                        <input type="text" readonly="" class="form-control" name="e_date" value="<?php echo $pagination->get_param('e_date'); ?>" id="e_date" placeholder="종료일자" />
                    </div>
                </div>
                <div class="col-md-3">
                    <button tabindex="-1" class="btn btn-primary" type="submit"><i class="fa fa-search"></i> 검색하기</button>
                    <a href="/cdxmanage/manage_log" tabindex="-1" class="btn btn-default"><i class="fa fa-refresh"></i> 검색 초기화</a>
                    <a href="./excel/log<?php echo $pagination->get_querystring(); ?>" tabindex="-1" class="btn btn-default"><i class="fa fa-download"></i> 로그 다운로드</a>
                </div>
            </form>
        </div>
    </section>
</div>

<div class="row">
    <section class="panel">
        <div class="panel-heading">
            검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?php echo number_format($pagination->totalCount); ?></span> 건
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                <thead>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">No.</th>
                        <th class="col-sm-1" style="text-align: center !important;">이름</th>
                        <th class="col-sm-1" style="text-align: center !important;">이메일</th>
                        <th class="col-sm-1" style="text-align: center !important;">IP</th>
                        <th class="col-sm-4" style="text-align: center !important;">내용</th>
                        <th class="col-sm-1" style="text-align: center !important;">처리일시</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $key => $row): ?>
                            <tr style="max-height: 100px;">
                                <td class="center"><?php echo $pagination->get_num($key); ?></td>
                                <td class="center"><?php Utils::the('mm_name', $row);?></td>
                                <td class="center"><?php Utils::the('mm_email', $row); ?></td>
                                <td class="center"><?php Utils::the('ml_act_ip', $row); ?></td>
                                <td class="center"><?php Utils::the('ml_act_Type', $row); ?></td>
                                <td class="center"><?php Utils::the('ml_act_date', $row); ?></td>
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

<?php Template::load('layout/admin/footer.php'); ?>
