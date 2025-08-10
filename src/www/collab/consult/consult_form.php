<?php
$data = array();
$portfolio_data = array();
$partner_data = array();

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

    if (Utils::get('portfolio', $_GET)) {
        $portfolio_data = Container::instance()->resolve(PortfolioService::class)->get_data(Utils::get('portfolio', $_GET));
    } elseif (Utils::get('portfolio', $data)) {
        $portfolio_data = Container::instance()->resolve(PortfolioService::class)->get_data(Utils::get('portfolio', $data));
    }

    if (Utils::get('partner', $_GET)) {
        $partner_data = Container::instance()->resolve(PartnerService::class)->get_data(Utils::get('partner', $_GET));
    } elseif (Utils::get('partner', $data)) {
        $partner_data = Container::instance()->resolve(PartnerService::class)->get_data(Utils::get('partner', $data));
    }
} catch (Exception $e) {
    Utils::page_move('/collab/consult/consult_form', $e->getMessage());
}

$og_title = '견적상담 | 하이디플';
$site_title = '견적상담 | 하이디플';
$og_description = '다양한 디스플레이 설치사례와 전문 파트너스를 살펴보고 견적을 문의해 보세요.';
$site_description = '다양한 디스플레이 설치사례와 전문 파트너스를 살펴보고 견적을 문의해 보세요.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>

<?php
$solutions = array(
    array(
        'image' => '/@resource/images/sub/solution-transparent.jpg',
        'value' => '투명 디스플레이',
    ),
    array(
        'image' => '/@resource/images/sub/solution-led.jpg?v1.0',
        'value' => 'LED스크린',
    ),
    array(
        'image' => '/@resource/images/sub/solution-signage.jpg?v1.0',
        'value' => '사이니지',
    ),
    array(
        'image' => '/@resource/images/sub/solution-video-wol.jpg?v1.0',
        'value' => '비디오월',
    ),
    array(
        'image' => '/@resource/images/sub/solution-kiosk.jpg',
        'value' => '키오스크',
    ),
    array(
        'image' => '/@resource/images/sub/solution-iwb.jpg',
        'value' => '전자칠판',
    ),

    array(
        'image' => '/@resource/images/sub/solution-beam.jpg',
        'value' => '빔프로젝터',
    ),

    array(
        'image' => '/@resource/images/sub/solution-etc.jpg',
        'value' => '기타',
    ),
);

$industries = array(
    array(
        'key'   => 'enterprise',
        'value' => '기업',
    ),
    array(
        'key'   => 'store',
        'value' => '상업시설',
    ),
    array(
        'key'   => 'culture',
        'value' => '문화/공공',
    ),
    array(
        'key'   => 'education',
        'value' => '교육',
    ),
    array(
        'key'   => 'lodgment',
        'value' => '주거/숙박',
    ),
    array(
        'key'   => 'hospital',
        'value' => '병원',
    ),
    array(
        'key'   => 'traffic',
        'value' => '교통',
    ),
    array(
        'key'   => 'etc',
        'value' => '기타',
    ),
);

$stages = array(
    '정보검색',
    '기획 및 아이디어 구체화',
    '구매 및 견적 비교',
    '기타',
);

$prices = array(
    '500만원 이하',
    '500만원 이상~2천만원 미만',
    '2천만원 이상~5천만원 미만',
    '5천만원 이상~1억 미만',
    '1억 이상~3억 미만',
    '3억 이상',
    '기타',
);

$areas = array(
    '서울',
    '부산',
    '대구',
    '인천',
    '광주',
    '대전',
    '울산',
    '세종',
    '경기',
    '강원',
    '충북',
    '충남',
    '전북',
    '전남',
    '경북',
    '경남',
    '제주',
    '기타',
);

$periods = array(
    '1개월 이내',
    '3개월 이내',
    '6개월 이내',
    '1년 이내',
    '기타',
);
?>

