<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
    $encryptService = Container::instance()->resolve(EncryptService::class);

    @$tm_seq = $_SESSION['tm_seq'];
    @$pageType = $_REQUEST['pageType'];
    if(empty($tm_seq)){
        page_move('/','로그인을 해주세요.');
    };
    if(empty($pageType)){
        $pageType = 1;
    };
    $query="SELECT * FROM tbl_member WHERE tm_seq = '{$tm_seq}' ";
    $ps = pdo_query($db,$query,array());
    $data = $ps->fetch(PDO::FETCH_ASSOC); 

    $query ="select * from tbl_choice where tc_isDel <> 'TRUE' AND tc_like = 'TRUE' and tc_type = 'L' AND tc_tm_seq = '{$tm_seq}' ";
    // echo('<pre>');print_r($query);echo('</pre>');
    $list_partner = _MQ_assoc($query);
?>

<div class="article article--mypage-modify">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">내 정보 수정</h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="article-section">
            <div class="wrap-narrow">
                <form class="jt-form" id="jt-modify-form" method="post" autocomplete="off">

                    <input type="hidden" name="sns_code" value="<?=$code?>">

                    <div class="jt-form__harf">

                        <h2 class="jt-form__title jt-typo--04">고객 정보(필수)</h2>

                        <div class="jt-form__wrap">
                            <div class="jt-form__data jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__name">이름</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="tm_name" id="field__name" class="jt-form__field jt-typo--07" placeholder="이름을 입력해 주세요." value="<?=$data['tm_name']?>">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->
                            
                            <div class="jt-form__data jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__tel">휴대폰 번호</label>
                                <div class="jt-certificator jt-form__field-wrap">
                                    <div class="jt-form__field-wrap jt-form--certify jt-form--tel jt-form--full">
                                        <input type="text" inputmode="tel" name="tm_phone" id="field__tel" class="jt-form__field jt-typo--07" placeholder="휴대폰 번호를 입력해 주세요." maxlength="13" value="<?=$encryptService->decode($data['tm_phone'])?>" />
                                        <button class="jt-form__btn jt-form__btn-code" type="button"><span class="jt-typo--06"><em>인증번호 </em>발송</span></button>
                                    </div><!-- .jt-form__field-wrap -->
                                    <div class="jt-form__field-wrap jt-form--certify jt-form--code jt-form--full">
                                        <input type="text" inputmode="numeric" name="phone_check_num" class="jt-form__field jt-form__field-code jt-typo--07" placeholder="인증번호를 입력해주세요." autocomplete="one-time-code" />
                                        <button class="jt-form__btn jt-form__btn-confirm" type="button"><span class="jt-typo--06">확인</span></button>
                                    </div><!-- .jt-form__field-wrap -->
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->

                            <div class="jt-form__data jt-form--required">
                                <label class="jt-form__label jt-typo--06" for="field__email">이메일</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="email" name="tm_email" id="field__email" class="jt-form__field jt-typo--07" placeholder="이메일을 입력해 주세요." value="<?=$encryptService->decode($data['tm_email'])?>" autocapitalize="off" readonly>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->
 
                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__password">비밀번호</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="password" inputmode="text" name="tm_password" id="field__password" class="jt-form__field jt-typo--07" placeholder="비밀번호를 입력해 주세요." autocapitalize="off">
                                    <p class="jt-form__explain jt-typo--10" style="display:block;">영문(대/소문자), 숫자, 특수문자 3가지 조합 8자리 이상</p>
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->

                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__confirm">비밀번호 확인</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="password" inputmode="text" name="tm_password_confirm" id="field__confirm" class="jt-form__field jt-typo--07" placeholder="비밀번호를 다시 입력해 주세요." autocapitalize="off">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->

                        </div><!-- .jt-form__wrap -->
                    </div><!-- .jt-form__harf -->

                    <div class="jt-form__harf">

                        <h2 class="jt-form__title jt-typo--04">기업 정보(선택)</h2>

                        <div class="jt-form__wrap">
                            <?php /*
                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__company">기업명</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <div class="jt-company jt-company__open">
                                        <input type="text" inputmode="text" name="tm_company_name" id="field__company" class="jt-form__field jt-typo--07" value="<?=$data['tm_company_name']?>" placeholder="기업을 검색해 보세요." readonly>
                                        <button class="jt-company__search" type="button">
                                            <i class="jt-guide--icon">
                                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M10.5 17.5C14.0899 17.5 17 14.5899 17 11C17 7.41015 14.0899 4.5 10.5 4.5C6.91015 4.5 4 7.41015 4 11C4 14.5899 6.91015 17.5 10.5 17.5Z" stroke="#aaa" stroke-width="2" stroke-miterlimit="10"></path>
                                                    <path d="M15 15.0166L20.5 20" stroke="#aaa" stroke-width="2" stroke-miterlimit="10"></path>
                                                </svg>
                                            </i>
                                        </button>
                                    </div><!-- .jt-form__field-wrap -->
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->
                            */ ?>
                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__company">기업명</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="tm_company_name" id="field__company" class="jt-form__field jt-typo--07" value="<?=$data['tm_company_name']?>" placeholder="기업명을 입력해 주세요.">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->

                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__number">사업자등록번호</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="tel" name="tm_business_number" id="field__number" class="jt-form__field jt-typo--07" maxlength="13" placeholder="사업자 번호를 입력해 주세요." value="<?=$encryptService->decode($data['tm_business_number'])?>">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->

                            <div class="jt-form__data jt-form--full">
                                <label class="jt-form__label jt-typo--06" for="field__ceo">대표자명</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="tm_company_represent_name" id="field__ceo" class="jt-form__field jt-typo--07" placeholder="대표자명을 입력해 주세요." autocapitalize="off" value="<?=$data['tm_company_represent_name']?>">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__label -->
                            
                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__industry">업종</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="tm_industry" id="field__industry" class="jt-form__field jt-typo--07" placeholder="업종을 입력해 주세요." value="<?=$data['tm_industry']?>">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->
                            
                            <div class="jt-form__data">
                                <label class="jt-form__label jt-typo--06" for="field__position">직책</label>
                                <div class="jt-form__field-wrap jt-form--full">
                                    <input type="text" inputmode="text" name="tm_position" id="field__position" class="jt-form__field jt-typo--07" placeholder="직책을 입력해 주세요." value="<?=$data['tm_position']?>">
                                </div><!-- .jt-form__field-wrap -->
                            </div><!-- .jt-form__data -->
                        </div><!-- .jt-form__wrap -->

                        <div class="jt-agreement">
                            <div class="jt-agreement__title">
                                <div class="jt-checkbox">
                                    <div class="jt-form__field-wrap">
                                        <label class="jt-form__label">
                                            <!--<input type="checkbox" name="tm_agree2">-->
                                            <input type="checkbox" name="rules" id="rules_s2" <?if($data['tm_agree2']=='Y'){?>checked<?}?>>
                                            <span class="jt-typo-en--07" lang="en">(선택) 마케팅 정보 수신에 동의합니다.</span>
                                        </label>
                                        <p class="jt-form__explain jt-typo--10">하이디플와 관련된 이벤트,마케팅 정보를 발송해 드립니다.</p>
                                    </div>
                                </div><!-- .jt-checkbox -->
                            </div><!-- .jt-agreement__title -->
                        </div><!-- .jt-agreement -->
                    </div><!-- .jt-form__harf -->
                    <div class="jt-form__control">
                        <button type="button" class="jt-btn__basic jt-popup__btn" data-pop-target="popupMemberWithdraw"><span>탈퇴하기</span></button>
                        <button type="button" class="jt-btn__basic jt-btn--type-02" id="jt-modify-submit"><span>수정하기</span></button>
                    </div>
                </form>
            </div><!-- .wrap-narrow -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->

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
                        <li>
                            탈퇴 시 회원 정보는 하이디플의 개인정보처리방침에 따라 처리·보유하며, 탈퇴 후 1개월동안 동일 아이디(이메일)로 가입이 제한됩니다.
                            <ul>
                                <li>보유 사항 : 가입 시 수집된 정보</li>
                                <li>보유 기간 : 회원 탈퇴 후 1개월</li>
                            </ul>
                        </li>
                        <li>탈퇴 시 아이디와 활동 내역(견적 문의, 스크랩 정보 등)은 복구할 수 없습니다.</li>
                        <li>
                            회원 탈퇴 사유 (선택 항목)

                            <div class="jt-radiobox">                                
                                <label for="cReason1">
                                    <input type="radio" value="설치 사례 정보 미흡" name="withdraw_type" id="cReason1">
                                    <span class="jt-typo-en--07" lang="en">설치 사례 정보 미흡</span>
                                </label>
                                <label for="cReason2">
                                    <input type="radio" value="파트너스 정보 미흡" name="withdraw_type" id="cReason2">
                                    <span class="jt-typo-en--07" lang="en">파트너스 정보 미흡</span>
                                </label>
                                <label for="cReason3">
                                    <input type="radio" value="파트너스 응대 불만족" name="withdraw_type" id="cReason3">
                                    <span class="jt-typo-en--07" lang="en">파트너스 응대 불만족</span>
                                </label>
                                <label for="cReason5">
                                    <input type="radio" value="직접 입력" name="withdraw_type" id="cReason5">
                                    <span class="jt-typo-en--07" lang="en">직접 입력</span>
                                </label>
                            </div><!-- .jt-radiobox -->
                            
                            <div class="text-area">
                                <textarea class="jt-form__field jt-typo-en--07 textarea" name="withdraw_type_memo" placeholder="상세 내용을 입력해 주세요. (최대 100자)" maxlength="100"></textarea>
                                <div class="count-text jt-typo-en--10">
                                    <span class="count-current">0</span>
                                    <span>/ 100</span>
                                </div>
                            </div>
                        </li>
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

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/popup_company.php'; ?>

