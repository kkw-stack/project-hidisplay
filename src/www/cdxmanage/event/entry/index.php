<?php
Utils::check_admin_permission('open_event');

// 공용 변수 설정
$arr_events = array(
    'event_open'        => array(
        'name'        => '오픈 이벤트',
        'primary_key' => 'tmp_seq',
        'read_items'  => '이름,이메일주소,휴대폰번호',
        'excel_link'    => './excel/open_event',
        'search'      => array(
            'tm_name'  => '이름',
            'tm_email' => '이메일',
            'tm_phone' => '연락처',
        ),
    ),
    'event_newsletter'  => array(
        'name'        => '뉴스레터 이벤트',
        'primary_key' => 'ten_seq',
        'read_items'  => '이름,이메일주소,휴대폰번호',
        'excel_link'    => './excel/event_newsletter',
        'search'      => array(
            'ten_name'  => '이름',
            'ten_email' => '이메일',
            'ten_phone' => '연락처',
        ),
    ),
    'event_mustad'      => array(
        'name'        => '머스타드 이벤트',
        'primary_key' => 'tem_seq',
        'read_items'  => '매장이름,매장위치',
        'excel_link'    => './excel/event_mustad',
        'search'      => array(
            'tem_store_name'     => '이름',
            'tem_store_location' => '위치',
        ),
    ),
    'event_newsletter2' => array(
        'name'        => '뉴스레터 이벤트 2',
        'primary_key' => 'ten_seq',
        'read_items'  => '이름,이메일주소,휴대폰번호',
        'excel_link'    => './excel/event_newsletter2',
        'search'      => array(
            'ten_name'  => '이름',
            'ten_email' => '이메일',
            'ten_phone' => '연락처',
        ),
    ),
);
try {
    $params = $_GET;
    $page = Utils::get_page($params);
    $type = Utils::get('type', $params, 'event_open');
    $page = max(1, Utils::get('page', $params, 1));
    $rpp  = 10;
    $event_templates = __DIR__ . '/templates/' . $type . '.php';

    if (!array_key_exists($type, $arr_events)) {
        throw new Exception('해당 이벤트를 찾을 수 없습니다.');
    } elseif (!file_exists($event_templates)) {
        throw new Exception('해당 이벤트의 템플릿을 찾을 수 없습니다.');
    } elseif (empty($params['type'])) {
        $params['type'] = $type;
    }

    $current_event = Utils::get($type, $arr_events);
    $current_event_name = Utils::get('name', $current_event);
    $current_event_search = Utils::get('search', $current_event);
    $current_event_primary_key = Utils::get('primary_key', $current_event);
    $current_event_read_items = Utils::get('read_items', $current_event);

    if ($type == 'event_open') {
        $params['open_event'] = 'Y';
        list($data, $total_count) = Container::instance()->resolve(MemberService::class)->search($params, array(($page - 1) * $rpp, $rpp));
    } elseif ($type == 'event_mustad') {
        list($data, $total_count) = Container::instance()->resolve(EventMustadService::class)->search($params, array(($page - 1) * $rpp, $rpp));
    } elseif ($type == 'event_newsletter') {
        list($data, $total_count) = Container::instance()->resolve(EventNewsLetterService::class)->search($params, array(($page - 1) * $rpp, $rpp));
    } elseif ($type == 'event_newsletter2') {
        list($data, $total_count) = Container::instance()->resolve(EventNewsLetter2Service::class)->search($params, array(($page - 1) * $rpp, $rpp));
    }

    $pagination = new Pagination($total_count, $page, $rpp);
    $queryTitle = (!empty($params['bCategory']) ? Utils::get($params['bCategory'], $current_event_search) : '');

    Utils::add_admin_log("{$current_event_name} 조회 : {$queryTitle} || 조회 {$current_event_name} : " . implode(',', array_column($data, $current_event_primary_key)) . " || 조회항목 : {$current_event_read_items}");
} catch (Exception $e) {
    page_move('/cdxmanage/event/entry', $e->getMessage());
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>🙎‍♂️ 이벤트 신청 내역 관리<?php //echo $current_event_name; ?></h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li>
                <span>
                    이벤트 신청 내역 관리<?php //echo $current_event_name; ?>
                </span>
            </li>
        </ol>
    </div>
</header>

<div class="row">
    <form class="form-horizontal" id="form_proccess" method="get">
        <section class="panel panel-featured col-md-12 " style="border:none;">
            <header class="panel-heading" style="border-bottom: none">
                <h2 class="panel-title">이벤트 목록 </h2>
            </header>
            <div class="panel-body col-md-12 " style="display: block;">
                <div class=" input-group col-md-12">
                    <div class="form-group col-md-4">
                        <div class="col-md-6">
                            <div class="input-group col-md-12">
                                <select class="form-control mb-md" name="type" id="change_event">
                                    <?php foreach ($arr_events as $key => $value): ?>
                                        <option value="<?php echo $key; ?>" <?php Utils::selected(Utils::get('type', $params, 'open_event'), $key); ?>>
                                            <?php echo $value['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php if (!empty($current_event_search)): ?>
            <section class="panel panel-featured col-md-12 " style="border:none;">
                <header class="panel-heading">
                    <div class="panel-actions">
                        <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
                    </div>
                    <h2 class="panel-title">검색</h2>
                </header>
                <div class="panel-body  col-md-12 " style="display: block;">
                    <div class=" input-group col-md-12">
                        <div class="form-group col-md-4">
                            <div class="col-md-4">
                                <div class="input-group col-md-12">
                                    <select class="form-control mb-md" name="search_category">
                                        <?php foreach ($current_event_search as $key => $label): ?>
                                            <option value="<?php echo $key; ?>" <?php Utils::selected(Utils::get('bCategory', $params), $key); ?>>
                                                <?php echo $label; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <input type="text" id="search" name="search" class="form-control" value="<?php echo Utils::get('search', $params); ?>" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <button tabindex="-1" class="btn btn-primary" type="submit"><i class="fa fa-search"></i> 검색하기</button>
                            <a href="/cdxmanage/event/entry/?type=<?php echo Utils::get('type', $params); ?>" class="btn btn-default"><i class="fa fa-refresh"></i> 검색 초기화</a>
                            <a href="<?php echo $current_event['excel_link']; ?><?php echo Utils::get_querystring($params); ?>" tabindex="-1" class="btn btn-default">
                                <i class="fa fa-download"></i> 엑셀 다운로드
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </form>
</div>

<div class="row">
    <section class="panel">
        <div class="panel-heading">
            검색 결과 : <span style="color:#0d1cfc;font-weight:bold;"><?php echo number_format($pagination->totalCount); ?></span> 건
        </div>
        <div class="panel-body">
            <?php include $event_templates; ?>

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
    $('#change_event').change(function () {
        location.href = '?type=' + $(this).val();
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
