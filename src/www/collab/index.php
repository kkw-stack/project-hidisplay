<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

list($faq_data, $faq_count) = Container::instance()->resolve(FaqService::class)->search(
    [
    'show' => 'Y',
    ],
    null
);

if ($faq_count > 0) {
    $faq_schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [],
    ];



    foreach ($faq_data as $tmp_item) {
        $faq_schema['mainEntity'][] = [
            '@type' => 'Question',
            'name' => strip_tags($tmp_item['question']),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => strip_tags($tmp_item['answer']),
            ],
        ];
    }

}

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>

<?php
$main_visual = array();

try {
    $main_visual = Utils::get(
        0,
        Container::instance()->resolve(BannerService::class)->search(
            array(
                'search_show' => 'Y',
            ),
            null
        ),
        array()
    );
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::console($e, 'ERROR MAIN VISUAL');
    }
}
?>

<div class="main-visual">
    <div class="main-visual__slider swiper">
        <div class="swiper-wrapper">
            <?php if (!empty($main_visual)): $device_type = (Utils::is_mobile() ? 'mobile' : 'pc'); ?>
                <?php foreach ($main_visual as $item): ?>
                    <?php if (Utils::get("type_{$device_type}", $item) == 'V' && Utils::get("video_{$device_type}", $item)): ?>
                        <!-- 동영상 -->
                        <?php if (!empty(Utils::get("video_{$device_type}", $item))): ?>
                        <div class="main-visual__item swiper-slide">
                            <div class="main-visual__bg main-visual__bg--media">
                                <div class="jt-fullvid-container">
                                    <iframe class="jt-fullvid" src="<?php Utils::the("video_{$device_type}", $item); ?>?quality=1080p&&autopause=0&loop=1&muted=1&controls=0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                                    <span class="jt-fullvid__poster">
                                        <span class="jt-fullvid__poster-bg" data-background="<?php Utils::the_image(Utils::get("thumbnail_{$device_type}", $item), 'main_visual'); ?>"></span>
                                    </span><!-- .jt-fullvid__poster -->
                                </div><!-- .jt-fullvid-container -->
                            </div><!-- .main-visual__bg -->

                            <div class="main-visual__content">
                                <?php if (!empty(Utils::get("title_{$device_type}", $item))): ?>
                                    <b class="main-visual__content-title jt-typo--02"><span><?php echo Utils::get_escape("title_{$device_type}", $item); ?></span></b>
                                <?php endif; ?>

                                <?php if (!empty(Utils::get("sub_title_{$device_type}", $item))): ?>
                                    <p class="main-visual__content-desc jt-typo--06"><span><?php echo Utils::get_escape("sub_title_{$device_type}", $item); ?></span></p>
                                <?php endif; ?>
                                    
                                <?php if (!empty(Utils::get("popup_video_{$device_type}", $item))): ?>
                                    <div class="main-visual__content-btn-wrap">
                                        <a href="<?php Utils::the("popup_video_{$device_type}", $item); ?>" class="main-visual__content-btn main-visual__content-btn--media">
                                            <i class="jt-guide--icon">
                                                <svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M11 7L0.5 13.0622L0.500001 0.937822L11 7Z" fill="white"/>
                                                </svg>
                                            </i><!-- .jt-guide--icon -->
                                            <span>영상 재생하기</span>
                                        </a><!-- .main-visual__content-btn -->
                                    </div><!-- .main-visual__content-btn-wrap -->
                                <?php endif; ?>
                            </div><!-- .main-visual__content -->
                        </div><!-- .main-visual__item -->
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- 이미지 -->
                        <?php if (!empty(Utils::get("thumbnail_{$device_type}", $item))): ?>
                        <div class="main-visual__item swiper-slide">
                            <div class="main-visual__bg main-visual__bg--picture">
                                <div class="main-visual__picture" style="background-image: url(<?php Utils::the_image(Utils::get("thumbnail_{$device_type}", $item), 'main_visual') ?>);"></div>
                            </div><!-- .main-visual__bg -->
                            
                            <div class="main-visual__content">
                                <?php if (!empty(Utils::get("title_{$device_type}", $item))): ?>
                                    <b class="main-visual__content-title jt-typo--02"><span><?php echo Utils::get_escape("title_{$device_type}", $item); ?></span></b>
                                <?php endif; ?>

                                <?php if (!empty(Utils::get("sub_title_{$device_type}", $item))): ?>
                                    <p class="main-visual__content-desc jt-typo--06"><span><?php echo Utils::get_escape("sub_title_{$device_type}", $item); ?></span></p>
                                <?php endif; ?>
                                
                                <?php if (!empty(Utils::get("link_{$device_type}", $item)) && !empty(Utils::get("button_name_{$device_type}", $item))): ?>
                                    <div class="main-visual__content-btn-wrap">
                                        <a href="<?php Utils::the("link_{$device_type}", $item); ?>" class="main-visual__content-btn" <?php echo (Utils::get("link_type_{$device_type}", $item) == 'Y') ? 'target="_blank" rel="noopener noreferrer"' : '' ;?>>
                                            <span><?php echo Utils::get("button_name_{$device_type}", $item); ?></span>
                                        </a><!-- .main-visual__content-btn -->
                                    </div><!-- .main-visual__content-btn-wrap -->
                                <?php endif; ?>
                            </div><!-- .main-visual__content -->
                        </div><!-- .main-visual__item -->
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div><!-- .swiper-wrapper -->

        <div class="swiper-navigation">
            <div class="swiper-button swiper-button-prev">
                <i class="jt-guide--icon">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M10 13L5 7.93671L10 3" stroke="#111111" stroke-width="3" stroke-miterlimit="10"/>
                    </svg>
                </i><!-- .jt-guide--icon -->
                <span class="sr-only">이전</span>
            </div><!-- .swiper-button-prev -->
            <div class="swiper-button swiper-button-next">
                <i class="jt-guide--icon">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M6 13L11 7.93671L6 3" stroke="#111111" stroke-width="3" stroke-miterlimit="10"/>
                    </svg>
                </i><!-- .jt-guide--icon -->
                <span class="sr-only">다음</span>
            </div><!-- .swiper-button-next -->
        </div><!-- .swiper-navigation -->

        <div class="swiper-control">
            <div class="swiper-pagination"></div>

            <div class="swiper-state swiper-state--play">
                <button class="swiper-state__btn swiper-state__btn--play">
                    <i class="jt-guide--icon">
                        <svg width="9" height="10" viewBox="0 0 9 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 0H0V10H3V0Z" fill="#000" />
                            <path d="M9 0H6V10H9V0Z" fill="#000" />
                        </svg>
                    </i><!-- .jt-guide--icon -->
                    <span class="sr-only">일시정지</span>
                </button><!-- .swiper-state__btn -->

                <button class="swiper-state__btn swiper-state__btn--pause">
                    <i class="jt-guide--icon">
                        <svg width="24" height="24" viewBox="0 0 24 24">
                            <path d="M18,12L6,4v16L18,12z" />
                        </svg>
                    </i><!-- .jt-guide--icon -->
                    <span class="sr-only">재생</span>
                </button><!-- .swiper-state__btn -->
            </div><!-- .swiper-state -->
        </div><!-- .swiper-control -->
    </div><!-- .main-visual__slider -->
