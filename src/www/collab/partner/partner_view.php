<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$list_link = '/collab/partner/partner_list' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

try {
    $container = Container::instance();
    $partnerService = $container->resolve(PartnerService::class);
    $portfolioService = $container->resolve(PortfolioService::class);

    $data = $partnerService->get_data(Utils::get('seq', $_GET));

    $introduction = Utils::get('tp_introduction', $data);

    if (!Utils::get('tp_seq', $data) || Utils::get('tp_show', $data) != 'Y' || Utils::get('status', $data) != 'Y') {
        Utils::page_move('/collab/partner/partner_list', '파트너스 정보를 찾을 수 없습니다.');
    }

    $static_industry = $portfolioService->get_count_of_industry(Utils::get('tp_seq', $data));
    $static_solution = $portfolioService->get_count_of_solution(Utils::get('tp_seq', $data));
    $static_scale = $portfolioService->get_count_of_scale(Utils::get('tp_seq', $data));

    if (!empty($static_industry)) {
        $static_industry = array_filter($static_industry, function ($item) {
            return Utils::get('cnt', $item) > 2;
        });
    }

    if (!empty($static_solution)) {
        $static_solution = array_filter($static_solution, function ($item) {
            return Utils::get('cnt', $item) > 2;
        });
    }

    if (!empty($static_scale)) {
        $static_scale = array_filter($static_scale, function ($item) {
            if (Utils::get('name', $item) == "엔터프라이즈") {
                return Utils::get('cnt', $item) >= 1;
            } else {
                return Utils::get('cnt', $item) > 2;
            }

        });
    }

    $list_link = '/collab/partner/partner_list' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));
    $share_link = Container::instance()->resolve(Config::class)->get('domain') . '/partner' . Utils::get('tp_seq', $data);
   
    $portfolio_page = Utils::get_page($_GET, 'portfolio_page');
    $portfolio_rpp = Utils::is_mobile() ? 6 : 12;
    list($portfolio, $portfolio_total_cnt) = $portfolioService->search(
        array(
            'author' => Utils::get('tp_seq', $data),
            'show'   => 'Y',
        ),
        array(($portfolio_page - 1) * $portfolio_rpp, $portfolio_rpp)
    );
    $portfolio_pagination = new Pagination($portfolio_total_cnt, $portfolio_page, $portfolio_rpp);

    if (Utils::get('tp_foundation', $data)) {
        $foundation_diff = '1년';

        try {
            $diff = (new DateTime())->diff(new DateTime(Utils::get_date('tp_foundation', $data, 'Y-m-d')))->y;
            if ($diff > 0) {
                $foundation_diff = "{$diff}년";
            }
        } catch (Exception $e) {
            $foundation_diff = '1년';
        }
    }
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::pre($e, 'ERROR');
        exit;
    }

    Utils::page_move($list_link, $e->getMessage());
}

