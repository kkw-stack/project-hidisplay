<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$list_link = '/collab/event/event_list' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

try {
    if (!Utils::get('seq', $_GET)) {
        throw new Exception('잘못된 접근입니다.');
    }

    if (Utils::get('seq', $_GET) == 36) {
        Utils::page_move('/collab/event/open_event');
    }

    $container = Container::instance();
    $eventService = $container->resolve(EventService::class);

    $data = $eventService->get_data(Utils::get('seq', $_GET));

    if (empty($data) || Utils::get('te_show', $data) != 'Y' || Utils::get('status', $data) != 'Y') {
        throw new Exception('삭제된 게시물입니다.');
    }

    $domain = $container->resolve(Config::class)->get('domain');
    $copy_link = $domain . '/collab/event/event_view' . Utils::get_querystring('?', array('seq' => Utils::get('te_seq', $data)));

    // 싱글 페이지네이션 처리
    $next_item = $eventService->get_next(Utils::get('seq', $_GET));
    $prev_item = $eventService->get_prev(Utils::get('seq', $_GET));

    $single_pagination_params = array();
    if (Utils::get('te_seq', $next_item)) {
        $single_pagination_params['next'] = array(
            'title' => Utils::get('te_title', $next_item),
            'link' => Utils::get_querystring('?', array_merge($_GET, array('seq' => Utils::get('te_seq', $next_item)))),
        );
    }

    if (Utils::get('te_seq', $prev_item)) {
        $single_pagination_params['prev'] = array(
            'title' => Utils::get('te_title', $prev_item),
            'link' => Utils::get_querystring('?', array_merge($_GET, array('seq' => Utils::get('te_seq', $prev_item)))),
        );
    }
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::pre($e, 'ERROR');
        exit;
    }

    Utils::page_move($list_link, $e->getMessage());
}

$og_title = Utils::get('te_title', $data).' | 하이디플';
$site_title = Utils::get('te_title', $data).' | 하이디플';
$og_image = Utils::get('te_thumbnail', $data);
$og_description = '하이디플에서 진행중인 이벤트를 확인하시고 다양한 경품 받아가세요.';
$site_description = '하이디플에서 진행중인 이벤트를 확인하시고 다양한 경품 받아가세요.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="single event">
    <div class="single__header">
        <div class="wrap-narrow">
            <h1 lang="en" class="single__title jt-typo-en--01"><?php Utils::the('te_title', $data); ?></h1>
            <time class="single__date jt-typo-en--09" lang="en"><?php Utils::the_date('regdate', $data, 'Y-m-d'); ?></time>
            <div class="jt-share">
                <a class="jt-share__item jt-share--url" target="_blank" rel="noopener" href="<?php echo $copy_link; ?>" data-tooltip="URL이 복사되었습니다.">
                    <span class="sr-only">Copy URL</span>
                    <i class="jt-guide--icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" fill="#111" d="M12,5.3c1.7-1.7,4.5-1.7,6.2,0c1.7,1.7,1.7,4.5,0,6.2l-3.1,3.1c-1.5,1.6-3.9,1.7-5.5,0.6
                                c-0.6-0.4-0.7-1.2-0.3-1.7c0.4-0.6,1.2-0.7,1.7-0.3c0.7,0.5,1.7,0.4,2.3-0.2c0,0,0,0,0,0l3.1-3.1c0.7-0.7,0.7-1.9,0-2.6
                                c-0.7-0.7-1.8-0.7-2.6-0.1l-0.1,0.2c-0.4,0.6-1.2,0.7-1.7,0.3c-0.6-0.4-0.7-1.2-0.3-1.7l0.2-0.3C11.9,5.4,11.9,5.3,12,5.3z M7.4,9.9
                                c1.5-1.3,3.7-1.7,5.5-0.4c0.6,0.4,0.7,1.2,0.2,1.7c-0.4,0.6-1.2,0.7-1.8,0.2c-0.6-0.5-1.6-0.4-2.3,0.2L6,14.9l0,0
                                c-0.7,0.7-0.7,1.9,0,2.6c0.7,0.7,1.9,0.7,2.6,0l0.9,0.9l-0.9-0.9L9,17.3c0.5-0.5,1.3-0.5,1.8,0c0.5,0.5,0.5,1.3,0,1.8l-0.3,0.3
                                C8.7,21,6,21,4.3,19.3c-1.7-1.7-1.7-4.5,0-6.2L7.4,9.9C7.4,10,7.4,9.9,7.4,9.9z"></path>
                        </svg>
                    </i><!-- .jt-guide--icon -->
                </a><!-- .jt-share__item -->
            </div><!-- .jt-share -->
        </div><!-- .wrap-narrow -->
    </div><!-- .single__header -->

    <div class="single__body">
        <div class="single-content">
            <div class="jt-editor">
                <?php Utils::the('te_content', $data); ?>
            </div><!-- .jt-editor -->

            <div class="wrap-narrow">
                <?php Pagination::single_pagination($single_pagination_params); ?>

                <div class="single__control">
                    <a href="<?php echo $list_link; ?>" class="jt-btn__basic"><span>목록으로 돌아가기</span></a>
                </div><!-- .single__control -->
            </div><!-- .wrap-narrow -->
        </div><!-- .single-content -->
    </div><!-- .single__body -->
</div><!-- .single -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>
</html>
