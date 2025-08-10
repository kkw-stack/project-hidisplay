<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?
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
<style>
    
</style>
<div id="container" class="container my-page modify favorite">
    <div id="content">
        <div class="content-header weight">
            <div class="header-wrap">
                <h2 class="h2 aside">내 정보 수정</h2>
            </div>
            <br>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="only-mo-title">
                    <h2 class="h2">기본 정보 수정</h2>
                </div>
                <form class="form" id="formSubmit1">
                    <fieldset class="fieldset">
                        <div class="field-wrap">
                            <h3 class="h3">고객 정보(필수)</h3>
                            <div class="field">
                                <span class="label">이름<em class="requisite">*</em></span>
                                <div class="insert">
                                    <div class="insert">
                                        <input type="text" title="닉네임을" class="input-text medium" value="<?=$data['tm_name']?>" name="tm_name">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="field">
                                <span class="label">휴대전화번호<em class="requisite">*</em></span>
                                <div class="insert">
                                    <div class="input-wrap with-btn">
                                        <input type="text" title="연락처를" name="tm_phone" class="input-text medium" value="<?=$enc->decrypt($data['tm_phone'])?>" placeholder="-없이 입력하세요.">
                                        <button id="btn-sms" class="btn dark medium">인증번호 받기</button>
                                    </div>
                                    <div class="input-wrap with-btn">
                                        <input type="number" title="인증번호를" name="tm_phoneCheck" class="input-text medium" value="">
                                        <button id="btn-smsCheck" class="btn dark medium">확인</button>
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">이메일<em class="requisite">*</em>( 로그인 ID로 사용됩니다. )</span>
                                <div class="insert">
                                    <?if(empty($data['tm_email'])){?>
                                        <input type="email" title="이메일 주소를" class="input-text medium" name="tm_email" value="">
                                    <?}else{?>
                                        <input type="email" title="이메일 주소를" class="input-text medium" name="tm_email" readonly value="<?=$enc->decrypt($data['tm_email'])?>">
                                    <?}?>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">새로운 비밀번호</span>
                                <div class="insert">
                                    <input type="password" name="tm_password" title="비밀번호를" class="input-text medium notvali" maxlength="32" placeholder="">
                                </div>
                                <p class="alert-text">8자~16자 영문(대/소문자), 숫자, 특수문자 3가지를 조합하여 사용하세요</p>
                            </div>
                            <div class="field">
                                <span class="label">새로운 비밀번호 확인</span>
                                <div class="insert">
                                    <input type="password" name="tm_password_confirm " title="비밀번호 확인을" class="input-text medium notvali" maxlength="32">
                                </div>
                            </div>
                            <!-- <div class="field">
                                <span class="label">주소</span>
                                <div class="insert">
                                    <div class="input-wrap with-btn">
                                        <input type="text" title="주소를" class="input-text medium" name="tm_address" value="<?=$enc->decrypt($data['tm_address'])?>" onclick="sample4_execDaumPostcode();">
                                        <button class="btn dark medium btn-address" >주소 찾기</button>
                                    </div>
                                    <div class="input-wrap">
                                        <input type="text" title="상세 주소를" class="input-text medium" name="tm_detailAdress" value="<?=$enc->decrypt($data['tm_detailAdress'])?>" placeholder="상세주소">
                                    </div>
                                </div>
                            </div> -->
                        </div>
                        <div class="field-wrap">
                            <h3 class="h3">기업 정보</h3>

                            <div class="field">
                                <span class="label">기업명</span>
                                <div class="insert ">
                                    <div class="insert">
                                        <input type="text" title="기업명을" class="input-text medium notvali caompany_pop"  readonly value="<?=$data['tm_company_name']?>" name="tm_company_name">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">사업자등록번호</span>
                                <div class="insert ">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text medium notvali caompany_pop" readonly name="tm_business_number" value="<?=$enc->decrypt($data['tm_business_number'])?>" title="사업자등록번호를" placeholder="사업자 번호를 입력해주세요.">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">대표자명</span>
                                <div class="insert ">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text medium notvali caompany_pop" readonly name="tm_company_represent_name" value="<?=$data['tm_company_represent_name']?>" title="대표자명을" placeholder="대표자명을 입력해주세요.">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">주소/위치</span>
                                <div class="insert ">
                                    <input type="search" class="input-text medium notvali caompany_pop" readonly  title="주소를" value="<?=$enc->decrypt($data['tm_address'])?> " name="tm_address" id="inp_address" placeholder="지번, 도로명, 건물명을 입력해주세요.">
