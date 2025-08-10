<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$data = array();
$pagination = new Pagination();

try {
    $page = Utils::get_page($_GET);
    $rpp = 12;
    list($data, $total_count) = Container::instance()->resolve(EventService::class)->search(
        array(
            'search' => Utils::get('search', $_GET),
            'show'   => 'Y',
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp);
} catch (Exception $e) {
    $data = array();
    $pagination = new Pagination();

    if (Utils::is_jt()) {
        Utils::console($e, 'ERROR');
    }
}
$og_title = '이벤트 | 하이디플';
$site_title = '이벤트 | 하이디플';
$og_description = '하이디플에서 진행중인 이벤트를 확인하시고 다양한 경품 받아가세요.';
$site_description = '하이디플에서 진행중인 이벤트를 확인하시고 다양한 경품 받아가세요.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>

<div class="article event">
    <div class="article__header">
        <div class="wrap">
            <h1 class="article__title jt-typo--01">이벤트<sup lang="en" class="jt-typo-en--05" data-count="<?php echo $pagination->totalCount; ?>"></sup></h1>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="event article-section">
            <div class="wrap">
                <div class="event__content">
                    <div class="jt-filter jt-filter--empty">
                        <form class="jt-search" action="<?php echo $_SERVER[ "PHP_SELF" ]; ?>">
                            <div class="jt-search__bundle">
                                <div class="jt-search__field">
                                    <input id="jt-search__input" class="jt-search__input jt-typo--07" name="search" type="text" value="<?php $pagination->the_param('search'); ?>" />
                                    <label for="jt-search__input" class="jt-search__label jt-typo--07">찾으시는 이벤트를 검색해 보세요.</label>
                                </div><!-- .jt-search__field -->

                                <button type="submit" class="jt-search__submit">
                                    <span class="sr-only">검색</span>
                                    <i class="jt-guide--icon">
                                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.5 17.5C14.0899 17.5 17 14.5899 17 11C17 7.41015 14.0899 4.5 10.5 4.5C6.91015 4.5 4 7.41015 4 11C4 14.5899 6.91015 17.5 10.5 17.5Z" stroke="#aaa" stroke-width="2" stroke-miterlimit="10" />
                                            <path d="M15 15.0166L20.5 20" stroke="#aaa" stroke-width="2" stroke-miterlimit="10" />
                                        </svg>
                                    </i><!-- .jt-guide--icon -->
                                </button><!-- .jt-search__submit -->

                                <button type="button" class="jt-search__reset">
                                    <span class="sr-only">검색 초기화</span>
                                    <i class="jt-guide--icon">
                                        <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 24 24" xml:space="preserve">
                                            <path d="M12,3c-5,0-9,4-9,9s4,9,9,9s9-4,9-9S17,3,12,3z M16.3,14.9l-1.4,1.4L12,13.4l-2.8,2.8l-1.4-1.4l2.8-2.8L7.8,9.2l1.4-1.4
                                            l2.8,2.8l2.8-2.8l1.4,1.4L13.4,12L16.3,14.9z"/>
                                        </svg>
                                    </i><!-- .jt-guide--icon -->
                                </button><!-- .jt-search__reset -->
                            </div><!-- .jt-search__bundle -->
                        </form><!-- .jt-search -->
                    </div><!-- .jt-filter -->

                    <?php if (!empty($data)): ?>
                        <div class="event__list">
                            <ul class="jt-event__list">
                                <?php foreach ($data as $row): Utils::console( strtolower(Utils::get('te_content', $row)) ) ?>
                                    <?php
                                    $view_link = '/collab/event/event_view' . $pagination->get_querystring('?', array('seq' => Utils::get('te_seq', $row)));
                                    $current = date('Y-m-d');
                                    $dates = array();

                                    if (Utils::get_date('te_sdate', $row, 'Y-m-d', false)) {
                                        $dates['start'] = Utils::get_date('te_sdate', $row, 'Y-m-d');
                                    }

                                    if (Utils::get_date('te_edate', $row, 'Y-m-d', false)) {
                                        $dates['end'] = Utils::get_date('te_edate', $row, 'Y-m-d');
                                    }
                                    ?>

                                    <li class="jt-event__item">
                                        <a href="<?php echo $view_link; ?>">
                                            <div class="jt-event__item-thumb">
                                                <figure class="jt-lazyload">
                                                    <span class="jt-lazyload__color-preview"></span>
                                                    <img data-unveil="<?php Utils::the_image(Utils::get('te_thumbnail', $row), 'event_thumbnail'); ?>" src="/@resource/images/layout/blank.gif" alt="">
                                                    <noscript><img src="<?php Utils::the_image(Utils::get('te_thumbnail', $row), 'event_thumbnail'); ?>" alt=""></noscript>
                                                </figure>

                                                <?php if ($current >= $dates['start'] && $current <= $dates['end']): ?>
                                                    <div class="jt-event__item-state open">
                                                        <span class="jt-typo--06">진행중</span>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="jt-event__item-state close">
                                                        <span class="jt-typo--06">종료</span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="jt-event__item-content">
                                                <h2 lang="en" class="jt-event__item-title jt-typo-en--05">
                                                    <?php Utils::the_highlight('te_title', $row, $pagination->get_param('search')); ?>
                                                </h2>
                                                <b lang="en" class="jt-event__item-date jt-typo-en--09">
                                                    <?php echo implode(' ~ ', $dates); ?>
                                                </b>
                                            </div>
                                        </a>
                                    </li><!-- .jt-event__item -->
                                <?php endforeach; ?>
                            </ul><!-- .jt-event__list -->
                        </div><!-- .event__list -->

                        <?php echo $pagination->pagination( Utils::is_mobile() ? 3 : 5 ); ?>
                    <?php else: ?>
                        <div class="jt-nothing__wrap">
                            <div class="jt-nothing">
                                <div class="jt-nothing__icon">
                                    <figure class="jt-lazyload">
                                        <span class="jt-lazyload__color-preview"></span>
                                        <img width="64" height="64" data-unveil="/@resource/images/icon/jt-icon/jt-nothing.svg" src="/@resource/images/layout/blank.gif" alt="">
                                        <noscript><img src="/@resource/images/icon/jt-icon/jt-nothing.svg" alt=""></noscript>
                                    </figure>
                                </div>
                                <p class="jt-typo--07">일치하는 결과가 없습니다. <br />검색어를 재설정해 주시기 바랍니다.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div><!-- .event__content -->
            </div><!-- .wrap -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->


<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
