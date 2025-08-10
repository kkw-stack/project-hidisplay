<?php
$data = array();
try {
    if (Utils::get('tm_type', Session::get('member_info', [])) == 'P') {
        Utils::page_move('/', '잘못된 접근입니다.');
        exit;
    }

    if (Utils::get('seq', $_GET)) {
        if (!in_array(Utils::get('seq', $_GET), Session::get('entered', array()))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = Container::instance()->resolve(QnaPartnerService::class)->get_data(Utils::get('seq', $_GET));

        if (empty($data)) {
            throw new Exception('해당 파트너 입점문의 정보를 찾을 수 없습니다.');
        }
    }
} catch (Exception $e) {
    Utils::page_move('/collab/partner_inquiry/form', $e->getMessage());
}

$form_link = '/collab/partner_inquiry/form' . Utils::get_querystring('?', array('seq' => Utils::get('id', $data)));

$og_title = '파트너 입점문의 | 하이디플';
$site_title = '파트너 입점문의 | 하이디플';
$og_description = '하이디플와 함께 할 파트너사를 모십니다. 파트너사 홍보, 고객 무료 연결 서비스, 콘텐츠 무료 제작의 혜택을 누리세요.';
$site_description = '하이디플와 함께 할 파트너사를 모십니다. 파트너사 홍보, 고객 무료 연결 서비스, 콘텐츠 무료 제작의 혜택을 누리세요.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>

<div class="article partner-inquiry">
    <div class="article__header">
        <div class="wrap">
            <h1 class="article__title jt-typo--01">파트너 입점문의</h1>
            <?php /*
            <ol class="partner-inquiry__step">
                <li><span><span class="partner-inquiry__step-number jt-typo-en--08" lang="en">1</span><span class="partner-inquiry__step-title jt-typo--05">파트너 입점 혜택</span></span><i class="jt-guide--icon"><svg width="12" height="18" viewBox="0 0 12 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 16L9 8.91139L2 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10"/></svg></i></li>
                <li><span><span class="partner-inquiry__step-number jt-typo-en--08" lang="en">2</span><span class="partner-inquiry__step-title jt-typo--05">파트너 정보 입력</span></span><i class="jt-guide--icon"><svg width="12" height="18" viewBox="0 0 12 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 16L9 8.91139L2 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10"/></svg></i></li>
                <li class="partner-inquiry__step--active"><span><span class="partner-inquiry__step-number jt-typo-en--08" lang="en">3</span><span class="partner-inquiry__step-title jt-typo--05">입점문의 완료</span></span></li>
            </ol><!-- .partner-inquiry__step -->
            */ ?>
            <p class="article__desc jt-typo-en--05" lang="en">하이디플 파트너스 입점문의 등록이 완료되었습니다. <br/>전달해 주신 내용을 검토하여 빠른 시일 내에 연락드리겠습니다.</p>
        </div><!-- .wrap -->
    </div><!-- .article__header -->
    <div class="article__body">
        <div class="wrap-narrow">
            <div class="consult-complete">
                <div class="consult-complete__bundle">
                    <div class="consult-complete__head">
                        <b class="consult-complete__key jt-typo--05"><span>등록정보</span></b>
                        <p class="consult-complete__value">
                            <a href="<?php echo $form_link; ?>" class="jt-btn__underline jt-btn--type-04">
                                <span class="jt-typo--07">수정하기</span>
                                <i class="jt-guide--icon">
                                    <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#888" stroke-width="2" stroke-miterlimit="10" />
                                    </svg>
                                </i>
                            </a><!-- .jt-btn__underline -->
                        </p><!-- .consult-complete__value -->
                    </div><!-- .consult-complete__head -->

                    <div class="consult-complete__body">
                        <ul class="consult-complete__list">
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">기업명</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en"><?php Utils::the_escape('company', $data); ?></p>
                            </li><!-- .consult-complete__item -->
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">주소</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en"><?php Utils::the_escape('company_address', $data); ?></p>
                            </li><!-- .consult-complete__item -->
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">이름</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en"><?php Utils::the_escape('name', $data); ?></p>
                            </li><!-- .consult-complete__item -->
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">직책</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en"><?php Utils::the_escape('position', $data); ?></p>
                            </li><!-- .consult-complete__item -->
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">휴대폰 번호</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en"><?php Utils::the_escape('phone', $data); ?></p>
                            </li><!-- .consult-complete__item -->
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">이메일</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en"><?php Utils::the_escape('email', $data); ?></p>
                            </li><!-- .consult-complete__item -->
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">회사소개서</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php echo (Utils::get('company_files', $data) ? implode(', ', array_column(Utils::get('company_files', $data, array()), 'name')) : '-'); ?>
                                </p>
                            </li><!-- .consult-complete__item -->
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06">추가 자료</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php echo (Utils::get('company_add_files', $data) ? implode(', ', array_column(Utils::get('company_add_files', $data, array()), 'name')) : '-'); ?>
                                </p>
                            </li><!-- .consult-complete__item -->
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06">전달 내용</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en"><?php echo nl2br(Utils::get_escape('content', $data)); ?></p>
                            </li><!-- .consult-complete__item -->
                        </ul><!-- .consult-complete__list -->
                    </div><!-- .consult-complete__body -->
                </div><!-- .consult-complete__bundle -->
            </div><!-- .consult-complete -->

            <div class="consult-complete__control">
                <a href="/" class="jt-btn__basic"><span>메인으로 돌아가기</span></a>
            </div><!-- .consult-complete__control -->

        </div><!-- .wrap -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>