</div><!-- .main-visual -->

<div class="main-section main-business">
    <div class="wrap">
        <div class="main-section__head">
            <h2 class="main-section__title jt-typo-en--01" lang="en">비즈니스는 <br class="smbr" />하이디플과 함께</h2>
        </div><!-- .main-section__head -->
        <div class="main-business__content">
            <ul class="main-business__list">
                <li class="main-business__item">
                    <a href="/collab/portfolio/portfolio_custom_list">
                        <div class="main-business__item-pic">
                            <figure class="jt-lazyload">
                                <span class="jt-lazyload__color-preview"></span>
                                <img width="64" height="64" data-unveil="/@resource/images/main/icon-business-01.svg" src="/@resource/images/layout/blank.gif" alt="">
                                <noscript><img src="/@resource/images/main/icon-business-01.svg" alt=""></noscript>
                            </figure><!-- .jt-lazyload -->
                        </div><!-- .main-business__item-pic -->
                        <h3 class="main-business__item-title">
                            <span class="jt-typo--04">디스플레이 설치</span>
                            <i class="jt-guide--icon">
                                <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 12L7 6.93671L2 2" stroke="black" stroke-width="3" stroke-miterlimit="10" />
                                </svg>
                            </i>
                        </h3><!-- .main-business__item-title -->
                        <p class="main-business__item-desc jt-typo--07">다양한 설치사례로 인사이트를 제공합니다.</p>
                    </a>
                </li><!-- .main-business__item -->
                <li class="main-business__item">
                    <a href="/collab/partner/partner_list">
                        <div class="main-business__item-pic">
                            <figure class="jt-lazyload">
                                <span class="jt-lazyload__color-preview"></span>
                                <img width="64" height="64" data-unveil="/@resource/images/main/icon-business-02.svg" src="/@resource/images/layout/blank.gif" alt="">
                                <noscript><img src="/@resource/images/main/icon-business-02.svg" alt=""></noscript>
                            </figure><!-- .jt-lazyload -->
                        </div><!-- .main-business__item-pic -->
                        <h3 class="main-business__item-title jt-typo--04">
                            <span class="jt-typo--04">믿을 만한 <br class="mdbr" />전문 파트너스</span>
                            <i class="jt-guide--icon">
                                <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 12L7 6.93671L2 2" stroke="black" stroke-width="3" stroke-miterlimit="10" />
                                </svg>
                            </i>
                        </h3><!-- .main-business__item-title -->
                        <p class="main-business__item-desc jt-typo-en--07">하이디플이 합리적인 솔루션을 제안합니다.</p>
                    </a>
                </li><!-- .main-business__item -->
                <li class="main-business__item">
                    <a href="/collab/consult/consult_form">
                        <div class="main-business__item-pic">
                            <figure class="jt-lazyload">
                                <span class="jt-lazyload__color-preview"></span>
                                <img width="64" height="64" data-unveil="/@resource/images/main/icon-business-03.svg" src="/@resource/images/layout/blank.gif" alt="">
                                <noscript><img src="/@resource/images/main/icon-business-03.svg" alt=""></noscript>
                            </figure><!-- .jt-lazyload -->
                        </div><!-- .main-business__item-pic -->
                        <h3 class="main-business__item-title jt-typo--04">
                            <span class="jt-typo--04">빠른 견적 문의</span>
                            <i class="jt-guide--icon">
                                <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 12L7 6.93671L2 2" stroke="black" stroke-width="3" stroke-miterlimit="10" />
                                </svg>
                            </i>
                        </h3><!-- .main-business__item-title -->
                        <p class="main-business__item-desc jt-typo--07">온라인으로 쉽고 빠른 견적문의가 가능합니다.</p>
                    </a>
                </li><!-- .main-business__item -->
            </ul><!-- .main-business__list -->
        </div><!-- .main-business__content -->
        <div class="main-quotation">
            <div class="main-quotation__proportion">
                <div class="main-quotation__proportion-item main-quotation__proportion-item--answer">
                    <div class="main-quotation__proportion-progress">
                        <span class="main-quotation__proportion-progress--bar"></span>
                        <span class="main-quotation__proportion-progress--state jt-typo-en--04" lang="en">95%</span>
                    </div><!-- .main-quotation__proportion-progress -->
                    <p class="main-quotation__proportion-title jt-typo-en--06"><span lang="en">1</span>일 이내 상담 답변률</p>
                </div><!-- .main-quotation__proportion-item -->
                <div class="main-quotation__proportion-item main-quotation__proportion-item--matching">
                    <div class="main-quotation__proportion-progress">
                        <span class="main-quotation__proportion-progress--bar"></span>
                        <span class="main-quotation__proportion-progress--state jt-typo-en--04" lang="en">90%</span>
                    </div><!-- .main-quotation__proportion-progress -->
                    <p class="main-quotation__proportion-title jt-typo--06">파트너 매칭률</p>
                </div><!-- .main-quotation__proportion-item -->
            </div><!-- .main-quotation__proportion -->
            <div class="main-quotation__review">
                <div class="main-quotation__review-list swiper">
                    <div class="swiper-wrapper">
                        <div class="main-quotation__review-item swiper-slide">
                            <p class="main-quotation__review-writer jt-typo-en--06" lang="en">쉐**</p>
                            <p class="main-quotation__review-content jt-typo-en--07" lang="en">의류 매장을 리뉴얼하면서 디스플레이를 활용해 인테리어를 하려고 했는데, 모르는 분야다 보니 어려운 점이 많았습니다. 하이디플에서 다양한 디스플레이와 함께 콘텐츠 활용법까지 친절하게 상담을 받았고, 좋은 전문 업체까지 소개 받아 잘 마무리 할 수 있었습니다.   </p>
                        </div><!-- .main-quotation__review-item -->
                        <div class="main-quotation__review-item swiper-slide">
                            <p class="main-quotation__review-writer jt-typo-en--06" lang="en">경**축</p>
                            <p class="main-quotation__review-content jt-typo-en--07" lang="en">신규 건축물에 초대형LED를 설치하기 위해 다양한 곳에 상담을 받았으나 만족스럽지 못했습니다. 저희에게는 최종Client의 요구사항도 만족시키면서 디스플레이 관련 부분을 기획부터 같이 해줄 업체가 필요했습니다. 저희에게 필요한 역량을 보유한 곳을 소개시켜 주셔서 프로젝트가 잘 진행 될 것 같습니다.</p>
                        </div><!-- .main-quotation__review-item -->
                        <div class="main-quotation__review-item swiper-slide">
                            <p class="main-quotation__review-writer jt-typo-en--06" lang="en">F**medi</p>
                            <p class="main-quotation__review-content jt-typo-en--07" lang="en">디스플레이를 모르다보니 잘못 설치하여 비용과 시간을 날렸던 기억이 있습니다. 대부분 단점은 잘 설명 안해주더라구요. 고민하다 하이디플를 통해 상담을 받았는데, 전화 상담 시 고객 입장에서 장단점을 잘 설명해주고 예산 내에서 적합한 솔루션과 업체를 추천해줘서 매우 큰 도움이 되었어요~ </p>
                        </div><!-- .main-quotation__review-item -->
                        <div class="main-quotation__review-item swiper-slide">
                            <p class="main-quotation__review-writer jt-typo-en--06" lang="en">공**쇼핑</p>
                            <p class="main-quotation__review-content jt-typo-en--07" lang="en">방송에 필요한 디스플레이를 준비하는 과정에서 정보가 부족하였습니다. 그러다 하이디플를 통해 다양한 사례들을 볼 수 있고, 친절한 상담과 적절한 업체들을 연결 시켜 주셔서 업무에 큰 도움을 받았습니다. 앞으로도 문의 사항이 있을 시 자주 이용하고 싶다는 생각을 하였습니다. </p>
                        </div><!-- .main-quotation__review-item -->
                        <div class="main-quotation__review-item swiper-slide">
                            <p class="main-quotation__review-writer jt-typo-en--06" lang="en">금**터프라이즈</p>
                            <p class="main-quotation__review-content jt-typo-en--07" lang="en">상담 게시글을 남긴 이후에 상담이 빠르게 진행되었으며 문의사항에 대해 친절한 답변을 들을 수 있었습니다. 고객의 눈높이에 맞추어 충분히 이해할 수 있도록 설명해주시는 부분이 인상적이였고 별도로 요청드렸던 내용은 메일로 추가 자료를 보내주셔서 디자인 참고에 도움이 되었습니다.</p>
                        </div><!-- .main-quotation__review-item -->
                    </div><!-- .swiper-wrapper -->

                    <div class="swiper-navigation">
                        <div class="swiper-button__wrap swiper-button__wrap-prev">
                            <div class="swiper-button swiper-button-prev">
                                <i class="jt-guide--icon">
                                    <svg width="20" height="32" viewBox="0 0 20 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M18 30L3 15.8228L18 2" stroke="#000" stroke-width="3" stroke-miterlimit="10" />
                                    </svg>
                                </i><!-- .jt-guide--icon -->
                                <span class="sr-only">이전</span>
                            </div><!-- .swiper-button-prev -->
                        </div>
                        <div class="swiper-button__wrap swiper-button__wrap-next">
                            <div class="swiper-button swiper-button-next">
                                <i class="jt-guide--icon">
                                    <svg width="20" height="32" viewBox="0 0 20 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2 30L17 15.8228L2 2" stroke="#000" stroke-width="3" stroke-miterlimit="10" />
                                    </svg>
                                </i><!-- .jt-guide--icon -->
                                <span class="sr-only">다음</span>
                            </div><!-- .swiper-button-next -->
                        </div>
                    </div><!-- .swiper_navigation -->

                    <div class="swiper-control">
                        <div class="swiper-pagination"></div>
                    </div><!-- .swiper-control -->
                </div><!-- .main-quotation__review-list -->
            </div><!-- .main-quotation__review -->
        </div><!-- .main-quotation -->
    </div><!-- .wrap -->
