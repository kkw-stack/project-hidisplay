<?php
$og_title = '회원가입';
$site_title = '회원가입';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';

$encryptService = Container::instance()->resolve(EncryptService::class);

if (Session::get('member_info')) {
    Utils::page_move('/', '잘못된 접근입니다.');
    exit;
}

@$tm_seq = $_REQUEST['tm_seq'];

if(!empty($code)){
    $query = "select * from tbl_sns_info where tsi_code = '{$code}'";
    $sns_data = _MQ($query);
    //가입되어있는지 체크
    $query="SELECT * FROM tbl_member WHERE tm_sns_id = '{$sns_data['tsi_sns_id']}' and tm_site = '{$sns_data['tsi_sns_type']}' ";
    if(!empty(_MQ($query))){
        page_move('/collab/member/login','잘못된 접근입니다.');
    }
}
$query ="select
    (select nTxt from tbl_nick_temp where ntType='a' order by rand() limit 1) as nTxt1,
    (select nTxt from tbl_nick_temp where ntType='n' order by rand() limit 1) as nTxt2,
    (select nTxt from tbl_nick_temp where ntType='f' order by rand() limit 1) as nTxt3;
    ";
$ps = pdo_query($db,$query,array());
$data = $ps->fetch(PDO::FETCH_ASSOC);
$randomNick = $data['nTxt1'].$data['nTxt2'].$data['nTxt3'].date('m').date('d');

if(!empty($tm_seq)){
    $query ="select * from tbl_member where tm_seq ='{$tm_seq}'";
    $data = _MQ($query);
}
?>

<div class="article account join">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">회원가입</h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="article-section">
            <div class="wrap-narrow">
                <form class="jt-form" id="jt-account-form" method="post" autocomplete="off">

                    <input type="hidden" name="sns_code" value="<?=$code?>">

                    <div class="jt-form__harf">

                        <h2 class="jt-form__title jt-typo--04">고객 정보(필수)</h2>

                        <div class="jt-form__wrap">
                            <div class="jt-form__data jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__name">이름</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="tm_name" id="field__name" class="jt-form__field jt-typo--07" placeholder="이름을 입력해 주세요." value="<?=$sns_data['tsi_name']?>">
                                    <p class="jt-form__explain jt-typo--10">이름을 입력해 주세요.</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->
                            
                            <div class="jt-form__data jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__tel">휴대폰 번호</label>
                                <div class="jt-certificator jt-form__field-wrap">
                                    <div class="jt-form__field-wrap jt-form--certify jt-form--tel jt-form--full">
                                        <input type="text" inputmode="tel" name="tm_phone" id="field__tel" class="jt-form__field jt-typo--07" placeholder="휴대폰 번호를 입력해 주세요." maxlength="13" value="<?php echo htmlspecialchars(Utils::get('phone', $_POST)); ?>" />
                                        <button class="jt-form__btn jt-form__btn-code" type="button"><span class="jt-typo--06"><em>인증번호 </em>발송</span></button>
                                    </div><!-- .jt-form__field-wrap -->
                                    <div class="jt-form__field-wrap jt-form--certify jt-form--code jt-form--full">
                                        <input type="text" inputmode="numeric" name="phone_check_num" class="jt-form__field jt-form__field-code jt-typo--07" placeholder="인증번호를 입력해 주세요." autocomplete="one-time-code" />
                                        <button class="jt-form__btn jt-form__btn-confirm" type="button"><span class="jt-typo--06">확인</span></button>
                                    </div><!-- .jt-form__field-wrap -->
                                </div>
                            </div>

                            <div class="jt-form__data jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__email">이메일</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="email" name="tm_email" id="field__email" class="jt-form__field jt-typo--07" placeholder="이메일을 입력해 주세요." value="<?=$encryptService->decode($sns_data['tsi_email'])?>" autocapitalize="off">
                                    <p class="jt-form__explain jt-typo--10">이메일을 입력해 주세요.</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->

                            <div class="jt-form__data jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__password">비밀번호</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="password" inputmode="text" name="tm_password" id="field__password" class="jt-form__field jt-typo--07" placeholder="비밀번호를 입력해 주세요." autocapitalize="off">
                                    <p class="jt-form__explain jt-typo--10" style="display:block;">영문(대/소문자), 숫자, 특수문자 3가지 조합 8자리 이상</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->

                            <div class="jt-form__data jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__confirm">비밀번호 확인</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="password" inputmode="text" name="tm_password_confirm" id="field__confirm" class="jt-form__field jt-typo--07" placeholder="비밀번호를 다시 입력해 주세요." autocapitalize="off">
                                    <p class="jt-form__explain jt-typo--10">비밀번호를 다시 입력해 주세요.</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->

                        </div><!-- .jt-form__wrap -->
                    </div><!-- .jt-form__harf -->

                    <div class="jt-form__harf">

                        <h2 class="jt-form__title jt-typo--04">기업 정보(선택)</h2>

                        <div class="jt-form__wrap">
                            <?php /*
                            <di* class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__company">기업명</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <div class="jt-company jt-company__open">
                                        <input type="text" inputmode="text" name="tm_company_name" id="field__company" class="jt-form__field jt-typo--07" placeholder="기업을 검색해 보세요." readonly>
                                        <button class="jt-company__search" type="button">
                                            <i class="jt-guide--icon">
                                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M10.5 17.5C14.0899 17.5 17 14.5899 17 11C17 7.41015 14.0899 4.5 10.5 4.5C6.91015 4.5 4 7.41015 4 11C4 14.5899 6.91015 17.5 10.5 17.5Z" stroke="#aaa" stroke-width="2" stroke-miterlimit="10"></path>
                                                    <path d="M15 15.0166L20.5 20" stroke="#aaa" stroke-width="2" stroke-miterlimit="10"></path>
                                                </svg>
                                            </i>
                                        </button>
                                    </div>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->
                            */ ?>

                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__company">기업명</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="tm_company_name" id="field__company" class="jt-form__field jt-typo--07" placeholder="기업명을 입력해 주세요.">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->

                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__number">사업자등록번호</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="tel" name="tm_business_number" id="field__number" class="jt-form__field jt-typo--07" maxlength="13" placeholder="사업자 번호를 입력해 주세요.">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->

                            <div class="jt-form__data jt-form--full">
                                <label class="jt-form__label jt-typo--06" for="field__ceo">대표자명</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="tm_company_represent_name" id="field__ceo" class="jt-form__field jt-typo--07" placeholder="대표자명을 입력해 주세요." autocapitalize="off">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->
                            
                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__industry">업종</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="tm_industry" id="field__industry" class="jt-form__field jt-typo--07" placeholder="업종을 입력해 주세요.">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->
                            
                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__position">직책</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="tm_position" id="field__position" class="jt-form__field jt-typo--07" placeholder="직책을 입력해 주세요.">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->
                        </div><!-- .jt-form__wrap -->

                        <div class="jt-agreement">
                            <div class="jt-agreement__title">
                                <div class="jt-checkbox jt-form__data jt-form--required">
                                    <div class="jt-form__field-wrap">
                                        <label class="jt-form__label"><input type="checkbox" name="tm_agree1"><span class="jt-typo--07"><span class="jt-agreement--required">(필수)</span> <a href="#jt-popup__policy" class="jt-popup__btn"><b>이용 약관</b></a> 및 <a href="#jt-popup__privacy" class="jt-popup__btn"><b>개인정보 수집 및 이용</b></a>에 동의합니다.</span></label>
                                    </div>
                                </div><!-- .jt-checkbox -->
                            </div><!-- .jt-agreement__title -->
                            <div class="jt-agreement__title">
                                <div class="jt-checkbox">
                                    <div class="jt-form__field-wrap">
                                        <label class="jt-form__label"><input type="checkbox" name="tm_agree2"><span class="jt-typo-en--07" lang="en">(선택) 마케팅 정보 수신에 동의합니다.</span></label>
                                        <p class="jt-form__explain jt-typo--10">하이디플와 관련된 이벤트,마케팅 정보를 발송해 드립니다.</p>
                                    </div>
                                </div><!-- .jt-checkbox -->
                            </div><!-- .jt-agreement__title -->
                        </div><!-- .jt-agreement -->
                    </div><!-- .jt-form__harf -->
                    <div class="jt-form__control">
                        <button type="submit" class="jt-btn__basic">
                            <span>회원가입</span>
                        </button><!-- .jt-btn__basic -->
                    </div>
                </form>
            </div><!-- .wrap-narrow -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/popup_company.php'; ?>

