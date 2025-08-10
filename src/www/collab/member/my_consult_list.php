<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

if (!Session::get('tm_seq')) {
    Utils::page_move('/collab/member/login', '로그인을 해주세요.');
}

if (Utils::get('tm_type', Session::get('member_info', [])) == 'P') {
    Utils::page_move('/', '잘못된 접근입니다.');
    exit;
}

$data = array();
$pagination = new Pagination();

try {
    $page = Utils::get_page($_GET);
    $rpp = 8;

    //$member_email = Utils::get('tm_email', Session::get('member_info', []));
    //$member_phone = Utils::get('tm_phone', Session::get('member_info', []));

    if (Utils::get('status', $_GET) == 'complete' || Utils::get('status', $_GET) == 'consult') {
        list($data, $total_count) = Container::instance()->resolve(QuotationService::class)->quotation_search(
            array(
                //'email'     => $member_email,
                //'phone'     => $member_phone,
                'author'    => Session::get('tm_seq'),
                'status'    => Utils::get('status', $_GET),
            ),

            array(($page - 1) * $rpp, $rpp)
        );
    } else {
        list($data, $total_count) = Container::instance()->resolve(QuotationService::class)->search(
            array(
                //'email'     => $member_email,
                //'phone'     => $member_phone,
                'author'    => Session::get('tm_seq'),
                'status'    => Utils::get('status', $_GET),
                'secret'    => 'Y',
            ),

            array(($page - 1) * $rpp, $rpp)
        );
    }

    $pagination = new Pagination($total_count, $page, $rpp, $_GET);
} catch (Exception $e) {
    $data = array();
    $pagination = new Pagination();

    if (Utils::is_jt()) {
        Utils::console($e, 'ERROR');
    }
}

$mypage_link = '/collab/member/customer_mypage';
$consult_link = '/collab/consult/consult_form';