</div><!-- .main-business -->

<?php
$main_event = array();

try {
    $main_event = Container::instance()->resolve(EventBannerService::class)->get();
} catch (Exception $e) {
    Utils::console($e, 'ERROR');
}
?>
<?php /*if (!empty($main_event) && Utils::get('is_show', $main_event) == 'Y'): 
    <div class="main-banner" style="background-color:<?php Utils::the('color_pc', $main_event); ?>">
        <div class="wrap">
            <div class="main-banner__item">
                <a href="<?php Utils::the('link', $main_event, '#'); ?>" <?php echo (Utils::get('target', $main_event, 'N') == 'Y' ? 'target="_blank"' : ''); ?>>

                    <figure class="jt-lazyload main-banner--desktop">
                        <span class="jt-lazyload__color-preview"></span>
                        <img width="1500" height="240" data-unveil="<?php Utils::the_image(Utils::get('image_pc', $main_event), 'event_banner'); ?>" src="/@resource/images/layout/blank.gif" alt="<?php Utils::the('alt_tag_pc', $main_event); ?>">
                        <noscript><img src="<?php Utils::the('image_pc', $main_event); ?>" alt=""></noscript>
                    </figure><!-- .jt-lazyload -->

                    <figure class="jt-lazyload main-banner--mobile">
                        <span class="jt-lazyload__color-preview"></span>
                        <img width="390" height="110" data-unveil="<?php Utils::the('image_mobile', $main_event); ?>" src="/@resource/images/layout/blank.gif" alt="<?php Utils::the('alt_tag_mobile', $main_event); ?>">
                        <noscript><img src="<?php Utils::the('image_mobile', $main_event); ?>" alt=""></noscript>
                    </figure><!-- .jt-lazyload -->

                </a>
            </div><!-- .main-banner__item -->
        </div><!-- .wrap -->
    </div><!-- .main-banner -->
 endif; */?>

    <div class="main-banner">
        <div class="main-banner__item">
            <div class="wrap">
                <div class="main-banner__item-bg">
                    <figure class="jt-lazyload">
                        <span class="jt-lazyload__color-preview"></span>
                        <img width="288" height="275" data-unveil="/@resource/images/main/banner-logo.svg" src="/@resource/images/layout/blank.gif" alt="">
                        <noscript><img src="/@resource/images/main/banner-logo.svg" alt=""></noscript>
                    </figure><!-- .jt-lazyload -->
                </div><!-- .main-banner__item-bg -->

                <p class="main-banner__item-desc jt-typo--04">
                    비즈니스에 디스플레이가 필요한 순간! <br />
                    <b class="main-banner__item-desc-logo"><span class="sr-only">하이디플</span></b>이 성공을 위한 파트너가 되어 드립니다.
                </p><!-- .main-banner__item-desc -->

                <?php if (Utils::get('tm_type', Session::get('member_info', [])) != 'P'): ?>
                    <a class="main-banner__item-btn" href="/collab/consult/consult_form">
                        <span class="jt-typo--07">견적 상담 신청</span>

                        <i class="jt-guide--icon">
                            <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 12L7 6.93671L2 2" stroke="black" stroke-width="3" stroke-miterlimit="10" />
                            </svg>
                        </i>
                    </a><!-- .main-banner__item-btn -->
                <?php endif; ?>
            </div><!-- .wrap -->
        </div><!-- .main-banner__item -->
    </div><!-- .main-banner -->

