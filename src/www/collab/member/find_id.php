<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

if (Session::get('member_info')) {
    Utils::page_move('/', '이미 로그인 하셨습니다.');
    exit;
}

$email = '';
if (!empty($_POST)) {
    try {
        $encryptService = Container::instance()->resolve(EncryptService::class);
        $otpService = Container::instance()->resolve(OtpService::class);
        $memberService = Container::instance()->resolve(MemberService::class);

        $member = $memberService->get_user_by_name_phone($_POST);

        $otpService->verify($_POST);

        if (Utils::get('tm_email', $member)) {
            $email = $encryptService->mask(explode('@', Utils::get('tm_email', $member))[0]) . '@' . explode('@', Utils::get('tm_email', $member))[1];
        } else {
            throw new Exception();
        }
    } catch (Exception $e) {
        Utils::page_move('/collab/member/find_id', '일치하는 계정을 찾지 못했습니다. 회원정보를 다시 확인해주세요.');
        exit;
    }
}

$og_title = '아이디(이메일) 찾기';
$site_title = '아이디(이메일) 찾기';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article account">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">아이디(이메일) 찾기</h1>
            <?php if (!empty($member) && !empty($email)): ?>
            <p class="article__desc jt-typo--05">입력하신 정보로 가입된 아이디를 찾았습니다.</p>
            <?php endif; ?>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="article-section">
            <div class="wrap-narrow">
                <?php if (!empty($member) && !empty($email)): ?>
                    <div class="jt-form__wrap jt-form__account">
                        <div class="jt-form__data">
                            <div class="jt-form__field-wrap">
                                <div class="jt-form__account-field">
                                    <span class="jt-form--useremail jt-typo-en--09"><?php echo $email; ?></span>
                                    <span class="jt-form--registered jt-typo-en--09">가입일 : <?php Utils::the_date('regdate', $member, 'Y.m.d'); ?></span>
                                </div>
                            </div><!-- .jt-form__field-wrap -->
                            <div class="jt-form__field-wrap jt-form--action">
                                <a class="jt-btn__basic jt-btn--type-02" href="/collab/member/login"><span>로그인</span></a>
                                <p class="jt-form--explain jt-typo--08">비밀번호가 기억나지 않으세요? <a href="./find_pw">비밀번호 찾기</a></p>
                            </div>
                        </div><!-- .jt-form__label -->
                    </div><!-- .jt-form__wrap -->
                <?php else: ?>
                    <form class="jt-form" id="jt-account-form" method="post" autocomplete="off">
                        <div class="jt-form__wrap jt-form__account">
                            <div class="jt-form__data">
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="name" class="jt-form__field jt-typo--07" placeholder="이름을 입력해 주세요." value="<?php echo htmlspecialchars(Utils::get('name', $_POST)); ?>" />
                                </div><!-- .jt-form__field-wrap -->
                                <div class="jt-certificator jt-form__field-wrap">
                                    <div class="jt-form__field-wrap jt-form--certify">
                                        <input type="text" inputmode="tel" name="phone" class="jt-form__field jt-typo--07" placeholder="휴대폰 번호를 입력해 주세요." maxlength="13" value="<?php echo htmlspecialchars(Utils::get('phone', $_POST)); ?>" />
                                        <button class="jt-form__btn jt-form__btn-code" type="button"><span class="jt-typo--06"><em>인증번호 </em>발송</span></button>
                                    </div><!-- .jt-form__field-wrap -->
                                    <div class="jt-form__field-wrap jt-form--certify jt-form--code">
                                        <input type="text" inputmode="numeric" name="certify" class="jt-form__field jt-form__field-code jt-typo--07" placeholder="인증번호를 입력해주세요." autocomplete="one-time-code" />
                                        <button class="jt-form__btn jt-form__btn-confirm" type="button"><span class="jt-typo--06">확인</span></button>
                                    </div><!-- .jt-form__field-wrap -->
                                </div>
                                <div class="jt-form__field-wrap jt-form--action">
                                    <button class="jt-btn__basic jt-btn--type-02" type="submit"><span>아이디 찾기</span></button>
                                    <div class="jt-form__account-link">
                                        <a href="./login"><span class="jt-typo--07">로그인</span></a>
                                        <a href="./find_pw"><span class="jt-typo--07">비밀번호 찾기</span></a>
                                        <a href="./join_client"><span class="jt-typo--07">회원가입</span></a>
                                    </div>
                                </div>
                            </div><!-- .jt-form__label -->
                        </div><!-- .jt-form__wrap -->
                    </form><!-- .jt-form -->
                <?php endif; ?>
            </div><!-- .wrap-narrow -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->


<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>

    var $form = $('.jt-certificator');

    var certificator = new JtCertificator( $form[0], {
        requireFields: [
            $('#jt-account-form [name=name]')[0]
        ],
        ajaxUrl: '/collab/member/proc/proc_find_id',
        completeText: '<span class="jt-typo--06"><em>인증 </em>완료</span>'
    });

    $('#jt-account-form').on('submit', function(){
        var formData = new FormData(this);

        if ( !certificator.complete ) {
            alert('휴대폰 인증을 진행해주세요.');
            return false;
        }

        if (!formData.get('name')) {
            alert('이름을 입력해주세요.');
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
    });
</script>

</body>
</html>
