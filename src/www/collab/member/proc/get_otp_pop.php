<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$otp_query = "select * from tbl_otp where to_pseq = '{$pseq}' and status = 'Y'";
$otp_data = _MQ_assoc($otp_query);

$member_query = "select * from tbl_member where tm_refPartner = '{$pseq}'";
$member_data = _MQ($member_query);

$partner_query = "select * from tbl_partner where tp_seq = '{$pseq}' and status = 'Y'";
$partner_data = _MQ($partner_query);
?>

<div class="jt-popup__container">
    <div class="jt-popup__title">
        <b class="jt-typo--04">OTP 인증</b>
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
                <div class="jt-otp__selector <?php echo ( ( !empty( $otp_data ) || ( $partner_data['tp_authentication'] == 'A' ) ) ? 'jt-otp--active' : '' ) ?>">
                    <div class="jt-form__wrap">
                        <div class="jt-form__data">
                            <input type="hidden" name="otp-phone" value="<?php echo $enc->decrypt($member_data['tm_phone'])?>" />
                            <input type="hidden" name="otp-email" value="<?php echo $enc->decrypt($member_data['tm_email'])?>" />
                            <b class="jt-form__label jt-typo--06"><?php echo $member_data['tm_name'];?></b>
                            <div class="jt-form__field-wrap">
                                <div class="jt-radiobox">
                                    <?php if ($partner_data['tp_authentication'] == 'P'): ?>
                                        <label>
                                            <input type="radio" name="otp" class="jt-otp__type--phone">
                                            <span class="jt-typo--07"><?php echo $enc->decrypt($member_data['tm_phone'])?></span>
                                        </label>
                                    <?php elseif ($partner_data['tp_authentication'] == 'E'): ?>
                                        <label>
                                            <input type="radio" name="otp" class="jt-otp__type--email">
                                            <span class="jt-typo--07"><?php echo $enc->decrypt($member_data['tm_email'])?></span>
                                        </label>
                                    <?php endif; ?> 
                                </div><!-- .jt-radiobox -->
                                
                                <?php if ($partner_data['tp_authentication'] == 'A'): ?>
                                    <div class="jt-radiobox">
                                        <label>
                                            <input type="radio" name="otp" class="jt-otp__type--phone">
                                            <span class="jt-typo--07"><?php echo $enc->decrypt($member_data['tm_phone'])?></span>
                                        </label>
                                    </div><!-- .jt-radiobox -->
                                    <div class="jt-radiobox">
                                        <label>
                                            <input type="radio" name="otp" class="jt-otp__type--email">
                                            <span class="jt-typo--07"><?php echo $enc->decrypt($member_data['tm_email'])?></span>
                                        </label>
                                    </div><!-- .jt-radiobox -->
                                <?php endif; ?>
                            </div><!-- .jt-form__field-wrap -->
                        </div><!-- .jt-form__data -->
                        
                        <?php foreach ($otp_data as $key => $val):?>
                            <div class="jt-form__data">
                                <input type="hidden" name="otp-phone" value="<?php echo $enc->decrypt($val['to_phone'])?>" />
                                <input type="hidden" name="otp-email" value="<?php echo $enc->decrypt($val['to_email'])?>" />
                                <b class="jt-form__label jt-typo--06"><?php echo $val['to_name'];?></b>
                                <div class="jt-form__field-wrap">
                                    <div class="jt-radiobox">
                                        <?php if ($val['to_authentication'] == 'P'): ?>
                                            <label>
                                                <input type="radio" name="otp" class="jt-otp__type--phone">
                                                <span class="jt-typo--07"><?php echo $enc->decrypt($val['to_phone'])?></span>
                                            </label>
                                        <?php elseif ($val['to_authentication'] == 'E'): ?>
                                            <label>
                                                <input type="radio" name="otp" class="jt-otp__type--email">
                                                <span class="jt-typo--07"><?php echo $enc->decrypt($val['to_email'])?></span>
                                            </label>
                                        <?php endif; ?>
                                    </div><!-- .jt-radiobox -->
                                        
                                    <?php if ($val['to_authentication'] == 'A'): ?>
                                        <div class="jt-radiobox">
                                            <label>
                                                <input type="radio" name="otp" class="jt-otp__type--phone">
                                                <span class="jt-typo--07"><?php echo $enc->decrypt($val['to_phone'])?></span>
                                            </label>
                                        </div><!-- .jt-radiobox -->

                                        <div class="jt-radiobox">
                                            <label>
                                                <input type="radio" name="otp" class="jt-otp__type--email">
                                                <span class="jt-typo--07"><?php echo $enc->decrypt($val['to_email'])?></span>
                                            </label>
                                        </div><!-- .jt-radiobox -->
                                    <?php endif; ?>
                                    
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->
                        <?php endforeach; ?>
                    </div><!-- .jt-form__wrap -->
                </div><!-- .jt-otp__selector -->

                <div class="jt-otp__field <?php echo ( ( empty($otp_data) && ( $partner_data['tp_authentication'] != 'A' ) ) ? 'jt-otp--active' : '' ) ?>">
                    <input type="hidden" name="certify" />
                    <div class="jt-otp__code-wrap">
                        <div class="jt-otp__code">
                            <label><input type="number" inputmode="numeric" class="jt-form__field jt-typo--05" autocomplete="one-time-code" readonly /></label>
                            <label><input type="number" inputmode="numeric" class="jt-form__field jt-typo--05" autocomplete="one-time-code" readonly /></label>
                            <label><input type="number" inputmode="numeric" class="jt-form__field jt-typo--05" autocomplete="one-time-code" readonly /></label>
                            <label><input type="number" inputmode="numeric" class="jt-form__field jt-typo--05" autocomplete="one-time-code" readonly /></label>
                        </div><!-- .jt-otp__code -->
                        <time class="jt-otp__timer jt-typo--09">03:00</time>
                    </div><!-- .jt-otp__code-wrap -->
                    <p class="jt-otp__desc jt-typo--07">OTP 인증 코드가 고객님의 <span class="jt-otp__type--output"></span> 전송되었습니다. <br/>계속하려면 인증번호를 입력하십시오. <button type="button" class="jt-btn__underline jt-btn__underline--negative jt-btn--type-04 jt-otp__code--request"><span>OTP 재발송</span></button></p>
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