<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$member = array();
$data = array();
$partner_names = [];

$basic = array(
    array(
        'key'   => 'solution',
        'value' => 'solution_etc',
    ),
    array(
        'key'   => 'industry',
        'value' => 'industry_etc',
    ),
    array(
        'key'   => 'stages',
        'value' => 'stages_etc',
    ),
    array(
        'key'   => 'price',
        'value' => 'price_etc',
    ),
    array(
        'key'   => 'area',
        'value' => 'area_etc',
    ),
    array(
        'key'   => 'period',
        'value' => 'period_etc',
    ),
);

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

    if (empty(Utils::get('seq', $_GET))) {
        foreach ($basic as $row) {
            if (empty(Utils::get($row['key'], $_POST))) {
                Utils::page_move('/collab/consult/consult_form', '기본정보를 찾을수 없습니다.');
            } else if (Utils::get($row['key'], $_POST) == '기타' && empty(Utils::get($row['value'], $_POST))) {
                Utils::page_move('/collab/consult/consult_form', '기본정보를 찾을수 없습니다.');
            } 
        }
    }

    if (Session::get('tm_seq')) {
        $member = Container::instance()->resolve(MemberService::class)->get_data(Session::get('tm_seq'));
    }

    try {
        $partner_names = Container::instance()->resolve(PartnerService::class)->get_active_partner_names();
    } catch (Exception $e) {
        $partner_names = [];
    }
} catch (Exception $e) {
    Utils::page_move('/collab/consult/consult_form', $e->getMessage());
}

$og_title = '견적상담 | 하이디플';
$site_title = '견적상담 | 하이디플';
$og_description = '다양한 디스플레이 설치사례와 전문 파트너스를 살펴보고 견적을 문의해 보세요.';
$site_description = '다양한 디스플레이 설치사례와 전문 파트너스를 살펴보고 견적을 문의해 보세요.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>

