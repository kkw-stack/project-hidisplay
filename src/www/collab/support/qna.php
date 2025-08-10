<?php
include $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$member = array();
$partner_names = [];

try {
    if (Session::get('tm_seq')) {
        $member = Container::instance()->resolve(MemberService::class)->get_data(Session::get('tm_seq'));
    }

    if (Utils::get('seq', $_GET)) {
        if (!in_array(Utils::get('seq', $_GET), Session::get('qna', array()))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = Container::instance()->resolve(QnaService::class)->get_data(Utils::get('seq', $_GET));

        if (empty($data)) {
            throw new Exception('해당 견적 상담 정보를 찾을 수 없습니다.');
        }
    }

    try {
        $partner_names = Container::instance()->resolve(PartnerService::class)->get_active_partner_names();
    } catch (Exception $e) {
        $partner_names = [];
    }
} catch (Exception $e) {
    Utils::page_move('/collab/support/qna', $e->getMessage());
}

$og_title = '문의하기 | 하이디플';
$site_title = '문의하기 | 하이디플';
$og_description = '하이디플에 궁금하신 내용을 문의해 보세요. 빠른 시일 내에 안내해 드리겠습니다.';
$site_description = '하이디플에 궁금하신 내용을 문의해 보세요. 빠른 시일 내에 안내해 드리겠습니다.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>

<div class="article qna">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">문의하기</h1>
            <p class="article__desc jt-typo--05">문의하신 내용은 빠른 시일 내에 기입된 이메일을 통해 안내해 드리겠습니다.</p>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="qna article-section">
            <div class="wrap-narrow">
                <div class="qna__content">
                    <form id="frm_qna" class="jt-form" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />

                        <h2 class="jt-form__title jt-typo--04">기본 정보 입력</h2>

                        <div class="jt-form__wrap">
                            <div class="jt-form__data jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__name">이름</label>
                                <div class="jt-form__field-wrap">
                                    <input type="text" inputmode="text" name="name" id="field__name" class="jt-form__field jt-typo--07" placeholder="이름을 입력해 주세요." value="<?php echo (Utils::get('seq', $_GET)) ? Utils::the_escape('name', $data) : Utils::get_escape('tm_name', $member); ?>" />
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->

                            <div class="jt-form__data jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__tel">휴대폰 번호</label>
                                <div class="jt-form__field-wrap">
                                    <input type="text" inputmode="tel" name="phone" id="field__tel" class="jt-form__field jt-typo--07" maxlength="13" placeholder="휴대폰 번호를 입력해 주세요." value="<?php echo (Utils::get('seq', $_GET)) ? Utils::the_escape('phone', $data) : Utils::get_escape('tm_phone', $member); ?>" />
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->

                            <div class="jt-form__data jt-form--required jt-form--full">
                                <label class="jt-form__label jt-typo--06" for="field__email">이메일</label>
                                <div class="jt-form__field-wrap">
                                    <input type="text" inputmode="email" name="email" id="field__email" class="jt-form__field jt-typo--07" placeholder="이메일을 입력해 주세요." value="<?php echo (Utils::get('seq', $_GET)) ? Utils::the_escape('email', $data) : Utils::get_escape('tm_email', $member); ?>" autocapitalize="off" />
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->
                        </div><!-- .jt-form__wrap -->

                        <h2 class="jt-form__title jt-typo--04">상세 정보 입력</h2>

                        <div class="jt-form__wrap">
                            <div class="jt-form__data jt-form--full jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__content">문의 내용</label>
                                <div class="jt-form__field-wrap">
                                    <textarea inputmode="text" name="content" id="field__content" class="jt-form__field jt-typo--07" placeholder="문의 내용을 입력해 주세요."><?php Utils::the('content', $data); ?></textarea>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->
                        </div><!-- .jt-form__wrap -->

                        <div class="jt-agreement">
                            <div class="jt-agreement__accordion">
                                <div class="jt-agreement__title">
                                    <div class="jt-checkbox jt-form__data jt-form--required">
                                        <div class="jt-form__field-wrap">
                                            <label class="jt-form__label"><input type="checkbox" name="agreement_privacy" value="Y" <?php Utils::the_checked('agreement_privacy', $data, 'N', 'Y'); ?>><span class="jt-typo--07"><span class="jt-agreement--required">(필수)</span> 개인정보 수집 및 이용에 동의</span></label>
                                            <button type="button" class="jt-agreement__control">
                                                <i class="jt-guide--icon">
                                                    <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#666" stroke-width="2" stroke-miterlimit="10" />
                                                    </svg>
                                                </i>
                                            </button><!-- .jt-agreement__control -->
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-checkbox -->
                                </div><!-- .jt-agreement__title -->
                                <div class="jt-agreement__content">
                                    <div class="jt-nicescroll">
                                        <div class="jt-nicescroll__content">
                                            <div class="jt-typo-en--09">
                                                <p>개인정보 수집&middot;이용 동의</p>
                                                <p>‘hidipl.com'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 하이디플 업무 수행에 필요한 범위 내에서 귀하의 개인정보를 수집&middot;이용하는데 동의를 받고자 합니다.</p>
                                                <ol>
                                                    <li>개인정보의 수집&middot;이용에 대한 동의<br/>
                                                        <ul>
                                                            <li>수집하는 개인정보 항목<br/>
                                                                하이디플는 아래와 같은 개인정보를 수집하고 있습니다.
                                                                <p>[필수항목]</p>
                                                                <ul>
                                                                    <li>이름, 휴대전화번호, 이메일<br/>
                                                                        ※필수항목은 개인정보 처리를 위한 최소한의 항목입니다.
                                                                    </li>
                                                                </ul>
                                                            </li>
                                                            <li>개인정보의 수집&middot;이용 목적<br/>
                                                                하이디플는 다음과 같은 목적을 위하여 개인정보를 수집하고 있습니다.
                                                                <ul>
                                                                    <li>문의 사항 처리</li>
                                                                </ul>
                                                            </li>
                                                            <li>수집 개인정보의 보유 및 이용기간<br/>
                                                                하이디플는 개인정보 수집&middot;이용 목적이 달성된 후에는 해당 정보를 지체 없이 파기합니다.<br/>
                                                                단, 관련 법률의 규정 및 내부방침에 의해 일정기간 보유해야 할 필요가 있을 경우 다음과 같이 보유합니다.
                                                                <p>[문의 사항 처리]</p>
                                                                <ul>
                                                                    <li>보유 사항 : 수집항목</li>
                                                                    <li>보유 이유 : 내부방침</li>
                                                                    <li>보유 기간 : 문의 사항 접수 후 3년. 단, 관계법령에서 일정 기간 동안 정보보관 의무를 부과하는 경우 해당 기간 동안 보유</li>
                                                                </ul>
                                                            </li>
                                                            <li>개인정보 수집 동의 거부 권리 및 불이익 사항<br/>
                                                                정보주체는 개인정보 수집에 대한 동의를 거부할 권리가 있습니다. 단, 미동의 시 고객이 요청하신 문의사항 답변이 제한될 수 있습니다.</li>
                                                        </ul>
                                                    </li>
                                                </ol>
                                                <p>하이디플는 위 동의 받은 사항이 변경되는 경우, 공지 또는 재동의 받도록 하겠습니다.<br/>
                                                또한 위 동의사항은 홈페이지 메인 하단 ‘개인정보처리방침’을 통해 언제든지 위 사항을 확인할 수 있습니다.</p>
                                            </div><!-- .jt-editor -->
                                        </div><!-- .jt-nicescroll__content -->
                                    </div><!-- .jt-nicescroll -->
                                </div><!-- .jt-agreement__content -->
                            </div><!-- .jt-agreement__accordion -->
                            <div class="jt-agreement__accordion">
                                <div class="jt-agreement__title">
                                    <div class="jt-checkbox jt-form__data jt-form--required">
                                        <div class="jt-form__field-wrap">
                                            <label class="jt-form__label"><input type="checkbox" name="agreement_provide" value="Y" <?php Utils::the_checked('agreement_provide', $data, 'N', 'Y'); ?>><span class="jt-typo-en--07" lang="en"><span class="jt-agreement--required">(필수)</span> 개인정보 제3자 제공 동의</span></label>
                                            <button type="button" class="jt-agreement__control">
                                                <i class="jt-guide--icon">
                                                    <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#666" stroke-width="2" stroke-miterlimit="10" />
                                                    </svg>
                                                </i>
                                            </button><!-- .jt-agreement__control -->
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-checkbox -->
                                </div><!-- .jt-agreement__title -->
                                <div class="jt-agreement__content">
                                    <div class="jt-nicescroll">
                                        <div class="jt-nicescroll__content">
                                            <div class="jt-typo-en--09">
                                                <p>개인정보 제3자 제공 동의</p>
                                                <p>‘hidipl.com'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 문의하신 내용에 대한 자세한 답변을 위해 귀하의 개인정보를 수집·이용하는데 동의를 받고자 합니다.</p>
                                                <p>동의하지 않는 경우 하이디플 공식 파트너를 통한 문의사항 답변 제공이 제한됩니다.</p>
                                                <ol>
                                                    <li>개인정보를 제공 받는자 : <?php echo (!empty($partner_names) ? htmlspecialchars(implode(', ', $partner_names)) : '-'); ?></li>
                                                    <li>개인정보를 제공 받는 자의 개인정보 이용 목적 : 파트너를 통한 문의 처리 결과 답변</li>
                                                    <li>제공하려는 개인정보의 항목 : 이름, 휴대전화번호, 이메일</li>
                                                    <li>개인정보를 제공 받는 자의 개인정보 보유 및 이용기간 : 개인정보 이용 목적 달성 시(서비스 이용 시)까지. 단, 관계법령에서 일정 기간 동안 정보보관 의무를 부과하는 경우 해당 기간 동안 보유</li>
                                                </ol>
                                            </div><!-- .jt-editor -->
                                        </div><!-- .jt-nicescroll__content -->
                                    </div><!-- .jt-nicescroll -->
                                </div><!-- .jt-agreement__content -->
                            </div><!-- .jt-agreement__accordion -->
                        </div><!-- .jt-agreement -->

                        <div class="jt-form__control">
                            <button type="submit" class="jt-btn__basic">
                                <span>문의 등록하기</span>
                            </button><!-- .jt-btn__basic -->
                        </div><!-- .jt-form__control -->
                    </form><!-- .jt-form -->
                </div><!-- .qna__content -->
            </div><!-- .wrap -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
    jQuery(function ($) {

        var isSubmit = false;

        $('[name=phone]').on('keydown' ,function(event) {
            JT_HELPER.validator.tel( $(this).val(), event );
        });

        $('#frm_qna').on('submit', function ( e ) {

            if( isSubmit ) { return false; }

            try {
                isSubmit = true;

                var $form = $(this);
                var data = new FormData(this);
                var has_error = false;
                var phone_regex = new RegExp(/^010-?[0-9]{4}-?[0-9]{4}$/);
                var email_regex = new RegExp(/^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/);
                var $target;

                $('.jt-form__explain--error', $form).remove();

                $target = $('[name="name"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">이름을 입력해 주세요.</p>');
                    has_error = true;
                }
                
                $target = $('[name="phone"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">휴대폰 번호를 입력해 주세요.</p>');
                    has_error = true;
                } else if (!phone_regex.test($target.val())) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">SMS수신이 가능한 휴대전화번호를 입력해 주세요.</p>');
                    has_error = true;
                }

                $target = $('[name="email"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">이메일을 입력해 주세요.</p>');
                    has_error = true;
                } else if (!email_regex.test($target.val())) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">유효한 이메일을 입력해 주세요.</p>');
                    has_error = true;
                }
                /*
                $target = $('[name="type"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">문의 유형을 선택해 주세요.</p>');
                    has_error = true;
                }
                */
                $target = $('[name="content"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">문의 내용을 선택해 주세요.</p>');
                    has_error = true;
                }

                $target = $('[name="agreement_privacy"]', $form);
                if (!$target.prop('checked')) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">개인정보 수집 및 이용에 동의해 주세요.</p>');
                    has_error = true;
                }

                $target = $('[name="agreement_provide"]', $form);
                if (!$target.prop('checked')) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">개인정보 제3자 제공에 동의해 주세요.</p>');
                    has_error = true;
                }

                if (has_error === false) {
                    JT_HELPER.sender.post('/collab/support/proc/save_qna', data, function (res) {
                        if (res.code) {
                            location.href = '/collab/support/qna_complete?seq=' + res.key;
                        } else {
                            alert(res.msg);
                            isSubmit = false;
                        }
                    });
                } else {

                    $('.jt-form__explain--error', $form).eq(0).closest('.jt-form__field-wrap').find('[name]').focus();
                    $('.jt-form__explain--error', $form).show();
                    isSubmit = false;

                    // virtual keyboard check focus move
                    if ("VisualViewport" in window) {
                        if( visualViewport.height < window.innerHeight ){
                            var $input = $('.jt-form__explain--error', $form).eq(0).closest('.jt-form__field-wrap').find('[name]'),
                                offsetY = ($input.offset().top - (visualViewport.height / 2) + ($input.outerHeight() / 2));
                            window.scrollTo(0, offsetY);
                        }
                    }
                }
            } catch (e) {
                console.log(e);
            }

            return false;
        });
    });
</script>

</body>

</html>