$og_title = '내 견적상담 리스트 | 하이디플';
$site_title = '내 견적상담 리스트 | 하이디플';
$og_description = '';
$site_description = '';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article article--my-consult">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">내 견적상담 리스트<sup lang="en" class="jt-typo-en--05" data-count="<?php echo number_format($pagination->totalCount);?>"></sup></h1>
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
                                        <option value="consult" hidden <?php Utils::selected($pagination->get_param('status'), 'consult'); ?>>파트너스 연결</option>
                                    </select><!-- .jt-selectric -->
                                </div><!-- .jt-selectric__wrap -->
                            </div><!-- .jt-category -->
                        </form>
                    </div><!-- .jt-filter -->

                    <?php if (!empty($data)): ?>
                        <div class="jt-accordion myconsult__accordion">
                            <?php foreach ($data as $row): ?>
                                <?php
                                    $quotation_data = Container::instance()->resolve(QuotationService::class)->get_data(Utils::get('id', $row));
                                    $quotation_partner = Utils::get('partners', $quotation_data, []);

                                    $files = [];

                                    if (!empty(Utils::get("files", $row, []))) {
                                        foreach (Utils::get("files", $row, []) as $key => $file) {
                                            //if (in_array($key, Utils::get("partner_files", $row, []))) {
                                                $files[] = sprintf('<a href="%s" download="%s">%s</a>', Utils::get("path", $file), Utils::get("name", $file), Utils::get("name", $file));
                                            //}
                                        }
                                    }
                                ?>

                                <div class="jt-accordion__title <?php echo (!empty($quotation_partner) ? 'jt-accordion__title--partners' : ''); ?>">
                                    <div class="jt-accordion__state  <?php echo (!empty(Utils::get('answer', $row)) ? 'jt-accordion__state--complete' : ''); ?>">
                                        <span class="jt-typo--08">
                                            <?php
                                                if (!empty($quotation_partner)) {
                                                    echo '파트너스 연결';
                                                } elseif (!empty(Utils::get('answer', $row))) {
                                                    echo '답변완료';
                                                } else {
                                                    echo '답변대기';
                                                }
                                            ?>
                                        </span>
                                    </div>

                                    <div class="jt-accordion__questions">
                                        <span class="jt-accordion__date jt-typo-en--09" lang="en">
                                            <?php Utils::the_date('created', $row, 'Y.m.d'); ?>
                                        </span>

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

                                <?php //if (Utils::get('status', $row) == 'D' && Utils::get('answer', $row)): ?>
                                    <div class="jt-accordion__content">
                                        <div class="jt-accordion__content-inner jt-typo-en--07" lang="en">
                                                <span class="sr-only">답변</span>
                                                <div class="jt-accordion__content-info-card">
                                                    <div class="jt-accordion__content-info-card-item">
                                                        <b>문의내용</b>
                                                        <p><?php echo nl2br(Utils::get_escape('content', $row)); ?></p>
                                                    </div><!-- .jt-accordion__content-info-card-item -->

                                                    <div class="jt-accordion__content-info-card-item">
                                                        <b>추가정보</b>
                                                        <ul>
                                                            <li>솔루션 :
                                                                <?php
                                                                    Utils::the_escape('solution', $row, '-');

                                                                    if (Utils::get_escape('solution', $row) == '기타' && Utils::get_escape('solution_etc', $row)) {
                                                                        echo '(' . Utils::get_escape('solution_etc', $row) . ')';
                                                                    }
                                                                ?>
                                                            </li>
                                                            <li>업종 :
                                                                <?php
                                                                    Utils::the_escape('industry', $row, '-');

                                                                    if (Utils::get_escape('industry', $row) == '기타' && Utils::get_escape('industry_etc', $row)) {
                                                                        echo '(' . Utils::get_escape('industry_etc', $row) . ')';
                                                                    }
                                                                ?>
                                                            </li>
                                                            <li>단계 :
                                                                <?php
                                                                    Utils::the_escape('stages', $row, '-');

                                                                    if (Utils::get_escape('stages', $row) == '기타' && Utils::get_escape('stages_etc', $row)) {
                                                                        echo '(' . Utils::get_escape('stages_etc', $row) . ')';
                                                                    }
                                                                 ?>
                                                            </li>
                                                            <li>예산 :
                                                                <?php
                                                                    Utils::the_escape('price', $row, '-');

                                                                    if (Utils::get_escape('price', $row) == '기타' && Utils::get_escape('price_etc', $row)) {
                                                                        echo '(' . Utils::get_escape('price_etc', $row) . ')';
                                                                    }
                                                                 ?>
                                                            </li>
                                                            <li>지역 :
                                                                <?php Utils::the_escape('area', $row, '-'); ?>
                                                            </li>
                                                            <li>일정 :
                                                                <?php
                                                                    Utils::the_escape('period', $row, '-');

                                                                    if (Utils::get_escape('period', $row) == '기타' && Utils::get_escape('period_etc', $row)) {
                                                                        echo '(' . Utils::get_escape('period_etc', $row) . ')';
                                                                    }
                                                                ?>
                                                            </li>
                                                        </ul>
                                                    </div>

                                                    <?php if (!empty($files)): ?>
                                                        <div class="jt-accordion__content-info-card-item">
                                                            <b>첨부파일</b>

                                                            <p><?php echo implode(", ", $files); ?></p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div><!-- .jt-accordion__content-card -->

                                                <?php if(!empty(Utils::get('answer', $row))) : ?>
                                                <b class="jt-accordion__content-editor-title">답변내용</b>
                                                <div class="jt-editor">
                                                    <p><?php echo nl2br(Utils::get('answer', $row)); ?></p>
                                                </div><!-- .jt-editor -->
                                                <?php endif; ?>

                                                <span><?php echo (!empty(Utils::get('answer', $row)) ? Utils::the_date('answered', $row, 'Y-m-d h:i') : ''); ?></span>

                                                <div class="jt-accordion__content-connect">
                                                    <?php if (!empty($quotation_partner)): ?>
                                                        <b>파트너스 연결</b>

                                                        <ul>
                                                            <?php foreach ($quotation_partner as $idx => $row): ?>
                                                                <?php try { ?>
                                                                    <?php $partner_data = Container::instance()->resolve(PartnerService::class)->get_data(Utils::get('partner', $row)); ?>
                                                                    <li><?php echo Utils::get('tp_name', $partner_data); ?> (<?php Utils::the_date('created', $row, 'Y-m-d h:i'); ?>)</li>
                                                                <?php } catch (Exception $e) { ?>
                                                                    <li><?php echo $e->getMessage(); ?></li>
                                                                <?php } ?>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    <?php endif; ?>
                                                </div><!-- .jt-accordion__content-connect -->
                                            </div><!-- .jt-accordion__content_inner -->
                                        </div><!-- .jt-accordion__content -->
                                <?php //else: ?>
                                    <?php /* ?>
                                    <div class="jt-accordion__content jt-accordion__content--nothing">
                                    </div><!-- .jt-accordion__content -->
                                    <?php */ ?>
                                <?php //endif; ?>
                            <?php endforeach; ?>
                        </div><!-- .jt-accordion -->

                        <?php // PAGINATION ?>
                        <?php echo $pagination->pagination( Utils::is_mobile() ? 3 : 5 ); ?>
                    <?php else: ?>
                        <div class="jt-nothing__wrap">
                            <div class="jt-nothing">
                                <div class="jt-nothing__icon">
                                    <figure class="jt-lazyload">
                                        <span class="jt-lazyload__color-preview"></span>
                                        <img width="64" height="64" data-unveil="/@resource/images/icon/jt-icon/jt-nothing-inquiry.svg" src="/@resource/images/layout/blank.gif" alt="">
                                        <noscript><img src="/@resource/images/icon/jt-icon/jt-nothing-inquiry.svg" alt=""></noscript>
                                    </figure>
                                </div>
                                <p class="jt-typo--07">견적상담을 진행하신 내역이 없습니다. <br />‘견적상담 바로가기’를 클릭 해 견적상담을 진행해보세요.</p>
                                <div class="jt-nothing__btn-wrap">
                                    <a href="<?php echo $consult_link; ?>" class="jt-btn__basic jt-btn--type-02"><span>견적상담 바로가기</span></a>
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
