<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

if (!Session::get('tm_seq')) {
    $quotation = (!empty(Utils::get('q', $_GET)) ? '?q='.Utils::get('q', $_GET) : '');

    Utils::page_move('/collab/member/login' . $quotation, '로그인을 해주세요.');
}

if (Utils::get('tm_type', Session::get('member_info', [])) != 'P') {
    Utils::page_move('/', '잘못된 접근입니다.');
    exit;
}

$data = [];

try {
    [$data] = Container::instance()->resolve(QuotationService::class)->partner_search(
        [
            'partner' => Utils::get('tm_refPartner', Session::get('member_info', [])),
            'q'       => Utils::get('q', $_GET),
        ],
        null
    );

    if (empty($data)) {
        Utils::page_move('/collab/member/connect_consult_list', '견적상담 상세 내용을 찾을 수 없습니다. 회원 정보를 다시 확인 해주세요.');
    }
} catch (Exception $e) {
    $data = [];

    if (Utils::is_jt()) {
        Utils::console($e, 'ERROR');
    }
}

$mypage_link = '/collab/member/partner_mypage';
$consult_link = '/collab/consult/consult_form';

$og_title = '내 견적상담 상세 | 하이디플';
$site_title = '내 견적상담 상세 | 하이디플';
$og_description = '';
$site_description = '';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article article--connect-consult">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">내 견적상담 상세<sup lang="en" class="jt-typo-en--05"></sup></h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="myconsult article-section">
            <div class="wrap-narrow">
                <div class="myconsult__content">
                    <a class="back-to-list-btn jt-typo--07" href="<?php echo $mypage_link; ?>">
                        <i class="jt-guide--icon">
                            <svg width="7" height="10" viewBox="0 0 7 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 9L2 4.94937L6 1" stroke="#111111" stroke-width="2" stroke-miterlimit="10" />
                            </svg>
                        </i><!-- .jt-guide--icon -->
                        <span>MY PAGE 돌아가기</span>
                    </a>

                    <?php if (!empty($data)): ?>
                        <div class="jt-accordion myconsult__accordion myconsult__accordion--partner">
                            <?php foreach ($data as $row): ?>
                                <?php
                                $files = [];

                                if (!empty(Utils::get("files", $row, []))) {
                                    foreach (Utils::get("files", $row, []) as $key => $file) {
                                        if (in_array($key, Utils::get("partner_files", $row, []))) {
                                            $files[] = sprintf('<a href="%s" download="%s">%s</a>', Utils::get("path", $file), Utils::get("name", $file), Utils::get("name", $file));
                                        }
                                    }
                                }

                                if (!empty(Utils::get("admin_files", $row, []))) {
                                    foreach (Utils::get("admin_files", $row, []) as $file) {
                                        $files[] = sprintf('<a href="%s" download="%s">%s</a>', Utils::get("path", $file), Utils::get("name", $file), Utils::get("name", $file));
                                    }
                                }
                                ?>
                                <div class="jt-accordion__title jt-accordion--active">
                                    <div class="jt-accordion__questions">
                                        <span class="jt-accordion__date jt-typo-en--09" lang="en"><?php Utils::the_date('sended', $row, 'Y.m.d'); ?></span>
                                        <p class="jt-typo-en--05" lang="en">
                                            <?php
                                                if (!empty(Utils::get('qp_title', $row))) {
                                                    echo nl2br(Utils::get('qp_title', $row));
                                                } else {
                                                    Utils::the('name', $row);
                                                    echo ' 고객님, 견적 요청';
                                                }
                                            ?>
                                        </p>
                                    </div><!-- .jt-accordion__questions -->
                                </div><!-- .jt-accordion__title -->

                                <div class="jt-accordion__content jt-accordion--active">
                                    <div class="jt-accordion__content-inner jt-typo-en--07" lang="en"
                                         style="display:block;">
                                        <span class="sr-only">답변</span>
                                        <div class="jt-accordion__content-info-card">
                                            <div class="jt-accordion__content-info-card-item">
                                                <b>고객정보</b>
                                                <ul>
                                                    <li>기업명 :
                                                        <?php Utils::the_escape('company', $row, '-'); ?>
                                                    </li>
                                                    <li>고객명 :
                                                        <?php Utils::the_escape('name', $row, '-'); ?>
                                                    </li>
                                                    <li>휴대폰 번호 :
                                                        <a href="tel:<?php Utils::the_escape('phone', $row, '-'); ?>"><?php Utils::the_escape('phone', $row, '-'); ?></a>
                                                    </li>
                                                    <li>이메일 :
                                                        <a href="mailto:<?php Utils::the_escape('email', $row, '-'); ?>"><?php Utils::the_escape('email', $row, '-'); ?></a>
                                                    </li>
                                                    <li>견적상담 요청일시 :
                                                        <?php Utils::the_date('answered', $row, 'Y-m-d (h:i)'); ?>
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

                                        <b class="jt-accordion__content-editor-title">전달내용</b>
                                        <div class="jt-editor">
                                            <p><?php echo nl2br(Utils::get('qp_content', $row)); ?></p>
                                        </div>
                                    </div><!-- .jt-accordion__content_inner -->
                                </div><!-- .jt-accordion__content -->
                            <?php endforeach; ?>
                        </div><!-- .jt-accordion -->
                    <?php else: ?>
                        <div class="jt-nothing__wrap">
                            <div class="jt-nothing">
                                <div class="jt-nothing__icon">
                                    <figure class="jt-lazyload">
                                        <span class="jt-lazyload__color-preview"></span>
                                        <img width="64" height="64" data-unveil="/@resource/images/icon/jt-icon/jt-nothing-call.svg" src="/@resource/images/layout/blank.gif" alt="">
                                        <noscript><img src="/@resource/images/icon/jt-icon/jt-nothing-call.svg" alt=""></noscript>
                                    </figure>
                                </div>
                                <p class="jt-typo--07">연결된 고객님이 없습니다. <br /> 고객님과 연결 후 문자와 메일로 안내드리겠습니다.</p>
                                <div class="jt-nothing__btn-wrap">
                                    <a href="<?php echo $mypage_link; ?>" class="jt-btn__basic jt-btn--type-02"><span>MY PAGE 돌아가기</span></a>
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

</body>
</html>