<div class="article consult">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">견적상담</h1>

            <?php if ($portfolio_data): ?>
                <div class="wrapper">
                    <p class="article__desc jt-typo-en--05" lang="en"><span><?php Utils::the('title', $portfolio_data); ?></span> 설치사례를 보고 견적상담을 신청합니다.</p>
                    <a href="#" id="clear_portfolio" class="jt-btn__round">
                        <span>참고 설치사례 없이 상담 진행</span>
                        <i class="jt-guide--icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18.667 16.9637H17.667V16.4053L18.1424 16.1123L18.667 16.9637ZM18.667 20H19.667V21.5629L18.2479 20.908L18.667 20ZM14.3334 17.9999V16.9999H14.553L14.7524 17.0919L14.3334 17.9999ZM21 10.9999C21 7.68626 18.3137 5 15.0001 5V3C19.4183 3 23 6.58169 23 10.9999H21ZM18.1424 16.1123C19.8592 15.0545 21 13.16 21 10.9999H23C23 13.8827 21.4745 16.4083 19.1916 17.8151L18.1424 16.1123ZM17.667 20V16.9637H19.667V20H17.667ZM14.7524 17.0919L19.0861 19.092L18.2479 20.908L13.9143 18.9078L14.7524 17.0919ZM9.00006 16.9999H14.3334V18.9999H9.00006V16.9999ZM3.00014 10.9999C3.00014 14.3136 5.6864 16.9999 9.00006 16.9999V18.9999C4.58182 18.9999 1.00014 15.4182 1.00014 10.9999H3.00014ZM9.00006 5C5.68639 5 3.00014 7.68626 3.00014 10.9999H1.00014C1.00014 6.58169 4.58182 3 9.00006 3V5ZM15.0001 5H9.00006V3H15.0001V5Z" fill="#111111"></path>
                                <circle cx="8" cy="11" r="1" fill="#111111" class="jt-guide--icon-circle-01"></circle>
                                <circle cx="12" cy="11" r="1" fill="#111111" class="jt-guide--icon-circle-02"></circle>
                                <circle cx="16" cy="11" r="1" fill="#111111" class="jt-guide--icon-circle-03"></circle>
                            </svg>
                        </i><!-- .jt-guide--icon -->
                    </a><!-- .jt-btn__round -->
                </div>
            <?php endif; ?>

            <?php if ($partner_data): ?>
                <div class="wrapper">
                    <p class="article__desc jt-typo-en--05" lang="en"><span><?php Utils::the('tp_name', $partner_data); ?></span> 파트너스를 보고 견적상담을 진행합니다.</p>
                    <a href="#" id="clear_partner" class="jt-btn__round">
                        <span>참고 파트너스사 없이 상담 진행</span>
                        <i class="jt-guide--icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18.667 16.9637H17.667V16.4053L18.1424 16.1123L18.667 16.9637ZM18.667 20H19.667V21.5629L18.2479 20.908L18.667 20ZM14.3334 17.9999V16.9999H14.553L14.7524 17.0919L14.3334 17.9999ZM21 10.9999C21 7.68626 18.3137 5 15.0001 5V3C19.4183 3 23 6.58169 23 10.9999H21ZM18.1424 16.1123C19.8592 15.0545 21 13.16 21 10.9999H23C23 13.8827 21.4745 16.4083 19.1916 17.8151L18.1424 16.1123ZM17.667 20V16.9637H19.667V20H17.667ZM14.7524 17.0919L19.0861 19.092L18.2479 20.908L13.9143 18.9078L14.7524 17.0919ZM9.00006 16.9999H14.3334V18.9999H9.00006V16.9999ZM3.00014 10.9999C3.00014 14.3136 5.6864 16.9999 9.00006 16.9999V18.9999C4.58182 18.9999 1.00014 15.4182 1.00014 10.9999H3.00014ZM9.00006 5C5.68639 5 3.00014 7.68626 3.00014 10.9999H1.00014C1.00014 6.58169 4.58182 3 9.00006 3V5ZM15.0001 5H9.00006V3H15.0001V5Z" fill="#111111"></path>
                                <circle cx="8" cy="11" r="1" fill="#111111" class="jt-guide--icon-circle-01"></circle>
                                <circle cx="12" cy="11" r="1" fill="#111111" class="jt-guide--icon-circle-02"></circle>
                                <circle cx="16" cy="11" r="1" fill="#111111" class="jt-guide--icon-circle-03"></circle>
                            </svg>
                        </i><!-- .jt-guide--icon -->
                    </a><!-- .jt-btn__round -->
                </div>
            <?php endif; ?>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="wrap-narrow">
            <form class="jt-form" method="post" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />
                
                <?php if (Utils::get('id', $portfolio_data)): ?>
                    <input type="hidden" name="portfolio" value="<?php Utils::the('id', $portfolio_data); ?>" />
                <?php endif; ?>

                <?php if (Utils::get('tp_seq', $partner_data)): ?>
                    <input type="hidden" name="partner" value="<?php Utils::the('tp_seq', $partner_data); ?>" />
                <?php endif; ?>

                <div class="consult-additional__bundle">
                    <p class="consult-additional__question jt-typo--05">어떤 종류의 솔루션 설치를 원하시나요?</p>
                    <div class="consult-additional__answer consult-additional--card">
                        <ul class="consult-additional__answer-list">
                            <?php foreach ($solutions as $idx => $item): ?>
                                <li class="consult-additional__answer-item">
                                    <input type="radio" id="solution-<?php echo $idx; ?>" name="solution" class="sr-only" value="<?php Utils::the('value', $item); ?>" <?php Utils::the_checked('solution', $data, '', Utils::get('value', $item)); ?> />
                                    <label for="solution-<?php echo $idx; ?>">
                                        <span class="consult-additional__answer-thumb">
                                            <span class="jt-lazyload">
                                                <span class="jt-lazyload__color-preview"></span>
                                                <img width="232" height="174" data-unveil="<?php Utils::the('image', $item); ?>" src="/@resource/images/layout/blank.gif" alt="" />
                                                <noscript><img src="<?php Utils::the('image', $item); ?>" alt=""></noscript>
                                            </span>
                                        </span><!-- .consult-additional__answer-thumb -->
                                        <span class="consult-additional__answer-name">
                                            <span class="jt-typo-en--07" lang="en">
                                                <?php Utils::the_escape('value', $item); ?>
                                            </span>
                                        </span><!-- .consult-additional__answer-name -->
                                    </label>
                                </li><!-- .consult-additional__answer-item -->
                            <?php endforeach; ?>
                        </ul><!-- .consult-additional__answer-list -->
                        <div class="consult-additional__answer-etc" style="<?php echo (Utils::get('solution', $data) == '기타' ? 'display: block;' : ''); ?>">
                            <div class="jt-form--full <?php echo (Utils::get('solution', $data) == '기타' ? 'jt-form--required' : ''); ?>">
                                <div class="jt-form__field-wrap">
                                    <input type="text" name="solution_etc" class="jt-form__field jt-typo--07" placeholder="기타 내용을 입력해 주세요." value="<?php Utils::the_escape('solution_etc', $data); ?>" />
                                    <p class="jt-form__explain jt-typo--10">기타 내용을 입력해 주세요.</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form--full -->
                        </div><!-- .consult-additional__answer-etc -->
                    </div><!-- .consult-additional__answer -->
                    <p class="jt-form__explain jt-typo--10">솔루션을 선택해 주세요.</p>
                </div><!-- .consult-additional__question -->

                <div class="consult-additional__bundle">
                    <p class="consult-additional__question jt-typo--05">어떤 업종에 설치를 원하시나요?</p>
                    <div class="consult-additional__answer consult-additional--card">
                        <ul class="consult-additional__answer-list">
                            <?php foreach ($industries as $item): ?>
                                <li class="consult-additional__answer-item">
                                    <input type="radio" id="sector-<?php Utils::the('key', $item); ?>" name="industry" class="sr-only" value="<?php Utils::the('value', $item); ?>" <?php Utils::the_checked('industry', $data, '', Utils::get('value', $item)); ?> />
                                    <label for="sector-<?php Utils::the('key', $item); ?>">
                                        <span class="consult-additional__answer-icon"></span>
                                        <span class="consult-additional__answer-name">
                                            <span class="jt-typo-en--07" lang="en">
                                                <?php Utils::the_escape('value', $item); ?>
                                            </span>
                                        </span><!-- .consult-additional__answer-name -->
                                    </label>
                                </li><!-- .consult-additional__answer-item -->
                            <?php endforeach; ?>
                        </ul><!-- .consult-additional__answer-list -->
                        <div class="consult-additional__answer-etc" style="<?php echo (Utils::get('industry', $data) == '기타' ? 'display: block;' : ''); ?>">
                            <div class="jt-form--full <?php echo (Utils::get('industry', $data) == '기타' ? 'jt-form--required' : ''); ?>">
                                <div class="jt-form__field-wrap">
                                    <input type="text" name="industry_etc" class="jt-form__field jt-typo--07" placeholder="기타 내용을 입력해 주세요." value="<?php Utils::the_escape('industry_etc', $data); ?>" />
                                    <p class="jt-form__explain jt-typo--10">기타 내용을 입력해 주세요.</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form--full -->
                        </div><!-- .consult-additional__answer-etc -->
                    </div><!-- .consult-additional__answer -->
                    <p class="jt-form__explain jt-typo--10">업종을 선택해 주세요.</p>
                </div><!-- .consult-additional__question -->

                <div class="consult-additional__bundle consult-additional--price">
                    <p class="consult-additional__question jt-typo--05">고객님의 구매 단계를 알려주세요.</p>
                    <div class="consult-additional__answer">
                        <ul class="consult-additional__answer-list">
                            <?php foreach ($stages as $value): ?>
                                <li class="consult-additional__answer-item jt-radiobox">
                                    <label>
                                        <input type="radio" name="stages" value="<?php echo $value; ?>" <?php Utils::the_checked('stages', $data, '', $value); ?> />
                                        <span class="jt-typo-en--07" lang="en">
                                            <?php echo $value; ?>
                                        </span>
                                    </label>
                                </li><!-- .consult-additional__answer-item -->
                            <?php endforeach; ?>
                        </ul><!-- .consult-additional__answer-list -->
                        <div class="consult-additional__answer-etc" style="<?php echo (Utils::get('stages', $data) == '기타' ? 'display: block;' : ''); ?>">
                            <div class="jt-form--full <?php echo (Utils::get('stages', $data) == '기타' ? 'jt-form--required' : ''); ?>">
                                <div class="jt-form__field-wrap">
                                    <input type="text" name="stages_etc" class="jt-form__field jt-typo--07" placeholder="기타 내용을 입력해 주세요." value="<?php Utils::the_escape('stages_etc', $data); ?>" />
                                    <p class="jt-form__explain jt-typo--10">기타 내용을 입력해 주세요.</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form--full -->
                        </div><!-- .consult-additional__answer-etc -->
                    </div><!-- .consult-additional__answer -->
                    <p class="jt-form__explain jt-typo--10">예산을 선택해 주세요.</p>
                </div><!-- .consult-additional__question -->

                <div class="consult-additional__bundle consult-additional--price">
                    <p class="consult-additional__question jt-typo--05">대략적인 설치 예산을 알려주세요.</p>
                    <div class="consult-additional__answer">
                        <ul class="consult-additional__answer-list">
                            <?php foreach ($prices as $value): ?>
                                <li class="consult-additional__answer-item jt-radiobox">
                                    <label>
                                        <input type="radio" name="price" value="<?php echo $value; ?>" <?php Utils::the_checked('price', $data, '', $value); ?> />
                                        <span class="jt-typo-en--07" lang="en">
                                            <?php echo $value; ?>
                                        </span>
                                    </label>
                                </li><!-- .consult-additional__answer-item -->
                            <?php endforeach; ?>
                        </ul><!-- .consult-additional__answer-list -->
                        <div class="consult-additional__answer-etc" style="<?php echo (Utils::get('price', $data) == '기타' ? 'display: block;' : ''); ?>">
                            <div class="jt-form--full <?php echo (Utils::get('price', $data) == '기타' ? 'jt-form--required' : ''); ?>">
                                <div class="jt-form__field-wrap">
                                    <input type="text" name="price_etc" class="jt-form__field jt-typo--07" placeholder="기타 내용을 입력해 주세요." value="<?php Utils::the_escape('price_etc', $data); ?>" />
                                    <p class="jt-form__explain jt-typo--10">기타 내용을 입력해 주세요.</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form--full -->
                        </div><!-- .consult-additional__answer-etc -->
                    </div><!-- .consult-additional__answer -->
                    <p class="jt-form__explain jt-typo--10">예산을 선택해 주세요.</p>
                </div><!-- .consult-additional__question -->

                <div class="consult-additional__bundle">
                    <p class="consult-additional__question jt-typo--05">설치 지역을 알려주세요.</p>
                    <div class="consult-additional__answer">
                        <ul class="consult-additional__answer-list">
                            <?php foreach ($areas as $value): ?>
                                <li class="consult-additional__answer-item jt-radiobox">
                                    <label>
                                        <input type="radio" name="area" value="<?php echo $value; ?>" <?php Utils::the_checked('area', $data, '', $value); ?> />
                                        <span class="jt-typo-en--07" lang="en">
                                            <?php echo $value; ?>
                                        </span>
                                    </label>
                                </li><!-- .consult-additional__answer-item -->
                            <?php endforeach; ?>
                        </ul><!-- .consult-additional__answer-list -->
                        <div class="consult-additional__answer-etc" style="<?php echo (Utils::get('area', $data) == '기타' ? 'display: block;' : ''); ?>">
                            <div class="jt-form--full <?php echo (Utils::get('area', $data) == '기타' ? 'jt-form--required' : ''); ?>">
                                <div class="jt-form__field-wrap">
                                    <input type="text" name="area_etc" class="jt-form__field jt-typo--07" placeholder="기타 내용을 입력해 주세요." value="<?php Utils::the_escape('area_etc', $data); ?>" />
                                    <p class="jt-form__explain jt-typo--10">기타 내용을 입력해 주세요.</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form--full -->
                        </div><!-- .consult-additional__answer-etc -->
                    </div><!-- .consult-additional__answer -->
                    <p class="jt-form__explain jt-typo--10">설치 지역을 선택해 주세요.</p>
                </div><!-- .consult-additional__bundle -->

                <div class="consult-additional__bundle">
                    <p class="consult-additional__question jt-typo--05">대략적인 설치 일정을 알려주세요.</p>
                    <div class="consult-additional__answer">
                        <ul class="consult-additional__answer-list">
                            <?php foreach ($periods as $value): ?>
                                <li class="consult-additional__answer-item jt-radiobox">
                                    <label>
                                        <input type="radio" name="period" value="<?php echo $value; ?>" <?php Utils::the_checked('period', $data, '', $value); ?> />
                                        <span class="jt-typo-en--07" lang="en">
                                            <?php echo $value; ?>
                                        </span>
                                    </label>
                                </li><!-- .consult-additional__answer-item -->
                            <?php endforeach; ?>
                        </ul><!-- .consult-additional__answer-list -->
                        <div class="consult-additional__answer-etc" style="<?php echo (Utils::get('period', $data) == '기타' ? 'display: block;' : ''); ?>">
                            <div class="jt-form--full <?php echo (Utils::get('period', $data) == '기타' ? 'jt-form--required' : ''); ?>">
                                <div class="jt-form__field-wrap">
                                    <input type="text" name="period_etc" class="jt-form__field jt-typo--07" placeholder="기타 내용을 입력해 주세요." value="<?php Utils::the_escape('period_etc', $data); ?>" />
                                    <p class="jt-form__explain jt-typo--10">기타 내용을 입력해 주세요.</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form--full -->
                        </div><!-- .consult-additional__answer-etc -->
                    </div><!-- .consult-additional__answer -->
                    <p class="jt-form__explain jt-typo--10">설치 일정을 선택해 주세요.</p>
                </div><!-- .consult-additional__bundle -->

                <div class="jt-form__control">
                    <button type="submit" class="jt-btn__basic"><span><?php echo (!empty(Utils::get('seq', $_GET)) ? '기본정보 수정하기' : '다음으로 넘어가기')?></span></button>
                </div><!-- .jt-form__control -->
            </form><!-- .jt-form -->
        </div><!-- .wrap-narrow -->
    </div><!-- .article__body -->
