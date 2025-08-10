<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

try {
    $page = Utils::get_page($_GET);
    $rpp = 20;

    list($data, $total_count) = Container::instance()->resolve(PartService::class)->search(
        array(
            'search'   => Utils::get('search', $_GET),
            'type'     => Utils::get('type', $_GET),
            'sort'     => Utils::get('sort', $_GET),
            'view'     => 'front',
        ),
        array(($page - 1) * $rpp, $rpp)
    );

    $pagination = new Pagination($total_count, $page, $rpp);
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::console($e, 'ERROR');
    }

    $data = array();
    $pagination = new Pagination();
}

$og_title = '부품업체 | 하이디플';
$site_title = '부품업체 | 하이디플';
$og_description = '하이디플의 부품업체를 확인해 보세요.';
$site_description = '하이디플의 부품업체를 확인해 보세요.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article article--parts">
    <div class="article__header">
        <div class="wrap">
            <h1 class="article__title jt-typo--01">
                <?php echo $filter_title; ?> 부품업체<sup lang="en" class="jt-typo-en--05" data-count="<?php echo $pagination->totalCount; ?>"></sup>
            </h1>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="parts article-section">
            <div class="wrap">
                <div class="parts_content">
                    <div class="parts__search">
                    <?php $pagination->search(
                            array(
                                'sort'               => array(
                                    'detail' => '등록 부품 많은 순',
                                    'recent'    => '최신순',
                                ),
                                'default_sort'       => 'detail',
                                'use_field'          => true,
                                'use_solution'       => false,
                                'use_industry'       => false,
                                'solution_keyword'   => false,
                                'filter'             => false,
                                'search_placeholder' => '찾으시는 부품업체를 검색해보세요.',
                            )
                        ); ?>
                    </div><!-- .parts_search -->

                    <?php if (!empty($data)): ?>
                        <div class="parts__list">
                            <ul class="jt-parts__list">
                                <?php foreach ($data as $row): ?>
                                    <?php
                                    $view_link = '/collab/parts/parts_view' . $pagination->get_querystring('?', ['seq' => Utils::get('tp_seq', $row)]);
                                    $highlight_name = Utils::get('tp_name', $row);

                                    if ($pagination->get_param('search')) {
                                        $highlight_name = str_replace($pagination->get_param('search'), "<span class=\"jt-search--highlight\">{$pagination->get_param('search')}</span>", $highlight_name);
                                    }
                                    ?>

                                    <li class="jt-parts__item">
                                        <a href="<?php echo $view_link; ?>" class="jt-parts__link">
                                            <div class="jt-parts__item-logo">
                                                <figure class="jt-lazyload">
                                                    <span class="jt-lazyload__color-preview"></span>
                                                    <img width="164" height="50"
                                                         data-unveil="<?php Utils::the_image(Utils::get('tp_logo', $row), 'partner_thumbnail'); ?>"
                                                         src="/@resource/images/layout/blank.gif" alt="">
                                                    <noscript><img
                                                            src="<?php Utils::the_image(Utils::get('tp_logo', $row), 'partner_thumbnail'); ?>"
                                                            alt=""></noscript>
                                                </figure>
                                            </div>

                                            <div class="jt-parts__item-content">
                                                <h2 class="jt-parts__item-title jt-typo-en--05" lang="en"><?php echo $highlight_name; ?></h2>
                                                <b class="jt-parts__item-count jt-typo-en--08" lang="en">등록부품 (<span lang="en"><?php Utils::the('parts_detail_cnt', $row, 0); ?></span>)</b>
                                                <div class="jt-parts__item-category">
                                                    <ul class="jt-parts__item-category-list">
                                                        <li>
                                                            <span class="jt-category__item-type jt-category__item-type--06 jt-typo-en--10 " lang="en">
                                                                <?php echo StatusLabel::get('parts_type', Utils::get('tp_type', $row))?>
                                                            </span>
                                                        </li>
                                                    </ul>
                                                </div><!-- .jt-parts__item-category -->
                                            </div><!-- .jt-parts__item-content -->
                                        </a>
                                    </li><!-- .jt-parts__item -->
                                <?php endforeach; ?>
                            </ul>
                        </div><!-- .parts__list -->

                        <?php echo $pagination->pagination(Utils::is_mobile() ? 3 : 5); ?>

                    <?php else: ?>
                        <div class="jt-nothing__wrap">
                            <div class="jt-nothing">
                                <div class="jt-nothing__icon">
                                    <figure class="jt-lazyload">
                                        <span class="jt-lazyload__color-preview"></span>
                                        <img width="64" height="64"
                                             data-unveil="/@resource/images/icon/jt-icon/jt-nothing.svg"
                                             src="/@resource/images/layout/blank.gif" alt="">
                                        <noscript><img src="/@resource/images/icon/jt-icon/jt-nothing.svg" alt="">
                                        </noscript>
                                    </figure>
                                </div>
                                <p class="jt-typo--07">일치하는 결과가 없습니다. <br/>필터와 검색어를 재설정해 주시기 바랍니다.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div><!-- .parts_content -->
            </div><!-- .wrap -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article.article--parts -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>
</html>
