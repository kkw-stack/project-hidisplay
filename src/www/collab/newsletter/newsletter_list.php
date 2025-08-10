<?php
include $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$data = array();
$pagination = new Pagination();
$recommends = array();

try {
    $page = Utils::get_page($_GET);
    $rpp = 16;
    list($data, $total_count) = Container::instance()->resolve(NewsService::class)->search(
        array(
            'solution' => Utils::get('solution', $_GET),
            'industry' => Utils::get('industry', $_GET),
            'search'   => Utils::get('search', $_GET),
            'type'     => Utils::get('filter_special', $_GET) == 'Y' ? 'S' : '',
            'sort'     => Utils::get('sort', $_GET),
            'show'     => 'Y',
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);

    $industry = Container::instance()->resolve(CategoryService::class)->search('I');
    $solutions = Container::instance()->resolve(CategoryService::class)->search('S');
    if (Utils::get('industry', $pagination->params) && !empty($industry)) {
        $chk_industry = array_search(Utils::get('industry', $pagination->params), array_column($industry, 'id'));

        if (array_key_exists($chk_industry, $industry)) {
            $current_industry = Utils::get($chk_industry, $industry, 'name');
        }
    }

    if (array_search($pagination->get_param('industry'), array_column($industry, 'id'))) {
        $current_industry = Utils::get(array_search($pagination->get_param('industry'), array_column($industry, 'id')), $industry, array());
    }

    if (Utils::get('solution', $pagination->params) && !empty($solutions)) {
        $chk_current = array_search(Utils::get('solution', $pagination->params), array_column($solutions, 'id'));

        if (array_key_exists($chk_current, $solutions)) {
            $current_solution = Utils::get($chk_current, $solutions, 'name');
        }
    }

    if (array_search($pagination->get_param('solution'), array_column($solutions, 'id'))) {
        $current_solution = Utils::get(array_search($pagination->get_param('solution'), array_column($solutions, 'id')), $solutions, array());
    }

    if (!Utils::get('solution', $_GET) && !Utils::get('industry', $_GET) && !Utils::get('search', $_GET) && !Utils::get('filter_special', $_GET) && Utils::get('sort', $_GET, 'recent') == 'recent') {
        $recommends = Container::instance()->resolve(NewsService::class)->search_recommend();
    }
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::console($e, 'ERROR');
    }

    $data = array();
    $pagination = new Pagination();
    $current_industry = array();
    $current_solution = array();
    $recommends = array();
}

if (!empty($current_industry) && empty($current_solution)) {
    $display_title = '디스플레이';
}

if (!empty($current_industry) || !empty($current_solution)) {
    $filter_title  =  (Utils::get_escape('name', $current_industry)) ? Utils::get_escape('name', $current_industry) . ' ' : '';
    $filter_title .=  ($display_title) ? $display_title . ' ' : '';
    $filter_title .=  (Utils::get_escape('name', $current_solution)) ? Utils::get_escape('name', $current_solution) . ' ' : '';
}

if ($pagination->get_param('search')) {
    $filter_title .= "({$pagination->get_param('search')}) ";
}

$site_title = $filter_title . 'D 이야기 | 하이디플';
$og_title = $filter_title . 'D 이야기 | 하이디플';
$og_description = '하이디플의 다양한 디스플레이 기사를 확인해 보세요.';
$site_description = '하이디플의 다양한 디스플레이 기사를 확인해 보세요.';