<?php
$main_portfolio = array();
try {
    $main_portfolio = Container::instance()->resolve(PortfolioService::class)->search_main();
} catch (Exception $e) {
    Utils::console($e, 'ERROR');
}
?>
<?php if (!empty($main_portfolio)): ?>
    <div class="main-section main-portfolio">
        <div class="wrap">
            <div class="main-section__head">
                <h2 class="main-section__title jt-typo--01">공간의 가치를 높이는 설치사례</h2>
            </div><!-- .main-section__head -->
            <div class="main-portfolio__content">
                <ul class="jt-portfolio__list">
                    <?php foreach ($main_portfolio as $idx => $item): ?>
                        <li class="jt-portfolio__item">
                            <a href="/collab/portfolio/portfolio_view?seq=<?php Utils::the('id', $item); ?>">
                                <div class="jt-portfolio__item-thumb">
                                    <figure class="jt-lazyload">
                                        <span class="jt-lazyload__color-preview"></span>
                                        <img width="348" height="261" data-unveil="<?php Utils::the_image(Utils::get('thumbnail', $item), 'portfolio'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                        <noscript><img src="<?php Utils::the_image(Utils::get('thumbnail', $item), 'portfolio'); ?>" alt=""></noscript>
                                    </figure><!-- .jt-lazyload -->
                                    <?php if (in_array('V', array_column(Utils::get('slide', $item, array()), 'type'))): ?>
                                        <span class="jt-embed-video__overlay-btn"></span>
                                    <?php endif; ?>
                                </div><!-- .jt-portfolio__item-thumb -->
                                <div class="jt-portfolio__item-content">
                                    <b class="jt-portfolio__item-customer jt-typo-en--08" lang="en"><?php Utils::the_escape('client', $item); ?></b>
                                    <h3 class="jt-portfolio__item-title jt-typo-en--05" lang="en"><?php Utils::the_escape('title', $item); ?></h3>
                                    <ul class="jt-portfolio__item-category jt-category__list">
                                        <li class="jt-typo--07"><?php Utils::the('industry_name', $item); ?></li>
                                        <li class="jt-typo--07"><span lang="en"><?php Utils::the('solution_name', $item); ?></span></li>
                                        <?php if (Utils::get('scale', $item) == 'B'): ?>
                                            <li class="jt-typo--07"><span class="jt-category__item-type jt-category__item-type--01 jt-typo--10">소규모 비즈니스</span></li>
                                        <?php else: ?>
                                            <li class="jt-typo--07"><span class="jt-category__item-type jt-category__item-type--02 jt-typo--10">엔터프라이즈</span></li>
                                        <?php endif; ?>
                                    </ul><!-- .jt-portfolio__item-category -->
                                    <div class="jt-portfolio__item-brand">
                                        <div class="jt-portfolio__item-favicon">
                                            <figure class="jt-lazyload">
                                                <span class="jt-lazyload__color-preview"></span>
                                                <img width="32" height="32" data-unveil="<?php Utils::the('partner_logo', $item); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                                <noscript><img src="<?php Utils::the('partner_logo', $item); ?>" alt=""></noscript>
                                            </figure><!-- .jt-lazyload -->
                                        </div><!-- .jt-portfolio__item-favicon -->
                                        <span class="jt-typo--08"><?php Utils::the_escape('partner_name', $item); ?></span>
                                    </div><!-- .jt-portfolio__item-brand -->
                                </div><!-- .jt-portfolio__item-content -->
                            </a>
                        </li><!-- .jt-portfolio__item -->
                    <?php endforeach; ?>
                </ul><!-- .jt-portfolio__list -->
                <div class="main-section__more">
                    <a href="/collab/portfolio/portfolio_custom_list" class="jt-btn__basic jt-btn--type-01">
                        <span>설치사례 전체보기</span>
                    </a><!-- .jt-btn__basic -->
                </div><!-- .main-section__more -->
                <div class="main-portfolio__more">
                    <button class="jt-btn__basic jt-btn--type-01">
                        <span lang="en">더 보기 (8/16)</span>
                    </button><!-- .jt-btn__basic -->
                </div>
            </div><!-- .main-portfolio__content -->
        </div><!-- .wrap -->
    </div><!-- .main-portfolio -->
