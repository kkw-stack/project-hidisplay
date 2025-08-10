<?php
if (!session_id()) {
    session_start();
}

$og_title = '로그인';
$site_title = '로그인';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; 

if (Session::get('member_info')) {
    Utils::page_move('/', '이미 로그인 하셨습니다.');
    exit;
}
?>

<div class="article account login">

    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">로그인</h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="article-section">
            <div class="wrap-narrow">
                <form class="jt-form" id="jt-account-form" autocomplete="off">
                    <input type="hidden" name="token" id="token" value="">
                    <div class="jt-form__wrap jt-form__account">
                        <div class="jt-form__data">

                            <div class="jt-form__field-wrap jt-form--full">
                                <input type="text" inputmode="email" name="email" class="jt-form__field jt-typo--07" placeholder="이메일을 입력해 주세요." autocapitalize="off" />
                            </div><!-- .jt-form__field-wrap -->

                            <div class="jt-form__field-wrap jt-form--full">
                                <input type="password" inputmode="text" name="password" class="jt-form__field jt-typo--07" placeholder="비밀번호를 입력해 주세요." />
                            </div><!-- .jt-form__field-wrap -->

                            <div id="grecaptcha" style="display: none"></div>

                            <div class="jt-form__field-wrap jt-form--action">
                                <button class="jt-btn__basic jt-btn--type-02" type="submit" disabled><span>로그인</span></button>
                                <div class="jt-form__account-between">
                                    <div class="jt-checkbox">
                                        <label>
                                            <input type="checkbox" name="save-email">
                                            <span class="jt-typo--07">이메일 저장</span>
                                        </label>
                                    </div>
                                    <div class="jt-form__account-link">
                                        <a href="./find_id"><span class="jt-typo--07">아이디 찾기</span></a>
                                        <a href="./find_pw"><span class="jt-typo--07">비밀번호 찾기</span></a>
                                        <a href="./join_client"><span class="jt-typo--07">회원가입</span></a>
                                    </div>
                                </div>
                            </div><!-- .jt-form__field-wrap -->

                            <?php /*
                            <div class="jt-popup__wrap">
                                <a href="#jt-popup__snslogin" class="jt-popup__btn">
                                    <i class="jt-guide--icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="8" stroke="#888" stroke-width="2"/>
                                            <path d="M12 11L12 16" stroke="#888" stroke-width="2"/>
                                            <mask id="path-3-inside-1_2026_49202" fill="white">
                                            <ellipse cx="12" cy="9" rx="1" ry="1"/>
                                            </mask>
                                            <ellipse cx="12" cy="9" rx="1" ry="1" fill="#888"/>
                                            <path d="M11 9C11 8.44772 11.4477 8 12 8L12 12C13.6569 12 15 10.6569 15 9L11 9ZM12 8C12.5523 8 13 8.44772 13 9L9 9C9 10.6569 10.3431 12 12 12L12 8ZM13 9C13 9.55229 12.5523 10 12 10L12 6C10.3431 6 9 7.34315 9 9L13 9ZM12 10C11.4477 10 11 9.55228 11 9L15 9C15 7.34315 13.6569 6 12 6L12 10Z" fill="#888" mask="url(#path-3-inside-1_2026_49202)"/>
                                        </svg>
                                    </i>
                                    <span class="jt-typo--07">간편 로그인 공지</span>
                                </a>
                            </div><!-- .jt-popup__wrap -->
                            */ ?>
                        </div><!-- .jt-form__label -->
                    </div><!-- .jt-form__wrap -->
                </form><!-- .jt-form -->
            </div><!-- .wrap-narrow -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
    
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<div class="jt-popup__overlay" id="jt-popup__otp"></div><!-- SMS 인증 팝업 -->

<div class="jt-popup__overlay" id="jt-popup__snslogin">
    <div class="jt-popup__container">
        <div class="jt-popup__title">
            <b class="jt-typo--04">간편 로그인 공지</b>
            <a class="jt-popup__close" href="#">
                <span class="sr-only">닫기</span>
                <i class="jt-guide--icon">
                    <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M32 2L2.30152 31.6985" stroke="#bbb" stroke-width="2" />
                        <path d="M2 2L31.6985 31.6985" stroke="#bbb" stroke-width="2" />
                    </svg>
                </i>
            </a><!-- .jt-popup__close -->
        </div><!-- .popup_title -->
        <div class="jt-popup__content-container">
            <p class="jt-typo-en--07">※ SNS 계정 이용 간편 로그인 서비스가 23년 4월 1일 부로 종료되었습니다.</p>
            <br/>
            <p class="jt-typo-en--07">가입 시 입력한 이메일(ID)로 <b>[비밀번호 찾기]</b>를 활용해 비밀번호 설정 후 서비스를 이용해 주세요.</p>
            <br/>
            <p class="jt-typo-en--07">자세한 내용은 공지사항을 확인해 주세요.</p>
        </div><!-- .jt-popup__content-container -->
        <div class="jt-popup__btn-wrap">
            <a href="/collab/support/notice_view?seq=20" class="jt-popup__action jt-popup__action--secondary"><span class="jt-typo--07">공지사항 바로가기</span></a>
            <a href="./find_pw" class="jt-popup__action jt-popup__action--primary"><span class="jt-typo--07">비밀번호 찾기</span></a>
        </div><!-- .jt-popup__btn-wrap -->
    </div><!-- .jt-popup__container -->
</div><!-- .jt-popup__overlay -->

<!-- //구글 api 사용을 위한 스크립트 -->
<script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&amp;render=explicit" async defer></script>

<script>

    var onloadCallback = function() {
        try {
            grecaptcha.render('grecaptcha', {
                'sitekey' : '6LdPZ7AqAAAAAMXwbZ1TlKL9OS-49d9yby3XoA1-',
                'callback' : function( res ){
                    $('#token').val( res );
                }
            });
        } catch ( err ) {
            console.log( err )
        }
    }

</script>


</body>
</html>