<div class="article consult">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">상세정보 입력</h1>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="wrap-narrow">
            <form class="jt-form" method="post" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />
                <input type="hidden" name="modify" value="details" />

                <?php if (empty(Utils::get('seq', $_GET))): ?>
                    <?php foreach ($basic as $row): ?>
                        <input type="hidden" name="<?php echo $row['key']; ?>" value="<?php Utils::the_escape($row['key'], $_POST); ?>" />
                        
                        <?php if (Utils::get($row['key'], $_POST) == '기타'): ?>
                            <input type="hidden" name="<?php echo $row['value']; ?>" value="<?php Utils::the_escape($row['value'], $_POST); ?>" />
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (Utils::get('portfolio', $_POST)): ?>
                    <input type="hidden" name="portfolio" value="<?php Utils::the('portfolio', $_POST); ?>" />
                <?php endif; ?>

                <?php if (Utils::get('partner', $_POST)): ?>
                    <input type="hidden" name="partner" value="<?php Utils::the('partner', $_POST); ?>" />
                <?php endif; ?>

                <div class="jt-form__wrap">
                    <div class="jt-form__data jt-form--required">
                        <label class="jt-form__label jt-typo--06" for="field__name">이름</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="text" name="name" class="jt-form__field jt-typo--07" id="field__name" placeholder="이름을 입력해 주세요." value="<?php Utils::the('name', $data, Utils::get('tm_name', $member)); ?>" />
                            <!-- <p class="jt-form__explain jt-typo--10">이름을 입력해 주세요.</p> -->
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__data -->
                    <div class="jt-form__data jt-form--required">
                        <label class="jt-form__label jt-typo--06" for="field__tel">휴대폰 번호</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="tel" name="phone" class="jt-form__field jt-typo--07" id="field__tel" placeholder="휴대폰 번호를 입력해 주세요." data-type="phone" maxlength="13" value="<?php Utils::the('phone', $data, Utils::get('tm_phone', $member)); ?>" <?php echo (!empty(Session::get('tm_seq')) ? 'readonly' : ''); ?> />
                            <!-- <p class="jt-form__explain jt-typo--10">휴대폰 번호를 입력해 주세요.</p> -->
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__label -->
                    <div class="jt-form__data jt-form--required">
                        <label class="jt-form__label jt-typo--06" for="field__email">이메일</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="email" name="email" class="jt-form__field jt-typo--07" id="field__email" placeholder="이메일을 입력해 주세요." data-type="email" value="<?php Utils::the('email', $data, Utils::get('tm_email', $member)); ?>" autocapitalize="off" <?php echo (!empty(Session::get('tm_seq')) ? 'readonly' : ''); ?> />
                            <!-- <p class="jt-form__explain jt-typo--10">이메일을 입력해 주세요.</p> -->
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__label -->
                    <div class="jt-form__data">
                        <label class="jt-form__label jt-typo--06" for="field__company">기업명</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="text" name="company" class="jt-form__field jt-typo--07" id="field__company" placeholder="기업명을 입력해 주세요." value="<?php Utils::the_escape('company', $data); ?>" />
                            <!-- <p class="jt-form__explain jt-typo--10"></p> -->
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__label -->
                    <div class="jt-form__data jt-form--full jt-form--required">
                        <label class="jt-form__label jt-typo--06" for="field__content">문의 내용</label>
                        <div class="jt-form__field-wrap">
                            <textarea name="content" inputmode="text" class="jt-form__field jt-typo--07" id="field__content" placeholder="문의 내용을 입력해 주세요."><?php Utils::the('content', $data); ?></textarea>
                            <!-- <p class="jt-form__explain jt-typo--10">문의 내용을 입력해주세요.</p> -->
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__label -->
                    <div class="jt-form__data jt-form--full">
                        <label class="jt-form__label jt-typo--06" for="field__file">첨부파일</label>
                        <div class="jt-form__field-wrap jt-form__field--file">
                            <div class="jt-file-upload__wrapper">
                                <p class="jt-file-upload__text jt-typo--07">설치 예정 장소의 사진 또는 예시 자료를 첨부해 주시면 더욱 빠르고 정확한 상담이 가능합니다. <br/>10MB 이하 / 최대 10개 까지 업로드 가능합니다.</p>
                                <p class="jt-file-upload__extensions jt-typo--07">(첨부가능 : jpg, jpeg, gif, png, svg, zip, pdf, ppt, pptx, doc, docx, xls, xlsx, hwp, hwpx, stp, 7z, 7Z, heif, heic)</p>
                                <input type="file" name="file[]" class="jt-file-upload__hidden" id="field__file" multiple style="position: absolute; left: -9999px;">
                                <label for="field__file" class="jt-file-upload__btn jt-file-upload--action jt-typo--07 ">파일 업로드</label>
                            </div><!-- .jt-file-upload__wrapper -->
                            <div class="jt-file-upload__list <?php echo empty(Utils::get('files', $data)) ? 'jt-file--empty' : '' ?>">
                                <?php if (Utils::get('files', $data, array())): ?>
                                    <?php foreach (Utils::get('files', $data, array()) as $item): ?>
                                        <button type="button" class="jt-file-upload__item" data-file="<?php Utils::the('path', $item); ?>">
                                            <?php
                                                $filename = Utils::get('name', $item);
                                                $file_name = substr($filename, 0, strrpos($filename, "."));
                                                $file_ext = substr($filename, strrpos($filename, '.') + 1);
                                            ?>
                                            <span lang="en"><?php echo (mb_strlen($filename, 'utf-8') > 12 ) ? (mb_substr($file_name, 0, 12, 'utf-8').'....'.$file_ext) : $filename; ?></span>
                                            <i class="jt-guide--icon">
                                                <svg width="12" height="11" viewBox="0 0 12 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.57129 2L2.50022 9.07107" stroke="#aaa" stroke-width="2"></path>
                                                    <path d="M2.5 2L9.57107 9.07107" stroke="#aaa" stroke-width="2"></path>
                                                </svg>
                                            </i>
                                        </button>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__data -->
                </div><!-- .jt-form__wrap -->
                <div class="jt-agreement">
                    <div class="jt-agreement__accordion">
                        <div class="jt-agreement__title">
                            <div class="jt-checkbox jt-form--required">
                                <div class="jt-form__field-wrap">
                                    <label class="jt-form__label">
                                        <input type="checkbox" name="agreement_privacy" value="Y" <?php Utils::the_checked('agreement_privacy', $data, 'N', 'Y'); ?> /><span class="jt-typo--07"><span class="jt-agreement--required">(필수)</span> 개인정보 수집 및 이용에 동의</span>
                                    </label>
                                    <button type="button" class="jt-agreement__control">
                                        <i class="jt-guide--icon">
                                            <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#666" stroke-width="2" stroke-miterlimit="10" />
                                            </svg>
                                        </i>
                                    </button><!-- .jt-agreement__control -->
                                    <!-- <p class="jt-form__explain jt-typo--10">개인정보 수집 및 이용에 동의해 주세요.</p> -->
                                </div>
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
                                                        하이디플는 아래와 같은 개인정보를 수집하고 있습니다.<br/>
                                                        [필수항목]<br/>
                                                        <ul>
                                                            <li>이름, 휴대전화번호, 이메일, 기업명, 디스플레이 종류, 설치 업종, 설치 예산, 설치 지역, 설치 일정<br/>
                                                                ※ 필수항목은 개인정보 처리를 위한 최소한의 항목입니다.
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li>개인정보의 수집&middot;이용 목적<br/>
                                                        하이디플는 다음과 같은 목적을 위하여 개인정보를 수집하고 있습니다.
                                                        <ul>
                                                            <li>견적 상담</li>
                                                        </ul>
                                                    </li>
                                                    <li>수집 개인정보의 보유 및 이용기간<br/>
                                                        하이디플는 개인정보 수집&middot;이용 목적이 달성된 후에는 해당 정보를 지체 없이 파기합니다.<br/>
                                                        단, 관련 법률의 규정 및 내부방침에 의해 일정기간 보유해야 할 필요가 있을 경우 다음과 같이 보유합니다.<br/>
                                                        [견적 상담]<br/>
                                                        <ul>
                                                            <li>보유 사항 : 수집항목</li>
                                                            <li>보유 이유 : 내부방침</li>
                                                            <li>보유 기간 : 견적 상담 접수 후 5년. 단, 관계법령에서 일정 기간 동안 정보보관 의무를 부과하는 경우 해당 기간 동안 보유</li>
                                                        </ul>
                                                    </li>
                                                    <li>개인정보 수집 동의 거부 권리 및 불이익 사항<br/>
                                                        정보주체는 개인정보 수집에 대한 동의를 거부할 권리가 있습니다. 단, 미동의 시 고객이 요청하신 견적 상담 답변이 제한될 수 있습니다.</li>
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
                            <div class="jt-checkbox jt-form--required">
                                <div class="jt-form__field-wrap">
                                    <label class="jt-form__label">
                                        <input type="checkbox" name="agreement_provide" value="Y" <?php Utils::the_checked('agreement_provide', $data, 'N', 'Y'); ?> /><span class="jt-typo-en--07" lang="en"><span class="jt-agreement--required">(필수)</span> 개인정보 제3자 제공 동의</span>
                                    </label>
                                    <button type="button" class="jt-agreement__control">
                                        <i class="jt-guide--icon">
                                            <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#666" stroke-width="2" stroke-miterlimit="10" />
                                            </svg>
                                        </i>
                                    </button><!-- .jt-agreement__control -->
                                    <!-- <p class="jt-form__explain jt-typo-en--10" lang="en">개인정보 제3자 제공에 동의해 주세요.</p> -->
                                </div>
                            </div><!-- .jt-checkbox -->
                        </div><!-- .jt-agreement__title -->
                        <div class="jt-agreement__content">
                            <div class="jt-nicescroll">
                                <div class="jt-nicescroll__content">
                                    <div class="jt-typo-en--09">
                                        <p>개인정보 제3자 제공 동의</p>
                                        <p>‘hidipl.com'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 하이디플 견적 상담하기 서비스 수행을 위해 귀하의 개인정보를 수집·이용하는데 동의를 받고자 합니다.</p>
                                        <p>동의하지 않는 경우 하이디플 공식 파트너와 견적 상담 서비스 제공이 제한됩니다.</p>
                                        <ol>
                                            <li>개인정보를 제공 받는자 : <?php echo (!empty($partner_names) ? htmlspecialchars(implode(', ', $partner_names)) : '-'); ?></li>
                                            <li>개인정보를 제공받는자의 개인정보 이용 목적 : 견적 서비스 제공을 위함</li>
                                            <li>제공하려는 개인정보의 항목 : 이름, 휴대전화번호, 이메일, 기업명, 디스플레이 종류, 설치 업종, 설치 예산, 설치 지역, 설치 일정</li>
                                            <li>개인정보를 제공받는자의 개인정보 보유 및 이용기간 : 개인정보 이용 목적 달성 시(서비스 이용 시)까지. 단, 관계법령에서 일정 기간 동안 정보보관 의무를 부과하는 경우 해당 기간 동안 보유</li>
                                        </ol>
                                    </div><!-- .jt-editor -->
                                </div><!-- .jt-nicescroll__content -->
                            </div><!-- .jt-nicescroll -->
                        </div><!-- .jt-agreement__content -->
                    </div><!-- .jt-agreement__accordion -->
                </div><!-- .jt-agreement -->

                <div class="jt-form__control">
                    <button type="submit" class="jt-btn__basic">
                        <span><?php echo (!empty(Utils::get('seq', $_GET)) ? '상세정보 수정하기' : '견적상담 신청하기')?></span>
                    </button><!-- .jt-btn__basic -->
                </div><!-- .jt-form__control -->
            </form><!-- .jt-form -->
        </div><!-- .wrap-narrow -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
    jQuery(function ($) {

        var isSubmit = false;

        $('[name=phone]').on('keydown' ,function(event) {
            JT_HELPER.validator.tel( $(this).val(), event );
        });

        $('.jt-form').on('submit', function (e) {

            if( isSubmit ) { return false; }

            try {

                isSubmit = true;

                var $form = $(this);
                var data = new FormData(this);
                var has_error = false;
                var phone_regex = new RegExp(/^010-?[0-9]{4}-?[0-9]{4}$/);
                var email_regex = new RegExp(/^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/);
                var $target;
                var seq = $('input[name="seq"]').val();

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

                if (has_error == true) {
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

                    $form.attr('action', '/collab/consult/proc/save');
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