<?php endif; ?>

<?php /*
<div class="main-section main-partner">
    <div class="wrap">
        <div class="main-section__head">
            <h2 class="main-section__title jt-typo--01">믿고 맡길 수 있는 전문 파트너스</h2>
        </div><!-- .main-section__head -->
    </div><!-- .wrap -->
    <div class="main-partner__list">
        <div class="main-partner__group">
            <div class="main-partner__item main-partner--black">
                <a href="/collab/partner/partner_view?seq=105">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-dovetorabbit-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-dovetorabbit-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">도브투래빗</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--primary">
                <a href="/collab/partner/partner_view?seq=31">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-avern-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-avern-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">에이번</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=80">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-ava.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-ava.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">아바비전</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--primary">
                <a href="/collab/partner/partner_view?seq=70">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-mds-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-mds-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">엠디에스코리아</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--black">
                <a href="/collab/partner/partner_view?seq=72">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-rainus-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-rainus-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">라이언스</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=101">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-kinoton.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-kinoton.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">키노톤코리아</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--black">
                <a href="/collab/partner/partner_view?seq=28">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-sungheung-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-sungheung-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">성흥티에스</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--primary">
                <a href="/collab/partner/partner_view?seq=104">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-aceview-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-aceview-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">에이스뷰테크</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=97">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-daol.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-daol.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">다올씨앤씨</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--black">
                <a href="/collab/partner/partner_view?seq=103">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-gpo-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-gpo-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">GPO</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=26">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-kiko.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-kiko.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">키오스크코리아</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=102">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-jsolution.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-jsolution.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">제이솔루션</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--primary">
                <a href="/collab/partner/partner_view?seq=25">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-vinyl-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-vinyl-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">바이널아이</h3>
                </a>
            </div><!-- .main-partner__item -->
        </div>
        <div class="main-partner__group">
            <div class="main-partner__item main-partner--primary">
                <a href="/collab/partner/partner_view?seq=71">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-sqisoft-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-sqisoft-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo-en--06" lang="en">SQISOFT</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=75">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-ej.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-ej.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">이제이정보시스템</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=73">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-oriondisplay.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-oriondisplay.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">오리온디스플레이</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--black">
                <a href="/collab/partner/partner_view?seq=76">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-elivision-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-elivision-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">엘리비젼</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=74">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-erose.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-erose.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">이로즈</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--primary">
                <a href="/collab/partner/partner_view?seq=78">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-intellian-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-intellian-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">인텔리안시스템</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=100">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-oickorea.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-oickorea.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo-en--06" lang="en">OICKOREA</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=33">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-hyunsundisplay.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-hyunsundisplay.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">현선디스플레이</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--black">
                <a href="/collab/partner/partner_view?seq=24">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-easywith-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-easywith-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">이지위드</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--primary">
                <a href="/collab/partner/partner_view?seq=30">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-digitalseouloa-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-digitalseouloa-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">디지털서울</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=98">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-sysmate.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-sysmate.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">시스메이트</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--black">
                <a href="/collab/partner/partner_view?seq=99">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-developergroup-wh.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-developergroup-wh.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">디벨로퍼그룹</h3>
                </a>
            </div><!-- .main-partner__item -->

            <div class="main-partner__item main-partner--gray">
                <a href="/collab/partner/partner_view?seq=29">
                    <div class="main-partner__item-ci">
                        <figure class="jt-lazyload jt-lazyload--loaded">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="/@resource/images/partner/partner-logo-dal.png" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="/@resource/images/partner/partner-logo-dal.png" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .main-partner__item-ci -->
                    <h3 class="main-partner__item-title jt-typo--06">디스플레이앤라이프</h3>
                </a>
            </div><!-- .main-partner__item -->
        </div><!-- .main-partner__group -->
        <div class="wrap">
            <div class="main-section__more">
                <a href="/collab/partner/partner_list" class="jt-btn__basic jt-btn--type-01">
                    <span>파트너스 전체보기</span>
                </a><!-- .jt-btn__basic -->
            </div><!-- .main-section__more -->
        </div><!-- .wrap -->
    </div><!-- .main-partner__list -->
</div><!-- .main-partner -->
*/ ?>

<?php
$main_special = array();
$main_news = array();

