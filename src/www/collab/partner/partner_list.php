<?php
$data = [];
$pagination = new Pagination();
$current_solution = [];

try {
    $page = Utils::get_page($_GET);
    $rpp = 20;
    [$data, $total_count] = Container::instance()->resolve(PartnerService::class)->search(
        [
            'show'     => 'Y',
            'search'   => Utils::get('search', $_GET),
            'solution' => Utils::get('solution', $_GET),
            'scale'    => Utils::get('business', $_GET),
            'sort'     => Utils::get('sort', $_GET, 'portfolio'),
        ],
        [($page - 1) * $rpp, $rpp]
    );
    $pagination = new Pagination($total_count, $page, $rpp);
    $solutions = Container::instance()->resolve(CategoryService::class)->search('S');

    if (Utils::get('solution', $pagination->params) && !empty($solutions)) {
        $chk_current = array_search(Utils::get('solution', $pagination->params), array_column($solutions, 'id'));

        if (array_key_exists($chk_current, $solutions)) {
            $current_solution = Utils::get($chk_current, $solutions, 'name');
        }
    }

    if (array_search($pagination->get_param('solution'), array_column($solutions, 'id'))) {
        $current_solution = Utils::get(array_search($pagination->get_param('solution'), array_column($solutions, 'id')), $solutions, []);
    }
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::console($e, 'ERROR');
    }

    $data = [];
    $pagination = new Pagination();
    $current_solution = [];
}

$filter_title = '';
if (!empty($current_industry)) {
    $filter_title .= Utils::get('name', $current_industry, '') . ' ';
}

if (!empty($current_solution)) {
    $filter_title .= Utils::get('name', $current_solution, '') . ' ';
}

if (!empty($pagination->get_param('search'))) {
    $filter_title .= "({$pagination->get_param('search')}) ";
}

$og_title = $filter_title . '파트너스 | 하이디플';
$site_title = $filter_title . '파트너스 | 하이디플';
$og_description = '하이디플와 함께하는 파트너사를 소개드립니다. 원하시는 파트너사에 견적상담 부터 계약, 설치 까지 진행할 수 있습니다.';
$site_description = '하이디플와 함께하는 파트너사를 소개드립니다. 원하시는 파트너사에 견적상담 부터 계약, 설치 까지 진행할 수 있습니다.';

if ($filter_title) {
    $og_description = '하이디플의 ' . $filter_title . '솔루션의 설치사례가 있는 파트너스입니다.';
    $site_description = '하이디플의 ' . $filter_title . '솔루션의 설치사례가 있는 파트너스입니다.';
}

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>

