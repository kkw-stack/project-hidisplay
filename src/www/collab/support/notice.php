<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$data = [];
$pagination = new Pagination();

try {
    $page = Utils::get_page($_GET);
    $rpp = 8;
    [$data, $total_count] = Container::instance()->resolve(NoticeService::class)->search(
        [
            'search' => Utils::get('search', $_GET),
            'show'   => 'Y',
        ],
        [($page - 1) * $rpp, $rpp]
    );
    $pagination = new Pagination($total_count, $page, $rpp, $_GET);
} catch (Exception $e) {
    $data = [];
    $pagination = new Pagination();

    if (Utils::is_jt()) {
        Utils::console($e, 'ERROR');
    }
}

$og_title = '공지사항 | WEDISPLAY';
$site_title = '공지사항 | WEDISPLAY';
$og_description = 'WEDISPLAY 공지사항입니다.';
$site_description = 'WEDISPLAY 공지사항입니다.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>

<div class="article notice">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">공지사항<sup lang="en" class="jt-typo-en--05"
                                                            data-count="<?php echo number_format($pagination->totalCount); ?>"></sup>
            </h1>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="notice article-section">
            <div class="wrap-narrow">
                <div class="notice__content">
                    <div class="jt-filter jt-filter--empty">
                        <form class="jt-search">
                            <div class="jt-search__bundle">
                                <div class="jt-search__field">
                                    <input id="jt-search__input" class="jt-search__input jt-typo--07" name="search"
                                           value="<?php $pagination->the_param('search'); ?>" type="text">
                                    <label for="jt-search__input" class="jt-search__label jt-typo--07">찾으시는 공지사항을 검색해
                                        보세요.</label>
                                </div><!-- .jt-search__field -->

                                <button type="submit" class="jt-search__submit">
                                    <span class="sr-only">검색</span>
                                    <i class="jt-guide--icon">
                                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M10.5 17.5C14.0899 17.5 17 14.5899 17 11C17 7.41015 14.0899 4.5 10.5 4.5C6.91015 4.5 4 7.41015 4 11C4 14.5899 6.91015 17.5 10.5 17.5Z"
                                                stroke="#aaa" stroke-width="2" stroke-miterlimit="10"/>
                                            <path d="M15 15.0166L20.5 20" stroke="#aaa" stroke-width="2"
                                                  stroke-miterlimit="10"/>
                                        </svg>
                                    </i><!-- .jt-guide--icon -->
                                </button><!-- .jt-search__submit -->

                                <button type="button" class="jt-search__reset">
                                    <span class="sr-only">검색 초기화</span>
                                    <i class="jt-guide--icon">
                                        <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 24 24" xml:space="preserve">
                                            <path d="M12,3c-5,0-9,4-9,9s4,9,9,9s9-4,9-9S17,3,12,3z M16.3,14.9l-1.4,1.4L12,13.4l-2.8,2.8l-1.4-1.4l2.8-2.8L7.8,9.2l1.4-1.4 l2.8,2.8l2.8-2.8l1.4,1.4L13.4,12L16.3,14.9z"></path>
                                        </svg>
                                    </i><!-- .jt-guide--icon -->
                                </button><!-- .jt-search__reset -->
                            </div><!-- .jt-search__bundle -->
                        </form><!-- .jt-search -->
                    </div><!-- .jt-filter -->

                    <?php if (!empty($data)): ?>
                        <div class="notice__list">
                            <ul class="jt-notice__list">
                                <?php foreach ($data as $row): ?>
                                    <?php
                                    $view_link = '/collab/support/notice_view' . $pagination->get_querystring('?', ['seq' => Utils::get('id', $row)]);
                                    $row['escaped_content'] = strip_tags(Utils::get('content', $row));
                                    ?>
                                    <li class="jt-notice__item">
                                        <a href="<?php echo $view_link; ?>">
                                            <h2 lang="en" class="jt-notice__item-title jt-typo-en--05">
                                                <?php Utils::the_escape_highlight('title', $row, $pagination->get_param('search')); ?>
                                            </h2>
                                            <p lang="en" class="jt-notice__item-desc jt-typo-en--07">
                                                <?php Utils::the_highlight('escaped_content', $row, $pagination->get_param('search')); ?>
                                            </p>
                                            <span lang="en" class="jt-notice__item-date jt-typo-en--09">
                                                <?php Utils::the_date('regdate', $row, 'Y-m-d'); ?>
                                            </span>
                                        </a>
                                    </li><!-- .jt-notice__item -->
                                <?php endforeach; ?>
                            </ul><!-- .jt-notice__list -->
                        </div><!-- .notice__list -->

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
                                <p class="jt-typo--07">일치하는 결과가 없습니다. <br/>검색어를 재설정해 주시기 바랍니다.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div><!-- .notice__content -->
            </div><!-- .wrap -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->


<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
