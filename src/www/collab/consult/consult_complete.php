<?php
$data = array();
try {
    if (Utils::get('tm_type', Session::get('member_info', [])) == 'P') {
        Utils::page_move('/', '잘못된 접근입니다.');
        exit;
    }

    if (Utils::get('seq', $_GET)) {
        if (!in_array(Utils::get('seq', $_GET), Session::get('quotation', array()))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = Container::instance()->resolve(QuotationService::class)->get_data(Utils::get('seq', $_GET));

        if (empty($data)) {
            throw new Exception('해당 견적 상담 정보를 찾을 수 없습니다.');
        }
    }
} catch (Exception $e) {
    Utils::page_move('/collab/consult/consult_form', $e->getMessage());
}

$form_link = '/collab/consult/consult_form' . Utils::get_querystring('?', array('seq' => Utils::get('id', $data)));
$additional_link = '/collab/consult/consult_additional' . Utils::get_querystring('?', array('seq' => Utils::get('id', $data)));

$og_title = '견적상담 | 하이디플';
$site_title = '견적상담 | 하이디플';
$og_description = '다양한 디스플레이 설치사례와 전문 파트너스를 살펴보고 견적을 문의해 보세요.';
$site_description = '다양한 디스플레이 설치사례와 전문 파트너스를 살펴보고 견적을 문의해 보세요.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article consult">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">신청완료</h1>
            <p class="article__desc jt-typo--05">견적상담 신청이 완료되었습니다.</p>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="wrap-narrow">
            <div class="consult-complete">

                <?php if (Utils::get('portfolio', $data)): ?>
                    <div class="consult-complete__bundle consult-complete--location">
                        <div class="consult-complete__head">
                            <b class="consult-complete__key jt-typo--05">유입경로</b>
                            <p class="consult-complete__value jt-typo--07">설치사례 -
                                <?php Utils::the('portfolio_title', $data); ?>
                            </p>
                        </div><!-- .consult-complete__head -->
                    </div><!-- .consult-complete__bundle -->
                <?php endif; ?>

                <?php if (Utils::get('partner', $data)): ?>
                    <div class="consult-complete__bundle consult-complete--location">
                        <div class="consult-complete__head">
                            <b class="consult-complete__key jt-typo--05">유입경로</b>
                            <p class="consult-complete__value jt-typo--07">파트너스 -
                                <?php Utils::the('partner_name', $data); ?>
                            </p>
                        </div><!-- .consult-complete__head -->
                    </div><!-- .consult-complete__bundle -->
                <?php endif; ?>
                
                <div class="consult-complete__bundle">
                    <div class="consult-complete__head">
                        <b class="consult-complete__key jt-typo--05"><span>기본정보</span></b>
                        <p class="consult-complete__value">
                            <a href="<?php echo $form_link; ?>" class="jt-btn__underline jt-btn--type-04">
                                <span class="jt-typo--07">수정하기</span>
                                <i class="jt-guide--icon">
                                    <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#888" stroke-width="2" stroke-miterlimit="10" />
                                    </svg>
                                </i>
                            </a>
                        </p><!-- .consult-complete__value -->
                    </div><!-- .consult-complete__head -->

                    <div class="consult-complete__body">
                        <ul class="consult-complete__list">
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">솔루션</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the('solution', $data, '-'); ?>

                                    <?php if (Utils::get('solution', $data) == '기타' && Utils::get('solution_etc', $data)): ?>
                                        <?php echo '(' . Utils::get_escape('solution_etc', $data) . ')'; ?>
                                    <?php endif; ?>
                                </p>
                            </li>
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">업종</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('industry', $data, '-'); ?>

                                    <?php if (Utils::get('industry', $data) == '기타' && Utils::get('industry_etc', $data)): ?>
                                        <?php echo '(' . Utils::get_escape('industry_etc', $data) . ')'; ?>
                                    <?php endif; ?>
                                </p>
                            </li>
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">단계</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('stages', $data, '-'); ?>

                                    <?php if (Utils::get('stages', $data) == '기타' && Utils::get('stages_etc', $data)): ?>
                                        <?php echo '(' . Utils::get_escape('stages_etc', $data) . ')'; ?>
                                    <?php endif; ?>
                                </p>
                            </li>
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">예산</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('price', $data, '-'); ?>

                                    <?php if (Utils::get('price', $data) == '기타' && Utils::get('price_etc', $data)): ?>
                                        <?php echo '(' . Utils::get_escape('price_etc', $data) . ')'; ?>
                                    <?php endif; ?>
                                </p>
                            </li>
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">지역</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('area', $data, '-'); ?>

                                    <?php if (Utils::get('area', $data) == '기타' && Utils::get('area_etc', $data)): ?>
                                        <?php echo '(' . Utils::get_escape('area_etc', $data) . ')'; ?>
                                    <?php endif; ?>
                                </p>
                            </li>
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">일정</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('period', $data, '-'); ?>

                                    <?php if (Utils::get('period', $data) == '기타' && Utils::get('period_etc', $data)): ?>
                                        <?php echo '(' . Utils::get_escape('period_etc', $data) . ')'; ?>
                                    <?php endif; ?>
                                </p>
                            </li>
                        </ul><!-- .consult-complete__list -->
                    </div><!-- .consult-complete__body -->
                </div><!-- .consult-complete__bundle -->

                <div class="consult-complete__bundle">
                    <div class="consult-complete__head">
                        <b class="consult-complete__key jt-typo--05"><span>상세정보</span></b>
                        <p class="consult-complete__value">
                            <a href="<?php echo $additional_link; ?>" class="jt-btn__underline jt-btn--type-04">
                                <span class="jt-typo--07">수정하기</span>
                                <i class="jt-guide--icon">
                                    <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#888" stroke-width="2" stroke-miterlimit="10" />
                                    </svg>
                                </i>
                            </a>
                        </p><!-- .consult-complete__value -->
                    </div><!-- .consult-complete__head -->
                    <div class="consult-complete__body">
                        <ul class="consult-complete__list">
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">이름</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('name', $data); ?>
                                </p>
                            </li>
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">휴대폰 번호</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('phone', $data); ?>
                                </p>
                            </li>
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">이메일</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('email', $data); ?>
                                </p>
                            </li>
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06">기업명</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php //Utils::the('company', $data, '-'); ?>
                                    <?php Utils::the_escape('company', $data); ?>
                                </p>
                            </li>
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06 consult-complete--required">문의내용</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php echo nl2br(Utils::get_escape('content', $data)); ?>
                                </p>
                            </li>
                            <li class="consult-complete__item">
                                <b class="consult-complete__item-key jt-typo--06">첨부파일</b>
                                <p class="consult-complete__item-value jt-typo-en--07" lang="en">
                                    <?php echo (Utils::get('files', $data) ? implode(', ', array_column(Utils::get('files', $data, array()), 'name')) : '-'); ?>
                                </p>
                            </li>
                        </ul><!-- .consult-complete__list -->
                    </div><!-- .consult-complete__body -->
                </div><!-- .consult-complete__bundle -->
            </div><!-- .consult-complete -->

            <div class="consult-complete__control">
                <a href="/" class="jt-btn__basic"><span>메인으로 돌아가기</span></a>
            </div><!-- .consult-complete__control -->
        </div><!-- .wrap-narrow -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php if ( $_SERVER['HTTP_HOST'] == 'hidipl.com' ): ?>
<!-- 전환페이지 설정 -->
<script type="text/javascript" src="//wcs.naver.net/wcslog.js"></script>
<script type="text/javascript">
	var _nasa={};
	if(window.wcs) _nasa["cnv"] = wcs.cnv("4","1");
</script>
<?php endif; ?>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
