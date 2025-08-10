<?php
include $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';



include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';

$encryptService = Container::instance()->resolve(EncryptService::class);
?>
<?php
    @$tm_seq = $_SESSION['tm_seq'];
    @$pageType = $_REQUEST['pageType'];
    if(empty($tm_seq)){
        page_move('/','로그인을 해주세요.');
    };
    if(empty($pageType)){
        $pageType = 1;
    };
    $query="SELECT * FROM tbl_member as tm
    join tbl_partner as tp on tm.tm_refPartner = tp.tp_seq WHERE tm_seq = '{$tm_seq}' ";
    $ps = pdo_query($db,$query,array());
    $data = $ps->fetch(PDO::FETCH_ASSOC);
?>
<!-- figma 기준
	[D] 모든 영역 필수입력 체크 디폴트 비공개
-->
<div class="article article--mypage-modify">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">파트너 정보 수정</h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="article-section">
            <div class="wrap-narrow">
                <div class="jt-member-tab">
                    <ul>
                        <li class="<?if($pageType==1){echo 'jt-member-tab--active';}?>" data-type="1"><a href="#jt-member-tab-01">파트너 계정 정보(담당자) 수정</a></li>
                        <li class="<?if($pageType==2){echo 'jt-member-tab--active';}?>" data-type="2"><a href="#jt-member-tab-02">파트너 정보 수정</a></li>
                    </ul>
                </div><!-- .jt-member-tab -->
                <div class="jt-member-tab__container">
                    <div class="jt-member-tab__content <?if($pageType==1){echo 'jt-member-tab__content--active';}?>" id="jt-member-tab-01">
                        <form class="jt-form" id="jt-modify-form" method="post" autocomplete="off">
                            <div class="jt-form__harf">
                                <div class="jt-form__wrap">
                                    <div class="jt-form__data jt-form--required">
                                        <label class="jt-form__label jt-typo--06" for="field__name">담당자 이름</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="text" name="tm_name" id="field__name" class="jt-form__field jt-typo--07" placeholder="이름을 입력해 주세요." value="<?=$data['tm_name']?>">
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__data -->
                                    
                                    <div class="jt-form__data jt-form--required">
                                        <label class="jt-form__label jt-typo--06" for="field__tel">담당자 연락처</label>
                                        <div class="jt-certificator jt-form__field-wrap">
                                            <div class="jt-form__field-wrap jt-form--certify jt-form--tel jt-form--full">
                                                <input type="tel" name="tm_phone" id="field__tel" class="jt-form__field jt-typo--07" placeholder="휴대폰 번호를 입력해 주세요." maxlength="13" value="<?=$encryptService->decode($data['tm_phone'])?>" />
                                                <button class="jt-form__btn jt-form__btn-code" type="button"><span class="jt-typo--06"><em>인증번호 </em>발송</span></button>
                                            </div><!-- .jt-form__field-wrap -->
                                            <div class="jt-form__field-wrap jt-form--certify jt-form--code jt-form--full">
                                                <input type="tel" name="phone_check_num" class="jt-form__field jt-form__field-code jt-typo--07" placeholder="인증번호를 입력해주세요." autocomplete="one-time-code" />
                                                <button class="jt-form__btn jt-form__btn-confirm" type="button"><span class="jt-typo--06">확인</span></button>
                                            </div><!-- .jt-form__field-wrap -->
                                        </div>
                                    </div>

                                    <div class="jt-form__data">
                                        <label class="jt-form__label jt-typo--06" for="field__position">담당자 직책</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="text" name="tm_position" id="field__position" class="jt-form__field jt-typo--07" placeholder="직책을 입력해 주세요." value="<?=$data['tm_position']?>">
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__data -->

                                    <?php /* ?>
                                    <div class="jt-form__data jt-form--required jt-form--authentication">
                                        <b class="jt-form__label jt-typo--06">OTP 인증수단</b>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <div class="jt-checkbox">
                                                <label><input type="checkbox" name="tp_authentication[]" value="P" <?php echo (Utils::get('tp_authentication', $data) == 'A' ? 'checked' : Utils::the_checked('tp_authentication', $data, 'A', 'P')); ?> /><span class="jt-typo--07">휴대폰</span></label>
                                                <label><input type="checkbox" name="tp_authentication[]" value="E" <?php echo (Utils::get('tp_authentication', $data) == 'A' ? 'checked' : Utils::the_checked('tp_authentication', $data, 'A', 'E')); ?> /><span class="jt-typo--07">이메일</span></label>
                                            </div>
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__label -->
                                    <?php */ ?>
                                </div><!-- .jt-form__wrap -->
                            </div><!-- .jt-form__harf -->

                            <div class="jt-form__harf">
                                <div class="jt-form__wrap">
                                    <div class="jt-form__data">
                                        <label class="jt-form__label jt-typo--06" for="field__password">비밀번호 <span class="jt-form__label-explain jt-typo--10">(변경 희망 시 입력해주세요.)</span></label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="password" name="tm_password" id="field__password" class="jt-form__field jt-typo--07" placeholder="비밀번호를 입력해 주세요." autocapitalize="off">
                                            <p class="jt-form__explain jt-typo--10" style="display:block;">영문(대/소문자), 숫자, 특수문자 3가지 조합 8자리 이상</p>
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__label -->

                                    <div class="jt-form__data">
                                        <label class="jt-form__label jt-typo--06" for="field__confirm">비밀번호 확인</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="password" name="tm_password_confirm" id="field__confirm" class="jt-form__field jt-typo--07" placeholder="비밀번호를 다시 입력해 주세요." autocapitalize="off">
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__label -->

                                    <div class="jt-form__data jt-form--required jt-form--email">
                                        <label class="jt-form__label jt-typo--06" for="field__email">이메일 <span class="jt-form__label-explain jt-typo--10">(로그인 ID로 사용됩니다.)</span></label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="email" name="tm_email" id="field__email" class="jt-form__field jt-typo--07" placeholder="이메일을 입력해 주세요." value="<?=$encryptService->decode($data['tm_email'])?>" autocapitalize="off" readonly>
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__label -->
                                </div><!-- .jt-form__wrap -->

                                <div class="jt-agreement">
                                    <b class="jt-form__label jt-typo--06" for="field__email">마케팅 정보 수신 동의</b>
                                    <div class="jt-agreement__title">
                                        <div class="jt-checkbox">
                                            <div class="jt-form__field-wrap">
                                                <label class="jt-form__label"><input type="checkbox" name="rules" id="rules_s2" <?if($data['tm_agree2']=='Y'){?>checked<?}?>><span class="jt-typo-en--07" lang="en">(선택) 마케팅 정보 수신에 동의합니다.</span></label>
                                                <p class="jt-form__explain jt-typo--10">하이디플와 관련된 이벤트,마케팅 정보를 발송해 드립니다.</p>
                                            </div><!-- .jt-form__field-wrap -->
                                        </div><!-- .jt-checkbox -->
                                    </div><!-- .jt-agreement__title -->
                                </div><!-- .jt-agreement -->
                            </div><!-- .jt-form__harf -->
                            <div class="jt-form__control">
                                <?php /* <button type="button" class="jt-btn__basic jt-popup__btn" data-pop-target="#popupMemberWithdraw"><span>탈퇴하기</span></button> */ ?>
                                <button type="button" class="jt-btn__basic jt-btn--type-02" id="jt-modify-submit"><span>수정하기</span></button>
                            </div>
                        </form>
                    </div><!-- .jt-member-tab__content" -->
                    <div class="jt-member-tab__content <?if($pageType==2){echo 'jt-member-tab__content--active';}?>" id="jt-member-tab-02">
                        <form class="jt-form" id="jt-modify-detail-form" method="post" autocomplete="off">
                            <input type="hidden" name="tp_foundation" id="field__foundation" value="<?=$data['tp_foundation']?>" />

                            <div class="jt-form__harf">
                                <div class="jt-form__wrap">
                                    <?php /*
                                    <div class="jt-form__data jt-form--required">
                                        <label class="jt-form__label jt-typo--06" for="field__company">기업명 (파트너스명)</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <div class="jt-company jt-company__open">
                                                <input type="text" name="tp_name" id="field__company" class="jt-form__field jt-typo--07" placeholder="기업을 검색해 보세요." value="<?=$data['tp_name']?>" readonly>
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
                                    <div class="jt-form__data jt-form--required">
                                        <label class="jt-form__label jt-typo--06" for="field__company">기업명</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="text" name="tp_name" id="field__company" class="jt-form__field jt-typo--07" placeholder="기업명을 입력해 주세요." value="<?=$data['tp_name']?>">
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__label -->

                                    <div class="jt-form__data jt-form--full jt-form--required">
                                        <label class="jt-form__label jt-typo--06" for="field__ceo">대표자명</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="text" name="tp_ceo" id="field__ceo" class="jt-form__field jt-typo--07" placeholder="대표자명을 입력해 주세요." autocapitalize="off" value="<?=$data['tp_ceo']?>">
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__label -->

                                    <div class="jt-form__data jt-form--required">
                                        <label class="jt-form__label jt-typo--06" for="field__number">사업자등록번호</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="text" name="tp_companyNumber" id="field__number" class="jt-form__field jt-typo--07" maxlength="13" placeholder="사업자 번호를 입력해 주세요." value="<?=$encryptService->decode($data['tp_companyNumber'])?>">
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__label -->
                                    
                                    <div class="jt-form__data jt-form--required">
                                        <label class="jt-form__label jt-typo--06" for="field__company-tel">회사 전화번호</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="text" name="tp_tel" id="field__company-tel" class="jt-form__field jt-typo--07" placeholder="회사 전화번호를 입력해 주세요." value="<?=$encryptService->decode($data['tp_tel'])?>">
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__data -->
                                    
                                    <div class="jt-form__data">
                                        <label class="jt-form__label jt-typo--06" for="field__project-cnt">프로젝트 수 (3년 평균)</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="number" name="tp_project_cnt" id="field__project-cnt" class="jt-form__field jt-typo--07" placeholder="최대 건수" value="<?=$data['tp_project_cnt']?>">
                                            <span class="jt-form__field-unit">건</span>
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__data -->

                                    <div class="jt-form__data">
                                        <label class="jt-form__label jt-typo--06" for="field__sales">매출 (3년 평균)</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="number" name="tp_sales" id="field__sales" class="jt-form__field jt-typo--07" placeholder="최대 금액" value="<?=$data['tp_sales']?>">
                                            <span class="jt-form__field-unit">억원</span>
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__data -->
                                </div><!-- .jt-form__wrap -->
                            </div><!-- .jt-form__harf -->

                            <div class="jt-form__harf">
                                <div class="jt-form__wrap">
                                    <div class="jt-form__data">
                                        <span class="jt-form__label jt-typo--06">노출여부</span>
                                        <div class="jt-form__field-wrap">
                                            <div class="insert">
                                                <div class="select-group">
                                                    <input type="radio" id="tp_show1" name="tp_show" <?if($data['tp_show']=='Y' || empty($data)){?>checked<?}?> value="Y">
                                                    <label for="tp_show1" class="btn medium light left">노출</label>
                                                    <input type="radio" id="tp_show2" name="tp_show" <?if($data['tp_show']=='N'){?>checked<?}?> value="N">
                                                    <label for="tp_show2" class="btn medium light right">숨김</label>
                                                </div>
                                            </div>
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__data -->

                                    <div class="jt-form__data jt-form--required">
                                        <span class="jt-form__label jt-typo--06">로고 이미지 (기본) <span class="jt-form__label-explain jt-typo--10">328px x 100px</span></span>

                                        <div class="jt-form__field-wrap jt-form__field--file-secondary jt-form--full partmer-modify-image">
                                            <span>
                                                <input type="text" id="fileName1" name="field_file_basic" class="jt-form__field jt-typo--07" placeholder="PNG 파일 업로드" readonly />
                                                <input type="file" name="tp_logo" id="tp_logo" class="file-hidden" accept="image/png"
                                                       onchange="javascript: document.getElementById('fileName1').value = this.value">
                                                <input type="hidden" name="tp_logo_existing" id="tp_logo_existing" value="<?=$data['tp_logo']?>">
                                                <button class="jt-form__btn" type="button"><span class="jt-typo--06">파일 찾기</span></button>
                                            </span>
                                        </div><!-- .jt-form__field-wrap -->

                                        <div class="jt-form__file-preview" id="file1_area" <?if(empty($data['tp_logo'])){?>style="display: none" <?}?>>
                                            <img src="<?=$data['tp_logo']?>" width="328" id="file1" alt="">
                                        </div>
                                    </div><!-- .jt-form__data -->

                                    <div class="jt-form__data jt-form--required">
                                        <span class="jt-form__label jt-typo--06" >로고 이미지 (설치사례) <span class="jt-form__label-explain jt-typo--10">64px x 64px</span></span>

                                        <div class="jt-form__field-wrap jt-form__field--file-secondary jt-form--full partmer-modify-image">
                                            <span>
                                                <input type="text" id="fileName2" name="file_field_portfolio" class="jt-form__field jt-typo--07" placeholder="PNG 파일 업로드" readonly />
                                                <input type="file" name="tp_thumbnail" id="tp_thumbnail" class="file-hidden" accept="image/png"
                                                       onchange="javascript: document.getElementById('fileName2').value = this.value">
                                                <input type="hidden" name="tp_thumbnail_existing" id="tp_thumbnail_existing" value="<?=$data['tp_thumbnail']?>">  
                                                <button class="jt-form__btn" type="button"><span class="jt-typo--06">파일 찾기</span></button>
                                            </span>
                                        </div><!-- .jt-form__field-wrap -->

                                        <div class="jt-form__file-preview" id="file2_area" <?if(empty($data['tp_thumbnail'])){?>style="display: none" <?}?>>
                                            <img src="<?=$data['tp_thumbnail']?>" width="64" id="file2" alt="">
                                        </div>
                                    </div><!-- .jt-form__data -->
                                    
                                    <div class="jt-form__data">
                                        <label class="jt-form__label jt-typo--06" for="field__content">회사 소개</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <textarea name="tp_content" class="jt-form__field jt-typo--07" id="field__content" placeholder="300자 이내로 입력해 주세요."><?=$data['tp_content']?></textarea>
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__data -->
                                </div><!-- .jt-form__wrap -->
                            </div><!-- .jt-form__harf -->

                            <div class="jt-form__control">
                                <button type="button" class="jt-btn__basic jt-btn--type-02" id="jt-modify-detail-submit"><span>수정하기</span></button>
                            </div>
                        </form>
                    </div><!-- .jt-member-tab__content" -->
                </div><!-- .jt-member-tab__container -->
            </div><!-- .wrap-narrow -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/popup_company.php'; ?>

<div class="jt-popup__overlay" id="popupMemberWithdraw">
    <div class="jt-popup__container">
        <div class="jt-popup__title">
            <b class="jt-typo--05">회원탈퇴</b>
            <a class="jt-popup__close" href="#">
                <span class="sr-only">닫기</span>
                <i class="jt-guide--icon">
                    <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M32 2L2.30152 31.6985" stroke="#bbb" stroke-width="2"/>
                        <path d="M2 2L31.6985 31.6985" stroke="#bbb" stroke-width="2"/>
                    </svg>
                </i>
            </a><!-- .jt-popup__close -->
        </div><!-- .popup_title -->

        <div class="jt-popup__content-container">
            <div class="jt-nicescroll">
                <div class="jt-nicescroll__content">
                    <ol class="jt-typo-en--07">
                        <li>탈퇴 후 회원님이 작성한 프로필 정보, 계정 정보, 프로젝트 정보, 댓글 등 모든 내용이 삭제되며, 추후 재가입하더라도 복구되지 않습니다.</li>
                        <li>
                            관련 법령에 따라 아래의 종류에 해당하는 기록이 있는 경우, 회원정보 및 관련 기록을 정해진 기간 동안 보관하며, 보관 기간 내에는 동일한 아이디 및 이메일로 재가입이 불가능 합니다. 이후 보관기간이 종료되었을 시 회원 정보 및 관련 기록은 지체 없이 파기됩니다.

                            <table>
                                <thead>
                                    <tr>
                                        <th class="jt-typo-en--08">보관정보 종류</th>
                                        <th class="jt-typo-en--08">보관기관</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="jt-typo-en--09">소비자의 불만 또는 분쟁처리에 관한 기록</td>
                                        <td class="jt-typo-en--09">3년</td>
                                    </tr>
                                    <tr>
                                        <td class="jt-typo-en--09">신용정보의 수집/처리 및 이용 등에 관한 기록</td>
                                        <td class="jt-typo-en--09">3년</td>
                                    </tr>
                                    <tr>
                                        <td class="jt-typo-en--09">대금결제 및 재화 등의 공급에 관한 기록</td>
                                        <td class="jt-typo-en--09">5년</td>
                                    </tr>
                                    <tr>
                                        <td class="jt-typo-en--09">계약 또는 청약철회 등에 관한 기록</td>
                                        <td class="jt-typo-en--09">5년</td>
                                    </tr>
                                    <tr>
                                        <td class="jt-typo-en--09">표시/광고에 관한 기록</td>
                                        <td class="jt-typo-en--09">6개월</td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li>회원 탈퇴 신청이 접수되면, 파라솔 관리자가 확인 후 탈퇴를 처리할 예정이며 최대 24시간 이내로 탈퇴 완료 이메일을 드릴 예정입니다. (영업일 기준)</li>
                    </ol>

                    <p class="jt-typo-en--06 highlight">회원 탈퇴를 신청하시려면, [탈퇴하기]버튼을 클릭해 주세요.</p>
                </div><!-- .jt-nicescroll__content -->
            </div><!-- .jt-nicescroll -->
        </div><!-- .jt-popup__content-container -->

        <div class="jt-popup__btn-wrap">
            <button class="jt-popup__action jt-popup__action--secondary jt-popup__action--close"><span class="jt-typo--07">취소하기</span></button>
            <button id="btn-userDelete" class="jt-popup__action jt-popup__action--primary"><span class="jt-typo--07">탈퇴하기</span></button>
        </div><!-- .jt-popup__btn-wrap -->
    </div><!-- .jt-popup__container -->
</div><!-- .jt-popup__overlay -->

<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
<script>

    $('[name="tm_phone"]').keydown(function(event) {
        $(this).val($(this).val().replace(/[^0-9-]/g,""));
        var key = event.charCode || event.keyCode || 0;
        $text = $(this);
        if (key !== 8 && key !== 9) {
            if ($text.val().length === 3) {
                $text.val($text.val() + '-');
            }
            if ($text.val().length === 8) {
                $text.val($text.val() + '-');
            }
        }
        return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
    });

    $("[name='cb']").change(function(){
        if($(this).val()==1){
            $('#change_title').text('상호/법인명');
            $('#change_kwd').attr('placeholder','상호/법인명을 입력해 주세요.');
        }else{
            $('#change_title').text('사업자주소');
            $('#change_kwd').attr('placeholder','사업자주소를 입력해 주세요.');
        }
    });

    // enter 키 
    $('.jt-form__field-code').keypress(function (e) {
        if (e.which == 13){
            $('.jt-form__btn-confirm').click();  // 실행할 이벤트
        }
    });

    function YMDFormatter(num){
        if(!num) return "";
        var formatNum = '';
        // 공백제거     
        num=num.replace(/\s/gi, "");
        try{
            if(num.length == 8) {
                formatNum = num.replace(/(\d{4})(\d{2})(\d{2})/, '$1-$2-$3');
            }
        } catch(e) {
            formatNum = num;
            console.log(e);
        }
        return formatNum;
    }

    var file = document.querySelector('#tp_logo');

    file.onchange = function () {
        var fileList = file.files ;
        // 읽기
        var reader = new FileReader();
        reader.readAsDataURL(fileList[0]);

        //로드 한 후
        reader.onload = function  () {
            $('[name="tp_logo"]').closest('.jt-form__field-wrap').find('.jt-form__explain--error').remove();

            document.querySelector('#file1').src =  reader.result;
            $('#file1_area').show();
        };

    };

    var file2 = document.querySelector('#tp_thumbnail');

    file2.onchange = function () {
        var fileList2 = file2.files ;
        // 읽기
        var reader2 = new FileReader();
        reader2.readAsDataURL(fileList2[0]);

        //로드 한 후
        reader2.onload = function  () {
            $('[name="tp_thumbnail"]').closest('.jt-form__field-wrap').find('.jt-form__explain--error').remove();
        
            document.querySelector('#file2').src =  reader2.result;
            $('#file2_area').show();
        };

    };
    $('#directly_koraddr').click(function(){
        new daum.Postcode({
            oncomplete: function(data) {
                // 팝업에서 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분입니다.
                // 예제를 참고하여 다양한 활용법을 확인해 보세요.
                var zonecode = data.zonecode;
                var address = data.roadAddress;
                $('#directly_koraddr').val('['+zonecode+']'+' '+address);
                $('#directly_koraddr').focus();
            }
        }).open();
    });

    $('#jt-modify-detail-form').keypress(function(e){
        if(e.keyCode==13){
            e.preventDefault();
            return;
        }
    });

    <? if($pageType == 2){ ?>
        $('.jt-member-tab__content').eq(1).addClass('jt-member-tab__content--active');
    <? } else { ?>
        $('.jt-member-tab__content').eq(0).addClass('jt-member-tab__content--active');
    <? } ?>
    
    function fn_pw_check() {
        var pw = $('input[name="tm_password"]').val(); //비밀번호
        var pw2 = $('input[name="tm_password_confirm"]').val(); // 확인 비밀번호
        pw_passed = true;
        var pattern1 = /[0-9]/;
        var pattern2 = /[a-zA-Z]/;
        var pattern3 = /[~!@\#$%<>^&*]/; // 원하는 특수문자 추가 제거

        if (pw.length == 0) {
            return {
                success: true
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
    var $randomValue;
    let $ajaxCall=false;
    var $validation1 = true;
    var pw_passed = true; // 추후 벨리데이션 처리시에 해당 인자값 확인을 위해
    var chkName=0;

    $('#btn-sms').click(function(e){
        e.preventDefault();
        let $target = $('input[name="tm_phone"]').val();
        if($target == ""){return alert('휴대폰번호를 입력해주세요.')};
        $randomValue=generateRandomCode(4);
        $.ajax({
            url : "/sms/curl_certSend",
            dataType : "json",
            data : {
                phone: $target,
                value: $randomValue
            },
            success : function(result){
                alert('인증번호가 발송되었습니다.');
            }
        });
    });
    $('#btn-smsCheck').click(function(e){
        e.preventDefault();
        let $target = $('input[name="tm_phoneCheck"]').val();
        if($target == ""){return alert('인증번호를 입력해주세요.')};
        if($target == $randomValue){
            alert('인증에 성공하였습니다.');
            $ajaxCall=true;
        }else{
            alert('인증번호를 다시 확인해주세요..');
            $ajaxCall=false;
        }
    });
    $('#btn-userDelete').click(function(e){
        e.preventDefault();
        alert('별도로 문의해주세요.');
    });

    var phone = '';
    var phone_duoble_check = false;
    var phone_check = false;
    var phone_regex = new RegExp(/^010-?[0-9]{4}-?[0-9]{4}$/);

    $('.jt-form__btn-code').click(function(){
        // Duoble Check
        if(phone_duoble_check){
            alert('인증번호를 이미 받으셨습니다.');
            return false;
        }

        // Value
        phone = $('[name="tm_phone"]').val();

        if ( !phone ){
            alert('휴대폰 번호를 입력해 주세요.');
            return false;
        } else if( !phone_regex.test( phone ) ) {
            alert('휴대폰 번호를 올바르게 입력해 주세요.');
            return false;
        }

        phone_duoble_check = true;

        $.ajax({
            url : "/sms/curl_send",
            data : {phone:phone},
            type : 'post',
            dataType : 'json',
            success : function (data){
                if(data.result_code < 1){
                    alert('sms 문자서비스에 오류가 발생하였습니다. 관리자에게 문의해주세요');
                }else{
                    alert('인증번호를 전송했습니다.');
                    $('[name="tm_phone"]').attr('readonly','ture');
                }
            }
        })
    });

    $('.jt-form__btn-confirm').click(function(){
        number = $('.jt-form__field-code').val();
        if(number==''){
            alert('인증번호를 입력해주세요.');
            return false;
        }
        $.ajax({
            url : "/collab/quotation_request/proc/phone_check",
            data : {phone:phone,number:number},
            type : 'post',
            dataType : 'json',
            success : function (data){
                if(data.code){
                    alert('인증되었습니다.');
                    $('.jt-form__btn-confirm').prop('disabled', true).find('> span').text('인증완료');
                    $('.jt-form__field-code').prop('readonly', true);
                    $('[name="tm_phone"]').val(phone);
                    $('[name="tm_phone"]').prop("readonly", true);
                    phone_check = true;
                }else{
                    alert(data.msg);
                }
            }
        })
    });

    $('#jt-modify-submit').click(function(e){
        e.preventDefault();

        var $form = $('#jt-modify-form');
        var form = $('#jt-modify-form')[0];
        var data = new FormData(form); 
        var pw = $('input[name="tm_password"]').val(); // 비밀번호
        var pw2 = $('input[name="tm_password_confirm"]').val(); // 확인 비밀번호

        var phone_regex = new RegExp(/^(01[016789]{1}|02|0[3-9]{1}[0-9]{1})-?[0-9]{3,4}-?[0-9]{4}$/);
        var email_regex = new RegExp(/^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/);
        var pass_regex = fn_pw_check();

        var has_error = false;

        // Old Clear
        $('.jt-form__explain--error', $form).remove();

        // 이름 : 필수
        if( !data.get('tm_name') ) {
            $('[name="tm_name"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">담당자 이름을 입력하세요.</p>');
            has_error = true;
        }

        // 휴대폰 번호 : 필수 & 패턴
        if( !data.get('tm_phone') ){
            $('[name="tm_phone"]', $form).closest('.jt-certificator').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">담당자 연락처을 입력하세요.</p>');
            has_error = true;
        } else if( !phone_regex.test(data.get('tm_phone')) ) {
            $('[name="tm_phone"]', $form).closest('.jt-certificator').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">유효한 휴대폰 번호를 입력해 주세요.</p>');
            has_error = true;
        } else if ( !phone_check ) {
            $('[name="tm_phone"]', $form).closest('.jt-certificator').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">휴대폰 인증을 완료해 주세요.</p>');
            has_error = true;
        }

        // 이메일 : 필수 & 패턴 
        if( !data.get('tm_email') ) {
            $('[name="tm_email"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">담당자 이메일을 입력하세요.</p>');
            has_error = true;
        } else if( !email_regex.test(data.get('tm_email')) ) {
            $('[name="tm_email"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">유효한 이메일을 입력해 주세요.</p>');
            has_error = true;
        }

        // 비밀번호
        if( !pass_regex?.success ) {
            $('[name="tm_password_confirm"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">'+pass_regex?.message+'</p>');
            has_error = true;
        }

        // OTP 인증수단
        /*
        if( !data.get('tp_authentication[]') ) {
            $('[name="tp_authentication[]"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">OTP 인증수단을 선택해 주세요.</p>');
            has_error = true;
        }
        */

        if( !has_error ) { // 유효성 검사 Clear
            if( $('#rules_s2:checked').val() ){
                data.append('agree','Y');
            } else {
                data.append('agree','N');
            }

            data.append('seq',<?=$tm_seq?>);
            data.append('tp_seq',<?=$data['tp_seq']?>);
            data.append('phone_check',phone_check);
            data.append('type',"파트너전체수정");
            fn_ajax("/collab/member/proc/proc_modify", data);
        } else {
            $('.jt-form__explain--error', $form).show();
        }
    });

    $('#jt-modify-detail-submit').click(function(e){
        e.preventDefault();

        var $form = $('#jt-modify-detail-form');
        var form = $('#jt-modify-detail-form')[0];
        var data = new FormData(form);

        var has_error = false;

        // Old Clear
        $('.jt-form__explain--error', $form).remove();

        // 로고 이미지
        var logoInput = document.getElementById('tp_logo');
        var existingLogo = document.getElementById('tp_logo_existing').value;

        if( logoInput.files.length === 0 && !existingLogo ) {
            $('[name="tp_logo"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">로고 이미지(328px x 100px)를 등록해주세요.</p>');
            has_error = true;
        }

        var thumbInput = document.getElementById('tp_thumbnail');
        var existingThumb = document.getElementById('tp_thumbnail_existing').value;

        if( thumbInput.files.length === 0 && !existingThumb ) {
            $('[name="tp_thumbnail"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">로고 이미지(64px x 64px)를 등록해주세요.</p>');
            has_error = true;
        }

        // 기업명
        if( !data.get('tp_name') ) {
            $('[name="tp_name"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">기업명을 입력해 주세요.</p>');
            has_error = true;
        }
        
        // 대표자명
        if( !data.get('tp_ceo') ) {
            $('[name="tp_ceo"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">대표자명을 입력해 주세요.</p>');
            has_error = true;
        }

        // 사업자등록번호
        if ( !data.get('tp_companyNumber') ) {
            $('[name="tp_companyNumber"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">사업자 번호를 입력해 주세요.</p>');
            has_error = true;
        } else if ( !corp_number_validation($('[name="tp_companyNumber"]', $form).val()) ) {
            $('[name="tp_companyNumber"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">유효한 사업자등록번호가 아닙니다.</p>');
            has_error = true;
        } 

        // 회사 전화번호
        if( !data.get('tp_tel') ) {
            $('[name="tp_tel"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">이름을 입력해 주세요.</p>');
            has_error = true;
        }

        if( !has_error ) { // 유효성 검사 Clear
            data.append('seq',<?=$tm_seq?>);
            data.append('tp_seq',<?=$data['tp_seq']?>);
            data.append('type',"파트너분야수정");
            fn_ajax("/collab/member/proc/proc_modify", data);
        } else {
            $('.jt-form__explain--error', $form).show();
            return false;
        }
    });

    function fn_callBack(data){
        if(data.code){
            if(data.type=="회원삭제"){
                localStorage.clear();
                alert(data.msg);
                location.href="/";
            }else{
                alert(data.msg);
                if(data.type=='partner'){
                    location.href='/collab/member/partner_modify?pageType=2';
                }else{
                    location.href='/collab/member/partner_modify';
                }
            }
        }else {
            alert(data.msg);
        }
    }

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
