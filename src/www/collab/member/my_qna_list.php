<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

if (!Session::get('tm_seq')) {
    Utils::page_move('/collab/memeber/login', '로그인을 해주세요.');
}

$data = array();
$pagination = new Pagination();

try {
    $page = Utils::get_page($_GET);
    $rpp = 8;

    list($data, $total_count) = Container::instance()->resolve(QnaService::class)->search(
        array(
            'author' => Session::get('tm_seq'),
            'status' => Utils::get('status', $_GET),
            'secret'    => 'Y',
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

if (Utils::get('tm_type', Session::get('member_info', [])) == 'P') {
    $mypage_link = '/collab/member/partner_mypage';
} else {
    $mypage_link = '/collab/member/customer_mypage';
}

$qna_link = '/collab/support/qna';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article article--my-qna">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">내 문의 리스트<sup lang="en" class="jt-typo-en--05" data-count="<?php echo number_format($pagination->totalCount); ?>"></sup></h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="myconsult article-section">
            <div class="wrap-narrow">
                <div class="myconsult__content">
                    <a class="back-to-list-btn jt-typo--07" href="<?php echo $mypage_link; ?>">
                        <i class="jt-guide--icon">
                            <svg width="7" height="10" viewBox="0 0 7 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 9L2 4.94937L6 1" stroke="#111111" stroke-width="2" stroke-miterlimit="10"/>
                            </svg>
                        </i><!-- .jt-guide--icon -->
                        <span>MY PAGE 돌아가기</span>
                    </a>

                    <div class="jt-filter">
                        <form id="form_process" method="get">
                            <div class="jt-category">
                                <div class="jt-selectric__wrap" data-select="전체">
                                    <select name="status" class="jt-selectric">
                                        <option value="" hidden <?php Utils::selected($pagination->get_param('status'), ''); ?>>전체</option>
                                        <option value="new" hidden <?php Utils::selected($pagination->get_param('status'), 'new'); ?>>답변대기</option>
                                        <option value="complete" hidden <?php Utils::selected($pagination->get_param('status'), 'complete'); ?>>답변완료</option>
                                    </select><!-- .jt-selectric -->
                                </div><!-- .jt-selectric__wrap -->
                            </div><!-- .jt-category -->
                        </form>
                    </div><!-- .jt-filter -->

                    <?php if (!empty($data)): ?>
                        <div class="jt-accordion myconsult__accordion">
                            <?php foreach ($data as $row): ?>
                                <div class="jt-accordion__title">
                                    <div class="jt-accordion__state <?php echo (!empty(Utils::get('answer', $row)) ? 'jt-accordion__state--complete' : ''); ?>">
                                        <span class="jt-typo--08">
                                            <?php echo (!empty(Utils::get('answer', $row)) ? '답변완료' : '답변대기'); ?>
                                        </span>
                                    </div>

                                    <div class="jt-accordion__questions">
                                        <div class="jt-accordion__meta">
                                            <span class="jt-accordion__date jt-typo-en--09" lang="en">
                                                <?php Utils::the_date('created', $row, 'Y.m.d'); ?>
                                            </span>
                                            <?php if(Utils::get('type', $row) != '-'): ?>
                                                <span class="jt-accordion__cat jt-typo-en--09">
                                                    <?php echo StatusLabel::get('qna_type', Utils::get('type', $row)); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <p class="jt-typo-en--05" lang="en">
                                            <?php echo nl2br(Utils::get_escape('content', $row)); ?>
                                        </p>
                                    </div><!-- .jt-accordion__questions -->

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
                                        <div class="jt-accordion__content-info-card">
                                            <div class="jt-accordion__content-info-card-item">
                                                <b>문의내용</b>
                                                <p><?php echo nl2br(Utils::get_escape('content', $row)); ?></p>
                                            </div><!-- .jt-accordion__content-info-card-item -->
                                        </div><!-- .jt-accordion__content-card -->

                                        <?php if (Utils::get('answer', $row)): ?>
                                            <b class="jt-accordion__content-editor-title">답변내용</b>
                                            <div class="jt-editor">
                                                <?php echo Utils::get('answer', $row); ?>
                                            </div>
                                            <span><?php Utils::the_date('answered', $row, 'Y-m-d h:i'); ?></span>
                                        <?php endif; ?>
                                    </div><!-- .jt-accordion__content_inner -->
                                </div><!-- .jt-accordion__content -->
                            <?php endforeach; ?>
                        </div><!-- .jt-accordion -->

                        <?php // PAGINATION ?>
                        <?php echo $pagination->pagination( Utils::is_mobile() ? 3 : 5 ); ?>

                    <?php else: ?>
                        <?php // LIST NOTHING ?>
                        <div class="jt-nothing__wrap">
                            <div class="jt-nothing">
                                <div class="jt-nothing__icon">
                                    <figure class="jt-lazyload">
                                        <span class="jt-lazyload__color-preview"></span>
                                        <img width="64" height="64" data-unveil="/@resource/images/icon/jt-icon/jt-nothing-inquiry.svg" src="/@resource/images/layout/blank.gif" alt="">
                                        <noscript><img src="/@resource/images/icon/jt-icon/jt-nothing-inquiry.svg" alt=""></noscript>
                                    </figure>
                                </div>
                                <p class="jt-typo--07">문의하신 내역이 없습니다. <br />‘문의 바로가기’를 클릭 해 문의를 남겨보세요.</p>
                                <div class="jt-nothing__btn-wrap">
                                    <a href="<?php echo $qna_link; ?>" class="jt-btn__basic jt-btn--type-02"><span>문의 바로가기</span></a>
                                    <a href="<?php echo $mypage_link; ?>" class="jt-btn__basic jt-btn--type-01"><span>MY PAGE 돌아가기</span></a>
                                </div><!-- .jt-nothing__btn-wrap -->
                            </div><!-- .jt-nothing -->
                        </div><!-- .jt-nothing__wrap -->
                    <?php endif; ?>
                </div><!-- .myconsult__content -->
            </div><!-- .wrap-narrow -->
        </div><!-- .myconsult.article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
    var $form = $('#form_process');

    $form.on('change', '[name="status"]', function () {
        $form.trigger('submit');
    });
</script>

</body>
</html>