$og_title = Utils::get_escape('tp_name', $data) . ' | 하이디플';
$site_title = Utils::get_escape('tp_name', $data) . ' | 하이디플';
$og_description = strip_tags(Utils::get('tp_content', $data));
$site_description = strip_tags(Utils::get('tp_content', $data));
$og_image = Utils::get('tp_thumbnail', $data);

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="single partner">
    <div class="single__header">
        <div class="wrap-narrow">
            <h1 class="single__title jt-typo-en--02" lang="en"><?php Utils::the_escape('tp_name', $data); ?></h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .single__header -->

    <div class="single__body">
        <div class="partner-content single-content">
            <div class="wrap-narrow">

                <div class="partner-content__corp">
                    <div class="partner-content__corp-logo">
                        <figure class="jt-lazyload">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="<?php Utils::the_image(Utils::get('tp_logo', $data), 'partner_thumbnail'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="<?php Utils::the_image(Utils::get('tp_logo', $data), 'partner_thumbnail'); ?>" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .partner-content__corp-logo -->
                    <ul class="partner-content__corp-list">
                        <li>
                            <b class="jt-typo--08">프로젝트</b>
                            <p class="jt-typo-en--09" lang="en">
                                <?php Utils::the('tp_project_cnt', $data, '-'); ?>
                                <?php echo (!empty(Utils::get('tp_project_cnt', $data)) ? ' (3년 평균)' : ''); ?>
                            </p>
                        </li>
                        <li>
                            <b class="jt-typo--08">매출</b>
                            <p class="jt-typo-en--09" lang="en">
                                <?php Utils::the_escape('tp_sales', $data, '-'); ?>
                                <?php echo (!empty(Utils::get('tp_sales', $data)) ? ' (3년 평균)' : ''); ?>
                            </p>
                        </li>
                        <li>
                            <b class="jt-typo--08">업력</b>
                            <p class="jt-typo-en--09" lang="en">
                                <?php echo $foundation_diff; ?>
                            </p>
                        </li>
                        <li>
                            <b class="jt-typo--08">대표자</b>
                            <p class="jt-typo-en--09" lang="en">
                                <?php Utils::the_escape('tp_ceo', $data, '-'); ?>
                            </p>
                        </li>
                    </ul><!-- .partner-content__corp-list -->

                    <div class="partner-content__corp-btns">
                        <?php if( !empty(Utils::get('tp_security_number', $data)) ) : ?>
                        <a href="tel:<?php Utils::the_escape('tp_security_number', $data) ?>" class="partner-content__corp-btn partner-content__corp-tel" data-copy="<?php Utils::the_escape('tp_security_number', $data) ?>" data-tooltip="전화 번호가 복사되었습니다.">
                            <i class="jt-guide--icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" enable-background="new 0 0 32 32">
                                    <path d="M25.1,19.5c-0.2-0.3-0.5-0.6-0.8-0.8L20,16.9l0,0c-0.3-0.1-0.6-0.2-0.9-0.1s-0.6,0.1-0.8,0.3l-0.1,0.1l-2,1.7
                                        c-1.2-0.6-2.4-1.8-3-3l1.7-2l0.1-0.1c0.2-0.2,0.3-0.5,0.3-0.8s0-0.6-0.1-0.9l0,0l-1.9-4.2c-0.2-0.4-0.4-0.6-0.8-0.8
                                        s-0.7-0.3-1.1-0.2C10.1,6.8,8.9,7.5,8,8.5c-0.9,1-1.3,2.3-1.3,3.6c0,7.3,6,13.3,13.3,13.3c1.3,0,2.6-0.5,3.6-1.3
                                        c1-0.9,1.6-2.1,1.8-3.4C25.4,20.2,25.3,19.9,25.1,19.5z M22,22.5c-0.6,0.5-1.3,0.7-2,0.7c-3,0-5.8-1.2-7.9-3.3
                                        C10,17.8,8.8,15,8.8,12c0-0.7,0.3-1.5,0.7-2s1.1-1,1.8-1.1l1.7,3.8l-1.7,2l-0.1,0.1C11.1,15,11,15.3,11,15.6c0,0.3,0,0.6,0.2,0.9
                                        c0.8,1.7,2.6,3.5,4.3,4.3c0.3,0.1,0.6,0.2,0.9,0.2c0.3,0,0.6-0.1,0.9-0.3l0.1-0.1l2-1.7l3.8,1.7C23,21.3,22.6,22,22,22.5z"/>
                                </svg>
                            </i>
                            <span class="jt-typo--09">전화</span>
                        </a><!-- .partner-content__corp-btn -->
                        <?php endif; ?>

                        <?php if( !empty(Utils::get('tm_email', $data)) ) : ?>
                        <a href="mailto:<?php Utils::the_antispambot(Utils::get('tm_email', $data)) ?>" class="partner-content__corp-btn partner-content__corp-email" data-copy="<?php Utils::the_antispambot(Utils::get('tm_email', $data)) ?>" data-tooltip="이메일이 복사되었습니다." data-member="<?php Utils::the('tm_seq', Session::get('member_info', [])); ?>" data-partner="<?php Utils::the('tp_seq', $data); ?>">
                            <i class="jt-guide--icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="33px" height="32px" viewBox="0 0 33 32" enable-background="new 0 0 33 32">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M21.7,9H10.3C8.5,9,7,10.5,7,12.4v8.2c0,1.9,1.5,3.4,3.3,3.4h11.4
                                        c1.8,0,3.3-1.5,3.3-3.4v-8.2C25,10.5,23.5,9,21.7,9z M21.4,11.1L16.8,15c-0.5,0.4-1.1,0.4-1.6,0l-4.6-3.9H21.4z M22.9,20.6
                                        c0,0.7-0.6,1.3-1.3,1.3H10.3c-0.7,0-1.3-0.6-1.3-1.3v-8.1l4.8,4.1c1.2,1.1,3,1.1,4.2,0l4.8-4.1V20.6z"/>
                                </svg>
                            </i>
                            <span class="jt-typo--09">이메일</span>
                        </a><!-- .partner-content__corp-btn -->
                        <?php endif; ?>

                        <a class="partner-content__corp-btn jt-share jt-share--url" href="<?php echo $share_link; ?>" data-tooltip="URL이 복사되었습니다.">
                            <i class="jt-guide--icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" enable-background="new 0 0 32 32" >
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M23.4,9c-1.8-1.8-4.7-1.8-6.4,0l-0.2,0.2l-0.2,0.3c-0.4,0.6-0.2,1.4,0.4,1.8
                                        c0.6,0.4,1.4,0.2,1.8-0.4l0.1-0.2c0.8-0.7,1.9-0.6,2.7,0.1c0.7,0.7,0.7,2,0,2.7l-3.2,3.2l0,0c-0.6,0.6-1.6,0.7-2.4,0.2
                                        c-0.6-0.4-1.4-0.2-1.8,0.4s-0.2,1.4,0.4,1.8c1.7,1.1,4.2,1.1,5.7-0.6l3.2-3.2C25.2,13.6,25.2,10.7,23.4,9z"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.9,21.5l-0.3,0.3c-0.7,0.7-2,0.7-2.7,0c-0.7-0.7-0.7-2,0-2.7l0,0l3.2-3.3
                                        c0.8-0.7,1.7-0.7,2.4-0.2c0.6,0.4,1.4,0.3,1.8-0.3c0.4-0.6,0.3-1.4-0.3-1.8c-1.8-1.4-4.2-1-5.7,0.4l-0.1,0.1L9,17.2
                                        c-1.8,1.8-1.8,4.7,0,6.4c1.8,1.8,4.7,1.8,6.4,0l0.3-0.3c0.5-0.5,0.5-1.3,0-1.8C15.2,21,14.4,21,13.9,21.5z"/>
                                </svg>
                            </i>
                            <span class="jt-typo--09">공유</span>
                        </a><!-- .partner-content__corp-btn -->
                    </div><!-- .partner-content__corp-btns -->
                </div><!-- .partner-content__corp -->

                <div class="partner-content__info">
                    <div class="partner-content__portfolio">
                        <h2 class="single-content__title jt-typo-en--04">설치사례 <span lang="en"><?php Utils::the('portfolio_cnt', $data, 0); ?></span>건</h2>
                            <ul class="partner-content__portfolio-list">
                                <li>
                                    <b class="jt-typo--06">업종</b>
                                    <ul class="jt-category__list">
                                        <?php if (!empty($static_industry)): ?>
                                            <?php foreach ($static_industry as $item): ?>
                                                <li class="jt-typo-en--07" lang="en"><a href="/collab/portfolio/portfolio_custom_list?industry=<?php Utils::the('id', $item); ?>&search=<?php Utils::the_escape('tp_name', $data); ?>"><?php Utils::the('name', $item); ?><sup lang="en"><?php Utils::the('cnt', $item); ?></sup></a></li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li class="jt-typo-en--07" lang="en">-</li>
                                        <?php endif; ?>
                                    </ul><!-- .jt-category__list -->
                                </li>
                                <li>
                                    <b class="jt-typo--06">솔루션</b>
                                    <ul class="jt-category__list">
                                        <?php if (!empty($static_solution)): ?>
                                            <?php foreach ($static_solution as $item): ?>
                                                <li class="jt-typo-en--07" lang="en"><a href="/collab/portfolio/portfolio_custom_list?solution=<?php Utils::the('id', $item); ?>&search=<?php Utils::the_escape('tp_name', $data); ?>"><?php Utils::the_escape('name', $item); ?><sup lang="en"><?php Utils::the('cnt', $item); ?></sup></a></li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li class="jt-typo-en--07" lang="en">-</li>
                                        <?php endif; ?>
                                    </ul><!-- .jt-category__list -->
                                </li>
                                <li>
                                    <b class="jt-typo--06">규모</b>
                                    <ul class="jt-category__list">
                                        <?php if (!empty($static_scale)): ?>
                                            <?php foreach ($static_scale as $item): ?>
                                                <li class="jt-typo-en--07" lang="en"><a href="/collab/portfolio/portfolio_custom_list?business=<?php echo ( Utils::get('name', $item) == '엔터프라이즈' ? 'E' : 'B' ) ?>&search=<?php Utils::the_escape('tp_name', $data); ?>"><?php Utils::the_escape('name', $item); ?><sup lang="en"><?php Utils::the('cnt', $item); ?></sup></a></li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li class="jt-typo-en--07" lang="en">-</li>
                                        <?php endif; ?>
                                    </ul><!-- .jt-category__list -->
                                </li>
                            </ul><!-- .partner-content__portfolio-list -->
                    </div><!-- .partner-content__portfolio -->

                    <div class="partner-content__description">
                        <h2 class="single-content__title jt-typo--04">회사 소개</h2>
                        <div class="jt-editor">
                            <?php Utils::the('tp_content', $data); ?>
                        </div><!-- .jt-editor -->
                        <?php if (!empty(Utils::get('tp_introduction', $data))): ?>
                            <div class="partner-content__attachment">
                                <a href="<?php Utils::the('path', $introduction); ?>" data-seq="<?php Utils::the('tp_seq', $data); ?>" data-download="<?php Utils::the('name', $introduction); ?>" target="_blank">
                                    <span class="jt-typo--06">회사소개서</span>
                                    <i class="jt-guide--icon">
                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 18 18">
                                            <g>
                                                <polygon points="12.5,9.5 11.5,8.5 9.8,10.2 9.8,3 8.2,3 8.2,10.2 6.5,8.5 5.5,9.5 9,13.1"/>
                                                <polygon points="14.2,12 14.2,14.2 3.8,14.2 3.8,12 2.2,12 2.2,15.8 15.8,15.8 15.8,12"/>
                                            </g>
                                        </svg>
                                    </i><!-- .jt-guide--icon -->
                                </a><!-- .jt-share__item -->
                            </div><!-- .partner-content__attachment -->
                        <?php endif; ?>
                    </div><!-- .partner-content__description -->

                    <div class="partner-content__btn">
                        <a href="<?php echo $list_link; ?>" class="jt-btn__basic"><span>목록으로 돌아가기</span></a>
                    </div><!-- .partner-content__btn -->
                </div><!-- .partner-content__info -->

            </div><!-- .wrap-narrow -->
        </div><!-- .partner-content -->

        <?php if (!empty($portfolio)): ?>
            <div class="jt-related">
                <div class="wrap">
                    <div class="jt-related__head">
                        <b class="jt-related__subtitle jt-typo--05">파트너스의 설치사례</b>
                        <h2 class="jt-related__title jt-typo-en--02" lang="en"><?php Utils::the_escape('tp_name', $data); ?></h2>
                    </div><!-- .jt-related__head -->
                    <div class="jt-related__content">
                        <ul class="jt-portfolio__list">
                            <?php foreach ($portfolio as $row): ?>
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
                                            <b class="jt-portfolio__item-customer jt-typo-en--08" lang="en"><?php Utils::the_escape('client', $row); ?></b>
                                            <h3 class="jt-portfolio__item-title jt-typo-en--05" lang="en"><?php Utils::the_escape('title', $row); ?></h3>
                                        </div><!-- .jt-portfolio__item-content -->
                                    </a>
                                </li><!-- .jt-portfolio__item -->
                            <?php endforeach; ?>
                        </ul><!-- .jt-portfolio__list -->

                        <?php echo $portfolio_pagination->loadmore('portfolio_page', '.jt-portfolio__list'); ?>
                    </div><!-- .jt-related__content -->
                </div><!-- .wrap -->
            </div><!-- .jt-related -->
        <?php endif; ?>
    </div><!-- .single__body -->