</div><!-- .article -->

<div class="jt-popup__overlay" id="jt-popup--consult" style="opacity: 1; visibility: inherit; display: <?php echo (!empty(Utils::get('seq', $_GET)) ? 'none' : 'block')?>;">
    <div class="jt-popup__container">
        <div class="jt-popup__title">
            <div class="jt-popup__icon">
                <figure class="jt-lazyload">
                    <span class="jt-lazyload__color-preview"></span>
                    <img width="64" height="64" data-unveil="/@resource/images/icon/jt-icon/jt-notice.svg" src="/@resource/images/layout/blank.gif" alt="">
                    <noscript><img src="/@resource/images/icon/jt-icon/jt-notice.svg" alt=""></noscript>
                </figure><!-- .jt-lazyload -->
            </div>
            <b class="jt-typo--04">하이디플 <br />견적 상담 및 파트너 매칭 안내</b>
        </div><!-- .popup_title -->
        <div class="jt-popup__content-container">
            <ul class="jt-popup__content-list">
                <li class="jt-typo--07">하이디플은 <span>디스플레이 거래 중개 플랫폼</span>으로 전문 파트너와 고객을 연결해 드리는 서비스입니다.</li>
                <li class="jt-typo--07">하이디플 전문가가 유선 상담을 통해 <span>요구사항을 구체화</span>하는데 도움을 드립니다.</li>
                <li class="jt-typo--07">고객의 요구사항에 맞는 최적의 <span>파트너사를 매칭</span>해드립니다.</li>
                <li class="jt-typo--07"><span>매칭된 파트너사와 협의를 통해 견적, 계약, 설치</span>까지 진행할 수 있습니다.</li>
                <li class="jt-typo--07">상담서비스는 <span>비용이 발생하지 않습니다.</span></li>
            </ul>
        </div><!-- .jt-popup__content-container -->
        <div class="jt-popup__btn-wrap">
            <button class="jt-popup__action jt-popup__action--close"><span class="jt-typo--06">확인</span></button>
        </div><!-- .jt-popup__btn-wrap -->
    </div><!-- .jt-popup__container -->