<!--                                    <input type="search" class="input-text medium notvali"  title="상세주소를" value="--><?//=$enc->decrypt($data['tm_detailAdress'])?><!--" name="tm_detailAdress" id="searchInput" placeholder="상세 주소를 입력해주세요">-->
                                    <button type="button" class="btn search"><i class="ico search"><span class="blind">search</span></i></button>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">업종</span>
                                <div class="insert ">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text medium notvali caompany_pop" readonly name="tm_industry" title="업종을" placeholder="업종을 입력해주세요." value="<?=$data['tm_industry']?>">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">직책</span>
                                <div class="insert">
                                    <div class="insert">
                                        <input type="text" title="직책을" class="input-text medium notvali" value="<?=$data['tm_position']?>" name="tm_position">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="btn-area ta-c">
                            <button class="btn large dark" id="btn-submit1">수정하기</button>
                            <button type="button" class="btn large normal open-pop" pop-target="#popupMemberWithdraw">탈퇴하기</button>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<div id="popupMemberWithdraw" class="overlay member-withdraw-popup">
    <div class="popup">
        <div class="popup-header">
            <h3 class="h3">회원탈퇴</h3>
            <button type="button" class="btn-close" title="팝업 닫기"><i class="ico close"></i></button>
        </div>
        <div class="popup-body">
            <ul class="data-list dot">
                <li>
                    탈퇴 후 회원님이 작성한 프로필 정보, 계정 정보, 프로젝트 정보, 댓글 등 모든 내용이 삭제되며, 추후 재가입하더라도 복구되지 않습니다.
                </li>
                <li>
                    관련 법령에 따라 아래의 종류에 해당하는 기록이 있는 경우, 회원정보 및 관련 기록을 정해진 기간 동안 보관하며, 보관 기간 내에는 동일한 아이디 및 이메일로 재가입이 불가능 합니다. 이후 보관기간이 종료되었을 시 회원 정보 및 관련 기록은 지체 없이 파기됩니다.
                    <div class="withdraw-list-wrap">
                        <div class="title-area">
                            <strong>보관정보 종류</strong>
                            <strong>보관기관</strong>
                        </div>
                        <dl>
                            <dt>소비자의 불만 또는 분쟁처리에 관한 기록</dt>
                            <dd>3년</dd>
                        </dl>
                        <dl>
                            <dt>신용정보의 수집/처리 및 이용 등에 관한 기록</dt>
                            <dd>3년</dd>
                        </dl>
                        <dl>
                            <dt>대금결제 및 재화 등의 공급에 관한 기록</dt>
                            <dd>5년</dd>
                        </dl>
                        <dl>
                            <dt>계약 또는 청약철회 등에 관한 기록</dt>
                            <dd>5년</dd>
                        </dl>
                        <dl>
                            <dt>표시/광고에 관한 기록</dt>
                            <dd>6개월</dd>
                        </dl>
                    </div>
                </li>
                <li>
                    회원 탈퇴 신청이 접수되면, 파라솔 관리자가 확인 후 탈퇴를 처리할
                    예정이며 최대 24시간 이내로 탈퇴 완료 이메일을 드릴 예정입니다.
                    (영업일 기준)
                </li>
            </ul>
            <p class="sub-info">회원 탈퇴를 신청하시려면, [탈퇴하기]버튼을 클릭해 주세요.</p>
        </div>
        <div class="btn-area between">
            <button class="btn normal large cancel">취소하기</button>
            <button class="btn dark large" id="btn-userDelete">탈퇴하기</button>
        </div>
    </div>
</div>