try {
    $main_special = Container::instance()->resolve(NewsService::class)->search_main('special');
    $main_news = Container::instance()->resolve(NewsService::class)->search_main('news');
} catch (Exception $e) {
    Utils::console($e, 'ERROR');
}
?>
<?php if (!empty($main_special) || !empty($main_news)): ?>
    <div class="main-section main-news">
        <div class="wrap">
            <div class="main-section__head">
                <h2 class="main-section__title jt-typo--01">D 이야기</h2>
            </div><!-- .main-section__head -->
            
            <?php /*
            <?php if (!empty($main_special)): ?>
                <div class="main-plannews">
                    <div class="main-news__head">
                        <b class="main-news__title jt-typo--03">기획기사</b>
                    </div><!-- .main-news__head -->
                    <div class="main-plannews__content">
                        <div class="main-plannews__list">
                            <?php if (Utils::get(0, $main_special)):
                                $item = Utils::get(0, $main_special); ?>
                                <div class="jt-news__item jt-news--large">
                                    <a href="/collab/newsletter/newsletter_view?seq=<?php Utils::the('id', $item); ?>">
                                        <div class="jt-news__item-thumb">
                                            <figure class="jt-lazyload">
                                                <span class="jt-lazyload__color-preview"></span>
                                                <img width="732" height="549" data-unveil="<?php Utils::the_image(Utils::get('thumbnail_main', $item), 'news_main_big'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                                <noscript><img src="<?php Utils::the_image(Utils::get('thumbnail_main', $item), 'news_main_big'); ?>" alt=""></noscript>
                                            </figure><!-- .jt-lazyload -->
                                        </div><!-- .jt-news__item-thumb -->
                                        <div class="jt-news__item-content">
                                            <ul class="jt-news__item-category jt-category__list">
                                                <?php if (Utils::get('industry', $item, 0) > 0): ?>
                                                    <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape('industry_name', $item); ?></li>
                                                <?php endif; ?>

                                                <?php if (Utils::get('solution', $item, 0) > 0): ?>
                                                    <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape('solution_name', $item); ?></li>
                                                <?php endif; ?>
                                            </ul><!-- .jt-portfolio__item-category -->
                                            <h3 class="jt-news__item-title jt-typo-en--04" lang="en"><?php Utils::the_escape('title', $item); ?></h3>
                                        </div><!-- .jt-news__item-content -->
                                    </a>
                                </div><!-- .jt-news__item -->
                            <?php endif; ?>
                        </div><!-- .main-plannews__list -->

                        <div class="main-plannews__list">
                            <?php foreach ($main_special as $idx => $item): ?>
                                <?php if ($idx === 0)
                                    continue; ?>
                                <div class="jt-news__item jt-news--row">
                                    <a href="/collab/newsletter/newsletter_view?seq=<?php Utils::the('id', $item); ?>">
                                        <div class="jt-news__item-thumb">
                                            <figure class="jt-lazyload">
                                                <span class="jt-lazyload__color-preview"></span>
                                                <img width="220" height="165" data-unveil="<?php Utils::the_image(Utils::get('thumbnail', $item), 'news_main_small'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                                <noscript><img src="<?php Utils::the_image(Utils::get('thumbnail', $item), 'news_main_small'); ?>" alt=""></noscript>
                                            </figure><!-- .jt-lazyload -->
                                        </div><!-- .jt-news__item-thumb -->
                                        <div class="jt-news__item-content">
                                            <ul class="jt-news__item-category jt-category__list">
                                                <?php if (Utils::get('industry', $item, 0) > 0): ?>
                                                    <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape('industry_name', $item); ?></li>
                                                <?php endif; ?>

                                                <?php if (Utils::get('solution', $item, 0) > 0): ?>
                                                    <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape('solution_name', $item); ?></li>
                                                <?php endif; ?>
                                            </ul><!-- .jt-portfolio__item-category -->
                                            <h3 class="jt-news__item-title jt-typo-en--05" lang="en"><?php Utils::the('title', $item); ?></h3>
                                            <div class="jt-news__item-desc jt-typo-en--07" lang="en"><?php echo strip_tags(Utils::get('content', $item)); ?></div>
                                        </div><!-- .jt-news__item-content -->
                                    </a>
                                </div><!-- .jt-news__item -->
                            <?php endforeach; ?>
                        </div><!-- .main-plannews__list -->
                    </div><!-- .main-plannews__content -->
                </div><!-- .main-plannews -->
            <?php endif; ?>
            */ ?>

            <?php if (!empty($main_news)): ?>
                <div class="main-trends">
                    <?php /*
                    <div class="main-news__head">
                        <b class="main-news__title jt-typo--03">동향</b>
                    </div><!-- .main-news__head -->
                    */ ?>
                    <div class="main-trends__content">
                        <ul class="main-trends__list">
                            <?php foreach ($main_news as $idx => $item): ?>
                                <li class="jt-news__item jt-news--medium">
                                <a href="<?php Utils::the('link', $item, '/collab/newsletter/newsletter_view?seq=' . Utils::get('id', $item)); ?>" 
                                    <?php echo ('S' !== Utils::get('type', $item)) ? 'target="_blank" rel="noopener"' : ''?>>
                                        <div class="jt-news__item-thumb">
                                            <figure class="jt-lazyload">
                                                <span class="jt-lazyload__color-preview"></span>
                                                <img width="348" height="261" data-unveil="<?php Utils::the_image(Utils::get('thumbnail', $item), 'news_list'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                                <noscript><img src="<?php Utils::the_image(Utils::get('thumbnail', $item), 'news_list'); ?>" alt=""></noscript>
                                            </figure><!-- .jt-lazyload -->
                                            <?php if ('S' !== Utils::get('type', $item)) : ?>
                                                <div class="jt-thumb__icon jt-thumb__icon--outlink">
                                                    <i class="jt-guide--icon">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M19 5L12.5 11.5" stroke="#111" stroke-width="2" stroke-miterlimit="10" />
                                                            <path d="M18 12V18H6V6H12" stroke="#111" stroke-width="2" />
                                                            <path d="M14 5H19V10" stroke="#111" stroke-width="2" />
                                                        </svg>
                                                    </i><!-- .jt-guide--icon -->
                                                </div>
                                            <?php endif; ?>
                                        </div><!-- .jt-news__item-thumb -->
                                        <div class="jt-news__item-content">
                                            <ul class="jt-news__item-category jt-category__list">
                                                <?php if (Utils::get('industry', $item, 0) > 0): ?>
                                                    <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape('industry_name', $item); ?></li>
                                                <?php endif; ?>

                                                <?php if (Utils::get('solution', $item, 0) > 0): ?>
                                                    <li class="jt-typo-en--07" lang="en"><?php Utils::the_escape('solution_name', $item); ?></li>
                                                <?php endif; ?>
                                            </ul><!-- .jt-portfolio__item-category -->
                                            <h3 class="jt-news__item-title jt-typo-en--05" lang="en"><?php Utils::the('title', $item); ?></h3><!-- .jt-news__item-title -->
                                            <time class="jt-news__item-date jt-typo-en--09" lang="en"><?php Utils::the_date('regdate', $item, 'Y-m-d'); ?></time>
                                        </div><!-- .jt-news__item-content -->
                                    </a>
                                </li><!-- .jt-news__item -->
                            <?php endforeach; ?>
                        </ul><!-- .main-trends__list -->
                    </div><!-- .main-trends__content -->
                </div><!-- .main-trends -->
            <?php endif; ?>

            <div class="main-section__more">
                <a href="/collab/newsletter/newsletter_list" class="jt-btn__basic jt-btn--type-01">
                    <span>D 이야기 전체보기</span>
                </a><!-- .jt-btn__basic -->
            </div><!-- .main-section__more -->

            <?php /*
            <div class="main-subscript">
                <p class="main-subscript__title jt-typo--03">
                    <i class="jt-guide--icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="240" height="34" viewBox="0 0 240 34">
                            <g>
                                <path d="M8.024 30.735h6.227l4.137-15.355c.5-1.878.836-4.423.919-4.715.084.292.418 2.837.919 4.715l4.137 15.355h6.185l8.066-27.08h-5.809l-4.513 15.939c-.5 1.711-.961 3.755-1.045 3.964-.042-.209-.46-2.253-.878-3.964L22.358 3.655H16.3l-4.054 15.939a84.456 84.456 0 0 0-.919 3.964c-.042-.209-.543-2.295-1-3.964L5.934 3.655H0z" />
                                <path d="M40.83 30.693h21.773v-5.007H46.681v-6.551h14.543V14.17H46.681V8.662h15.337V3.655H40.83z" />
                                <path d="M10.866 27.038H0v-5.007h10.615a8.191 8.191 0 0 0 8.609-8.512 8.191 8.191 0 0 0-8.609-8.512H0V0h10.866a16.561 16.561 0 0 1 6.021 1.074 13.453 13.453 0 0 1 4.568 2.916 13.181 13.181 0 0 1 3.913 9.529 13.181 13.181 0 0 1-3.913 9.529 13.453 13.453 0 0 1-4.568 2.916 16.561 16.561 0 0 1-6.021 1.074z" transform="translate(73.553 3.655)" style="stroke:transparent;stroke-miterlimit:10" />
                                <path d="M-14.1-120.838h5.851v-8.762H-14.1z" transform="translate(87.653 144.479)" style="fill:#a50034" />
                                <path d="M0 8.776h5.01V0H0z" transform="rotate(90 71.454 75.109)" style="fill:#a50034" />
                                <path d="M123.013 31.152c5.433 0 11.116-2.545 11.116-8.387 0-5.8-5.767-7.594-10.573-8.721-2.675-.626-4.639-1.252-4.639-3 0-2.045 2.675-2.587 4.1-2.587a14.53 14.53 0 0 1 7.773 2.17l2.131-4.506a17.162 17.162 0 0 0-9.9-2.879c-5.182 0-10.072 2.587-10.072 7.8 0 5.633 5.224 7.344 10.281 8.512 2.382.584 4.806 1.127 4.806 3.213 0 2.128-2.758 3.171-5.015 3.171a14.052 14.052 0 0 1-8.9-2.962l-2.131 4.506c1.49 1.208 4.545 3.67 11.023 3.67z" />
                                <path d="M5.851 27.038H0V15.852h11.869a5.431 5.431 0 1 0 .041-10.845h-1.043V0h.751a15.869 15.869 0 0 1 5.243.82 10.754 10.754 0 0 1 3.794 2.236 9.369 9.369 0 0 1 2.305 3.316 10.568 10.568 0 0 1 .777 4.059 10.556 10.556 0 0 1-.778 4.059 9.357 9.357 0 0 1-2.31 3.316 10.783 10.783 0 0 1-3.806 2.236 16 16 0 0 1-5.268.82H5.851v6.175z" transform="translate(137.786 3.655)" style="stroke:transparent;stroke-miterlimit:10" />
                                <path d="M164.908 30.693h21.523v-5.007h-15.672V3.655h-5.851z" />
                                <path d="M188.73 30.693h5.976l1.839-4.3h13.749l1.839 4.3h5.934L206.282 3.655h-5.767zm9.612-8.846 3.134-7.719c.836-2.045 1.881-4.757 1.922-4.84.042.083 1.087 2.8 1.922 4.84l3.134 7.719z" />
                                <path d="M223.315 30.693h5.851V18.426l10.069-14.771h-6.687l-4.221 6.426c-1.045 1.586-2.09 3.421-2.09 3.421a34.509 34.509 0 0 0-2.048-3.421l-4.388-6.426h-6.686l10.2 14.812z" />
                                <path d="M102.66 30.694h5.851V3.656h-5.851z" />
                            </g>
                        </svg>
                    </i><span>의 다양한 소식을 메일로 받아보세요.</span>
                </p><!-- .main-subscript__title -->
                <div class="main-subscript__btn">
                    <a href="https://mat.lgdisplay.com/dejaview_kr4" target="_blank" rel="noopnener" class="jt-btn__underline jt-btn--type-02">
                        <span>구독 신청하기</span>
                        <i class="jt-guide--icon">
                            <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#000" stroke-width="2" stroke-miterlimit="10" />
                            </svg>
                        </i>
                    </a><!-- .jt-btn__underline -->
                </div><!-- .main-subscript__btn -->
            </div><!-- .main-subscript -->
            */ ?>
        </div><!-- .wrap -->
    </div><!-- .main-news -->