</div><!-- .jt-popup__overlay -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
    jQuery(function ($) {

        var isSubmit = false;

        $('.jt-form').on('submit', function ( e ) {
            
            try {
                isSubmit = true;

                var $form = $(this);
                var data = new FormData(this);
                var has_error = false;
                var seq = $('input[name="seq"]').val();

                $form.find('.consult-additional__bundle .jt-form__explain').hide();

                $form.find('.consult-additional__answer').each(function () {
                    var $wrapper = $(this);
                    var $target = $wrapper.find('[name]');
                    var $explain = $wrapper.siblings('.jt-form__explain');
                    var error = false;

                    if ( $target.prop('tagName') == 'INPUT' && ( $target.prop('type') === 'radio' && !$target.filter(':checked').length ) ) {
                        error = true;
                    } else if ( $target.val().trim().length === 0 ) {
                        error = true;
                    } else {
                        if( $target.filter(':checked').val() === '기타' ){
                            $target = $wrapper.find('.consult-additional__answer-etc .jt-form__field');
                            if( $target.val().trim().length === 0 ){
                                $explain = $target.siblings('.jt-form__explain');
                                error = true;
                            }
                        }
                    }

                    if ( error ) {
                        $explain.show();

                        if (!has_error) {
                            $target[0].focus();

                            // virtual keyboard check focus move
                            if ("VisualViewport" in window) {
                                var offsetY = ($target.offset().top - (visualViewport.height / 2) + ($target.height() / 2) );
                                window.scrollTo(0, offsetY);
                            }
                        }

                        has_error = true;
                        isSubmit = false;
                    }
                });

                if (!has_error) {
                    if (seq) {
                        JT_HELPER.sender.post('/collab/consult/proc/update', data, function (res) {
                            if (res.code) {
                                alert(res.msg);
                                location.href = '/collab/consult/consult_complete?seq=' + seq; 
                            } else {
                                alert(res.msg);
                                isSubmit = false;
                            }
                        });

                        return false;
                    }
                    
                    $form.attr('action', '/collab/consult/consult_additional');       
                }

                return !has_error;
            } catch (e) {
                console.log(e);
            }

            return false;
        });
    });
</script>

</body>

</html>