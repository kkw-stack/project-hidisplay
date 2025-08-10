<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$list_link = '/collab/newsletter/newsletter_list' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

try {
    if (!Utils::get('seq', $_GET)) {
        throw new Exception('잘못된 접근입니다.');
    }

    $newsService = Container::instance()->resolve(NewsService::class);

    $data = $newsService->get_data(Utils::get('seq', $_GET));

    if (!Utils::get('id', $data) || Utils::get('is_show', $data) != 'Y' || Utils::get('status', $data) != 'Y') {
        Utils::page_move('/collab/newsletter/newsletter_list', 'D 이야기 정보를 찾을 수 없습니다.');
    }

    $newsService->increment_view(Utils::get('seq', $_GET));

    if((Utils::get('type', $data) == 'N') && (!empty(Utils::get('link', $data)))) {
        header('Location: ' . Utils::get('link', $data));
        exit;
    }

    $domain = Container::instance()->resolve(Config::class)->get('domain');
    $copy_link = $domain . '/collab/newsletter/newsletter_view' . Utils::get_querystring('?', array('seq' => Utils::get('id', $data)));

    // 싱글 페이지네이션 처리
    $next_item = $newsService->get_next(Utils::get('id', $data));
    $prev_item = $newsService->get_prev(Utils::get('id', $data));

    $single_pagination_params = array();
    if (Utils::get('id', $next_item)) {
        $single_pagination_params['next'] = array(
            'title' => Utils::get('title', $next_item),
            'link'  => Utils::get_querystring('?', array_merge($_GET, array('seq' => Utils::get('id', $next_item)))),
        );
    }

    if (Utils::get('id', $prev_item)) {
        $single_pagination_params['prev'] = array(
            'title' => Utils::get('title', $prev_item),
            'link'  => Utils::get_querystring('?', array_merge($_GET, array('seq' => Utils::get('id', $prev_item)))),
        );
    }

    $related_page = Utils::get_page($_GET, 'related_page');
    $related_rpp = Utils::is_mobile() ? 6 : 12;
    list($related, $related_total_count) = $newsService->search(
        array(
            'exclude'  => Utils::get('id', $data),
            'industry' => Utils::get('industry', $data),
            'solution' => Utils::get('solution', $data),
            'show'     => 'Y',
            'type'     => 'S',
        ),
        array(($related_page - 1) * $related_rpp, $related_rpp)
    );
    $related_pagination = new Pagination($related_total_count, $related_page, $related_rpp);
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::pre($e, 'ERROR');
        exit;
    }
    Utils::page_move($list_link, $e->getMessage());
}

$og_title = str_replace('"', '\'', Utils::get_escape('title', $data)) . ' | 하이디플';
$site_title = str_replace('"', '\'', Utils::get_escape('title', $data)) . ' | 하이디플';
$og_description = '하이디플의 다양한 디스플레이 기사를 확인해 보세요.';
$site_description = '하이디플의 다양한 디스플레이 기사를 확인해 보세요.';
$og_image = Utils::get('thumbnail', $data);

if (Utils::get('seo_title', $data)) {
    $og_title = $site_title = str_replace('"', '\'', Utils::get_escape('seo_title', $data)) . ' | 하이디플';
}

if (Utils::get('seo_description', $data)) {
    $og_description = $site_description = Utils::get_escape('seo_description', $data);
}

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>

<div class="single news">
    <div class="single__header">
        <div class="wrap-narrow">
            <ul class="jt-category__list">
                <?php if (Utils::get('industry', $data, 0) > 0): ?>
                    <li class="jt-typo-en--10" lang="en">
                        <span class="jt-category__item-type jt-category__item-type--05"><?php Utils::the_escape('industry_name', $data); ?></span>
                    </li>
                <?php endif; ?>

                <?php if (Utils::get('solution', $data, 0) > 0): ?>
                    <li class="jt-typo-en--10" lang="en">
                        <span class="jt-category__item-type jt-category__item-type--05"><?php Utils::the_escape('solution_name', $data); ?></span>
                    </li>
                <?php endif; ?>

                <?php if (Utils::get('type', $data) == 'N'): ?>
                    <li class="jt-typo-en--10" lang="en">
                        <span class="jt-category__item-type jt-category__item-type--04"><?php Utils::the_escape('category_name', $data); ?></span>
                    </li>
                <?php else: ?>
                    <li class="jt-typo-en--10" lang="en"><span class="jt-category__item-type jt-category__item-type--03">기획기사</span></li>
                <?php endif; ?>
            </ul><!-- .jt-category__list -->
            <h1 class="single__title jt-typo--01"><?php Utils::the_escape('title', $data); ?></h1>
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
                <?php Utils::the('content', $data); ?>
            </div>

            <div class="wrap-narrow">
                <?php Pagination::single_pagination($single_pagination_params); ?>

                <div class="single__control">
                    <a href="<?php echo $list_link; ?>" class="jt-btn__basic"><span>목록으로 돌아가기</span></a>
                </div><!-- .single__control -->
            </div><!-- .wrap-narrow -->
        </div><!-- .single-content -->

        <?php if (!empty($related)): ?>
            <div class="jt-related">
                <div class="wrap">
                    <div class="jt-related__head">
                        <b class="jt-related__subtitle jt-typo--05">관련 기획기사</b>
                        <h2 class="jt-related__title jt-typo--02">
                            <?php Utils::the_escape('industry_name', $data); ?>
                            <?php Utils::the_escape('solution_name', $data); ?>
                            기획기사
                        </h2>
                    </div><!-- .jt-related__head -->
                    <div class="jt-related__content">
                        <ul class="jt-news__list">
                            <?php foreach ($related as $row): ?>
                                <?php
                                $view_link = '/collab/newsletter/newsletter_view' . Utils::get_querystring('?', array('seq' => Utils::get('id', $row)));
                                ?>
                                <li class="jt-news__item jt-news--medium">
                                    <a href="<?php echo $view_link; ?>" <?php echo $target; ?>>
                                        <div class="jt-news__item-thumb">
                                            <figure class="jt-lazyload">
                                                <span class="jt-lazyload__color-preview"></span>
                                                <img width="348" height="261" data-unveil="<?php Utils::the('thumbnail', $row); ?>" src="/@resource/images/layout/blank.gif" alt="" />
                                                <noscript><img src="<?php Utils::the('thumbnail', $row); ?>" alt=""></noscript>
                                            </figure><!-- .jt-lazyload -->
                                        </div><!-- .jt-news__item-thumb -->
                                        <div class="jt-news__item-content">
                                            <h3 class="jt-news__item-title jt-typo-en--05" lang="en"><?php Utils::the_escape('title', $row); ?></h3>
                                            <time class="jt-news__item-date jt-typo-en--09" lang="en"><?php Utils::the_date('regdate', $row, 'Y-m-d'); ?></time>
                                        </div><!-- .jt-news__item-content -->
                                    </a>
                                </li><!-- .jt-news__item -->
                            <?php endforeach; ?>
                        </ul><!-- .jt-portfolio__list -->

                        <?php echo $related_pagination->loadmore('related_page', '.jt-news__list'); ?>
                    </div><!-- .jt-related__content -->
                </div><!-- .wrap -->
            </div><!-- .jt-related -->
        <?php endif; ?>
    </div><!-- .single__body -->
</div><!-- .single -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