<div id="popSearchCompany" class="overlay pop-search-company ">
    <div class="bg-pop"></div>
    <div class="popup max-1088">
        <div class="popup-header">
            <h2 class="h2">기업정보 조회</h2>
            <button type="button" class="btn-close"><span class="blind">팝업 닫기</span></button>
        </div>
        <div class="popup-body write-form">
            <form class="form">
                <fieldset class="fieldset">
                    <h3 class="h3 ta-l">정보 입력</h3>
                    <div class="field">
                        <div class="label">항목 선택</div>
                        <div class="insert multiple">
                            <div class="check-wrap">
                                <input type="radio" class="checkbox" name="cb" id="cb1" value="1" checked><label for="cb1">상호/법인명</label>
                            </div>
                            <div class="check-wrap">
                                <input type="radio" class="checkbox" name="cb" id="cb2" value="2" ><label for="cb2">사업자번호</label>
                            </div>
                        </div>
                    </div>
                    <div class="field">
                        <div class="label">상호/법인명</div>
                        <div class="insert mix search">
                            <input type="text" placeholder="상호/법인명을 입력해 주세요." name="kwd">
                            <div class="btn-aside" id="btn_go_search">
                                <button type="button" class="btn search" ><i class="ico search"><span class="blind">검색</span></i></button>
                            </div>
                        </div>
                    </div>
                    <ul class="text-list">
                        <li>* 상호/법인명, 대표자명, 사업자번호 항목 중 선택하여 검색하실 수 있습니다.</li>
                        <!-- <li>* 상호/법인명 연관검색은 검색어를 포함한 모든 데이터가 검색되며, 검색 시간이 길어질 수 있습니다. 연관검색어 미 선택 시 입력하신 검색어와 동일한 데이터만 검색됩니다.</li> -->
                        <li>* 주식회사의 경우 ‘(주)’ 구분 없이 회사명만 입력해도 조회가 가능하며, 조회 결과가 없을 경우 한글 또는 영문으로 조회해 주시기 바랍니다.</li>
                    </ul>
                    <h3 class="h3 ta-l">해당 회사를 선택해 주세요</h3>
                    <div class="table-list-wrap">
                        <ul class="title-list">
                            <li>상호/법인명</li>
                            <li>대표자명</li>
                            <li>사업자 번호</li>
                            <li>회사 주소</li>
                        </ul>
                        <ul class="data-list" id="result_search">
                            <li style="text-align: center; width: 100%">검색된 상호/법인명이 없습니다.</li>
                        </ul>
                        </ul>
                    </div>
                    <div class="write-down">
                        <div class="check-wrap">
                            <input type="checkbox" class="checkbox" name="cb3" id="cb3_1"><label for="cb3_1">직접 입력하기</label>
                        </div>
                    </div>

                    <div class="form-more" id="directly_area">
                        <div class="field">
                            <div class="label">기업명</div>
                            <div class="insert"><input type="text" id="directly_korentrnm" placeholder="업체명을 입력해 주세요."></div>
                        </div>
                        <div class="field">
                            <div class="label">사업자등록번호</div>
                            <div class="insert"><input type="text" id="directly_bizno" placeholder="사업자등록번호를 입력해 주세요."></div>
                        </div>
                        <div class="field">
                            <div class="label">대표자명</div>
                            <div class="insert"><input type="text" id="directly_korreprnm" placeholder="대표자명을 입력해 주세요."></div>
                        </div>

                        <div class="field with-btn">
                            <div class="label">주소/위치</div>
                            <div class="insert search">
                                <input type="text" id="directly_koraddr" placeholder="주소를 입력해 주세요.">
                                <div class="btn-aside">
                                    <button type="button" class="btn search"><i class="ico search"><span class="blind">검색</span></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="field">
                            <div class="label">업종</div>
                            <div class="insert"><input type="text" id="directly_korIdscdnm" placeholder="업종을 입력해주세요."></div>
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
        <div class="btn-area">
            <button class="btn large dark ok full" id="btn_direct_confirm">확인</button>
        </div>
    </div>