<?php endif; ?>

<?php /*
<div class="main-section main-media">
    <div class="wrap">
        <div class="main-section__head">
            <h2 class="main-section__title jt-typo-en--01"><span lang="en">DISPLAY</span>가 필요한 순간</h2>
        </div><!-- .main-section__head -->
        <div class="main-media__content jt-embed-video jt-embed-video--vimeo">
            <div class="jt-embed-video__inner">
                <iframe src="https://player.vimeo.com/video/796481438?badge=0&amp;autopause=0&amp;player_id=0&amp;app_id=58479&amp;muted=1" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title=""></iframe>
                <div class="jt-embed-video__poster">
                    <span class="jt-embed-video__bg" data-unveil="/@resource/images/main/main-media-poster.jpg"></span>
                    <span class="jt-embed-video__overlay"><i class="jt-embed-video__overlay-btn"></i></span>
                </div><!-- .jt-embed-video__poster -->
            </div><!-- .jt-embed-video__inner -->
        </div><!-- .main-media__content -->
    </div><!-- .wrap -->
</div><!-- .main-media -->
*/ ?>

<?php
$main_faq = array();

try {
    $main_faq = Container::instance()->resolve(FaqService::class)->search_main();
} catch (Exception $e) {
    Utils::console($e, 'ERROR');
}
?>
<?php if (!empty($main_faq)): ?>
    <div class="main-section main-faq">
        <div class="wrap-narrow">
            <div class="main-section__head">
                <h2 class="main-section__title jt-typo--01">자주 묻는 질문</h2>
            </div><!-- .main-section__head -->
            <div class="main-faq__content">
                <div class="jt-accordion">
                    <?php foreach ($main_faq as $item): ?>
                        <div class="jt-accordion__title">
                            <div class="jt-accordion__state"><span class="sr-only">질문 </span></div>
                            <div class="jt-accordion__questions">
                                <h3 class="jt-typo-en--05" lang="en"><?php Utils::the_escape('question', $item); ?></h3>
                            </div><!-- .jt-accordion__title -->
                            <div class="jt-accordion__control">
                                <i class="jt-guide--icon">
                                    <svg width="18" height="12" viewBox="0 0 18 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2 2L9.08861 9L16 2" stroke="#000" stroke-width="3" stroke-miterlimit="10" />
                                    </svg>
                                </i><!-- .jt-guide--icon -->
                            </div><!-- .jt-accordion__control -->
                        </div><!-- .jt-accordion__title -->
                        <div class="jt-accordion__content">
                            <div class="jt-accordion__content-inner jt-typo-en--07" lang="en">
                                <span class="sr-only">답변</span>
                                <div class="jt-editor">
                                    <?php Utils::the('answer', $item); ?>
                                </div>
                            </div><!-- .jt-accordion__content_inner -->
                        </div><!-- .jt-accordion__content -->
                        <?php endforeach; ?>
                </div><!-- .jt-accordion -->
                <div class="main-section__more">
                    <a href="/collab/support/faq" class="jt-btn__basic jt-btn--type-01">
                        <span>FAQ 전체보기</span>
                    </a><!-- .jt-btn__basic -->
                </div><!-- .main-section__more -->
            </div><!-- .main-faq__content -->
        </div><!-- .wrap-narrow -->
    </div><!-- .main-faq -->