if( $filter_title ) {
    $og_description = '하이디플의 '.$filter_title.'기사를 확인해 보세요.';
    $site_description = '하이디플의 '.$filter_title.'기사를 확인해 보세요.';
}

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article news">
    <div class="article__header">
        <div class="wrap">
            <h1 class="article__title jt-typo--01">
                <?php Utils::the_escape('name', $current_industry); ?>
                <?php Utils::the_escape('name', $current_solution); ?>
                <?php echo $display_title; ?>
                <?php echo ($pagination->get_param('search') ? "({$pagination->get_param('search')})" : ''); ?>
                D 이야기<sup lang="en" class="jt-typo-en--05" data-count="<?php echo $pagination->totalCount; ?>"></sup>
            </h1><!-- .article__title -->
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <?php if (!empty($recommends)): ?>
            <div class="jt-recommend article-section <?php echo $page === 1 ? 'jt-recommend--open' : '' ?>">
                <div class="wrap">
                    <div class="article-section__head">
                        <h2 class="article-section__title jt-typo-en--03"><span lang="en">추천</h2>
                        <button class="jt-btn__round jt-recommend__toggle">
                            <span>추천 뉴스</span>
                            <i class="jt-guide--icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12px" height="12px" viewBox="0 0 12 12">
                                    <path d="M9.3 2.9L6 6.2L2.7 2.9L1.3 4.4L6.1 9.1L10.7 4.4z" />
                                </svg>
                            </i><!-- .jt-guide--icon -->
                        </button><!-- .jt-recommend__toggle -->
                    </div><!-- .article-section__head -->
                    <div class="jt-recommend__frame">
                        <div class="jt-recommend__content">
                            <div class="jt-recommend__list swiper">
                                <div class="swiper-wrapper">
                                    <?php foreach ($recommends as $row): ?>
                                        <?php
                                        $view_link = '/collab/newsletter/newsletter_view' . Utils::get_querystring('?', array('seq' => Utils::get('id', $row)));
                                        ?>
                                        <div class="jt-recommend__item jt-news__item swiper-slide">
                                            <a href="<?php echo $view_link; ?>">
                                                <div class="jt-news__item-thumb">
                                                    <figure class="jt-lazyload">
                                                        <span class="jt-lazyload__color-preview"></span>
                                                        <img width="476" height="357" data-unveil="<?php Utils::the_image(Utils::get('thumbnail', $row), 'news_recommend'); ?>" src="/@resource/images/layout/blank.gif" alt="" />
                                                        <noscript><img src="<?php Utils::the_image(Utils::get('thumbnail', $row), 'news_recommend'); ?>" alt="" /></noscript>
                                                    </figure><!-- .jt-lazyload -->
                                                </div><!-- .jt-news__item-thumb -->
                                                <div class="jt-news__item-content">
                                                    <ul class="jt-news__item-category jt-category__list">
                                                        <?php if (Utils::get('industry', $row, 0) > 0): ?>
                                                            <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape('industry_name', $row); ?></li>
                                                        <?php endif; ?>

                                                        <?php if (Utils::get('solution', $row, 0) > 0): ?>
                                                            <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape('solution_name', $row); ?></li>
                                                        <?php endif; ?>
                                                        
                                                        <li class="jt-typo-en--07" lang="en">
                                                        <?php if ($row['type'] == 'S') : ?>
                                                            <span class="jt-category__item-type jt-category__item-type--03 jt-typo-en--10" lang="en">기획기사</span>
                                                        <?php else: ?>
                                                            <span class="jt-category__item-type jt-category__item-type--04 jt-typo-en--10" lang="en">
                                                                <?php Utils::the_escape('category_name', $row); ?>
                                                            </span>
                                                        <?php endif; ?>
                                                        </li>
                                                    </ul><!-- .jt-portfolio__item-category -->
                                                    <h3 class="jt-news__item-title jt-typo-en--05" lang="en"><?php Utils::the_escape('title', $row); ?></h3>
                                                    <p class="jt-news__item-desc jt-typo-en--07" lang="en"><?php echo strip_tags(Utils::get('content', $row)); ?></p>
                                                </div><!-- .jt-news__item-content -->
                                            </a>
                                        </div><!-- .jt-news__item -->
                                    <?php endforeach; ?>
                                </div><!-- .swiper-wrapper -->

                                <div class="swiper-control">
                                    <div class="swiper-control__arrow swiper-button-prev">
                                        <i class="jt-guide--icon">
                                            <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M8 12L3 6.93671L8 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10"/>
                                            </svg>
                                        </i><!-- .jt-guide--icon -->
                                        <span class="sr-only">이전</span>
                                    </div><!-- .swiper-button-prev -->

                                    <div class="swiper-pagination"></div>

                                    <div class="swiper-control__arrow swiper-button-next">
                                        <i class="jt-guide--icon">
                                            <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2 12L7 6.93671L2 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10"/>
                                            </svg>
                                        </i><!-- .jt-guide--icon -->
                                        <span class="sr-only">다음</span>
                                    </div><!-- .swiper-button-next -->
                                </div><!-- .swiper-control -->
                            </div><!-- .jt-recommend__list -->

                            <div class="swiper-navigation">
                                <div class="swiper-button__wrap swiper-button__wrap-prev">
                                    <div class="swiper-button swiper-button-prev">
                                        <i class="jt-guide--icon">
                                            <svg width="20" height="32" viewBox="0 0 20 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M18 30L3 15.8228L18 2" stroke="#000" stroke-width="2" stroke-miterlimit="10" />
                                            </svg>
                                        </i><!-- .jt-guide--icon -->
                                        <span class="sr-only">이전</span>
                                    </div><!-- .swiper-button-prev -->
                                </div><!-- .swiper-button__wrap -->
                                <div class="swiper-button__wrap swiper-button__wrap-next">
                                    <div class="swiper-button swiper-button-next">
                                        <i class="jt-guide--icon">
                                            <svg width="20" height="32" viewBox="0 0 20 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2 30L17 15.8228L2 2" stroke="#000" stroke-width="2" stroke-miterlimit="10" />
                                            </svg>
                                        </i><!-- .jt-guide--icon -->
                                        <span class="sr-only">다음</span>
                                    </div><!-- .swiper-button-next -->
                                </div><!-- .swiper-button__wrap -->
                            </div><!-- .swiper_navigation -->
                        </div><!-- .jt-recommend__content -->
                    </div><!-- .jt-recommend__frame -->
                </div><!-- .wrap -->
            </div><!-- .jt-recommend -->
        <?php endif; ?>

        <div class="news-normal article-section">
            <div class="wrap">
                <div class="news-normal__content">

                    <div class="news-normal__search">
                        <?php $pagination->search(
                            array(
                                'sort'               => array(
                                    'recent'    => '최신순',
                                    'page_view' => '조회순',
                                ),
                                'default_sort'       => 'recent',
                                'use_field'          => false,
                                'use_solution'       => true,
                                'use_industry'       => true,
                                'solution_keyword'   => true,
                                /*
                                'filter'             => array(
                                    'page'  => 'newsletter',
                                    'key'   => 'filter_special',
                                    'label' => '기획기사',
                                    'value' => 'Y',
                                ),
                                */
                                'search_placeholder' => '디스플레이 기술 또는 업종을 검색해 보세요.',
                            )
                        ); ?>
                    </div><!-- .news-normal__search -->
                    <div class="news-normal__list">
                        <?php if (empty($data)): ?>
                            <div class="jt-nothing__wrap">
                                <div class="jt-nothing">
                                    <div class="jt-nothing__icon">
                                        <figure class="jt-lazyload">
                                            <span class="jt-lazyload__color-preview"></span>
                                            <img width="64" height="64" data-unveil="/@resource/images/icon/jt-icon/jt-nothing.svg" src="/@resource/images/layout/blank.gif" alt="">
                                            <noscript><img src="/@resource/images/icon/jt-icon/jt-nothing.svg" alt=""></noscript>
                                        </figure><!-- .jt-lazyload -->
                                    </div><!-- .jt-nothing__icon -->
                                    <p class="jt-typo--07">일치하는 결과가 없습니다. <br />필터와 검색어를 재설정해 주시기 바랍니다.</p>
                                </div><!-- .jt-nothing -->
                            </div><!-- .jt-nothing__wrap -->
                        <?php else: ?>
                            <ul class="jt-news__list">
                                <?php foreach ($data as $row): ?>
                                    <?php
                                    $view_link = '/collab/newsletter/newsletter_view' . $pagination->get_querystring('?', array('seq' => Utils::get('id', $row)));
                                    $target = '';

                                    if (Utils::get('type', $row, 'S') == 'N') {
                                    //     $view_link = Utils::get('link', $row);
                                        $target = 'target="_blank" rel="noopener noreferrer"';
                                    }
                                    ?>
                                    <li class="jt-news__item jt-news--medium">
                                        <a href="<?php echo $view_link; ?>" <?php echo $target; ?>>
                                            <div class="jt-news__item-thumb">
                                                <figure class="jt-lazyload">
                                                    <span class="jt-lazyload__color-preview"></span>
                                                    <img width="348" height="261" data-unveil="<?php Utils::the_image(Utils::get('thumbnail', $row), 'news_list'); ?>" src="/@resource/images/layout/blank.gif" alt="" />
                                                    <noscript><img src="<?php Utils::the_image(Utils::get('thumbnail', $row), 'news_list'); ?>" alt=""></noscript>
                                                </figure><!-- .jt-lazyload -->

                                                <?php if((Utils::get('type', $row) == 'N') && (!empty(Utils::get('link', $row)))) : ?>
                                                <div class="jt-thumb__icon jt-thumb__icon--outlink">
                                                    <i class="jt-guide--icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M19 5L12.5 11.5" stroke="#000" stroke-width="2" stroke-miterlimit="10"/>
                                                        <path d="M18 12V18H6V6H12" stroke="#000" stroke-width="2"/>
                                                        <path d="M14 5H19V10" stroke="#000" stroke-width="2"/>
                                                    </svg></i><!-- .jt-guide--icon -->
                                                </div><!-- .jt-thumb__icon -->
                                                <?php endif; ?>
                                            </div><!-- .jt-news__item-thumb -->
                                            <div class="jt-news__item-content">
                                                <ul class="jt-news__item-category jt-category__list">
                                                    <?php if (Utils::get('industry', $row, 0) > 0): ?>
                                                        <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape_highlight('industry_name', $row, $pagination->get_param('search')); ?></li>
                                                    <?php endif; ?>

                                                    <?php if (Utils::get('solution', $row, 0) > 0): ?>
                                                        <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape_highlight('solution_name', $row, $pagination->get_param('search')); ?></li>
                                                    <?php endif; ?>

                                                    <li class="jt-typo-en--07" lang="en">
                                                        <?php if (Utils::get('type', $row) == 'N'): ?>
                                                            <span class="jt-category__item-type jt-category__item-type--04 jt-typo-en--10" lang="en">
                                                                <?php Utils::the_escape('category_name', $row); ?>
                                                            </span>
                                                        <?php else: ?>
                                                                <span class="jt-category__item-type jt-category__item-type--03 jt-typo-en--10" lang="en">기획기사</span>
                                                        <?php endif; ?>
                                                    </li>
                                                </ul><!-- .jt-portfolio__item-category -->
                                                <h3 class="jt-news__item-title jt-typo-en--05" lang="en">
                                                    <?php Utils::the_escape_highlight('title', $row, $pagination->get_param('search')); ?>
                                                </h3>
                                                <time class="jt-news__item-date jt-typo-en--09" lang="en"><?php Utils::the_date('regdate', $row, 'Y-m-d'); ?></time>
                                                <?php if (!empty(Utils::get('source', $row))): ?>
                                                    <span class="jt-news__item-source jt-typo--09"><?php Utils::the_escape('source', $row); ?></span>
                                                <?php endif; ?>
                                            </div><!-- .jt-news__item-content -->
                                        </a>
                                    </li><!-- .jt-news__item -->
                                <?php endforeach; ?>
                            </ul><!-- .jt-news__list -->

                            <?php echo $pagination->pagination( Utils::is_mobile() ? 3 : 5 ); ?>

                        <?php endif; ?>
                    </div><!-- .news-normal__list -->
                </div><!-- .news-normal__content -->
            </div><!-- .wrap -->
        </div><!-- .news-normal -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
