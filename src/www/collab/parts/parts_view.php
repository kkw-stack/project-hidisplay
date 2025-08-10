<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$list_link = '/collab/parts/parts_list' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

try {
    $data = Container::instance()->resolve(PartService::class)->get_data(Utils::get('seq', $_GET));

    if (!Utils::get('tp_seq', $data) || Utils::get('tp_show', $data) != 'Y') {
        Utils::page_move('/collab/parts/parts_list', '사라진 부품업체입니다.');
    }

    $parts_detail = Container::instance()->resolve(PartDetailService::class)->get_data(Utils::get('tp_seq', $data));

    $list_link = '/collab/parts/parts_list' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));
    $share_link = Container::instance()->resolve(Config::class)->get('domain') . '/collab/parts/parts_view?seq=' . Utils::get('tp_seq', $data);

    $parts_detail_page = Utils::get_page($_GET, 'parts_detail_page');
    $parts_detail_page_rpp = Utils::is_mobile() ? 6 : 12;
    list($parts_detail, $parts_detail_total_cnt) = Container::instance()->resolve(PartDetailService::class)->search(
        array(
            'tp_seq' => Utils::get('tp_seq', $data),
        ),
        array(($parts_detail_page - 1) * $parts_detail_page_rpp, $parts_detail_page_rpp)
    );
    $parts_detail_pagination = new Pagination($parts_detail_total_cnt, $parts_detail_page, $parts_detail_page_rpp);
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::pre($e, 'ERROR');
        exit;
    }

    Utils::page_move($list_link, $e->getMessage());
}