<div class="article partner">
    <div class="article__header">
        <div class="wrap">
            <h1 class="article__title jt-typo--01">
                <?php echo $filter_title; ?> 파트너스<sup lang="en" class="jt-typo-en--05" data-count="<?php echo $pagination->totalCount; ?>"></sup>
            </h1>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="partner article-section">
            <div class="wrap">
                <div class="partner__content">
                    <div class="partner__search">
                        <?php $pagination->search(
                            [
                                'sort'               => [
                                    'portfolio' => '설치사례 많은 순',
                                    'recent'    => '최신순',
                                ],
                                'default_sort'       => 'portfolio',
                                'use_field'          => false,
                                'use_solution'       => true,
                                'use_industry'       => false,
                                'solution_keyword'   => true,
                                'filter'             => [
                                    'page'   => '',
                                    'key'   => '',
                                    'label' => '',
                                    'value' => '',
                                ],
                                'search_placeholder' => '파트너스를 검색해보세요.',
                            ]
                        ); ?>
                    </div>

                    <?php if (!empty($data)): ?>
                        <div class="partner__list">
                            <ul class="jt-partner__list">
                                <?php foreach ($data as $row): ?>
                                    <?php
                                    $view_link = '/collab/partner/partner_view' . $pagination->get_querystring('?', ['seq' => Utils::get('tp_seq', $row)]);
                                    $statics = Container::instance()->resolve(PortfolioService::class)->get_count_of_solution(Utils::get('tp_seq', $row));
                                    $highlight_name = Utils::get('tp_name', $row);

                                    /*
                                    if ($pagination->get_param('search')) {
                                        $highlight_name = str_replace($pagination->get_param('search'), "<span class=\"jt-search--highlight\">{$pagination->get_param('search')}</span>", $highlight_name);
                                    }
                                    */

                                    // 필터된 솔루션 데이터를 최상단으로 이동
                                    if (in_array(Utils::get('id', $current_solution), array_column($statics, 'id'))) {
                                        $filtered_idx = array_search(Utils::get('id', $current_solution), array_column($statics, 'id'));

                                        if ($filtered_idx > 0) {
                                            $filtered_item = Utils::get($filtered_idx, $statics);
                                            unset($statics[$filtered_idx]);
                                            $statics = array_merge([$filtered_item], $statics);
                                        }
                                    }

                                    $show_statics = 0;
                                    ?>
                                    <li class="jt-partner__item">
                                        <a href="<?php echo $view_link; ?>">
                                            <div class="jt-partner__item-logo">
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
                                            <div class="jt-partner__item-content">
                                                <h2 class="jt-partner__item-title jt-typo-en--05" lang="en">
                                                    <?php //echo $highlight_name; ?>
                                                    <?php Utils::the_escape_highlight('tp_name', $row, $pagination->get_param('search')); ?>
                                                </h2>
                                                <b class="jt-partner__item-count jt-typo-en--08" lang="en">설치사례 <span
                                                        lang="en"><?php Utils::the('portfolio_cnt', $row, 0); ?></span>건</b>
                                                <div class="jt-partner__item-category">
                                                    <ul class="jt-partner__item-category-list">
                                                        <?php if (!empty($statics)): ?>
                                                            <?php foreach ($statics as $item): ?>
                                                                <?php if (Utils::get('cnt', $item, 0) > 2 || Utils::get('id', $item) == Utils::get('id', $current_solution, 0)): ?>
                                                                    <?php
                                                                    $show_statics++;
                                                                    $tmp_name = Utils::get('name', $item);
                                                                    $solution_filtered_class = '';

                                                                    /*
                                                                    if ($pagination->get_param('search')) {
                                                                        $tmp_name = str_replace($pagination->get_param('search'), '<span class="jt-search--highlight">' . $pagination->get_param('search') . '</span>', $tmp_name);
                                                                    }
                                                                    */

                                                                    if ($pagination->get_param('solution')) {
                                                                        $solution_filtered_class = ($pagination->get_param('solution') == Utils::get('id', $item) ? 'jt-category--highlight' : 'jt-category--disabled');
                                                                    }
                                                                    ?>
                                                                    <li>
                                                                        <span
                                                                            class="jt-category__item-type jt-category__item-type--06 jt-typo-en--10 <?php echo $solution_filtered_class; ?>"
                                                                            lang="en">
                                                                            <?php //echo $tmp_name; ?>
                                                                            <?php Utils::the_escape_highlight('name', $item, $pagination->get_param('search')); ?>
                                                                            <span lang="en"><?php Utils::the('cnt', $item); ?></span>
                                                                        </span>
                                                                    </li>
                                                                <?php endif; ?>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </a>
                                    </li><!-- .jt-partner__item -->
                                <?php endforeach; ?>
                            </ul>
                        </div>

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
                </div>
            </div>
        </div>
    </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
    jQuery(function ($) {
        $('form.frm_search .jt-sort__btn[data-sort]').on('click', function () {
            var $this = $(this);
            var $form = $this.closest('form.frm_search');

            $('[name="sort"]', $form).val($this.data('sort')).trigger('change');

            return false;
        });

        $('form.frm_search').on('change', '[name="business"], [name="solution"], [name="sort"]', function () {
            console.log(this);
            $(this).closest('form.frm_search').submit();
        });

        $('a.jt-sticky__category-item[data-solution]').on('click', function () {
            var $this = $(this);
            var $form = $this.closest('form.frm_search');

            $('[name="solution"]', $form).val($this.data('solution')).trigger('change');

            return false;
        });
    });
</script>
</body>

</html>