<?php endif; ?>

<?php
$main_notice = array();
try {
    $main_notice = Container::instance()->resolve(NoticeService::class)->search_latest();
} catch (Exception $e) {
    Utils::console($e, 'ERROR MAIN NOTICE');
}
?>
<div class="main-support">
    <div class="wrap">
        <div class="main-support__content">
            <div class="main-support__notice">
                <a href="/collab/support/notice_view?seq=<?php Utils::the('id', $main_notice, ''); ?>">
                    <h2 class="main-support__title">
                        <span class="jt-typo--06">공지사항</span>
                        <i class="jt-guide--icon">
                            <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 12L7 6.93671L2 2" stroke="black" stroke-width="3" stroke-miterlimit="10" />
                            </svg>
                        </i>
                    </h2><!-- .main-support__title -->
                    <?php if (!empty($main_notice)): ?>
                        <div class="main-support__desc">
                            <time class="main-support__date jt-typo-en--07" lang="en"><?php Utils::the_date('regdate', $main_notice, 'Y-m-d'); ?></time>
                            <h3 class="jt-typo-en--07" lang="en"><?php Utils::the_escape('title', $main_notice, ''); ?></h3>
                        </div><!-- .main-support__desc -->
                    <?php endif; ?>
                </a>
            </div><!-- .main-support__notice -->
            <?php /*
            <div class="main-support__qna">
                <a href="/collab/support/qna">
                    <h2 class="main-support__title">
                        <span class="jt-typo--04">문의하기</span>
                        <i class="jt-guide--icon">
                            <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 12L7 6.93671L2 2" stroke="black" stroke-width="3" stroke-miterlimit="10" />
                            </svg>
                        </i>
                    </h2><!-- .main-support__title -->
                    <div class="main-support__desc">
                        <p class="jt-typo--07">고객님의 문의사항에 대해 빠르고 정확하게 답변 드리겠습니다.</p>
                    </div><!-- .main-support__desc -->
                </a>
            </div><!-- .main-support__qna -->
             */ ?>
        </div><!-- .main-support__content -->
    </div><!-- .wrap -->
</div><!-- .main-support -->


<?php
$main_popup = array();
try {
    $main_popup = Container::instance()->resolve(PopupService::class)->search(date('Y-m-d H:i:s'));
} catch (Exception $e) {
    Utils::console($e, 'ERROR');
}
?>

<?php if (!empty($main_popup)): ?>
    <div class="jt-main-popup__overlay">
        <div class="jt-main-popup__scroll">
            <div class="jt-main-popup__container">
                <div class="jt-main-popup__image">
                    <?php if (Utils::get('tp_link', $main_popup)): ?>
                        <a href="<?php Utils::the('tp_link', $main_popup); ?>" <?php echo (Utils::get('tp_type', $main_popup) == 'NEW' ? 'target="_blank" rel="noopener noreferrer"' : ''); ?>>
                        <?php endif; ?>
                        <figure>
                            <img src="<?php Utils::the('tp_thumbnail', $main_popup); ?>" alt="">
                        </figure>
                        <?php if (Utils::get('tp_link', $main_popup)): ?>
                        </a>
                    <?php endif; ?>
                </div>
                <div class="jt-main-popup__btn-wrap">
                    <button class="jt-main-popup__btn jt-main-popup--today"><span class="jt-typo--07">오늘 하루 보지않기</span></button>
                    <button class="jt-main-popup__btn jt-main-popup--close"><span class="jt-typo--07">닫기</span></button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