</div><!-- .single -->

<div class="jt-popup__overlay" id="jt-popup__partner-copy">
    <div class="jt-popup__container">
        <div class="jt-popup__content-container">
            <p class="jt-copy__data jt-typo--05"></p>
            <a href="" class="jt-copy" data-tooltip="">
                <i class="jt-guide--icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="25px" height="24px" viewBox="0 0 25 24" enable-background="new 0 0 25 24">
                        <path d="M18.3,7.7c-0.3-0.3-0.7-0.5-1.1-0.5H10c-0.4,0-0.8,0.2-1.1,0.5S8.4,8.4,8.4,8.8v9.6c0,0.4,0.2,0.8,0.5,1.1S9.6,20,10,20
                            h7.2c0.4,0,0.8-0.2,1.1-0.5s0.5-0.7,0.5-1.1V8.8C18.8,8.4,18.6,8,18.3,7.7z M17.2,18.4H10V8.8h7.2V18.4z"/>
                        <path d="M15.6,4H6.8C6.4,4,6,4.2,5.7,4.5C5.4,4.8,5.2,5.2,5.2,5.6v11.2h1.6V5.6h8.8V4z"/>
                    </svg>
                </i>
                <span class="jt-typo--07">복사하기</span>
            </a><!-- .jt-copy -->
        </div><!-- .jt-popup__content-container -->
        <div class="jt-popup__btn-wrap">
            <button class="jt-popup__action jt-popup__action--close"><span class="jt-typo--06">닫기</span></button>
        </div><!-- .jt-popup__btn-wrap -->
    </div><!-- .jt-popup__container -->
</div><!-- .jt-popup__overlay -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