$og_title = Utils::get('tp_name', $data) . ' | 하이디플';
$site_title = Utils::get('tp_name', $data) . ' | 하이디플';
$og_description = strip_tags(Utils::get('tp_content', $data));
$site_description = strip_tags(Utils::get('tp_content', $data));
$og_image = Utils::get('tp_thumbnail', $data);

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="single parts">
    <div class="single__header">
        <div class="wrap-narrow">
            <h1 class="single__title jt-typo-en--02" lang="en"><?php Utils::the('tp_name', $data); ?></h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .single__header -->

    <div class="single__body">
        <div class="partner-content single-content">
            <div class="wrap-narrow">

                <div class="partner-content__corp">
                    <div class="partner-content__corp-logo">
                        <figure class="jt-lazyload">
                            <span class="jt-lazyload__color-preview"></span>
                            <img width="164" height="50" data-unveil="<?php Utils::the_image(Utils::get('tp_logo', $data), 'parts_thumbnail'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                            <noscript><img src="<?php Utils::the_image(Utils::get('tp_logo', $data), 'parts_thumbnail'); ?>" alt=""></noscript>
                        </figure><!-- .jt-lazyload -->
                    </div><!-- .partner-content__corp-logo -->
                    <ul class="partner-content__corp-list">
                        <li>
                            <b class="jt-typo--08">위치</b>
                            <p class="jt-typo-en--09" lang="en">
                                <?php Utils::the('tp_address', $data); ?>
                                <br />
                                <?php Utils::the('tp_address_sub', $data); ?>
                            </p>
                        </li>
                        <li>
                            <b class="jt-typo--08">대표자</b>
                            <p class="jt-typo-en--09" lang="en"><?php Utils::the('tp_ceo', $data); ?></p>
                        </li>
                        <li>
                            <b class="jt-typo--08">연락처</b>
                            <p class="jt-typo-en--09" lang="en"><?php Utils::the('tp_phone', $data); ?></p>
                        </li>
                        <li>
                            <b class="jt-typo--08">이메일</b>
                            <p class="jt-typo-en--09" lang="en">
                                <a href="mailto:<?php Utils::the_antispambot(Utils::get('tp_email', $data)); ?>">
                                    <span><?php echo (implode('<br />&#64;', explode('&#64;', Utils::get_antispambot(Utils::get('tp_email', $data))))); ?></span>
                                </a>
                            </p>
                        </li>
                    </ul><!-- .partner-content__corp-list -->
                    <div class="partner-content__corp-share">
                        <div class="jt-share jt-share--small">
                            <span class="jt-typo--09">공유하기</span>
                            <a class="jt-share__item jt-share--url" target="_blank" rel="noopener" href="<?php echo $share_link; ?>" data-tooltip="URL이 복사되었습니다.">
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
                    </div><!-- .partner-content__corp-share -->
                </div><!-- .partner-content__corp -->

                <div class="partner-content__info">
                    <div class="partner-content__portfolio">
                        <h2 class="single-content__title jt-typo-en--04">등록 부품 <?php echo $parts_detail_total_cnt; ?>건</h2>
                        <ul class="partner-content__portfolio-list">
                            <li>
                                <b class="jt-typo--06">분야</b>
                                <ul class="jt-category__list">
                                    <li class="jt-typo-en--07" lang="en"><?php echo StatusLabel::get('parts_type', Utils::get('tp_type', $data))?></li>
                                </ul><!-- .jt-category__list -->
                            </li>
                        </ul><!-- .partner-content__portfolio-list -->
                    </div><!-- .partner-content__portfolio -->

                    <div class="partner-content__description">
                        <h2 class="single-content__title jt-typo--04">회사 소개</h2>
                        <div class="jt-editor">
                            <?php Utils::the('tp_content', $data); ?>
                        </div>
                    </div><!-- .partner-content__description -->

                    <div class="partner-content__btn">
                        <a href="<?php echo $list_link; ?>" class="jt-btn__basic"><span>목록으로 돌아가기</span></a>
                    </div>
                </div><!-- .partner-content__info -->
            </div><!-- .wrap-narrow -->
        </div><!-- .partner-content.single-content -->

        <?php if(!empty($parts_detail)):?>
        <div class="jt-related">
            <div class="wrap">
                <div class="jt-related__head">
                    <h2 class="jt-related__title jt-typo-en--02" lang="en">제품 정보</h2>
                </div><!-- .jt-related__head -->
                <div class="jt-related__content">
                    <ul class="jt-portfolio__list">
                        <?php foreach ($parts_detail as $item): ?>
                            <li class="jt-portfolio__item">
                                    <div class="jt-portfolio__item-thumb">
                                        <figure class="jt-lazyload">
                                            <span class="jt-lazyload__color-preview"></span>
                                            <?php if (!empty(Utils::get('tpi_image', $item))): ?>
                                                <img width="348" height="261" data-unveil="<?php Utils::the_image(Utils::get('tpi_image', $item), 'parts_detail_thumbnail'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                                <noscript><img src="<?php Utils::the_image(Utils::get('tpi_image', $item), 'parts_detail_thumbnail'); ?>" alt=""></noscript>
                                            <?php else: ?>
                                                <img width="348" height="261" data-unveil="/@resource/images/sub/parts-no-image.jpg" src="/@resource/images/layout/blank.gif" alt="">
                                                <noscript><img src="/@resource/images/sub/parts-no-image.jpg" alt=""></noscript>
                                            <?php endif; ?>
                                        </figure><!-- .jt-lazyload -->
                                    </div><!-- .jt-portfolio__item-thumb -->
                                    <div class="jt-portfolio__item-content">
                                        <b class="jt-portfolio__item-customer jt-typo-en--08" lang="en"><?php Utils::the('tpi_category', $item); ?></b>
                                        <h3 class="jt-portfolio__item-title jt-typo-en--05" lang="en"><?php Utils::the('tpi_title', $item); ?></h3>
                                    </div><!-- .jt-portfolio__item-content -->
                            </li><!-- .jt-portfolio__item -->
                        <?php endforeach; ?>
                    </ul><!-- .jt-portfolio__list -->

                    <?php echo $parts_detail_pagination->loadmore('parts_detail_page', '.jt-portfolio__list'); ?>
                </div><!-- .jt-related__content -->
            </div><!-- .wrap -->
        </div><!-- .jt-related -->
        <?php endif; ?>

    </div><!-- .single__body -->
</div><!-- .single.parts -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>
</html>
