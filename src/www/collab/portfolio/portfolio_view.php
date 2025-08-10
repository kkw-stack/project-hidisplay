<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$list_url = '/collab/portfolio/portfolio_custom_list' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

try {
    if (!Utils::get('seq', $_GET)) {
        throw new Exception('잘못된 접근입니다.');
    }

    $portfolioService = Container::instance()->resolve(PortfolioService::class);
    $data = $portfolioService->get_data(Utils::get('seq', $_GET));

    if (!Utils::get('id', $data) || Utils::get('is_show', $data) != 'Y' || Utils::get('status', $data) != 'Y') {
        Utils::page_move('/collab/portfolio/portfolio_custom_list', '설치사례 정보를 찾을 수 없습니다.');
    }
    
    $portfolioService->increment_view(Utils::get('seq', $_GET));

    $domain = Container::instance()->resolve(Config::class)->get('domain');
    $copy_link = $domain . '/collab/portfolio/portfolio_view' . Utils::get_querystring('?', array('seq' => Utils::get('id', $data)));

    $related_page = Utils::get_page($_GET, 'related_page');
    $related_rpp = 20;
    list($related_data, $related_total_count) = $portfolioService->search(
        array(
            'show'     => 'Y',
            'exclude'  => Utils::get('id', $data),
            'industry' => Utils::get('industry', $data),
            'solution' => Utils::get('solution', $data),
        ),
        array(($related_page - 1) * $related_rpp, $related_rpp)
    );
    $related_pagination = new Pagination($related_total_count, $related_page, $related_rpp, $_GET);
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::pre($e, 'ERROR');
        exit;
    }

    Utils::page_move($list_url, $e->getMessage());
}

