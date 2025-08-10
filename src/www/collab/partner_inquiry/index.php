<?php 
if (Utils::get('tm_type', Session::get('member_info', [])) == 'P') {
    Utils::page_move('/', '잘못된 접근입니다.');
    exit;
}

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
                <li class="partner-inquiry__step--active"><span><span class="partner-inquiry__step-number jt-typo-en--08" lang="en">1</span><span class="partner-inquiry__step-title jt-typo--05">파트너 입점 혜택</span></span><i class="jt-guide--icon"><svg width="12" height="18" viewBox="0 0 12 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 16L9 8.91139L2 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10"/></svg></i></li>
                <li><span><span class="partner-inquiry__step-number jt-typo-en--08" lang="en">2</span><span class="partner-inquiry__step-title jt-typo--05">파트너 정보 입력</span></span><i class="jt-guide--icon"><svg width="12" height="18" viewBox="0 0 12 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 16L9 8.91139L2 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10"/></svg></i></li>
                <li><span><span class="partner-inquiry__step-number jt-typo-en--08" lang="en">3</span><span class="partner-inquiry__step-title jt-typo--05">입점문의 완료</span></span></li>
            </ol><!-- .partner-inquiry__step -->
            */ ?>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="wrap">
            
            <div class="partner-inquiry__banner">
                <div class="partner-inquiry__banner-image">
                    <figure class="jt-lazyload">
                        <span class="jt-lazyload__color-preview"></span>
                        <img width="750" height="440" data-unveil="/@resource/images/sub/banner-partner-inquiry.jpg" src="/@resource/images/layout/blank.gif" alt="">
                        <noscript><img src="/@resource/images/sub/banner-partner-inquiry.jpg" alt=""></noscript>
                    </figure>
                </div><!-- .partner-inquiry__banner-image -->
                <div class="partner-inquiry__banner-content">
                    <b class="partner-inquiry__banner-title jt-typo-en--03" lang="en">하이디플와 <br class="tmbr"/>함께 할 파트너사를 모십니다.</b>
                    <p class="partner-inquiry__banner-desc jt-typo--05">파트너 입점문의를 등록해 주시면 <br class="tmbr"/>매니저가 검토 후 빠른 시일 내에 연락드리겠습니다.</p>
                </div><!-- .partner-inquiry__banner-content -->
            </div><!-- .partner-inquiry__banner -->

            <div class="partner-inquiry__service">
                <h2 class="jt-typo-en--03" lang="en">하이디플와 함께 하시면 <br/>다음과 같은 혜택을 누릴 수 있어요!</h2>
                <div class="partner-inquiry__service-list">

                    <div class="partner-inquiry__service-item">
                        <div class="partner-inquiry__service-icon">
                            <figure class="jt-lazyload">
                                <span class="jt-lazyload__color-preview"></span>
                                <img width="750" height="440" data-unveil="/@resource/images/sub/partner-inquiry-service-01.svg" src="/@resource/images/layout/blank.gif" alt="">
                                <noscript><img src="/@resource/images/sub/partner-inquiry-service-01.svg" alt=""></noscript>
                            </figure>
                        </div><!-- .partner-inquiry__service-icon -->
                        <div class="partner-inquiry__service-content">
                            <b class="partner-inquiry__service-title jt-typo--04">파트너사 홍보</b>
                            <p class="partner-inquiry__service-desc jt-typo--07">파트너사의 설치 사례와 기업을 하이디플 <br class="tbr"/>내/외부 매체를 통해 홍보해 드립니다.</p>
                        </div><!-- .partner-inquiry__service-content -->
                    </div><!-- .partner-inquiry__service-item -->

                    <div class="partner-inquiry__service-item">
                        <div class="partner-inquiry__service-icon">
                            <figure class="jt-lazyload">
                                <span class="jt-lazyload__color-preview"></span>
                                <img width="750" height="440" data-unveil="/@resource/images/sub/partner-inquiry-service-02.svg" src="/@resource/images/layout/blank.gif" alt="">
                                <noscript><img src="/@resource/images/sub/partner-inquiry-service-02.svg" alt=""></noscript>
                            </figure>
                        </div><!-- .partner-inquiry__service-icon -->
                        <div class="partner-inquiry__service-content">
                            <b class="partner-inquiry__service-title jt-typo--04">무료 연결 서비스</b>
                            <p class="partner-inquiry__service-desc jt-typo--07">요구사항이 구체화된 프로젝트를 수시로 연결해 드리며, <br class="tbr"/>별도 서비스 비용을 받지 않습니다.</p>
                        </div><!-- .partner-inquiry__service-content -->
                    </div><!-- .partner-inquiry__service-item -->

                    <div class="partner-inquiry__service-item">
                        <div class="partner-inquiry__service-icon">
                            <figure class="jt-lazyload">
                                <span class="jt-lazyload__color-preview"></span>
                                <img width="750" height="440" data-unveil="/@resource/images/sub/partner-inquiry-service-03.svg" src="/@resource/images/layout/blank.gif" alt="">
                                <noscript><img src="/@resource/images/sub/partner-inquiry-service-03.svg" alt=""></noscript>
                            </figure>
                        </div><!-- .partner-inquiry__service-icon -->
                        <div class="partner-inquiry__service-content">
                            <b class="partner-inquiry__service-title jt-typo--04">콘텐츠 무료 제작</b>
                            <p class="partner-inquiry__service-desc jt-typo--07">설치사례 촬영 요청 시 촬영 장비와 감독님을 파견하여 <br class="tbr"/>고품질의 콘텐츠를 무료로 제작해 드립니다.</p>
                        </div><!-- .partner-inquiry__service-content -->
                    </div><!-- .partner-inquiry__service-item -->

                </div><!-- .partner-inquiry__service-list -->
            </div><!-- .partner-inquiry__service -->

            <div class="partner-inquiry__btns">
                <a href="./form" class="jt-btn__basic"><span>파트너스 정보 입력하기</span></a>
            </div><!-- .partner-inquiry__btns -->

        </div><!-- .wrap -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>