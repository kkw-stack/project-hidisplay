<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$data = array();
$pagination = new Pagination();

try {
    $page = Utils::get_page($_GET);
    $rpp = 7;
    list($data, $total_count) = Container::instance()->resolve(FaqService::class)->search(
        array(
            'type'   => Utils::get('search_type', $_GET),
            'search' => Utils::get('search', $_GET),
            'show'   => 'Y',
        ),
        array(($page - 1) * $rpp, $rpp)
    );
    $pagination = new Pagination($total_count, $page, $rpp, $_GET);
} catch (Exception $e) {
    $data = array();
    $pagination = new Pagination();

    if (Utils::is_jt()) {
        Utils::console($e, 'ERROR');
    }
}

$og_title = 'FAQ | 하이디플';
$site_title = 'FAQ | 하이디플';
$og_description = '하이디플에 자주 묻는 질문으로 찾으시는 질문의 답변을 확인해 보세요.';
$site_description = '하이디플에 자주 묻는 질문으로 찾으시는 질문의 답변을 확인해 보세요.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>

<div class="article faq">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 lang="en" class="article__title jt-typo--01">FAQ<sup lang="en" class="jt-typo-en--05"></sup></h1>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="faq article-section">
            <div class="wrap-narrow">
                <div class="faq__content">
                    <div class="jt-filter">
                        <form id="form_process" action="<?php echo $_SERVER[ "PHP_SELF" ]; ?>">
                            <div class="jt-category">
                                <div class="jt-selectric__wrap" data-select="전체">
                                    <select name="search_type" class="jt-selectric">
                                        <option value="" hidden>전체</option>
                                        <?php foreach (StatusLabel::get('faq_type') as $key => $item): ?>
                                            <option value="<?php echo $key; ?>" <?php Utils::selected($pagination->get_param('search_type'), $key); ?>><?php echo $item; ?></option>
                                        <?php endforeach; ?>
                                    </select><!-- .jt-selectric -->
                                </div><!-- .jt-selectric__wrap -->
                            </div><!-- .jt-category -->

                            <div class="jt-search">
                                <div class="jt-search__bundle">
                                    <div class="jt-search__field">
                                        <input type="text" id="jt-search__input" class="jt-search__input jt-typo--07" name="search" value="<?php echo $pagination->get_param('search'); ?>" />
                                        <label for="jt-search__input" class="jt-search__label jt-typo--07">궁금한 내용을 검색해 보세요.</label>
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
                            </div><!-- .jt-search -->
                        </form>
                    </div><!-- .jt-filter -->
                    <?php if (!empty($data)): ?>
                        <div class="jt-accordion">
                            <?php foreach ($data as $row): ?>
                                <div class="jt-accordion__title">
                                    <div class="jt-accordion__state"><span class="sr-only">질문</span></div>
                                    <div class="jt-accordion__questions">
                                        <p class="jt-typo-en--05" lang="en">
                                            <?php Utils::the_escape_highlight('question', $row, $pagination->get_param('search')); ?>
                                        </p>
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
                                            <?php Utils::the_highlight('answer', $row, $pagination->get_param('search')); ?>
                                        </div>
                                    </div><!-- .jt-accordion__content_inner -->
                                </div><!-- .jt-accordion__content -->
                            <?php endforeach; ?>
                        </div><!-- .jt-accordion -->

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
                </div><!-- .faq__content -->
            </div><!-- .wrap -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
    var $form = $('#form_process');

    $form.on('change', '[name="search_type"]', function () {
        $form.trigger('submit');
    });
</script>

</body>

</html>
