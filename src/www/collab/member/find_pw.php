<?php
$og_title = '비밀번호 찾기';
$site_title = '비밀번호 찾기';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';

if (Session::get('member_info')) {
    Utils::page_move('/', '이미 로그인 하셨습니다.');
    exit;
}
?>

<div class="article account">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">비밀번호 찾기</h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="article-section">
            <div class="wrap-narrow">
                <form class="jt-form" id="jt-account-form" autocomplete="off">
                    <div class="jt-form__wrap jt-form__account">
                        <div class="jt-form__data">
                            <div class="jt-form__field-wrap jt-form--full">
                                <input type="text" inputmode="text" name="name" class="jt-form__field jt-typo--07" placeholder="이름을 입력해 주세요." />
                            </div><!-- .jt-form__field-wrap -->
                            <div class="jt-form__field-wrap jt-form--full">
                                <input type="text" inputmode="email" name="email" class="jt-form__field jt-typo--07" placeholder="이메일을 입력해 주세요." autocapitalize="off" />
                            </div><!-- .jt-form__field-wrap -->
                            <div class="jt-certificator jt-form__field-wrap">
                                <div class="jt-form__field-wrap jt-form--certify">
                                    <input type="text" inputmode="tel" name="phone" class="jt-form__field jt-typo--07" maxlength="13" placeholder="휴대폰 번호를 입력해 주세요." />
                                    <button class="jt-form__btn jt-form__btn-code" type="button"><span class="jt-typo--06"><em>인증번호 </em>발송</span></button>
                                </div><!-- .jt-form__field-wrap -->
                                <div class="jt-form__field-wrap jt-form--certify jt-form--code">
                                    <input type="text" inputmode="numeric" name="certify" class="jt-form__field jt-form__field-code jt-typo--07" placeholder="인증번호를 입력해주세요." autocomplete="one-time-code" />
                                    <button class="jt-form__btn jt-form__btn-confirm" type="button"><span class="jt-typo--06">확인</span></button>
                                </div><!-- .jt-form__field-wrap -->
                            </div>
                            <div class="jt-form__field-wrap jt-form--action">
                                <button class="jt-btn__basic jt-btn--type-02" id="btn-submit" type="submit"><span>임시 비밀번호 발송</span></button>
                                <div class="jt-form__account-link">
                                    <a href="./login"><span class="jt-typo--07">로그인</span></a>
                                    <a href="./find_id"><span class="jt-typo--07">아이디 찾기</span></a>
                                    <a href="./join_client"><span class="jt-typo--07">회원가입</span></a>
                                </div>
                            </div>
                        </div><!-- .jt-form__label -->
                    </div><!-- .jt-form__wrap -->
                </form>
            </div><!-- .wrap-narrow -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->


<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>

    var $form = $('.jt-certificator');

    var ceriticator = new JtCertificator( $form[0], {
        requireFields: [
            $('#jt-account-form [name=name]')[0],
            $('#jt-account-form [name=email]')[0]
        ],
        ajaxUrl: '/collab/member/proc/proc_reset_password_certification',
        completeText: '<span class="jt-typo--06"><em>인증 </em>완료</span>',
        sendBeforeFn: function(){
            if (!JT_HELPER.validator.email($('#jt-account-form input[name=email]').val())) {
                alert("이메일 형식에 맞게 입력해주세요.");
                return false;
            }
        }
    });

    $('#jt-account-form').on('submit', function(e){
        e.preventDefault();

        var formData = new FormData(this);

        if (!ceriticator.complete) {
            alert('휴대폰 인증을 진행해주세요.');
            return false;
        }

        if (!formData.get('name')) {
            alert('이름을 입력해주세요.');
            return false;
        }

        if (!formData.get('email')) {
            alert('이메일을 입력해주세요.');
            return false;
        } else if (!JT_HELPER.validator.email(formData.get('email'))) {
            alert("이메일 형식에 맞게 입력해주세요.");
            return false;
        }

        if (!formData.get('phone')) {
            alert('휴대폰 번호를 입력해주세요.');
            return false;
        }

        if (!formData.get('certify')) {
            alert('인증번호를 입력해주세요.');
            return false;
        }

        formData.append('action', 'reset_password');

        JT_HELPER.sender.post(
            '/collab/member/proc/proc_reset_password_certification',
            formData,
            function (res) {
                alert(res.msg);

                if(res.code){
                    location.href = '/collab/member/login';
                }
            }
        );
    });
</script>

</body>
</html>