<div class="jt-popup__overlay" id="jt-popup__policy">
    <div class="jt-popup__container">
        <div class="jt-popup__title">
            <b class="jt-typo--04">이용약관</b>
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
                    <div class="policy">
                        <div class="jt-editor">
                            <p><strong>제1조 (목적)</strong><br>
                            본 약관은 하이디플(이하 “회사”라 합니다)이 운영하는 하이디플 홈페이지(hidipl.com)가 이용자에게 제공하는 서비스를 이용함에 있어 이용자의 권리, 의무, 책임사항 및 기타 필요한 사항을 규정함을 목적으로 합니다.</p>

                            <p><strong>제2조 (정의)</strong><br>
                            1. 본 약관에서 사용하는 용어의 정의는 다음과 같습니다.<br>
                            (1) “게시물”은 “사이트” 내에 “이용자”가 올린 글, 사진(설치사례를 포함하며 이에 한정되지 않습니다), 그림, 각종 파일과 링크, 각종 덧글 등의 정보를 의미합니다.<br>
                            (2) “사이트”는 “회사”가 “이용자”에게 “서비스”를 제공하기 위하여 운영하는 하이디플 홈페이지(hidipl.com) 및 내부 웹페이지를 의미하며, 하이디플 홈페이지(hidipl.com)를 운영하는 사업자를 의미하기도 합니다.<br>
                            (3) “이용자”란 “사이트”에 접속하여 본 약관에 따라 “사이트”의 정보와 “서비스”를 이용하는 자를 통칭합니다.&nbsp;<br>
                            (4) “회원”은 “이용자” 중 “사이트”에 사업자 정보 및 개인정보를 제공하고, “사이트”로부터 회원 가입 절차를 완료한 자로, 사이트”의 정보를 지속적으로 제공받으며 “사이트”가 제공하는 “서비스”를 이용할 수 있는 자 또는 그 회원 전체를 의미합니다.&nbsp;<br>
                            (5) “파트너”는 “이용자” 중 “이용자”에게 자신이 판매할 제품의 정보, 설치사례, 콘텐츠, 기타 정보를 제공하고, “이용자” 또는 “사이트”로부터 견적문의를 배정 받아 수행하기 위하여 “사이트”의 별도의 승인을 받아 “회원”이 된 자를 의미합니다.<br>
                            (6) “서비스”는 “파트너”들이 적합한 고객을 찾을 수 있도록 작성한 “게시물”을 “사이트”에 게시할 수 있도록 하는 온라인 서비스, “이용자”가 요청한 디스플레이 솔루션 견적을 연결 받을 수 있는 온라인 서비스를 의미합니다.<br>
                            (7) “견적문의”란 이용자가 디스플레이를 활용한 제품의 공급, 설치에 필요한 비용을 확인하기 위해 “사이트”에게 디스플레이 제품의 형태, 기술, 수량, 설치장소, 설치일정 등 세부사항을 제공하는 행위를 의미합니다.<br>
                            (8) “계정”이라 함은 “회원” 식별과 “회원”의 본 “서비스” 이용을 위하여 “회원”이 선정하고 “사이트”가 승인하는 문자와 숫자의 조합을 말합니다. 본 “서비스”에서는 E-mail 주소를 로그인ID로 사용합니다.<br>
                            (9) “비밀번호”라 함은 “회원”이 부여 받은 “계정”과 일치되는 “회원”임을 확인하고 “회원”의 정보 및 권익보호를 위해 “회원” 자신이 선정하여 비밀로 관리하는 문자, 숫자 또는 특수문자의 조합을 의미합니다.<br>
                            (10) “계정정보”라 함은 “회원”의 “계정”, 이름, 전화번호, “비밀번호”, 기업정보 등 “회원”이 “사이트”에 제공한 일반정보 및 “서비스” 이용정보 등 생성 정보를 통칭합니다.<br>
                            2. 본 약관에서 사용하는 용어 중 본조에서 정하지 않은 것은 관계법령 및 일반적인 거래관행에 따릅니다.</p>

                            <p><br>
                            <strong>제3조 (약관의 명시와 개정)</strong><br>
                            1. “사이트”는 본 약관의 내용을 “이용자”가 알 수 있도록 “사이트”에 게시하거나 연결화면을 제공하는 방법으로 “이용자”에게 공지합니다.<br>
                            2. “사이트”는 “이용자”가 “사이트”와 본 약관의 내용에 관하여 질의 및 응답을 할 수 있도록 조치를 취합니다.<br>
                            3. “사이트”는 「약관의 규제에 관한 법률」 등 관련 법령에 위배하지 않는 범위에서 본 약관을 개정할 수 있습니다.<br>
                            4. “사이트”는 약관을 개정할 경우에는 적용일자 및 개정내용, 개정 사유 등을 명시하여 그 적용일자로부터 최소한 7일 이전(“이용자”에게 불리하거나 중대한 사항의 변경은 30일 이전)부터 그 적용일자 경과 후 상당한 기간이 경과할 때까지 “사이트”의 초기화면 또는 초기화면과의 연결화면을 통해 공지합니다.<br>
                            5. “사이트”는 약관을 개정할 경우에는 원칙적으로 개정약관 공지 후 개정약관의 적용에 대한 “이용자”의 동의 여부를 확인합니다. 다만 개정약관 공지 시 “이용자”가 동의 또는 거부의 의사표시를 하지 않으면 승낙한 것으로 간주하겠다는 내용도 함께 공지한 경우에는 “이용자”가 약관 시행일까지 거부의사를 표시하지 않는다면 개정약관에 동의한 것으로 간주할 수 있습니다.<br>
                            6. “이용자”가 개정약관의 적용에 동의하지 않는 경우 “이용자”는 “사이트” 서비스 이용계약을 해지할 수 있습니다.</p>

                            <p><br>
                            <strong>제4조 (회원가입)</strong><br>
                            1. “회원”이 되려고 하는 자는 본 약관의 내용에 대하여 동의를 하고, “사이트”의 회원가입 페이지에서 제공하는 양식을 작성하여 회원가입 하는 방법으로 이용신청을 하여야 합니다.<br>
                            2. “회원”은 회원가입이 완료된 이후 &nbsp;“사이트”의 “서비스”를 이용하기 위하여 배송 방법/주소 등 추가적인 정보를 입력하여야 하며, 추가적인 정보를 입력하지 아니한 경우 “서비스” 이용이 제한될 수 있습니다.<br>
                            3. “사이트”는 “회원”이 되려고 하는 자에게 실명확인 및 본인인증, 기타 필요한 정보를 요구할 수 있으며, 그 절차와 방식은 관련 법령에 따릅니다.<br>
                            4. “회원”이 되려고 하는 자는 이용 신청 시 본조 제1항, 제2항 및 제3항에서 요구하는 정보 항목에 대하여 실제 정보를 기재하여야 합니다. 실명 또는 정보를 허위로 기재하거나 타인의 명의를 도용한 경우 본 약관에 의한 “회원”의 권리를 주장할 수 없고, “사이트”는 서비스 이용계약을 취소하거나 해지할 수 있습니다.<br>
                            5. 회원가입은 “회원”의 이용 약관에 대한 동의와 “회원”의 이용 신청에 대한 “사이트”의 승낙으로 성립합니다. 본 약관에 관한 동의는 이용 신청 당시 사이트의 이용약관에 동의함을 선택하거나 기타 동의 버튼 또는 서명 등을 통해 의사표시를 합니다.</p>

                            <p><br>
                            <strong>제5조 (이용신청의 승낙과 제한)</strong><br>
                            1. “회원”이 되려는 자가 본 약관 제4조에서 정하는 바에 따라 정당히 이용신청을 한 경우에 상당한 이유가 없는 한 “사이트”는 이용신청을 승낙합니다.<br>
                            2. “사이트”는 다음 각 호의 어느 하나에 해당하는 이용신청에 대해서는 승낙을 하지 않을 수 있습니다.<br>
                            (1) 본 약관 제4조에 위반하여 이용신청을 하는 경우<br>
                            (2) 자신의 책임 있는 사유에 의한 이용제한 기록이 있는 자가 이용신청을 하는 경우<br>
                            (3) 법령에서 금지하는 위법행위를 할 목적으로 이용신청을 하는 경우<br>
                            (4) “사이트”의 이익을 저해하려는 목적으로 신청하는 경우<br>
                            (5) 이전에 “회원”의 자격을 상실한 적이 있는 자로서 “사이트”의 회원 재가입 승낙을 얻지 못한 경우<br>
                            (6) 그 밖에 본조 제1호 내지 제5호에 준하는 사유로서 승낙이 부적절하다고 판단되는 경우<br>
                            3. “사이트”는 다음 각 호의 어느 하나에 해당하는 경우에는 그 사유가 해소될 때까지 승낙을 유보할 수 있습니다.<br>
                            (1) “서비스” 관련 제반 용량의 부족함 등 “사이트”의 설비에 여유가 없는 경우<br>
                            (2) 기술상 장애 사유가 있는 경우<br>
                            (3) 그 밖에 위 각 호에 준하는 사유로 이용신청의 승낙이 곤란한 경우<br>
                            4. “회원”의 본 약관 제4조의 이용신청에 대하여 “사이트”가 승낙한 경우 “회원”이 본 약관 및 관련 법령을 위반하지 않은 이상 “회원”과 “사이트” 간에 유효하게 서비스 이용계약이 체결된 것으로 봅니다.</p>

                            <p><br>
                            <strong>제6조 (회원 계정 및 비밀번호)</strong><br>
                            1. “사이트”는 “회원”에 대하여 “계정”을 부여합니다.&nbsp;<br>
                            2. “사이트”는 “계정정보”를 통하여 당해 “회원”의 “서비스” 이용가능 여부 등을 판단하는 등 제반 “회원” 관리업무를 수행할 권한이 있으며, 다음과 같은 이유로 “회원”의 아이디 및 “비밀번호” 변경을 요구하거나 변경 할 수 있습니다.<br>
                            (1) 타인에게 혐오감을 주거나 미풍양속에 저해할 목적으로 신청한 경우<br>
                            (2) 보안 및 아이디 정책, “서비스”의 원활한 제공 등의 목적으로 변경할 필요성이 있는 경우<br>
                            (3) 기타 “사이트”가 필요하다고 인정되는 경우<br>
                            3. “회원”은 자신의 “계정정보”를 선량한 관리자로서의 주의 의무를 다하여 관리하여야 합니다. “회원”이 본인의 “계정정보”를 소홀히 관리하거나 제3자에게 이용을 승낙함으로써 발생하는 손해에 대하여는 “회원”에게 책임이 있으며 “사이트”의 고의 또는 과실이 없는 한 “사이트”는 책임을 부담하지 않습니다.<br>
                            4. “비밀번호”의 관리책임은 “회원”에게 있으며, “회원”이 원하는 경우에는 보안상의 이유 등으로 언제든지 변경이 가능합니다.<br>
                            5. “회원”은 정기적으로 “비밀번호”를 변경하여야 합니다.<br>
                            6. “회원”은 “계정정보”가 도용되거나 제3자가 이를 사용하고 있음을 인지한 경우 이를 즉시 “사이트”에게 통지하고 “사이트”의 안내에 따라야 합니다. “회원”이 이를 인지하고서도 통지하지 않거나, 통지한 경우에도 “사이트”의 안내에 따르지 않아 발생한 피해에 대해 “사이트”는 고의 또는 과실이 없는 한 책임지지 않습니다.<br>
                            7. “회원”은 매 접속 종료 시 확실히 로그아웃을 하여야 합니다.</p>

                            <p><br>
                            <strong>제7조 (회원 정보의 제공 및 변경)</strong><br>
                            1. “회원”은 본 약관에 의하여 “사이트”에 정보를 제공하여야 하는 경우에는 진실된 정보를 제공하여야 하며, 허위정보 제공으로 인해 발생한 불이익에 대해서는 보호받지 못합니다.<br>
                            2. “회원”은 “사이트” 홈페이지를 통하여 언제든지 자신의 개인정보를 열람하고 수정할 수 있습니다. 다만, “서비스” 관리를 위해 필요한 “계정” 등은 수정이 제한될 수 있습니다. 이러한 경우에는 새로운 계정으로 재가입해야 하며, 회원탈퇴한 “계정”은 재가입이 제한됩니다.<br>
                            3. “회원”은 “사이트”에 제공한 정보가 변경되었을 경우 지체 없이 온라인으로 수정을 하거나 스스로 수정이 불가능한 경우 “사이트”에 대하여 그 변경사항을 알려야 합니다.<br>
                            4. “회원”이 회원정보의 변경사항을 제2항에 의하여 수정하지 아니하거나 제3항에 의하여 “사이트”에 알리지 아니하여 발생한 불이익에 대하여 “사이트”는 책임을 지지 아니하며, 수정하지 아니하여 발생하는 문제의 책임은 “회원”에게 있습니다.</p>

                            <p><br>
                            <strong>제8조 (개인정보의 보호 및 관리)</strong><br>
                            1. “사이트”는 관련 법령이 정하는 바에 따라 “계정정보” 등을 포함한 “이용자”의 개인정보를 보호하기 위해 노력합니다. “이용자”의 개인정보의 보호 및 사용에 대해서는 관련 법령 및 “사이트”가 별도로 고지하는 개인정보 처리방침이 적용됩니다.<br>
                            2. “사이트”는 “이용자”가 안전하게 “서비스”를 이용할 수 있도록 개인정보, 신용정보의 보호를 위해 보안시스템을 갖추어야 하며 개인정보 처리방침을 공시하고 준수합니다. “사이트”는 관련 법령, 본 약관 및 개인정보 처리방침에서 정한 경우를 제외하고는 “이용자”의 개인정보가 제3자에게 공개 또는 제공되지 않도록 합니다.<br>
                            3. “사이트”는 “이용자”의 귀책사유로 인하여 노출된 “이용자”의 “계정정보”를 포함한 타인의 모든 개인정보, 비밀정보에 대해서 일체의 책임을 지지 않습니다.<br>
                            4. “사이트” 내 “서비스”를 확장/추가하거나 “사이트”의 영업이 양도/합병되는 경우 “이용자”의 개인정보 및 데이터를 이전할 수 있고, 이전한 개인정보 및 데이터를 이용할 수 있습니다. 이때, “사이트”는 개인정보 및 데이터의 이전 사실 등을 “이용자”에게 통지합니다.</p>

                            <p><br>
                            <strong>제9조 (사이트의 의무)</strong><br>
                            1. “사이트”는 관련 법령과 본 약관이 정하는 권리의 행사와 의무의 이행을 신의에 좇아 성실하게 하여야 합니다.<br>
                            2. “사이트”는 계속적이고 안정적인 “서비스”의 제공을 위하여 “서비스” 개선을 하던 중 설비에 장애가 생기거나 데이터 등이 멸실된 때에는 천재지변, 비상사태, 해결이 곤란한 기술적 결함 등 부득이한 사유가 없는 한 지체 없이 이를 수리 또는 복구하도록 최선의 노력을 다합니다. 다만 협력사의 설비에 장애가 생기거나 협력사의 고의 또는 과실로 인하여 데이터 등이 멸실된 때에는 “사이트”에 고의 또는 중과실이 없는 한 “사이트”는 면책됩니다.<br>
                            3. “사이트”가 제공하는 “서비스”로 인하여 “이용자”에게 손해가 발생한 경우 그러한 손해가 “사이트”의 고의나 과실에 기해 발생한 경우에 한하여 책임을 부담하며, 그 책임의 범위는 통상손해에 한합니다.<br>
                            4. “사이트”는 “이용자”로부터 제기되는 의견이나 불만이 정당하다고 인정할 경우에는 신속히 처리하여야 합니다. 다만, 신속한 처리가 곤란한 경우에는 회원에게 그 사유와 처리일정을 통보하여야 합니다.</p>

                            <p><br>
                            <strong>제10조 (이용자의 의무)</strong><br>
                            1. “이용자”는 다음 행위(또는 이에 준하는 행위를 포함합니다)를 하여서는 안 됩니다.<br>
                            (1) 비정상적인 시스템 접근<br>
                            &nbsp;- 악성코드, 바이러스 등의 프로그램을 고의 또는 과실로 설치, 유포하는 행위<br>
                            &nbsp;- 프로젝트의 정보 및 파트너의 정보를 수집하기 위해 크롤링을 하는 행위<br>
                            &nbsp;- 리버스엔지니어링, 디컴파일, 디스어셈블 및 기타 일체의 가공행위를 통하여 “서비스”를 복제, 분해 또는 모방 기타 변형하는 행위<br>
                            (2) 비정상적인 “서비스” 이용<br>
                            &nbsp;- 허위 또는 타인의 정보로 가입을 하는 행위<br>
                            &nbsp;- 정당한 사유 없이 다수의 “계정”으로 활동을 하는 행위<br>
                            &nbsp;- “계정” 내 불리한 정보를 삭제하기 위해 의도적으로 계정을 탈퇴/재가입하는 행위<br>
                            &nbsp;- 상습적으로 디스플레이 상품의 구매 의사 없이 견적 확인만을 위한 목적으로 “서비스”를 이용하는 행위<br>
                            &nbsp;- “이용자”가 견적문의 중에 의뢰 내용을 상습적으로 변경, 조정하는 행위<br>
                            &nbsp;- “사이트”의 의사에 반하여 동일 또는 유사한 내용(비용 및 기간을 포함)의 견적문의를 반복하여 등록하는 행위<br>
                            (3) 허위 또는 과장된 정보 입력<br>
                            &nbsp;- “파트너”가 자신이 보유하지 않은 상품의 정보를 허위로 입력하는 행위<br>
                            &nbsp;- “이용자”가 견적문의 시 허위 내용을 입력하는 행위<br>
                            &nbsp;- 기타 “사이트”의 “서비스” 이용 시 “이용자”가 입력하는 정보 일체에 대하여 허위 또는 과장된 정보를 입력하는 행위<br>
                            (4) 타인의 “서비스” 이용 방해<br>
                            &nbsp;- 사전협의 없이 상습적으로 “이용자”와의 미팅 일정을 지연시키커나, 미팅 일정을 준수하지 않는 행위, 미팅 시 등록된 의뢰 내용과 다른 요구를 하는 행위<br>
                            &nbsp;- “서비스” 내에서 체결한 계약을 정당한 사유 없이 이행하지 않는 행위<br>
                            (5) 업무 방해<br>
                            &nbsp;- 도배 광고, 홍보 스팸 등을 보내는 행위<br>
                            &nbsp;- “파트너”가 상습적으로 세금계산서(영수증, 계산서, 거래명세서 등 일체의 거래에 관한 증명서류를 포함)를 발행하지 않거나 거래일자보다 늦게 발행하는 행위<br>
                            (6) 공공질서 위반<br>
                            &nbsp;- 성별, 정치, 종교, 장애, 연령, 사회적 신분, 인종, 지역, 직업 등을 차별하거나 이에 대한 편견을 조장하는 행위<br>
                            &nbsp;- “사이트” 또는 다른 “이용자”, 제3자를 차별 또는 비방하거나 명예를 훼손하는 행위<br>
                            &nbsp;- “사이트” 또는 다른 “이용자”, 제3자에게 욕설, 폭언, 협박을 하는 행위<br>
                            &nbsp;- 과도한 신체 노출이나 음란한 행위를 묘사하거나, 성매매 관련 정보를 공유하거나, 타인에게 성적 수치심이나 불쾌감을 유발할 수 있는 내용을 게시하는 등 미풍양속에 반하는 정보를 “사이트” 사이트에 등록하는 행위<br>
                            &nbsp;- 혐오스러운 사진 또는 내용을 게시하거나, 욕설, 비속어, 은어를 사용하는 등 사회 통념에 반하는 비정상적인 활동을 하는 행위<br>
                            (7) 타인의 권리 침해<br>
                            &nbsp;- “사이트” 및 다른 “이용자”, 제3자의 특허권, 상표권, 저작권 등 지식재산권을 침해하는 행위 또는 침해할 우려가 있는 행위<br>
                            &nbsp;- 타인의 개인정보를 침해하는 행위<br>
                            &nbsp;- 기타 웹 해킹 프로그램, 매크로 프로그램, 보이스 피싱을 위한 미러링 사이트 등 타인의 권리를 침해하거나 침해할 우려가 있는 모든 행위<br>
                            (8) “계정” 거래, 양도, 대리, 교환 등<br>
                            &nbsp;- “계정” 및 “계정” 내 컨텐츠를 타인에게 판매, 양도, 대여하거나, 타인에게 그 이용을 허락 또는 이를 시도하는 행위 및 이를 알선하는 행위<br>
                            (9) 명의 사칭, 도용 등<br>
                            &nbsp;-다른 “회원”, 제3자 또는 “사이트” 직원을 사칭하는 행위<br>
                            (10) 기타<br>
                            &nbsp;- 본조에 준하는 행위로서 “사이트”의 이익(영업)을 저해하는 행위<br>
                            &nbsp;- “사이트”의 동의 없이 영리, 영업, 광고, 정치활동 등을 목적으로 “서비스”를 사용하는 행위<br>
                            &nbsp;- 자기 또는 타인에게 재산상의 이익을 주거나 타인에게 손해를 가할 목적으로 허위의 정보를 유통시키는 행위<br>
                            &nbsp;- 관련 법령에서 금지하거나 선량한 풍속 기타 사회통념상 허용되지 아니하거나 원활한 “서비스” 제공에 악영향을 끼치는 행위<br>
                            2. “이용자”는 본 약관의 규정, 이용안내 및 “서비스”와 관련하여 공지한 주의사항, “사이트”가 통지하는 사항 등을 확인하고 준수할 의무가 있습니다.</p>

                            <p><br>
                            <strong>제11조 (이용자의 의무 위반에 대한 제재)</strong><br>
                            1. “이용자”가 본 약관 제10조의 의무를 위반한 경우에 “사이트”는 사안의 중요성과 다른 “이용자”, 제3자, “사이트”가 입은 손해를 고려하여 “이용자”에게 다음과 같은 제재를 할 수 있습니다.<br>
                            (1) 서면경고<br>
                            &nbsp;“사이트”는 제10조의 의무를 위반한 “이용자”에게 의무 위반의 내용, 위반 시기 등을 기재하여 서면으로 경고할 수 있습니다.<br>
                            (2) 이용의 제한<br>
                            &nbsp;“사이트”는 일정한 기간을 정하여 견적문의 및 지원, 로그인 등을 제한할 수 있습니다.<br>
                            (3) 영구 정지<br>
                            &nbsp;“사이트”는 “이용자”의 “계정”을 영구적으로 정지할 수 있습니다.<br>
                            2. “사이트”는 본 약관 제10조의 의무를 위반하여 제재 대상이 된 “이용자”에게 이메일 등을 통하여 제재 내용을 고지합니다.</p>

                            <p><br>
                            <strong>제12조 (이용자에 대한 정보 제공 서비스)</strong><br>
                            “이용자”는 “사이트”를 통하여 다음과 같은 “서비스”를 제공받을 수 있습니다. 본조의 “서비스”는 “사이트”를 통하여 무상으로 진행됩니다.<br>
                            (1) “이용자”는 디스플레이 상품의 견적문의 “서비스”를 이용 할 수 있습니다. 견적문의 이후의 진행사항에 대해서는 해당 “이용자”와 “파트너” 간 협의에 따라 진행하며 “사이트”는 이 후 과정에 책임을 지지 않습니다.&nbsp;<br>
                            (2) “파트너”는 디스플레이 솔루션 견적문의를 배정 받고, 또한 수행하기 위하여 자신의 프로필 및 설치사례를 등록할 수 있습니다.</p>

                            <p><br>
                            <strong>제13조 (서비스의 변경 및 내용 수정)</strong><br>
                            “사이트”는 운영상, 기술상의 필요에 따라 “서비스” 내용을 수정하거나 변경할 수 있으며, 이 경우 변경 사항을 “사이트”에 공지합니다. 이에 대하여 “사이트”는 “이용자” 또는 제3자에 어떠한 책임도 부담하지 않습니다.</p>

                            <p><br>
                            <strong>제14조 (서비스의 제공 및 중단 등)</strong><br>
                            1. “사이트”는 “회원”의 본 약관 제5조에 따른 이용 신청을 승낙한 때부터 관련 “서비스”를 개시합니다. 단, “사이트”가 필요한 경우 일부 “서비스”는 특정 시점부터 개시할 수 있습니다. 이러한 경우 “사이트”는 사전 또는 사후에 이를 공지합니다. “회원”으로 가입한 이후라도 일부 “서비스”는 “사이트”가 필요한 경우 특정 “회원”에게만 제공될 수 있습니다. “사이트”는 “서비스”를 일정 범위로 분할하여 각 범위 별로 이용 가능 시간을 별도로 정할 수 있습니다. 이 경우 그 내용을 사전 또는 사후에 이를 “사이트”에 공시하거나 해당 “이용자”에게 이를 통지합니다.<br>
                            2. “서비스”는 연중무휴, 1일 24시간을 원칙으로 합니다. 다만 “서비스” 성격에 따라 토요일, 일요일, 공휴일과 평일 오후 5시 이후에는 제공이 제한될 수 있습니다.<br>
                            3. 전항에도 불구하고, 다음 각 호의 어느 하나에 해당하는 경우에는 일정한 시간 동안 “서비스”가 제공되지 아니할 수 있으며, 해당 시간 동안 “사이트”는 “서비스”를 제공할 의무가 없습니다.<br>
                            (1) 컴퓨터 등 정보통신설비의 보수점검, 교체, 정기점검 또는 “서비스”의 수정을 위하여 필요한 경우<br>
                            (2) 해킹 등의 전자적 침해사고, 통신 사고, 회원들의 비정상적인 “서비스” 이용행태, 예상할 수 없는 “서비스”의 불안정성에 대응하기 위하여 필요한 경우<br>
                            (3) 관련 법령에서 특정 시간 또는 방법으로 “서비스” 제공을 금지하는 경우<br>
                            (4) 천재지변, 국가비상사태, 정전, “서비스” 설비의 장애 또는 “서비스” 이용의 폭주 등으로 정상적인 “서비스” 제공이 불가능할 경우<br>
                            4. “사이트”는 전항 각호의 경우, 1주일 전에 그 사실을 “회원”에게 개별 “서비스” 초기 화면이나 “사이트” 공지사항에 사전 고지하며, 이 기간 동안 “회원”이 고지 내용을 인지하지 못한데 대하여 “사이트”는 책임을 부담하지 아니합니다. 사전에 통지할 수 없는 부득이한 사정(긴급한 시스템 점검/증설/교체, 시스템 관리자의 고의, 과실 없는 디스크 장애/시스템 다운, 제3자인 PC통신 회사, 기간통신사업자 등의 사정으로 인한 “서비스” 제공의 불가 등 “사이트”가 통제할 수 없는 사정)이 있는 경우에는 그 사정이 종료된 후에 즉시 사후에 통지를 할 수 있습니다.<br>
                            또한 위 “서비스” 중지에 의하여 본 “서비스”에 보관되거나 전송된 메시지 및 기타 통신 메시지 등의 내용이 보관되지 못하였거나 삭제, 미전송, 기타 통신 데이터의 손실이 발생할 수 있으므로 “회원”은 중요한 메시지 등을 별도로 보관하고 “서비스” 중지 기간 이후 메시지 등의 전송 여부를 확인하여야 합니다. “사이트”의 고의 또는 과실이 없는 한 “사이트”는 이에 대하여 책임을 부담하지 않습니다.&nbsp;</p>

                            <p><br>
                            <strong>제15조 (정보 제공 및 광고의 게재)</strong><br>
                            1. “사이트”는 정보의 수신을 사전에 동의한 “이용자”에게 유용하다고 인정되는 다양한 정보 및 광고를 배너 게재, 전자우편, 서신우편, 휴대폰 문자메시지, 전화 등의 방법으로 해당 “이용자”에게 제공할 수 있습니다. “회원” 또는 “파트너”는 이를 원하지 않을 경우에 “사이트”가 제공하는 방법에 따라 수신을 거부할 수 있습니다. 단, 수신 거부 “이용자”의 경우라도 이용약관, 개인정보보호정책, 기타 회원의 이익에 영향을 미칠 수 있는 중요한 사항의 변경 등 “이용자”가 반드시 알고 있어야 하는 사항에 대해서는 전항의 방법으로 정보의 제공 등을 할 수 있습니다.<br>
                            2. “사이트”에는 배너와 링크(링크의 대상에는 문자, 사진, 그림 및 동화상 등이 포함합니다) 방식 등으로 다양한 형태의 게시물이 포함될 수 있으며, 이는 제 3자가 제공하는 웹사이트와 연결될 수 있습니다. “이용자”가 제3자가 제공하는 웹사이트로 연결될 경우 해당 웹사이트는 “사이트”의 “서비스” 영역이 아니므로 “사이트”는 이에 대하여 신뢰성, 안정성 등을 보장하지 않으며 그로 인한 “이용자”의 손해에 대하여도 “사이트”는 책임을 지지 않습니다.<br>
                            3. “사이트”는 “서비스” 상에 게재되어 있거나 “서비스”를 통한 제3자와의 판촉활동에 “이용자”가 참여하거나 교신 또는 거래의 결과로서 발생하는 모든 손실 또는 손해에 대해 관련 법에 특별한 규정이 있거나 “사이트”의 고의 또는 중과실로 인한 경우가 아닌 한 책임을 지지 않습니다.</p>

                            <p><br>
                            <strong>제16조 (회원의 해지)</strong><br>
                            “회원”은 “사이트”를 통하여 “서비스” 이용계약을 해지(이하 “회원탈퇴”라 합니다)할 수 있습니다. “회원”이 회원탈퇴를 신청한 경우 “사이트”는 “회원” 본인의 신청인지 여부를 확인할 수 있으며, “사이트”는 확인 완료 후에 “회원”의 신청에 따른 조치를 취합니다. 단, “파트너”의 회원탈퇴의 경우 “회원”과 다르게 “사이트”의 별도 기준에 따라 회원탈퇴 절차가 진행될 수 있습니다. &nbsp;</p>

                            <p><br>
                            <strong>제17조 (사이트의 해지)</strong><br>
                            1. “사이트”는 “회원”이 본 약관을 위반한 경우 또는 다음 각 호의 경우에는 해당 “회원”에 대하여 10일의 기간을 정하여 시정할 것을 권고하고 그 기간 동안 시정되지 않을 경우 서비스 이용 계약을 해지할 수 있습니다. 다만, “회원”이 현행법 위반 및 고의 또는 중대한 과실로 “사이트”에 손해를 입힌 경우에는 사전통보 없이 서비스 이용계약을 해지할 수 있습니다.<br>
                            (1) 견적문의 시 제공하는 주소, 이름, 기업정보, 전화번호 도용 등 회원이 제공한 데이터가 허위임이 판명된 경우<br>
                            (2) 범죄적 행위에 관련되는 경우<br>
                            (3) 국익 또는 사회적 공익을 저해할 목적으로 “서비스” 이용을 계획 또는 실행할 경우<br>
                            (4) 타인의 “서비스” 아이디 및 “비밀번호”를 도용한 경우<br>
                            (5) 타인의 명예를 손상시키거나 불이익을 주는 경우<br>
                            (6) 같은 사용자가 다른 아이디로 이중 등록을 한 경우<br>
                            (7) “서비스”에 위해를 가하는 등 “서비스”의 건전한 이용을 저해하는 경우<br>
                            (8) 기타 관련법령이나 “사이트”가 정한 이용조건에 위배되는 경우<br>
                            2. 본조 제1항에 의하여 계약이 해지되는 경우 “회원”에게 제공되는 “서비스”는 모두 중단되며, “사이트”는 “회원”의 활동과 관련하여 누적된 사항을 비공개 처리할 수 있습니다.</p>

                            <p><br>
                            <strong>제18조 (사이트의 회원에 대한 제재)</strong><br>
                            1. “회원”이 본 약관의 내용에 위배되는 행동을 한 경우, 임의로 “서비스” 사용을 제한 및 중지할 수 있습니다. 이 경우 “사이트”는 “회원”의 접속을 금지할 수 있으며, “회원”이 게시한 내용의 전부 또는 일부를 임의로 삭제 할 수 있습니다.<br>
                            2. 1년 이상 휴면 “회원”인 경우에는 안내 메일 또는 공지사항 발표 후 1주일 간의 통지 기간을 거쳐 “서비스” 사용을 중지할 수 있습니다.<br>
                            3. “회원”이 제공하는 정보의 내용이 허위인 것으로 판명되거나, 허위가 있다고 의심할 만한 합리적인 사유가 발생할 경우 “회원”의 본 “서비스” 사용을 일부 또는 전부 이용 정지할 수 있으며, 이로 인해 발생하는 불이익에 대해 “사이트”는 책임을 부담하지 아니합니다.</p>

                            <p><br>
                            <strong>제19조 (양도 금지)</strong><br>
                            “이용자”는 본 약관에 의한 “서비스”의 이용권한 등 기타 이용계약 상의 권리, 지위 등을 타인에게 양도 및 증여할 수 없으며, 이를 담보로 제공할 수 없습니다.</p>

                            <p><br>
                            <strong>제20조 (면책)</strong><br>
                            1. “사이트”는 다음 각 호의 경우에는 면책 됩니다.<br>
                            (1) 전시, 사변, 천재지변, 국가비상사태, 해결이 곤란한 기술적 결함 기타 불가항력적 사유로 “서비스”를 제공할 수 없는 경우<br>
                            (2) “이용자”의 귀책사유로 인한 “서비스”의 중지, 이용 장애 및 “서비스” 이용계약이 해지된 경우<br>
                            (3) 기간통신 사업자가 전기통신서비스를 중지하거나 정상적으로 제공하지 아니한 경우<br>
                            (4) 사전에 공지된 “서비스”용 설비의 보수, 교체, 정기점검, 공사 등 부득이한 사유로 “서비스”가 중지되거나 장애가 발생한 경우<br>
                            (5) “이용자”의 컴퓨터 환경으로 인하여 발생하는 제반 문제 또는 “사이트”의 고의 또는 중대한 과실이 없는 네트워크 환경으로 인하여 발생하는 문제로 인한 경우<br>
                            (6) “사이트”의 고의 또는 중과실 없이 “회원”과 “파트너” 상호간 또는 “회원”과 제3자간에 “서비스”를 매개로 분쟁이 발생한 경우<br>
                            (7) 무료서비스와 관련하여 “사이트”의 고의 또는 중대한 과실이 없는 경우<br>
                            (8) “사이트”가 아닌 다른 사업자가 제공하는 “서비스”와 관련하여 “사이트”의 고의 또는 중대한 과실이 없는 경우<br>
                            (9) “서비스”가 정상적으로 제공되었음에도 불구하고 “이용자”가 주관적으로 기대하는 이익, 결과를 얻지 못하거나 상실한 경우 또는 “이용자”의 취사선택으로 발생한 손해의 경우<br>
                            (10) “이용자”의 컴퓨터 오류에 의한 손해가 발생한 경우 또는 신상정보 및 전자우편주소를 부정확하게 기재하거나 미 기재하여 손해가 발생한 경우<br>
                            (11) 관련 법령, 정부 정책 등에 따라 “서비스”를 제공할 수 없는 경우<br>
                            (12) “이용자” 및 제3자가 “서비스” 내 또는 웹사이트 상에 게시 또는 전송한 정보, 자료, 사실의 신뢰도, 정확성 등의 내용에 대해서 “사이트”의 고의 또는 중대한 과실이 없는 경우<br>
                            2. “사이트”에 게시된 프로필 등 정보 기재사항은 “이용자”가 직접 기재한 것으로 “사이트”는 그에 대한 검증이나 진실성을 보증하지 아니하며, 이에 관하여 일체 책임을 부담하지 아니합니다.<br>
                            3. “이용자”는 자기의 권한 및 책임으로 “사이트”에 정보 및 의견을 게시하며 “사이트”는 “서비스” 과정에서 “이용자” 및 제3자에 의해 표시된 정보 및 의견의 사실 여부를 검증하거나 이를 승인할 의무가 없습니다. “사이트”는 “이용자” 및 기타 유관기관이 “서비스”에 게재한 정보(“회원” 및 “파트너의” 경력, 정보, 설치사례 등 “게시물”을 포함하며 이에 제한되지 아니합니다) 및 의견의 진실성, 정확성, 신뢰도를 보장하지 않습니다. 따라서 “사이트”는 “이용자”가 위 정보 및 의견을 신뢰함으로 인하여 입게 된 모든 종류의 손실이나 손해에 대하여 책임을 부담하지 아니합니다.<br>
                            4. “이용자”의 불법적인 행위 또는 본 약관에 위반되는 행위로 인하여 “사이트”에 손해가 발생하거나 수사기관, 행정청으로부터 형사처벌 또는 제재를 받은 경우 해당 “이용자”는 자신의 비용(손해배상금, 소송비용, 변호사 비용 등을 포함하되 이에 한정하지 아니함)으로 손해를 전보하고 “사이트”는 면책하여야 합니다.<br>
                            5. “사이트”는 본 약관 제12조에 의한 “회원”의 견적문의 “서비스”와 “파트너”의 업무 수행으로 인한 결과물에 대하여 검수하거나 검사할 의무가 없습니다.</p>

                            <p><br>
                            <strong>제21조 (손해배상)</strong><br>
                            “사이트”는 “서비스”이용과 관련하여 “사이트”의 고의 또는 과실이 없는 한 “이용자”에게 발생한 어떠한 손해에 대해서도 배상 및 보상의 책임을 지지 않습니다.&nbsp;</p>

                            <p><br>
                            <strong>제22조 (재판관할)</strong><br>
                            “사이트”의 “서비스” 제공과 관련하여 “사이트”와 “이용자” 사이에 분쟁이 발생한 경우, “사이트”와 “이용자”는 발생한 분쟁을 원만하게 해결하기 위하여 필요한 모든 노력을 하여야 합니다. 발생한 분쟁에 대하여 소송이 제기될 경우에는 당사자의 주소지를 관할하는 법원을 관할 법원으로 합니다. 다만 본조의 규정은 중재로 해결하는 경우에는 적용되지 아니합니다.</p>

                            <p><br>
                            <strong>제 23조 (지식재산권의 귀속)</strong><br>
                            1. “사이트”가 작성한 저작물에 대한 저작권 기타 지식재산권은 “사이트”에 귀속합니다.&nbsp;<br>
                            2. “이용자”는 “사이트”를 이용함으로써 얻은 정보 중 “사이트”에 지식재산권이 귀속된 정보를 “사이트”의 사전승낙 없이 복제, 전송, 출판, 배포, 방송 기타 방법에 의하여 영리목적으로 이용하거나 제3자에게 이용하게 하여서는 안 됩니다.&nbsp;<br>
                            3. “이용자”의 “게시물”에 대한 저작권은 해당 저작권자에게 귀속됩니다.<br>
                            4. “이용자”는 자신이 창작, 등록한 “게시물”에 대하여 “사이트” 또는 “사이트”가 허락한 제3자가 “사이트”를 운영, 전시, 홍보하기 위한 목적으로 다음의 각 호에 해당하는 행위를 할 수 있도록, 사용료 없는 비독점적 이용권을 “사이트”에게 부여합니다.<br>
                            (1) “사이트” 내에서 “게시물”의 복제, 수정, 개조, 전송, 전시, 배포, 저작물성을 해치지 않는 범위 내에서의 편집 저작물 작성<br>
                            (2) “사이트”를 홍보하기 위한 목적으로 미디어, 통신사 등에게 “게시물”을 제공, 사용하게 하는 것. 단, 이 경우 해당 “이용자”의 동의 없이 개인정보를 제공하지 않습니다.<br>
                            5. “사이트”는 “이용자”가 탈퇴한 후에도 본조 제4항의 이용권을 유지합니다.&nbsp;<br>
                            6. “사이트”는 “이용자”의 개별 동의 없이 본조 제4항에서 규정하는 목적 이외의 목적으로 “게시물”을 사용하지 않습니다. 다만, “사이트”의 폐쇄, 양도, 시스템 통합 등의 사유로 원래의 “게시물”의 내용을 변경하지 않고 “게시물”의 게시 위치를 변경할 수는 있습니다.</p>

                            <p><br>
                            <strong>제24조 (이용자의 게시물)</strong><br>
                            1. “사이트” 내에 게시한 “게시물”로 인해 “이용자”에게 발생하는 손실이나 문제는 전적으로 “이용자”의 책임이며, “사이트”는 이에 대한 어떠한 책임도 부담하지 않습니다. 만일 “이용자”가 제3자의의 저작권 등을 침해하였음을 이유로 “사이트”가 타인으로부터 손해배상청구 등 이의제기를 받은 경우 “이용자”는 “사이트”의 면책을 위하여 노력하여야 하며, “사이트”가 면책되지 못한 경우 “이용자”는 그로 인해 “사이트”에 발생한 모든 손해(손해배상금, 소송비용, 변호사 비용 등을 포함하되 이에 한정하지 아니합니다)를 부담하여야 합니다.<br>
                            2. “이용자”는 다음 각 호에 해당하는 “게시물”을 게시하거나 전달할 수 없으며, “게시물”이 다음 각 호에 해당한다고 “사이트”가 판단하는 경우, “사이트”는 해당 “게시물”에 대해 사전통지 없이 삭제, 이동 또는 등록 거부를 할 수 있습니다.&nbsp;<br>
                            (1) “서비스” 이용 목적에 부합하지 않는 경우<br>
                            (2) 일치하거나 유사한 내용이 있어 중복되는 경우<br>
                            (3) 본 “서비스”를 통하지 않고 직접 거래를 유도하거나 권유, 제안하는 경우<br>
                            (4) 본 약관에 위배되거나 상용 또는 불법, 음란, 저속하다고 판단되는 내용인 경우<br>
                            (5) “사이트”, 다른 “이용자” 또는 제 3자를 비방하거나 중상모략으로 명예를 손상시키는 내용인 경우<br>
                            (6) 공공질서 및 미풍양속에 위반되는 내용인 경우<br>
                            (7) 범죄적 행위에 결부된다고 인정되는 내용일 경우<br>
                            (8) “사이트”의 저작권 또는 제3자의 초상권, 저작권 등 기타 권리를 침해하는 내용인 경우<br>
                            (9) “게시물”이 게시된 지 상당한 기간 이상 경과되어, “게시물”의 효용성이 없어진 경우<br>
                            (10) “서비스” 성격에 부합하지 않는 정보의 경우<br>
                            (11) 기타 관계 법령에 위배된다고 판단되는 경우.</p>

                            <p><br>
                            본 약관은 2023년 3월 30일부터 시행됩니다.</p>
                        </div>
                    </div>
                </div><!-- .jt-nicescroll__content -->
            </div><!-- .jt-nicescroll -->
        </div><!-- .jt-popup__content-container -->
    </div><!-- .jt-popup__container -->