</div>
<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
<script>

    $('.caompany_pop').click(function(){
        $('#popSearchCompany').addClass('active')
        $('#result_search').html('');
        $('[name="kwd"]').val('');
        $("#directly_korentrnm").val('');
        $("#directly_bizno").val('');
        $("#directly_korreprnm").val('');
        $("#directly_koraddr").val('');
        $("#directly_korIdscdnm").val('');
        $("#directly_etbDate").val('');
        $("#directly_tel").val('');
        $("input:checkbox[id='cb3_1']").prop("checked", false);
        $('#directly_area').hide();
        $("input[name=cb][value='1']").prop("checked",true);
    })
    $('[name="kwd"]').on("keyup",function(key){
        if(key.keyCode==13) {
            search_get_list();
        }
    });

    $('#btn_go_search').click(function(){
        search_get_list();
    })

    function search_get_list(){
        var v = $('[name="kwd"]').val();
        type = $("[name='cb']:checked").val();
        $.ajax({
            url : '/nice_biz/get_biz',
            data : {'kwd':v , type: type},
            dataType : 'json',
            type : 'post',
            success: function (data) {
                html = '';
                if(data.length < 1){
                    html = ' <li style="text-align: center; width: 100%">검색된 상호/법인명이 없습니다.</li>';
                }else {
                    $.each(data, function (index, item) {
                        if (type == 1) {
                            html += '<li style="cursor: pointer" onclick="select_biz(\'' + item.kiscode + '\')">\n' +
                                '<span style="width: 25%;">' + item.name + '</span>\n' +
                                '<span style="width: 25%;">' + item.owner + '</span>\n' +
                                '<span style="width: 25%;">' + item.business + '</span>\n' +
                                '<span style="width: 25%;">' + item.address + '</span>\n' +
                                '</li>';
                        } else {
                            html += '<li style="cursor: pointer" onclick="select_biz(\'' + item.kiscode + '\')">\n' +
                                '<span style="width: 25%;">' + item.korentrnm + '</span>\n' +
                                '<span style="width: 25%;">' + item.korreprnm + '</span>\n' +
                                '<span style="width: 25%;">' + item.bizno + '</span>\n' +
                                '<span style="width: 25%;">' + item.koraddr + '</span>\n' +
                                '</li>';
                        }
                    });
                }
                $('#result_search').html(html);
            }
        });
    }

    // 기업명 korentrnm
    // 사업자등록번호 bizno
    // 대표자명 korreprnm
    // 주소/위치 koraddr
    // 업종 korIdscdnm
    // 설립일 etbDate
    // 업체 전화번호 tel
    function select_biz(kiscode){
        $.ajax({
            url: '/nice_biz/get_biz_all',
            data: {'kiscode': kiscode},
            dataType: 'json',
            type: 'post',
            success: function (data) {
                console.log(data.korentrnm);console.log(data.bizno);console.log(data.korreprnm);console.log(data.koraddr);console.log(data.korIdscdnm);console.log(YMDFormatter(data.etbDate));console.log(data.tel);
                if(data.korentrnm=='' || data.bizno =='' || data.korreprnm =='' || data.koraddr =='' || data.korIdscdnm ==''){
                    if(confirm('검색하신 기업 정보중 하나 이상의 데이터가 없습니다.\n직접입력으로 추가 정보를 입력하시겠습니까?')){
                        $("#directly_korentrnm").val(data.korentrnm);
                        $("#directly_bizno").val(data.bizno);
                        $("#directly_korreprnm").val(data.korreprnm);
                        $("#directly_koraddr").val(data.koraddr);
                        $("#directly_korIdscdnm").val(data.korIdscdnm);
                        $('#cb3_1').trigger('click');
                        setTimeout(function() {
                            $('#popSearchCompany').animate({scrollTop : $('#directly_area').offset().top-$(window).height()/5}, 300);
                        }, 100);
                    }
                }else{
                    $("[name='tm_company_name']").val(data.korentrnm);
                    $("[name='tm_business_number']").val(data.bizno);
                    $("[name='tm_company_represent_name']").val(data.korreprnm);
                    $("[name='tm_address']").val(data.koraddr);
                    $("[name='tm_industry']").val(data.korIdscdnm);
                    $('.btn-close').trigger('click');
                }

            }
        });
    }

    $('#btn_direct_confirm').click(function () {
        name = $("#directly_korentrnm").val();
        companyNumber = $("#directly_bizno").val();
        ceo = $("#directly_korreprnm").val();
        address = $("#directly_koraddr").val();
        industry = $("#directly_korIdscdnm").val();


        $("[name='tm_company_name']").val(name);
        $("[name='tm_business_number']").val(companyNumber);
        $("[name='tm_company_represent_name']").val(ceo);
        $("[name='tm_address']").val(address);
        $("[name='tm_industry']").val(industry);

        $('.btn-close').trigger('click');
    })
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
    $('#formSubmit1, #formSubmit2').keypress(function(e){
		if(e.keyCode==13){
			e.preventDefault();
			return;
		}
	});

    <?if($pageType==1){?>
    $('.content-primary').eq(1).hide();
    <?}else{?>
        $('.content-primary').eq(0).hide();
    <?}?>
    $('.li_target').click(function(){
        let $index = $(this).attr('index');
        $('.content-primary').hide();
        $('.content-primary').eq($index).show();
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
            alert("비밀번호를 입력해주세요");
            return false;
        } else {
            if (pw != pw2) {
            alert("비밀번호가 일치하지 않습니다.");
            return false;
            }
        }

        if(/(\w)\1\1/.test(pw)){
            alert('비밀번호는 3회이상의 연속된 문자를 사용할 수 없습니다.');
            return false;
        }

        if (
            !pattern1.test(pw) ||
            !pattern2.test(pw) ||
            !pattern3.test(pw) ||
            pw.length < 8 ||
            pw.length > 50
        ) {
            $('.alert-text').show();
            alert("영문+숫자+특수기호 8자리 이상으로 구성하여야 합니다.");
            return false;
        }
        return true;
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
    $('.btn-address').click(function(e){
        e.preventDefault();
        sample4_execDaumPostcode();
    });
    $('#btn-userDelete').click(function(e){
        e.preventDefault();
        // if(confirm('정말 회원탈퇴를 하시겠습니까?')){
        //     $('#formSubmit1 .input-text').each(function(i,e){
        //     let $title = $(e).attr('title');
        //     if($(e).val()==""){
        //         if($title=="비밀번호를" || $title=="비밀번호 확인을"){
        //             alert('기존 비밀번호를 입력해주세요.');
        //         }else{
        //             alert($title+' 입력해주세요.');
        //         }
        //         $validation1=false;
        //         $(e).focus();
        //         return false;
        //     }else{
        //         $validation1=true;
        //     }
        // });
        //     if($validation1){
        //         pw_passed = fn_pw_check();
        //         if(pw_passed){
        //             let $target = $('input[name="tm_password"]').val();
        //             $.ajax({
        //                 url : "/collab/member/proc/proc_check",
        //                 dataType : "json",
        //                 data : {
        //                     type: "비밀번호체크",
        //                     tm_password : $target,
        //                     tm_seq : <?=$tm_seq?>
        //                 },
        //                 success : function(result){
        //                     if(result.code){
        //                         if(result.result=="불가능") {
        //                             return alert('기존 비밀번호와 다릅니다.');
        //                         }else {
        //                             var data = new FormData();
        //                             data.append('seq',<?=$tm_seq?>);
        //                             data.append('type',"회원삭제");
        //                             fn_ajax("/collab/member/proc/proc_modify", data);
        //                         }
        //                     }
        //                 }
        //             });
        //         }
        //     }
        // }
        if(confirm('정말 회원탈퇴를 하시겠습니까?')){
            var data = new FormData();
            data.append('seq',<?=$tm_seq?>);
            data.append('type',"회원삭제");
            fn_ajax("/collab/member/proc/proc_modify", data);
        }
        
    });
    $('#btn-submit1').click(function(e){
        e.preventDefault();
        $('#formSubmit1 .input-text').each(function(i,e){
            let $title = $(e).attr('title');
            if(!$(e).hasClass('notvali')){ 
                if($(e).val()==""){
                    $validation1=false;
                    alert($title+' 입력해주세요.');
                    $(e).focus();
                    return false;
                }else{
                    $validation1=true;
                }
            }
        });
        if($validation1){
            // if(!$ajaxCall){
            //     alert('인증을 완료해주세요.');
            //     return false;
            // } 
            let pw = $('input[name="tm_password"]').val(); //비밀번호
            let pw2 = $('input[name="tm_password_confirm"]').val(); // 확인 비밀번호
            if(pw == "" && pw2 == ""){
                pw_pass = true;
            }else{
                 pw_passed = fn_pw_check();
            }
            if(pw_passed){
                let $target = $('input[name="tm_name"]').val();
                $.ajax({
                    url : "/collab/member/proc/proc_check",
                    dataType : "json",
                    data : {
                        type: "닉네임체크",
                        tm_name : $target,
                        tm_seq : <?=$tm_seq?>
                    },
                    success : function(result){
                        if(result.code){
                            if(result.result=="불가능") {
                                chkName++;
                                return alert('중복된 닉네임이 있습니다.');
                            }else {
                                var form = $('#formSubmit1')[0];
                                var data = new FormData(form);
                                data.append('seq',<?=$tm_seq?>);
                                data.append('type',"전체수정");
                                data.append('ajaxCall',$ajaxCall);
                                fn_ajax("/collab/member/proc/proc_modify", data);
                            }
                        }
                    }
                });
            }
        }
    });

    $('#btn-submit2').click(function(e){
        e.preventDefault();
        var form = $('#formSubmit2')[0];
        var data = new FormData(form);
        data.append('seq',<?=$tm_seq?>);
        data.append('type',"분야수정");
        fn_ajax("/collab/member/proc/proc_modify", data);
    })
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
</script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
