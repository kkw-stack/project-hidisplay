<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/common.php';

try {
    if (!Utils::get('seq', $_POST)) {
        throw new Exception('잘못된 접근입니다.');
    }

    $data = Container::instance()->resolve(AdminAuthService::class)->get_data($_POST['seq']);

    if (!Utils::get('otp_phone', $data)) {
        throw new Exception('OTP 휴대폰번호가 등록되어 있지 않습니다.');
    }

    ob_start();
    ?>

    <div class="jt-popup__container">
        <div class="jt-popup__title">
            <b>OTP 인증</b>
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
            <div class="jt-nicescroll">
                <div class="jt-nicescroll__content">
                    <input type="hidden" name="seq" value="<?php Utils::the('mm_seq', $data); ?>" />

                    <div class="jt-otp__selector <?php echo ( count( Utils::get('otp_phone', $data) ) > 1 ) ? 'jt-otp--active' : '' ?>">
                        <div class="jt-form__wrap">
                            
                        <?php if (is_array(Utils::get('otp_phone', $data))): ?>
                            <?php foreach (Utils::get('otp_phone', $data) as $idx => $value): ?>
                                <div class="jt-form__data">
                                    <div class="jt-form__field-wrap">
                                        <div class="jt-radiobox">
                                            <label>
                                                <input type="radio" name="phone" class="jt-otp__type--phone" value="<?php echo $value; ?>">
                                                <span><?php echo $value; ?></span>
                                            </label>
                                        </div><!-- .jt-radiobox -->
                                    </div><!-- .jt-form__field-wrap -->
                                </div><!-- .jt-form__data -->
                            <?php endforeach; ?>
                        <?php endif; ?>

                        </div><!-- .jt-form__wrap -->
                    </div><!-- .jt-otp__selector -->

                    <div class="jt-otp__field  <?php echo ( count( Utils::get('otp_phone', $data) ) <= 1 ) ? 'jt-otp--active' : '' ?>">
                        <input type="hidden" name="certify" />
                        <div class="jt-otp__code-wrap">
                            <div class="jt-otp__code">
                                <label><input type="number" inputmode="numeric" autocomplete="one-time-code" /></label>
                                <label><input type="number" inputmode="numeric" autocomplete="one-time-code" /></label>
                                <label><input type="number" inputmode="numeric" autocomplete="one-time-code" /></label>
                                <label><input type="number" inputmode="numeric" autocomplete="one-time-code" /></label>
                            </div><!-- .jt-otp__code -->
                            <time class="jt-otp__timer">03:00</time>
                        </div><!-- .jt-otp__code-wrap -->
                        <p class="jt-otp__desc">OTP 인증 코드가 고객님의 휴대폰으로 전송되었습니다. <br/>계속하려면 인증번호를 입력하십시오. <button type="button" class="jt-otp__code--request"><span>OTP 재발송</span></button></p>
                    </div><!-- .jt-otp__field -->

                    <div class="jt-otp__loading">
                        <span class="jt-otp__loading-circle"></span>
                        <span class="jt-otp__loading-circle"></span>
                        <span class="jt-otp__loading-circle"></span>
                    </div><!-- .jt-otp__loading -->
                </div><!-- .jt-nicescroll__content -->
            </div><!-- .jt-nicescroll -->
        </div><!-- .jt-popup__content-container -->
    </div><!-- .jt-popup__container -->

    <?php
    $html = ob_get_clean();

    Utils::send_json(
        array(
            'code' => true,
            'html' => $html,
        )
    );
} catch (Exception $e) {
    Utils::send_json(
        array(
            'code' => false,
            'msg'  => $e->getMessage(),
        )
    );
}