</div><!-- .jt-popup__overlay -->

<div class="jt-popup__overlay" id="jt-popup__privacy">
    <div class="jt-popup__container">
        <div class="jt-popup__title">
            <b class="jt-typo--04">개인정보 수집 및 이용 동의</b>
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
                    <div class="policy">
                        <div class="jt-editor">
                            <p>하이디플이 운영하는 'hidipl.com' (이하 ‘하이디플’)는 ‘개인정보 보호법’ 등 개인정보 보호 규정을 성실히 준수하며, 관련 법령에 의거한 개인정보 처리방침을 정하여 정보주체 권익보호에 최선을 다하고 있습니다.</p>

                            <p>하이디플는 개인정보 처리방침을 통하여 수집된 개인정보가 어떠한 용도와 방식으로 이용되고 있으며, 개인정보 보호를 위해 어떠한 조치가 취해지고 있는지 알려드립니다.</p>

                            <p><strong>제1조&nbsp;처리하는 개인정보의 항목 및 수집방법</strong><br>
                            1. 처리하는 개인정보의 항목<br>
                            (1) 하이디플는 다음과 같은 개인정보를 처리하고 있습니다.</p>

                            <p>[홈페이지 회원가입 및 관리]<br>
                            - 필수항목 : 이름, 휴대전화번호, 아이디(이메일), 비밀번호<br>
                            - 선택항목 : 기업명, 사업자등록번호, 대표자명, 업종, 직책<br>
                            <br>
                            [견적문의]<br>
                            - 필수항목 : 이름, 휴대전화번호, 이메일<br>
                            - 선택항목&nbsp;: 기업명, 디스플레이 종류, 설치 업종, 설치 예산, 설치 지역, 설치 일정<br>
                            <br>
                            [문의하기]<br>
                            - 필수항목 : 이름, 휴대전화번호, 이메일<br>
                            <br>
                            [마케팅 및 광고에 활용]<br>
                            - 회원가입 시 마케팅 정보 수신(선택항목) : 이름, 휴대전화번호, 이메일<br>
                            ※ 필수항목은 개인정보 처리를 위한 최소한의 항목이며, 선택항목은 ‘하이디플' 업무상 추가적으로 수집되어 처리되는 개인정보입니다.</p>

                            <p>(2)서비스 이용 과정에서 아래와 같은 정보들이 자동으로 생성되어 수집될 수 있습니다.<br>
                            &nbsp;- IP Address, 쿠키, 방문일시, 서비스 이용 기록<br>
                            <br>
                            2.&nbsp;개인정보 수집 방법<br>
                            하이디플는 다음과 같은 방법으로 개인정보를 수집합니다.<br>
                            - 온라인 직접입력을 통한 수집</p>

                            <p><strong>제2조&nbsp;개인정보의 수집 및 처리목적</strong><br>
                            1. 홈페이지 회원가입 및 관리<br>
                            - 회원 가입의사 확인, 회원제 서비스 제공에 따른 본인 식별·인증, 회원자격 유지·관리, 서비스 부정이용 방지, 각종 고지·통지, 고충처리<br>
                            2. 재화 또는 서비스 제공<br>
                            - 설치 사례 정보 제공, 견적 문의 서비스, 파트너 정보 제공<br>
                            3. 문의하기 사무 처리<br>
                            - 홈페이지 이용, 불만 접수, 파트너 등록 등의 문의 처리 결과 답변<br>
                            4. 마케팅 및 광고에 활용<br>
                            - 신규 서비스 및 제품 정보 제공, 이벤트 및 광고성 정보 제공 및 참여기회 제공, 서비스의 유효성 확인, 접속빈도 파악 또는 회원의 서비스 이용에 대한 통계</p>

                            <p><strong>제3조&nbsp;개인정보의 제3자 제공에 관한 사항</strong><br>
                            하이디플는 정보주체의 개인정보를 '제2조&nbsp;개인정보의 수집 및 처리목적’에서 고지한 범위 내에서 개인정보를 제3자에게 제공하며, 동 범위를 초과하여 제공하지 않습니다. 다만, 아래의 경우에는 예외로 합니다.<br>
                            1. 정보주체로부터 사전에 개인정보를 목적 외의 용도로 제공하는 것에 대한 동의를 받은 경우<br>
                            2. 법령의 규정에 의거하거나, 수사 목적으로 법령에서 정해진 절차와 방법에 따라 수사기관의 요구가 있는 경우<br>
                            3. 정보주체 또는 그 법정대리인이 의사표시를 할 수 없는 상태에 있거나 주소불명 등으로 사전 동의를 받을 수 없는 경우로서 명백히 정보주체 또는 제3자의 급박한 생명, 신체, 재산의 이익을 위하여 필요하다고 인정되는 경우<br>
                            4. 통계작성 및 학술연구 등의 목적을 위하여 필요한 경우로서 특정 개인을 알아볼 수 없는 형태로 개인정보를 제공하는 경우<br>
                            위 사항을 제외한 하이디플의 개인정보 제3자 제공 기관은 다음과 같습니다.</p>

                            <p>※ 개인정보 제3자 제공은 신청자 또는 해당자에 한하여 처리됩니다.<br>
                            <br>
                            [하이디플의 개인정보 제3자 제공 기관]<br>
                            - 제공받는자 : 디지털서울오에이, 성흥티에스, 엠디에스코리아, 키오스크코리아, 에이스뷰테크, 시스메이트, 현선디스플레이, 바이널아이, 제이솔루션, OICKOREA, 인텔리안시스템즈, 디스플레이앤라이프, 도브투래빗, 디벨로퍼그룹, 아바비젼, 엘리비젼, 이로즈, 오리온디스플레이, SQISOFT, 에이번, GPO, 키노톤코리아, 다올씨앤씨, 이제이정보시스템, 라인어스, 이지위드, 유어존, 주봉정보시스템, 티앤티솔루션<br>
                            - 제공 목적 : 디스플레이 솔루션 견적 상담<br>
                            - 제공 항목 : 이름, 휴대전화번호, 이메일, 기업명, 디스플레이 종류, 설치 업종, 설치 예산, 설치 지역, 설치 일정<br>
                            - 보유 및 이용기간 : 서비스 이용 시까지. 단, 관계법령에서 일정 기간 동안 정보보관 의무를 부과하는 경우 해당 기간 동안 보유<br>
                            <br>
                            <strong>제4조&nbsp;개인정보처리의 위탁에 관한 사항</strong><br>
                            하이디플는 아래와 같이 개인정보를 위탁하고 있으며, 관계 법령에 따라 위탁 계약 시 개인정보가 안전하게 관리될 수 있도록 필요한 사항을 규정하고 있습니다. 하이디플의 개인정보 위탁처리 기관 및 위탁업무 내용은 아래와 같습니다.</p>

                            <p>[개인정보 위탁처리 기관 및 위탁 업무]<br>
                            - 업무처리 : 스튜디오 제이티<br>
                            - 취급위탁 업무(위탁 목적) : 시스템 관리/개발, 서비스 제공 및 운영관리, 서버 및 보안 시스템 관리</p>

                            <p><strong>제5조&nbsp;개인정보의 처리 및 보유기간</strong><br>
                            정보주체의 개인정보는 원칙적으로 수집 및 처리목적이 달성되면 지체 없이 파기합니다.<br>
                            단, 다음의 정보에 대해서는 아래의 이유로 명시한 기간동안 보존합니다.</p>

                            <p>[하이디플 내부 방침에 의한 정보보유 사유]<br>
                            - 홈페이지 회원가입 및 관리<br>
                            &nbsp; 보유 사항 : 가입 시 수집된 정보<br>
                            &nbsp; 보유 기간 : 회원 탈퇴 후 1개월<br>
                            &nbsp;<br>
                            - 문의하기 사무 처리<br>
                            &nbsp; 보유 사항 : 문의 시 수집된 정보<br>
                            &nbsp; 보유 기간 : 문의 사항 접수 후 3년<br>
                            &nbsp;&nbsp;<br>
                            [관련법령에 의한 정보보유 사유]<br>
                            - 재화 또는 서비스 제공<br>
                            &nbsp; 보유 사항 : 견적문의 시 수집된 정보<br>
                            &nbsp; 보유 기간 : 1) 소비자의 불만 또는 분쟁처리에 관한 기록(3년)<br>
                            &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;2) 계약 또는 청약철회 등에 관한 기록(5년)</p>

                            <p>&nbsp;- 웹사이트 방문기록<br>
                            &nbsp;&nbsp; 보유 사항 : 방문기록<br>
                            &nbsp; &nbsp;보유 기간 : 통신비밀보호법(3개월)</p>

                            <p>- 마케팅 정보 수신<br>
                            &nbsp; &nbsp;보유 사항 : 마케팅 광고 수신 동의 시 수집된 정보<br>
                            &nbsp; &nbsp;보유 기간 : 표시•광고에 관한 기록 (6개월)</p>

                            <p><strong>제6조 개인정보의 파기에 관한 사항&nbsp;</strong><br>
                            정보주체의 개인정보는 원칙적으로 개인정보의 수집 및 처리목적이 달성되면 지체 없이 파기합니다.<br>
                            하이디플의 개인정보 파기절차 및 방법은 다음과 같습니다.<br>
                            1. 파기절차<br>
                            - 수집한 개인정보는 목적이 달성된 후 별도의 DB로 옮겨져(종이의 경우 별도의 서류함) 내부방침 및 기타 관련 법령에 의한 정보보유 사유에 따라 (개인정보의 처리 및 보유 기간 참조) 일정기간 저장된 후 파기됩니다.<br>
                            - 동 개인정보는 관련 법률에 의한 경우가 아니고서는 보유되는 이외의 다른 목적으로 이용되지 않습니다.<br>
                            2. 파기방법<br>
                            - 종이에 출력된 개인정보는 분쇄기로 분쇄하거나 소각을 통하여 파기합니다.<br>
                            - 전자적 파일 형태로 저장된 개인정보는 기록을 재생할 수 없는 기술적 방법을 사용하여 삭제합니다.<br>
                            &nbsp;<br>
                            <strong>제7조 정보주체의 권리 및 그 행사방법에 관한 사항</strong><br>
                            1. 정보주체 및 법정 대리인은 언제든지 등록되어 있는 자신 혹은 당해 만 14세 미만 아동의 개인정보를 조회하거나 수정할 수 있으며 가입 해지를 요청할 수도 있습니다.<br>
                            2. 정보주체 혹은 만 14세 미만 아동의 개인정보 조회, 수정, 삭제를 위해서는 '본인 확인 절차’를 거치신 후 열람, 정정, 삭제가 가능합니다.<br>
                            3. 개인정보 관리책임자에게 서면, 전화 또는 이메일로 연락하시면 지체없이 조치하겠습니다.<br>
                            4. 정보주체가 개인정보의 오류에 대한 정정을 요청하신 경우에는 정정을 완료하기 전까지 당해 개인정보를 이용 또는 제공하지 않습니다. &nbsp;또한 잘못된 개인정보를 제3자에게 이미 제공한 경우에는 정정 처리결과를 제3자에게 지체 없이 통지하여 정정이 이루어지도록 하겠습니다.<br>
                            5. 하이디플는 정보주체 혹은 법정 대리인의 요청에 의해 삭제된 개인정보는 ‘5. 개인정보의 처리 및 보유기간’에 명시된바에 따라 처리하고 그 외의 용도로 열람 또는 이용할 수 없도록 처리하고 있습니다.<br>
                            &nbsp;<br>
                            <strong>제8조 개인정보 자동 수집 장치의 설치 운영 및 거부에 관한 사항</strong><br>
                            하이디플는 개인정보의 안전성 확보를 위해 다음과 같은 조치를 취하고 있습니다.</p>

                            <p>1. 쿠키의 사용 목적<br>
                            - 하이디플는 개인 맞춤 서비스를 제공하기 위해서 정보주체에 대한 정보를 저장하고 수시로 불러오는 '쿠키(cookie)'를 사용합니다. 쿠키는 웹사이트 서버가 정보주체의 브라우저에게 전송하는 소량의 정보로서 정보주체 컴퓨터의 하드디스크에 저장됩니다.<br>
                            2. 쿠키의 설치 운영 및 거부<br>
                            정보주체는 쿠키 설치에 대한 선택권을 가지고 있습니다. 따라서 정보주체는 웹브라우저에서 옵션을 설정함으로써 모든 쿠키를 허용하거나, 쿠키가 저장될 때마다 확인을 거치거나, 아니면 모든 쿠키의 저장을 거부할 수도 있습니다.<br>
                            다만, 쿠키의 저장을 거부할 경우에는 로그인이 필요한 일부 서비스는 이용에 어려움이 있을 수 있습니다.<br>
                            쿠키 설치 호용 여부를 지정하는 방법은 다음과 같습니다.<br>
                            ☞ PC 기준<br>
                            - Internet Explorer의 경우(버전 11기준) 웹 브라우저 우측 상단의<br>
                            [도구] → [인터넷 옵션] → [개인정보] 탭 → 설정의 [고급]<br>
                            - Chrome의 경우(버전 63 기준) 웹 브라우저 우측 상단의<br>
                            [Chrome 맞춤설정 및 제어] →[설정] → 화면 하단 [고급] → 개인정보 및 보안 [콘텐츠 설정] → [쿠키]<br>
                            &nbsp;<br>
                            <strong>제9조 개인정보의 안전성 확보조치에 관한 사항</strong><br>
                            하이디플는 정보주체들의 개인정보를 취급함에 있어 개인정보가 분실, 도난, 누출, 변조 또는 훼손되지 않도록 안전성 확보를 위하여 다음과 같은 기술적/관리적 대책을 강구하고 있습니다.<br>
                            1. 개인정보에 대한 접근 권한의 제한 및 관리 조치<br>
                            2. 개인정보에 대한 접근 권한을 확인하기 위한 식별 및 인증조치<br>
                            3. 개인정보에 대한 권한 없는 접근을 차단하기 위한 시스템의 설치 등 조치<br>
                            4. 개인정보가 안전하게 저장 전송될 수 있도록 하기 위한 암호화 등 조치<br>
                            5. 접속기록의 보관 및 위조변조 방지를 위한 조치<br>
                            6. 보안프로그램의 설치 및 주기적인 갱신 점검 조치 등<br>
                            &nbsp;<br>
                            <strong>제10조 개인정보 보호책임자 및 담당부서의 연락처</strong><br>
                            귀하께서는 하이디플의 서비스를 이용하시며 발생하는 정보주체 권익 보장, 개인정보 침해사고 신고 등 모든 개인정보보호 관련 민원을 개인정보보호 책임자 혹은 담당부서로 신고하실 수 있습니다. 하이디플는 정보주체들의 개인정보 열람청구 및 신고사항에 대해 신속하게 충분한 답변을 드릴 것입니다.</p>

                            <p>&nbsp;[개인정보 보호책임자]<br>
                            - 하이디플 임경호 대표<br>
                            - khlim@hidipl.com<br>
                            - Tel. 000-000-0000&nbsp;&nbsp; &nbsp;<br>
                            &nbsp;[담당부서]<br>
                            - 경영관리팀<br>
                            - khlim@hidipl.com<br>
                            - Tel. 000-000-0000<br>
                            &nbsp;<br>
                            기타 개인정보침해에 대한 신고나 상담이 필요하신 경우에는 아래 기관에 문의하시기 바랍니다.<br>
                            - 개인정보분쟁조정위원회 : (www.kopico.go.kr / 전화 1833-6972)<br>
                            - 개인정보 침해신고센터 (privacy.kisa.or.kr / 전화 : 118)<br>
                            - 대검찰청 사이버범죄수사단 (www.spo.go.kr / 전화: 1301)<br>
                            - 경찰청 사이버안전국 (http://cyberbureau.police.go.kr / 전화: 182)<br>
                            &nbsp;<br>
                            <strong>제11조 개인정보 처리방침의 변경에 관한 사항</strong><br>
                            현 개인정보 처리방침 내용 추가, 삭제 및 수정이 있을 시에는 개정 최소 7일전부터 홈페이지의 '공지사항'을 통해 고지할 것입니다.<br>
                            &nbsp;<br>
                            - 공고일자 : 2023년 3월 23일<br>
                            - 시행일자 : 2023년 3월 30일</p>
                        </div><!-- .jt-editor -->
                    </div><!-- .policy -->
                </div><!-- .jt-nicescroll__content -->
            </div><!-- .jt-nicescroll -->
        </div><!-- .jt-popup__content-container -->
    </div><!-- .jt-popup__container -->
</div><!-- .jt-popup__overlay -->

<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
<script>

    var $form = $('#jt-account-form'),
        $wrap = $('.jt-certificator');

    var certificator = new JtCertificator( $wrap[0], {
        phoneFieldName  : 'tm_phone',
        codeFieldName   : 'phone_check_num'
    });

    var validation = true;
    var pw_passed = true; // 추후 벨리데이션 처리시에 해당 인자값 확인을 위해
    var phone = '';
    var phone_double_check = false;
    var phone_check = false;

    $('.jt-form__btn-code').on('click', function(){

        var $this = $(this),
            $input = $('[name="tm_phone"]');

        if(phone_double_check){
            alert('인증번호를 이미 받으셨습니다.');
            return false;
        }

        phone = $input.val();

        if(phone == ''){
            // JtCertificator empty alert
            return false;
        }

        phone_double_check = true;

        $.ajax({
            url : '/sms/curl_send',
            data : {
                phone: phone,
                target: 'clientjoin'
            },
            type : 'post',
            dataType : 'json',
            success : function (data){
                alert(data.msg);

                if (data.code) {
                    $this.prop('disabled', true);
                    $input.prop('readonly', true);
                } else {
                    phone_double_check = false;
                }
            }
        });
    });

    $('.jt-form__btn-confirm').on('click', function(){

        var $this = $(this),
            $input = $('[name=phone_check_num]');

        var number = $input.val();
        
        if(number == ''){
            // JtCertificator empty alert
            return false;
        }

        $.ajax({
            url : '/collab/quotation_request/proc/phone_check',
            data : {phone:phone,number:number},
            type : 'post',
            dataType : 'json',
            success : function (data){
                alert( data.msg );
                
                if(data.code){
                    $this.html('<span class="jt-typo--06"><em>인증 </em>완료</span>').prop('disabled', true);
                    $input.prop('readonly', true);
                    phone_check = true;
                }
            }
        });
    });


    function fn_pw_check() {
        var pw = $('input[name="tm_password"]').val(); //비밀번호
        var pw2 = $('input[name="tm_password_confirm"]').val(); // 확인 비밀번호

        pw_passed = true;

        var pattern1 = /[0-9]/;
        var pattern2 = /[a-zA-Z]/;
        var pattern3 = /[~!@\#$%<>^&*]/; // 원하는 특수문자 추가 제거

        if (pw.length == 0) {
            return {
                message: '비밀번호을 입력해 주세요.',
                success: false
            };
        } else {
            if (pw != pw2) {
                return { 
                message: '비밀번호가 일치하지 않습니다.',
                success: false
            };
            }
        }

        if(/(\w)\1\1/.test(pw)){
            return { 
                message: '비밀번호는 3회이상의 연속된 문자를 사용할 수 없습니다.',
                success: false
            };
        }

        if (
            !pattern1.test(pw) ||
            !pattern2.test(pw) ||
            !pattern3.test(pw) ||
            pw.length < 8 ||
            pw.length > 50
        ) {
            return { 
                message: '영문+숫자+특수기호 8자리 이상으로 구성하여야 합니다.',
                success: false
            };
        }
        return { 
            success: true
        };
    }



    var isSubmit = false;

    $('#jt-account-form').on('submit', function(){

        if( isSubmit ) { return false; }

        try {
            isSubmit = true;

            var $form = $(this);
            var data = new FormData(this);
            var has_error = false;
            var phone_regex = new RegExp(/^(01[016789]{1}|02|0[3-9]{1}[0-9]{1})-?[0-9]{3,4}-?[0-9]{4}$/);
            var email_regex = new RegExp(/^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/);
            var pass_regex = fn_pw_check();
            var $target;

            $('.jt-form__explain--error', $form).remove();

            $target = $('[name="tm_name"]', $form);
            if (!$target.val()) {
                $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">이름을 입력해 주세요.</p>');
                has_error = true;
            }

            $target = $('[name="tm_phone"]', $form);
            if (!$target.val()) {
                $target.closest('.jt-form__field-wrap').after('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">휴대폰 번호를 입력해 주세요.</p>');
                has_error = true;
            } else if (!phone_regex.test($target.val())) {
                $target.closest('.jt-form__field-wrap').after('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">유효한 휴대폰 번호를 입력해 주세요.</p>');
                has_error = true;
            }

            $target = $('[name="tm_email"]', $form);
            if (!$target.val()) {
                $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">이메일을 입력해 주세요.</p>');
                has_error = true;
            } else if (!email_regex.test($target.val())) {
                $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">유효한 이메일을 입력해 주세요.</p>');
                has_error = true;
            }

            $target = $('[name="tm_password_confirm"]', $form);
            if (!pass_regex?.success) {
                $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">'+pass_regex?.message+'</p>');
                has_error = true;
            }

            $target = $('[name="tm_agree1"]', $form);
            if (!$target.prop('checked')) {
                $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">이용 약관 및 개인정보 수집 및 이용에 동의해 주세요.</p>');
                has_error = true;
            }

            $target = $('[name="phone_check_num"]', $form);
            if (!phone_check) {
                $target.closest('.jt-form__field-wrap').after('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">핸드폰인증을 완료해주세요.</p>');
                has_error = true;
            }

            $target = $('[name="tm_business_number"]', $form);
            if ($target.val()) {
                if (!corp_number_validation($target.val())) {
                    $target.closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">유효한 사업자등록번호가 아닙니다.</p>');
                    has_error = true;
                }
            }

            if (!has_error) {

                var email = $('[name=tm_email]').val();

                $.ajax({
                    url : '/collab/member/proc/proc_check',
                    dataType : 'json',
                    data : {
                        type: '이메일체크',
                        tm_email : email,
                    },
                    success : function(result){
                        if(JT_HELPER.validator.email(email)){
                            if(result.code){
                                if(result.result == '불가능') {
                                    alert('중복된 아이디가 있습니다.');
                                    isSubmit = false;
                                } else {
                                    JT_HELPER.sender.post('/collab/member/proc/proc_join', data, function (res) {
                                        alert(res.msg);

                                        if (res.code) {
                                            location.href = '/';
                                        }

                                        isSubmit = false;
                                    });
                                }
                            }
                        } else {
                            alert('이메일 형식이 잘못되었습니다.');
                        }
                    },
                    complete: function(){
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

    function fn_callBack(data){
        if(data.code){
            alert(data.msg);
            $(window).unbind('beforeunload');
            location.href = '/';
        }else {
            alert(data.msg);
        }
    }

    //onBeforeUnload 이벤트 지정
    $(window).bind('beforeunload', function() {
        $.ajax({
            url: '/collab/member/proc/proc_logout',
            dataType: 'json',
            data: {
                tm_seq: '<?=$tm_seq?>',
            },
            success: function (result) {
                if (result.code) {
                    localStorage.clear();
                }
            },
        });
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

</script>

</body>
</html>