$og_title = Utils::get('seo_title', $data, Utils::get_escape('title', $data) . ' | 하이디플');
$site_title = Utils::get('seo_title', $data, Utils::get_escape('title', $data) . ' | 하이디플');
$og_description = Utils::get('seo_description', $data, "하이디플의 파트너사에서 설치한 디스플레이 사례 중 자신의 비즈니스에 맞는 사례를 확인해 보세요.");
$site_description = Utils::get('seo_description', $data, "하이디플의 파트너사에서 설치한 디스플레이 사례 중 자신의 비즈니스에 맞는 사례를 확인해 보세요.");
$og_image = Utils::get('thumbnail', $data);

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="single portfolio">
    <div class="single__header">
        <div class="wrap-narrow">
            <ul class="jt-category__list">
                <?php if(!empty(Utils::get('industry_name', $data))): ?>
                    <li class="jt-typo-en--10" lang="en">
                        <span class="jt-category__item-type jt-category__item-type--05"><?php Utils::the_escape('industry_name', $data); ?></span>
                    </li>
                <?php endif; ?>
                <?php if(!empty(Utils::get('solution_name', $data))): ?>
                    <li class="jt-typo-en--10" lang="en">
                        <span class="jt-category__item-type jt-category__item-type--05"><?php Utils::the_escape('solution_name', $data); ?></span>
                    </li>
                <?php endif; ?>
                <?php if(!empty(Utils::get('scale', $data))): ?>
                    <?php if (Utils::get('scale', $data) == 'B'): ?>
                        <li class="jt-typo-en--10" lang="en"><span class="jt-category__item-type jt-category__item-type--01">소규모 비즈니스</span></li>
                    <?php else: ?>
                        <li class="jt-typo-en--10" lang="en"><span class="jt-category__item-type jt-category__item-type--02">엔터프라이즈</span></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul><!-- .jt-category__list -->
            <b class="single__subtitle jt-typo-en--05" lang="en"><?php Utils::the_escape('client', $data); ?></b>
            <h1 class="single__title jt-typo-en--01" lang="en"><?php Utils::the_escape('title', $data); ?></h1>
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
        <?php if (Utils::get('slide', $data, array())): ?>
            <div class="jt-carousel__slider swiper">
                <div class="swiper-wrapper">
                    <?php foreach (Utils::get('slide', $data) as $key => $item): ?>
                        <?php $key = $key + 1;?>
                        <?php if (Utils::get('type', $item) == 'V' && Utils::get('video', $item)): ?>
                            <div class="jt-carousel__slider-item jt-embed-video--popup swiper-slide">
                                <a href="<?php Utils::the('video', $item); ?>?quality=1080p&autopause=0&loop=1&muted=1">
                                    <div class="jt-embed-video__image">
                                        <img src="<?php Utils::the_image(Utils::get('image', $item), 'portfolio_slide'); ?>" alt="<?php Utils::the_escape('alt_tag', $item); ?>" />
                                        <span class="jt-embed-video__overlay">
                                            <i class="jt-embed-video__overlay-btn"></i>
                                            <i class="jt-embed-video__overlay-spinner">
                                                <span></span>
                                                <span></span>
                                                <span></span>
                                                <span></span>
                                            </i>
                                        </span>
                                    </div>
                                </a>
                            </div><!-- .main-visual__item -->
                        <?php else: ?>
                            <div class="jt-carousel__slider-item swiper-slide">
                                <img src="<?php Utils::the_image(Utils::get('image', $item), 'portfolio_slide'); ?>" alt="<?php echo (!empty(Utils::get_escape('alt_tag', $item)) ?  Utils::the_escape('alt_tag', $item) : Utils::the('title', $data) . '-0' . $key); ?>" />
                            </div><!-- .jt-carousel__slider-item -->
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div><!-- .swiper-wrapper -->

                <div class="swiper-navigation">
                    <div class="swiper-button__wrap swiper-button__wrap-prev">
                        <div class="swiper-button swiper-button-prev">
                            <i class="jt-guide--icon">
                                <svg width="12" height="18" viewBox="0 0 12 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 16L3 8.91139L10 2" stroke="#888" stroke-width="3" stroke-miterlimit="10"/>
                                </svg>
                            </i><!-- .jt-guide--icon -->
                            <span class="sr-only">이전</span>
                        </div><!-- .swiper-button-prev -->
                    </div><!-- .swiper-button__wrap -->
                    <div class="swiper-button__wrap swiper-button__wrap-next">
                        <div class="swiper-button swiper-button-next">
                            <i class="jt-guide--icon">
                                <svg width="12" height="18" viewBox="0 0 12 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 16L9 8.91139L2 2" stroke="#888" stroke-width="3" stroke-miterlimit="10"/>
                                </svg>
                            </i><!-- .jt-guide--icon -->
                            <span class="sr-only">다음</span>
                        </div><!-- .swiper-button-next -->
                    </div><!-- .swiper-button__wrap -->
                </div><!-- .swiper_navigation -->

                <div class="swiper-control">
                    <div class="swiper-control__arrow swiper-button-prev">
                        <i class="jt-guide--icon">
                            <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 12L3 6.93671L8 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10" />
                            </svg>
                        </i><!-- .jt-guide--icon -->
                        <span class="sr-only">이전</span>
                    </div><!-- .swiper-button-prev -->

                    <div class="swiper-pagination"></div>

                    <div class="swiper-control__arrow swiper-button-next">
                        <i class="jt-guide--icon">
                            <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 12L7 6.93671L2 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10" />
                            </svg>
                        </i><!-- .jt-guide--icon -->
                        <span class="sr-only">다음</span>
                    </div><!-- .swiper-button-next -->
                </div><!-- .swiper-control -->
            </div><!-- .jt-carousel__slider -->

            <div class="jt-embed-video__popup--overlay">
                <div class="jt-embed-video__popup-container">
                    <div class="jt-embed-video__popup-iframe">

                    </div>
                    <button class="jt-embed-video__popup-close">
                        <i class="jt-guide--icon">
                            <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M32 2L2.30152 31.6985" stroke="#fff" stroke-width="2"/>
                                <path d="M2 2L31.6985 31.6985" stroke="#fff" stroke-width="2"/>
                            </svg>
                        </i>
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <div class="portfolio-content single-content">
            <div class="wrap-narrow">
                <div class="portfolio-content__info">
                    <h2 class="single-content__title jt-typo--03">설치사례 정보</h2>
                    <ul class="portfolio-content__info-list">
                        <li><b class="jt-typo--06">업종</b>
                            <div class="portfolio-content__info-data">
                                <span class="jt-typo-en--07" lang="en"><?php Utils::the_escape('industry_name', $data, '-'); ?></span>
                            </div>
                        </li>
                        <li><b class="jt-typo--06">솔루션</b>
                            <div class="portfolio-content__info-data">
                                <span class="jt-typo-en--07" lang="en"><?php Utils::the_escape('solution_name', $data, '-'); ?></span>
                            </div>
                        </li>
                        <li><b class="jt-typo--06">규모</b>
                            <div class="portfolio-content__info-data">
                                <span class="jt-typo-en--07" lang="en"><?php StatusLabel::the('portfolio_scale', Utils::get('scale', $data, '-')); ?></span>
                            </div>
                        </li>
                        <li><b class="jt-typo--06">고객사</b>
                            <div class="portfolio-content__info-data">
                                <span class="jt-typo-en--07" lang="en"><?php Utils::the_escape('client', $data, '-'); ?></span>
                            </div>
                        </li>
                        <li><b class="jt-typo--06">설치지역</b>
                            <div class="portfolio-content__info-data">
                                <span class="jt-typo-en--07" lang="en"><?php Utils::the_escape('area', $data, '-'); ?></span>
                            </div>
                        </li>
                        <li><b class="jt-typo--06">완성일</b>
                            <div class="portfolio-content__info-data">
                                <span class="jt-typo-en--07" lang="en"><?php Utils::the_date('complete', $data, 'y년 m월'); ?></span>
                            </div>
                        </li>
                        <li><b class="jt-typo--06">공사기간</b>
                            <div class="portfolio-content__info-data">
                                <span class="jt-typo-en--07" lang="en"><?php Utils::the_escape('period', $data, '-'); ?><?php echo (!empty(Utils::get('period', $data)) ? '일' : '') ?></span>
                            </div>
                        </li>
                        <li class="portfolio-content__info--partner">
                            <b class="jt-typo--06">파트너스</b>
                            <div class="portfolio-content__info-data">
                            <?php if (Utils::get('partner_show', $data) == 'Y'): ?>
                                <a href="/collab/partner/partner_view<?php echo Utils::get_querystring('?', array('seq' => Utils::get('author', $data))); ?>" class="jt-btn__underline">
                                    <span><?php Utils::the_escape('partner_name', $data); ?></span>
                                    <i class="jt-guide--icon">
                                        <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#C40452" stroke-width="2" stroke-miterlimit="10" />
                                        </svg>
                                    </i>
                                </a>
                            <?php else: ?>
                                <span style="color:#666;"><?php Utils::the_escape('partner_name', $data); ?></span>
                            <?php endif; ?>
                            </div>
                        </li>
                    </ul><!-- .portfolio-content__info-list -->
                </div><!-- .portfolio-content__info -->
                <div class="portfolio-content__request">
                    <div class="jt-editor">
                        <?php Utils::the('content', $data); ?>
                    </div>
                </div><!-- .single__content -->
                <div class="single__control">
                    <a href="<?php echo $list_url; ?>" class="jt-btn__basic"><span>목록으로 돌아가기</span></a>
                </div><!-- .single__control -->
            </div><!-- .wrap-narrow -->
        </div><!-- .portfolio-content -->

        <?php if (!empty($related_data)): ?>
            <div class="jt-related">
                <div class="wrap">
                    <div class="jt-related__head">
                        <b class="jt-related__subtitle jt-typo--05">관련 설치사례</b>
                        <h2 class="jt-related__title jt-typo-en--02" lang="en">
                            <?php Utils::the('industry_name', $data); ?>
                            <?php Utils::the('solution_name', $data); ?>
                            <?php //StatusLabel::the('portfolio_scale', Utils::get('scale', $data)); ?> 설치사례
                        </h2>
                    </div><!-- .jt-related__head -->
                    <div class="jt-related__content">
                        <ul class="jt-portfolio__list">
                            <?php foreach ($related_data as $row): ?>
                                <li class="jt-portfolio__item">
                                    <a href="/collab/portfolio/portfolio_view?seq=<?php Utils::the('id', $row); ?>">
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
                                            <span class="jt-portfolio__item-customer jt-typo-en--08" lang="en"><?php Utils::the('client', $row); ?></span>
                                            <h3 class="jt-portfolio__item-title jt-typo-en--05" lang="en"><?php Utils::the('title', $row); ?></h3>
                                        </div><!-- .jt-portfolio__item-content -->
                                    </a>
                                </li><!-- .jt-portfolio__item -->
                            <?php endforeach; ?>
                        </ul><!-- .jt-portfolio__list -->

                        <?php echo $related_pagination->loadmore('related_page', '.jt-portfolio__list'); ?>
                    </div><!-- .jt-related__content -->
                </div><!-- .wrap -->
            </div><!-- .jt-related -->
        <?php endif; ?>
    </div><!-- .single__body -->
</div><!-- .single -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