<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
<script>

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

    $('#jt-modify-form').keypress(function(e){
		if(e.keyCode==13){
			e.preventDefault();
			return;
		}
	});
    
    $('body').click(function(e){
        if(!$(e.target).hasClass("auto-complete-wrap") && !$(e.target).hasClass("input-text")&& !$(e.target).hasClass("search")) { 
            $(".auto-complete-wrap").removeClass('active');
        }
    });
    
    $('#wishInput').click(function(){
        $('.keyword-list').html("");
        if(!$(".auto-complete-wrap").hasClass('active')){
            let $selectArray = new Array();
            $('input[name="tm_partner[]"]').each(function(i,e){
                $selectArray.push($(this).val());
            })
            $.ajax({
                url : "/collab/member/proc/proc_partner",
                dataType : "html",
                data : {
                    thisVal : $('#wishInput').val(),
                    selectArray : $selectArray
                },
                success : function(result){
                    $('.keyword-list').append(result);

                    
                }
            });
        }
        $(".auto-complete-wrap").toggleClass('active');
    });
    $('#wishInput').keyup(function(){
        
        let $selectArray = new Array();
        $('input[name="tm_partner[]"]').each(function(i,e){
            $selectArray.push($(this).val());
        })
        $.ajax({
            url : "/collab/member/proc/proc_partner",
            dataType : "html",
            data : {
                thisVal : $('#wishInput').val(),
                selectArray : $selectArray
            },
            success : function(result){
                $('.keyword-list').html("");
                $('.keyword-list').append(result);
            }
        });
    });
    
    $(document).on('click','.select-partner',function(){
        let $seq = $(this).attr('seq');
        let $name = $(this).attr('name');
        let $count = $('.choice-area').length+1;
        let $html = '<div class="choice-area"><input value='+$seq+' checked="checked" type="checkbox" class="checkbox" name="tm_partner[]" id="cb010'+$count+'"><label for="cb010'+$count+'">'+$name+'</label></div>';
        $(this).remove();
        $('.choice-wrap.both').append($html);
        $(".auto-complete-wrap").removeClass('active');

    })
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

    // 회원탈퇴
    var userdelete_flag = false; // 중복클릭 방지 Flag

    $('#btn-userDelete').click(function(e){
        e.preventDefault();

        // Flag update
        if( userdelete_flag ) return;
        userdelete_flag = true;

        // Get val
        withdraw_type = $('[name="withdraw_type"]:checked').val();
        withdraw_memo = $('[name="withdraw_type_memo"]').val()
        
        // Check withdraw type
        if(withdraw_type=='' || withdraw_type ==undefined){
            userdelete_flag = false;
            alert('탈퇴사유를 선택해주세요.');
            return false;
        }

        if(withdraw_type=='직접 입력'){
            if(withdraw_memo == ''){
                userdelete_flag = false;
                alert('상세내용을 입력해주세요.');
                return false;
            }
        }

        // Recheck
        if(confirm('정말 회원탈퇴를 하시겠습니까?')){
            var data = new FormData();
            data.append('seq',<?=$tm_seq?>);
            data.append('type',"회원삭제");
            data.append('withdraw_type',withdraw_type);
            data.append('withdraw_memo',withdraw_memo);
            fn_ajax("/collab/member/proc/proc_modify", data);
        } else {
            userdelete_flag = false;
            return false;
        }
    });



    var phone = '';
    var phone_duoble_check = false;
    var phone_check = false;
    var phone_regex = new RegExp(/^010-?[0-9]{4}-?[0-9]{4}$/);

    $('.jt-form__btn-code').click(function(){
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
                    $('.jt-form__field-code').attr('readonly','ture');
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
            $('[name="tm_name"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">이름을 입력해 주세요.</p>');
            has_error = true;
        }

        // 휴대폰 번호 : 필수 & 패턴
        if( !data.get('tm_phone') ){
            $('[name="tm_phone"]', $form).closest('.jt-certificator').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">휴대폰 번호를 입력해 주세요.</p>');
            has_error = true;
        } else if( !phone_regex.test(data.get('tm_phone')) ) {
            $('[name="tm_phone"]', $form).closest('.jt-certificator').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">유효한 휴대폰 번호를 입력해 주세요.</p>');
            has_error = true;
        } else if ( !phone_check ) {
            $('[name="tm_phone"]', $form).closest('.jt-certificator').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">휴대폰 인증을 완료해주세요.</p>');
            has_error = true;
        }

        // 이메일 : 필수 & 패턴 
        if( !data.get('tm_email') ) {
            $('[name="tm_email"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">이메일을 입력해 주세요.</p>');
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

        // 사업자등록번호
        if ( data.get('tm_business_number') ) {
            if ( !corp_number_validation($('[name="tm_business_number"]', $form).val()) ) {
                $('[name="tm_business_number"]', $form).closest('.jt-form__field-wrap').append('<p class="jt-form__explain jt-typo--10 jt-form__explain--error">유효한 사업자등록번호가 아닙니다.</p>');
                has_error = true;
            }
        }

        if( !has_error ) { // 유효성 검사 Clear
            if( $('#rules_s2:checked').val() ){
                data.append('agree','Y');
            } else {
                data.append('agree','N');
            }

            data.append('seq',<?=$tm_seq?>);
            data.append('phone_check',phone_check);
            data.append('type',"전체수정");
            fn_ajax("/collab/member/proc/proc_modify", data);
        } else {
            $('.jt-form__explain--error', $form).show();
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
                location.reload();
            }
        }else {
            alert(data.msg);
        }
    }
    function sample4_execDaumPostcode() {
        new daum.Postcode({
            oncomplete: function(data) {
                // 팝업에서 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분.

                // 도로명 주소의 노출 규칙에 따라 주소를 표시한다.
                // 내려오는 변수가 값이 없는 경우엔 공백('')값을 가지므로, 이를 참고하여 분기 한다.
                var roadAddr = data.roadAddress; // 도로명 주소 변수
                var extraRoadAddr = ''; // 참고 항목 변수

                // 법정동명이 있을 경우 추가한다. (법정리는 제외)
                // 법정동의 경우 마지막 문자가 "동/로/가"로 끝난다.
                if(data.bname !== '' && /[동|로|가]$/g.test(data.bname)){
                    extraRoadAddr += data.bname;
                }
                // 건물명이 있고, 공동주택일 경우 추가한다.
                if(data.buildingName !== '' && data.apartment === 'Y'){
                   extraRoadAddr += (extraRoadAddr !== '' ? ', ' + data.buildingName : data.buildingName);
                }
                // 표시할 참고항목이 있을 경우, 괄호까지 추가한 최종 문자열을 만든다.
                if(extraRoadAddr !== ''){
                    extraRoadAddr = ' (' + extraRoadAddr + ')';
                }

                // console.log(data);
                // 사용자가 '선택 안함'을 클릭한 경우, 예상 주소라는 표시를 해준다.
                $('input[name="tm_address"]').val(data.jibunAddress);
            }
        }).open();
    }

    var textarea = $('textarea[maxlength]');
    textarea.bind("keydown keyup click", function () {
        var max = $(this).attr("maxlength");
        if ($(this).val().length > max) {
            $(this).val($(this).val().substr(0, max));
        }
    });

    var maxLength = 0;
    $('.text-area').each(function () {
        var textArea = $(this).find('textarea');
        var count = $(this).find('.count-text .count-current');
        textArea.keyup(function () {
            var len = maxLength + $(this).val().length;
            count.text(len);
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