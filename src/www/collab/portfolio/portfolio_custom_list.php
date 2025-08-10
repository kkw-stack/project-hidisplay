<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

try {
    $portfolioService = Container::instance()->resolve(PortfolioService::class);

    $page = Utils::get_page($_GET);
    $rpp = 20;
    list($data, $total_count) = $portfolioService->search(
        array(
            'search'   => Utils::get('search', $_GET),
            'show'     => 'Y',
            'industry' => Utils::get('industry', $_GET),
            'solution' => Utils::get('solution', $_GET),
            'sort'     => Utils::get('sort', $_GET),
            'scale'    => Utils::get('business', $_GET),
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
        $chk_solution = array_search(Utils::get('solution', $pagination->params), array_column($solutions, 'id'));

        if (array_key_exists($chk_solution, $solutions)) {
            $current_solution = Utils::get($chk_solution, $solutions, 'name');
        }
    }

    if (array_search($pagination->get_param('solution'), array_column($solutions, 'id'))) {
        $current_solution = Utils::get(array_search($pagination->get_param('solution'), array_column($solutions, 'id')), $solutions, array());
    }

    if (!Utils::get('solution', $_GET) && !Utils::get('industry', $_GET) && !Utils::get('search', $_GET) && !Utils::get('business', $_GET) && Utils::get('sort', $_GET, 'recent') == 'recent') {
        $recommends = $portfolioService->search_recommend();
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
    $filter_title  =  (Utils::get('name', $current_industry)) ? Utils::get('name', $current_industry) . ' ' : '';
    $filter_title .=  ($display_title) ? $display_title . ' ' : '';
    $filter_title .=  (Utils::get('name', $current_solution)) ? Utils::get('name', $current_solution) . ' ' : '';
}

if ($pagination->get_param('search')) {
    $filter_title .= "({$pagination->get_param('search')}) ";
}

$og_title = $filter_title . '설치사례 | 하이디플';
$site_title = $filter_title . '설치사례 | 하이디플';
$og_description = '하이디플의 파트너사에서 설치한 디스플레이 사례 중 자신의 비즈니스에 맞는 사례를 확인해 보세요.';
$site_description = '하이디플의 파트너사에서 설치한 디스플레이 사례 중 자신의 비즈니스에 맞는 사례를 확인해 보세요.';

if( $filter_title ){
    $og_description = '하이디플의 '.$filter_title.'설치사례를 확인해 보세요.';
    $site_description = '하이디플의 '.$filter_title.'설치사례를 확인해 보세요.';
}

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article portfolio">
    <div class="article__header">
        <div class="wrap">
            <h1 class="article__title jt-typo--01">
                <?php echo Utils::the('name', $current_industry); ?>
                <?php echo Utils::the('name', $current_solution); ?>
                <?php echo $display_title; ?>
                <?php echo ($pagination->get_param('search') ? "({$pagination->get_param('search')})" : ''); ?>
                설치사례<sup lang="en" class="jt-typo-en--05" data-count="<?php echo $pagination->totalCount; ?>"></sup>
            </h1><!-- .article__title -->
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <?php if (!empty($recommends)): ?>
            <div class="jt-recommend article-section <?php echo $page === 1 ? 'jt-recommend--open' : '' ?>">
                <div class="wrap">
                    <div class="article-section__head">
                        <h2 class="article-section__title jt-typo--03"><span lang="en">하이디플</span> 추천</h2>
                        <button class="jt-btn__round jt-recommend__toggle">
                            <span>추천 사례</span>
                            <i class="jt-guide--icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12px" height="12px" viewBox="0 0 12 12">
                                    <path d="M1.3 4.7L6.1 9.4L10.7 4.7L9.3 3.3L6 6.6L2.7 3.3L1.3 4.7z" />
                                </svg>
                            </i><!-- .jt-guide--icon -->
                        </button><!-- .jt-recommend__toggle -->
                    </div><!-- .article-section__head -->
                    <div class="jt-recommend__frame">
                        <div class="jt-recommend__content">
                            <div class="jt-recommend__list swiper">
                                <div class="swiper-wrapper">
                                    <?php foreach ($recommends as $row): ?>
                                        <div class="jt-recommend__item jt-portfolio__item swiper-slide">
                                            <a href="/collab/portfolio/portfolio_view<?php echo $pagination->get_querystring('?', array('seq' => Utils::get('id', $row))); ?>">
                                                <div class="jt-portfolio__item-thumb">
                                                    <figure class="jt-lazyload">
                                                        <span class="jt-lazyload__color-preview"></span>
                                                        <img width="476" height="357" data-unveil="<?php Utils::the_image(Utils::get('thumbnail', $row), 'portfolio_list'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                                        <noscript><img src="<?php Utils::the_image(Utils::get('thumbnail', $row), 'portfolio_list'); ?>" alt=""></noscript>
                                                    </figure><!-- .jt-lazyload -->
                                                    <?php if (in_array('V', array_column(Utils::get('slide', $row, array()), 'type'))): ?>
                                                        <span class="jt-embed-video__overlay-btn"></span>
                                                    <?php endif; ?>
                                                </div><!-- .jt-portfolio__item-thumb -->
                                                <div class="jt-portfolio__item-content">
                                                    <span class="jt-portfolio__item-customer jt-typo-en--08" lang="en"><?php Utils::the_escape('client', $row); ?></span>
                                                    <h3 class="jt-portfolio__item-title jt-typo-en--05" lang="en"><?php Utils::the('title', $row); ?></h3>
                                                    <ul class="jt-portfolio__item-category jt-category__list">
                                                        <?php if (!empty(Utils::get('industry_name', $row))): ?>
                                                            <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape('industry_name', $row); ?></li>
                                                        <?php endif; ?>
                                                        <?php if (!empty(Utils::get('solution_name', $row))): ?>
                                                            <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape('solution_name', $row); ?></li>
                                                        <?php endif; ?>
                                                        <?php if (!empty(Utils::get('scale', $row))): ?>
                                                            <?php if (Utils::get('scale', $row) == 'B'): ?>
                                                                <li class="jt-typo-en--07" lang="en"><span class="jt-category__item-type jt-category__item-type--01 jt-typo-en--10" lang="en">소규모 비즈니스</span></li>
                                                            <?php else: ?>
                                                                <li class="jt-typo-en--07" lang="en"><span class="jt-category__item-type jt-category__item-type--02 jt-typo-en--10" lang="en">엔터프라이즈</span></li>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </ul><!-- .jt-category__list -->
                                                    <div class="jt-portfolio__item-brand">
                                                        <div class="jt-portfolio__item-favicon">
                                                            <figure class="jt-lazyload">
                                                                <span class="jt-lazyload__color-preview"></span>
                                                                <img width="32" height="32" data-unveil="<?php Utils::the_image(Utils::get('partner_logo', $row), 'partner_logo'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                                                <noscript><img src="<?php Utils::the_image(Utils::get('partner_logo', $row), 'partner_logo'); ?>" alt=""></noscript>
                                                            </figure><!-- .jt-lazyload -->
                                                        </div><!-- .jt-portfolio__item-favicon -->
                                                        <span class="jt-typo-en--08" lang="en">
                                                            <?php Utils::the_escape('partner_name', $row); ?>
                                                        </span>
                                                    </div><!-- .jt-portfolio__item-brand -->
                                                </div><!-- .jt-portfolio__item-content -->
                                            </a>
                                        </div><!-- .jt-portfolio__item -->
                                    <?php endforeach; ?>
                                </div><!-- .swiper-wrapper -->

                                <div class="swiper-control">

                                    <div class="swiper-control__arrow swiper-button-prev">
                                        <i class="jt-guide--icon">
                                            <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M8 12L3 6.93671L8 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10" />
                                            </svg>
                                        </i><!-- .jt-guide--icon -->
                                        <span class="sr-only">이전</span>
                                    </div><!-- .swiper-button-prev -->

                                    <div class="swiper-pagination"></div>\

                                    <div class="swiper-control__arrow swiper-button-next">
                                        <i class="jt-guide--icon">
                                            <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2 12L7 6.93671L2 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10" />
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

        <div class="portfolio-normal article-section">
            <div class="wrap">
                <div class="portfolio-normal__content">
                    <div class="portfolio-normal__search">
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
                                'filter'             => [
                                    'page'   => '',
                                    'key'   => '',
                                    'label' => '',
                                    'value' => '',
                                ],
                                'search_placeholder' => '설치하려는 업종 또는 위치를 검색해 보세요.',
                            )
                        ); ?>
                    </div><!-- .portfolio-normal__search -->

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
                        <div class="portfolio-normal__list">
                            <ul class="jt-portfolio__list">
                                <?php foreach ($data as $row): ?>
                                    <li class="jt-portfolio__item">
                                        <a href="/collab/portfolio/portfolio_view<?php echo $pagination->get_querystring('?', array('seq' => Utils::get('id', $row))); ?>">
                                            <div class="jt-portfolio__item-thumb">
                                                <figure class="jt-lazyload">
                                                    <span class="jt-lazyload__color-preview"></span>
                                                    <img width="348" height="261" data-unveil="<?php Utils::the_image(Utils::get('thumbnail', $row), 'portfolio'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                                    <noscript><img src="<?php Utils::the_image(Utils::get('thumbnail', $row), 'portfolio'); ?>" alt=""></noscript>
                                                </figure><!-- .jt-lazyload -->
                                                <?php if (in_array('V', array_column(Utils::get('slide', $row, array()), 'type'))): ?>
                                                    <span class="jt-embed-video__overlay-btn"></span>
                                                <?php endif; ?>
                                            </div><!-- .jt-portfolio__item-thumb -->
                                            <div class="jt-portfolio__item-content">
                                                <span class="jt-portfolio__item-customer jt-typo-en--08" lang="en">
                                                    <?php Utils::the_escape_highlight('client', $row, $pagination->get_param('search')); ?>
                                                </span><!-- .jt-portfolio__item-customer -->
                                                <h3 class="jt-portfolio__item-title jt-typo-en--05" lang="en"><?php Utils::the_escape_highlight('title', $row, $pagination->get_param('search')); ?></h3>
                                                <ul class="jt-portfolio__item-category jt-category__list">
                                                    <?php if (!empty(Utils::get('industry_name', $row))): ?>
                                                        <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape_highlight('industry_name', $row, $pagination->get_param('search')); ?></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty(Utils::get('solution_name', $row))): ?>
                                                        <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape_highlight('solution_name', $row, $pagination->get_param('search')); ?></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty(Utils::get('scale', $row))): ?>
                                                        <?php if (Utils::get('scale', $row) != 'B'): ?>
                                                            <li class="jt-typo-en--07" lang="en"><span class="jt-category__item-type jt-category__item-type--02 jt-typo-en--10" lang="en">엔터프라이즈</span></li>
                                                        <?php else: ?>
                                                            <li class="jt-typo-en--07" lang="en"><span class="jt-category__item-type jt-category__item-type--01 jt-typo-en--10" lang="en">소규모 비즈니스</span></li>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </ul><!-- .jt-category__list -->

                                                <div class="jt-portfolio__item-brand">
                                                    <div class="jt-portfolio__item-favicon">
                                                        <figure class="jt-lazyload">
                                                            <span class="jt-lazyload__color-preview"></span>
                                                            <img width="32" height="32" data-unveil="<?php Utils::the_image(Utils::get('partner_logo', $row), 'partner_logo'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                                            <noscript><img src="<?php Utils::the_image(Utils::get('partner_logo', $row), 'partner_logo'); ?>" alt=""></noscript>
                                                        </figure><!-- .jt-lazyload -->
                                                    </div><!-- .jt-portfolio__item-favicon -->
                                                    <span class="jt-typo-en--08" lang="en"><?php Utils::the_escape_highlight('partner_name', $row, $pagination->get_param('search')); ?></span>
                                                </div><!-- .jt-portfolio__item-brand -->
                                            </div><!-- .jt-portfolio__item-content -->
                                        </a>
                                    </li><!-- .jt-portfolio__item -->
                                <?php endforeach; ?>
                            </ul><!-- .jt-portfolio__list -->
                        </div><!-- .portfolio-normal__list -->
                        <?php echo $pagination->pagination( Utils::is_mobile() ? 3 : 5 ); ?>
                    <?php endif; ?>
                </div><!-- .portfolio-normal__content -->
            </div><!-- .wrap -->
        </div><!-- .portfolio-normal -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
