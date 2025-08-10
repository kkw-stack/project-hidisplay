<?php
$data = array();
try {
    if (Utils::get('tm_type', Session::get('member_info', [])) == 'P') {
        Utils::page_move('/', '잘못된 접근입니다.');
        exit;
    }

    if (Utils::get('seq', $_GET)) {
        if (!in_array(Utils::get('seq', $_GET), Session::get('entered', array()))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = Container::instance()->resolve(QnaPartnerService::class)->get_data(Utils::get('seq', $_GET));

        if (empty($data)) {
            throw new Exception('해당 파트너 입점문의 정보를 찾을 수 없습니다.');
        }
    }

    if (Session::get('tm_seq')) {
        $member = Container::instance()->resolve(MemberService::class)->get_data(Session::get('tm_seq'));
    }
} catch (Exception $e) {
    Utils::page_move('/collab/partner_inquiry/form', $e->getMessage());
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
                <li><span><span class="partner-inquiry__step-number jt-typo-en--08" lang="en">1</span><span class="partner-inquiry__step-title jt-typo--05">파트너 입점 혜택</span></span><i class="jt-guide--icon"><svg width="12" height="18" viewBox="0 0 12 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 16L9 8.91139L2 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10"/></svg></i></li>
                <li class="partner-inquiry__step--active"><span><span class="partner-inquiry__step-number jt-typo-en--08" lang="en">2</span><span class="partner-inquiry__step-title jt-typo--05">파트너 정보 입력</span></span><i class="jt-guide--icon"><svg width="12" height="18" viewBox="0 0 12 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 16L9 8.91139L2 2" stroke="#111111" stroke-width="3" stroke-miterlimit="10"/></svg></i></li>
                <li><span><span class="partner-inquiry__step-number jt-typo-en--08" lang="en">3</span><span class="partner-inquiry__step-title jt-typo--05">입점문의 완료</span></span></li>
            </ol><!-- .partner-inquiry__step -->
            */ ?>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="wrap-narrow">
            <form id="jt-form" class="jt-form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />
                <?php /*
                <input type="hidden" name="ceo" id="field__ceo" value="<?php Utils::the('ceo', $data); ?>" />
                <input type="hidden" name="company_number" id="field__number" value="<?php Utils::the('company_number', $data); ?>" />
                <input type="hidden" name="company_industry" id="field__industry" value="<?php Utils::the('company_industry', $data); ?>" />
                */ ?>
                <div class="jt-form__wrap">
                    <?php /*
                    <div class="jt-form__data jt-form--required jt-form--full">
                        <label class="jt-form__label jt-typo--06" for="field__company">기업명</label>
                        <div class="jt-form__field-wrap">
                            <div class="jt-company jt-company__open">
                                <input type="text" inputmode="text" name="company" id="field__company" class="jt-form__field jt-typo--07" placeholder="기업을 검색해 보세요." value="<?php Utils::the_escape('company', $data); ?>" readonly />
                                <button class="jt-company__search" type="button">
                                    <i class="jt-guide--icon">
                                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.5 17.5C14.0899 17.5 17 14.5899 17 11C17 7.41015 14.0899 4.5 10.5 4.5C6.91015 4.5 4 7.41015 4 11C4 14.5899 6.91015 17.5 10.5 17.5Z" stroke="#aaa" stroke-width="2" stroke-miterlimit="10"></path>
                                            <path d="M15 15.0166L20.5 20" stroke="#aaa" stroke-width="2" stroke-miterlimit="10"></path>
                                        </svg>
                                    </i>
                                </button><!-- .jt-company__search -->
                            </div><!-- .jt-company -->
                            <p class="jt-form__explain jt-company__number jt-typo--10"><?php Utils::the('company_number', $data); ?></p>
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__data -->
                    */ ?>
                    <div class="jt-form__data jt-form--required">
                        <label class="jt-form__label jt-typo--06" for="field__company">기업명</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="text" name="company" id="field__company" class="jt-form__field jt-typo--07" placeholder="기업명을 입력해 주세요." value="<?php Utils::the_escape('company', $data); ?>" />
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__data -->

                    <div class="jt-form__data jt-form--required">
                        <label class="jt-form__label jt-typo--06" for="field__number">사업자등록번호</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="tel" name="company_number" id="field__number" class="jt-form__field jt-typo--07" maxlength="13" placeholder="사업자 번호를 입력해 주세요." value="<?php Utils::the('company_number', $data); ?>" />
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__data -->

                    <div class="jt-form__data jt-form--required">
                        <label class="jt-form__label jt-typo--06" for="field__ceo">대표자명</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="text" name="ceo" id="field__ceo" class="jt-form__field jt-typo--07" placeholder="대표자명을 입력해 주세요" value="<?php Utils::the('ceo', $data); ?>" />
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__data -->

                    <div class="jt-form__data jt-form--required">
                        <label class="jt-form__label jt-typo--06" for="field__industry">업종</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="text" name="company_industry" id="field__industry" class="jt-form__field jt-typo--07" placeholder="업종을 입력해 주세요." value="<?php Utils::the('company_industry', $data); ?>" />
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__data -->

                    <div class="jt-form__data jt-form--required jt-form--full">
                        <label class="jt-form__label jt-typo--06" for="field__address">주소</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="text" name="company_address" id="field__address" class="jt-form__field jt-typo--07" placeholder="파트너사가 위치한 주소를 입력해주세요." value="<?php Utils::the_escape('company_address', $data); ?>" />
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__data -->

                    <div class="jt-form__data jt-form--required">
                        <label class="jt-form__label jt-typo--06" for="field__name">이름</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="text" name="name" id="field__name" class="jt-form__field jt-typo--07" placeholder="이름을 입력해 주세요." value="<?php Utils::the('name', $data, Utils::get('tm_name', $member)); ?>" />
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__data -->

                    <div class="jt-form__data jt-form--required">
                        <label class="jt-form__label jt-typo--06" for="field__position">직책</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="text" name="position" id="field__position" class="jt-form__field jt-typo--07" placeholder="직책을 입력해 주세요." value="<?php Utils::the_escape('position', $data); ?>" />
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__data -->

                    <div class="jt-form__data jt-form--required jt-form--full">
                        <label class="jt-form__label jt-typo--06" for="field__tel">휴대폰 번호</label>
                        <div class="jt-certificator jt-form__field-wrap">
                            <div class="jt-form__field-wrap jt-form--certify jt-form--tel">
                                <input type="text" inputmode="tel" name="phone" id="field__tel" class="jt-form__field jt-typo--07" placeholder="휴대폰 번호를 입력해 주세요." maxlength="13" value="<?php Utils::the('phone', $data, Utils::get('tm_phone', $member)); ?>" />
                                <button class="jt-form__btn jt-form__btn-code" type="button"><span class="jt-typo--06"><em>인증번호 </em>발송</span></button>
                            </div><!-- .jt-form__field-wrap -->
                            <label class="sr-only" for="field__code">인증번호</label>
                            <div class="jt-form__field-wrap jt-form--certify jt-form--code">
                                <input type="text" inputmode="numeric" name="certify" id="field__code" class="jt-form__field jt-form__field-code jt-typo--07" placeholder="인증번호를 입력해 주세요." autocomplete="one-time-code" />
                                <button class="jt-form__btn jt-form__btn-confirm" type="button"><span class="jt-typo--06">확인</span></button>
                            </div><!-- .jt-form__field-wrap -->
                        </div><!-- .jt-certificator -->
                    </div><!-- .jt-form__label -->

                    <div class="jt-form__data jt-form--required jt-form--full">
                        <label class="jt-form__label jt-typo--06" for="field__email">이메일</label>
                        <div class="jt-form__field-wrap">
                            <input type="text" inputmode="email" name="email" id="field__email" class="jt-form__field jt-typo--07" placeholder="이메일을 입력해 주세요." autocapitalize="off" value="<?php Utils::the('email', $data, Utils::get('tm_email', $member)); ?>" />
                        </div><!-- .jt-form__field-wrap -->
                    </div><!-- .jt-form__label -->

                    <div class="jt-form__data jt-form--required jt-form--full">
                        <label class="jt-form__label jt-typo--06" for="field__file--01">회사소개서</label>
                        <div class="jt-form__field-wrap jt-form__field--file">
                            <div class="jt-file-upload__wrapper">
                                <p class="jt-file-upload__text jt-typo--07">10MB 이하 / 최대 10개 까지 업로드 가능합니다.</p>
                                <p class="jt-file-upload__extensions jt-typo--07">(첨부가능 : jpg, jpeg, gif, png, svg, zip, pdf, ppt, pptx, doc, docx, xls, xlsx, hwp, hwpx, stp, 7z, 7Z, heif, heic)</p>
                                <input type="file" name="company_files[]" class="jt-file-upload__hidden" id="field__file--01" multiple>
                                <label for="field__file--01" class="jt-file-upload__btn jt-file-upload--action jt-typo--07 ">파일 업로드</label>
                            </div><!-- .jt-file-upload__wrapper -->
                            <div class="jt-file-upload__list <?php echo empty(Utils::get('company_files', $data)) ? 'jt-file--empty' : '' ?>">
                                <?php if (Utils::get('company_files', $data, array())): ?>
                                    <?php foreach (Utils::get('company_files', $data, array()) as $item): ?>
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

                    <div class="jt-form__data jt-form--full">
                        <label class="jt-form__label jt-typo--06" for="field__file--02">추가 자료</label>
                        <div class="jt-form__field-wrap jt-form__field--file">
                            <div class="jt-file-upload__wrapper">
                                <p class="jt-file-upload__text jt-typo--07">10MB 이하 / 최대 10개 까지 업로드 가능합니다.</p>
                                <p class="jt-file-upload__extensions jt-typo--07" >(첨부가능 : jpg, jpeg, gif, png, svg, zip, pdf, ppt, pptx, doc, docx, xls, xlsx, hwp, hwpx, stp, 7z, 7Z, heif, heic)</p>
                                <input type="file" name="company_add_files[]" class="jt-file-upload__hidden" id="field__file--02" multiple>
                                <label for="field__file--02" class="jt-file-upload__btn jt-file-upload--action jt-typo--07 ">파일 업로드</label>
                            </div><!-- .jt-file-upload__wrapper -->
                            <div class="jt-file-upload__list <?php echo empty(Utils::get('company_add_files', $data)) ? 'jt-file--empty' : '' ?>">
                                <?php if (Utils::get('company_add_files', $data, array())): ?>
                                    <?php foreach (Utils::get('company_add_files', $data, array()) as $item): ?>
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

                    <div class="jt-form__data jt-form--full">
                        <label class="jt-form__label jt-typo--06" for="field__content">전달 내용</label>
                        <div class="jt-form__field-wrap">
                            <textarea inputmode="text" name="content" id="field__content" class="jt-form__field jt-typo--07" placeholder="매니저에게 전달할 내용을 입력해 주세요."><?php Utils::the('content', $data); ?></textarea>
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
                                        <p>개인정보 수집·이용 동의</p>
                                        <p>‘hidipl.com'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 하이디플 업무 수행에 필요한 범위 내에서 귀하의 개인정보를 수집·이용하는데 동의를 받고자 합니다.</p>
                                        <ol>
                                            <li>개인정보의 수집·이용에 대한 동의<br/>
                                                <ul>
                                                    <li>수집하는 개인정보 항목<br/>
                                                        하이디플는 아래와 같은 개인정보를 수집하고 있습니다.
                                                        <p>[필수항목]</p>
                                                        <ul>
                                                            <li>이름, 휴대전화번호, 이메일, 기업명, 사업자등록번호, 기업주소, 대표자명, 업종, 직책<br/>
                                                                ※ 필수항목은 개인정보 처리를 위한 최소한의 항목입니다.
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li>개인정보의 수집·이용 목적<br/>
                                                        하이디플는 다음과 같은 목적을 위하여 개인정보를 수집하고 있습니다.
                                                        <ul>
                                                            <li>파트너 입점문의</li>
                                                        </ul>
                                                    </li>
                                                    <li>수집 개인정보의 보유 및 이용기간<br/>
                                                        하이디플는 개인정보 수집·이용 목적이 달성된 후에는 해당 정보를 지체 없이 파기합니다.<br/>
                                                        단, 관련 법률의 규정 및 내부방침에 의해 일정기간 보유해야 할 필요가 있을 경우 다음과 같이 보유합니다.
                                                        <p>[파트너 입점문의]</p>
                                                        <ul>
                                                            <li>보유 사항 : 수집항목</li>
                                                            <li>보유 이유 : 내부방침</li>
                                                            <li>보유 기간 : 입점 문의 접수 후 6개월. 단, 관계법령에서 일정 기간 동안 정보보관 의무를 부과하는 경우 해당 기간 동안 보유</li>
                                                        </ul>
                                                    </li>
                                                    <li>개인정보 수집 동의 거부 권리 및 불이익 사항<br/>
                                                        정보주체는 개인정보 수집에 대한 동의를 거부할 권리가 있습니다. 단, 미동의 시 고객이 요청하신 파트너 입점 문의 답변이 제한될 수 있습니다.</li>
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
                </div><!-- .jt-agreement -->

                <div class="jt-form__control">
                    <button type="submit" class="jt-btn__basic">
                        <span>입점문의 신청하기</span>
                    </button><!-- .jt-btn__basic -->
                </div><!-- .jt-form__control -->
            </form><!-- .jt-form -->
        </div><!-- .wrap -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/popup_company.php'; ?>

<script>
    jQuery(function($){
        
        var $form = $('#jt-form'),
            $certify = $('.jt-certificator'),
            $company = $('#jt-popup__company');

        var certificator = new JtCertificator( $certify[0], {
            requireFields: [
                $('#jt-form [name="name"]')[0]
            ],
            phoneFieldName  : 'phone',
            codeFieldName   : 'certify',
            ajaxUrl: '/collab/partner_inquiry/proc/certification',
        });

        var isSubmit = false;

        $('[name=phone]').on('keydown', function(event) {
            JT_HELPER.validator.tel( $(this).val(), event );
        });

        $form.on('submit', function (e) {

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
                
                $target = $('[name="company"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">기업명을 입력해 주세요.</p>');
                    has_error = true;
                }

                $target = $('[name="company_number"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">사업자 번호를 입력해 주세요.</p>');
                    has_error = true;
                } else if (!corp_number_validation($target.val())) {
                    console.log($target.val())
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">유효한 사업자등록번호가 아닙니다.</p>');
                    has_error = true;
                }

                $target = $('[name="ceo"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">대표자명을 입력해 주세요.</p>');
                    has_error = true;
                }

                $target = $('[name="company_industry"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">업종을 입력해 주세요.</p>');
                    has_error = true;
                }
                
                $target = $('[name="company_address"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">주소를 입력해 주세요.</p>');
                    has_error = true;
                }

                $target = $('[name="name"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">이름을 입력해 주세요.</p>');
                    has_error = true;
                }

                $target = $('[name="position"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">직책을 입력해 주세요.</p>');
                    has_error = true;
                }

                $target = $('[name="phone"]', $form);
                if (!$target.val()) {
                    $target.closest('.jt-form__field-wrap.jt-certificator').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">휴대폰 번호를 입력해 주세요.</p>');
                    has_error = true;
                } else if (!phone_regex.test($target.val())) {
                    $target.closest('.jt-form__field-wrap.jt-certificator').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">SMS수신이 가능한 휴대전화번호를 입력해 주세요.</p>');
                    has_error = true;
                } else if ( !certificator.complete ) {
                    $target.closest('.jt-form__field-wrap.jt-certificator').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">휴대폰 인증을 완료해주세요.</p>');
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

                $target = $('[name="company_files[]"]', $form);
                if (!$target.val()) {
                    var isEmpty = $target.closest('.jt-file-upload__wrapper').siblings('.jt-file-upload__list').hasClass('jt-file--empty');

                    if( isEmpty ){
                        $target.closest('.jt-form__field-wrap').find('.jt-file-upload__list').before('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">회사소개서를 등록해 주세요.</p>');
                        has_error = true;
                    }
                }

                $target = $('[name="agreement_privacy"]', $form);
                if (!$target.prop('checked')) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">개인정보 수집 및 이용에 동의해 주세요.</p>');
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
                    // Success action
                    if (seq) {
                        JT_HELPER.sender.post('/collab/partner_inquiry/proc/update', data, function (res) {
                            if (res.code) {
                                alert(res.msg);
                                location.href = '/collab/partner_inquiry/complete?seq=' + seq;
                            } else {
                                alert(res.msg);
                                isSubmit = false;
                            }
                        });

                        return false;
                    }

                    $form.attr('action', '/collab/partner_inquiry/proc/save');
                }

                return !has_error;
            } catch (e) {
                console.log(e);
            }

            return false;
        });

        // 사업자등록번호 유효성 : collab.js
        function corp_number_validation( number ){
            var numberMap = number.replace(/-/gi, '').split('').map(function (d){
                return parseInt(d, 10);
            });
        
            if( numberMap.length === 10 ){
                var keyArr = [1, 3, 7, 1, 3, 7, 1, 3, 5];
                var chk = 0;
        
                keyArr.forEach(function(d, i){
                    chk += d * numberMap[i];
                });
        
                chk += parseInt((keyArr[8] * numberMap[8])/ 10, 10);
                
                return Math.floor(numberMap[9]) === ( (10 - (chk % 10) ) % 10);
            }
        
            return false;
        }
    });
</script>

</body>

</html>