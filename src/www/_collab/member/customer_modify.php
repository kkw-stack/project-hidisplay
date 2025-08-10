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
<div id="container" class="container my-page modify">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
				<div class="category blind">MY PAGE</div>
                <h2 class="h2 aside">내 정보 수정</h2>
            </div>
            <br>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="only-mo-title">
                    <h2 class="h2">기본 정보 수정</h2>
					<div class="category blind">MY PAGE</div>
                </div>
                <form class="form" id="formSubmit1">
                    <fieldset class="fieldset">
                        <div class="field-wrap">
                            <h3 class="h3">고객 정보(필수)</h3>
                            <div class="field">
                                <span class="label">이름<em class="requisite">*</em></span>
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="text" title="이름을" class="input-text medium " value="<?=$data['tm_name']?>" name="tm_name">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">휴대전화번호<em class="requisite">*</em></span>
                                <div class="insert">
                                    <div class="input-wrap with-btn">
                                        <input type="text" title="전화번호를" name="tm_phone" oninput="maxLengthCheck(this)" maxlength="13" class="input-text medium " value="<?=$enc->decrypt($data['tm_phone'])?>" placeholder="">
                                        <button id="btn_verification_code" class="btn dark medium" type="button">인증번호 발송</button>
                                    </div>
                                    <div class="input-wrap with-btn">
                                        <input type="number" title="수신한 인증번호를 입력해 주세요." id="inp_certify" name="tm_phoneCheck" class="input-text medium notvali" value="">
                                        <button id="btn_ph_certify" class="btn dark medium" type="button">확인</button>
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">이메일<em class="requisite">*</em></span>
                                <div class="insert">
                                    <?if(empty($data['tm_email'])){?>
                                        <input type="email" title="이메일 주소를" class="input-text medium" name="tm_email" value="">
                                    <?}else{?>
                                        <input type="email" title="이메일 주소를" class="input-text medium" readonly name="tm_email"  value="<?=$enc->decrypt($data['tm_email'])?>">
                                    <?}?>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">비밀번호(변경희망 시 입력해주세요)</span>
                                <div class="insert">
                                    <input type="password" readonly onfocus="if(this.hasAttribute('readonly')){this.removeAttribute('readonly');this.blur();this.focus();}" name="tm_password" title="비밀번호를" class="input-text medium notvali" maxlength="32" placeholder="">
                                </div>
                                <p class="alert-text">8자~16자 영문(대/소문자), 숫자, 특수문자 3가지를 조합하여 사용하세요</p>
                            </div>
                            <div class="field">
                                <span class="label">비밀번호 확인</span>
                                <div class="insert">
                                    <input type="password" readonly onfocus="if(this.hasAttribute('readonly')){this.removeAttribute('readonly');this.blur();this.focus();}" name="tm_password_confirm" title="비밀번호 확인을" class="input-text medium notvali" maxlength="32">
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
                            <h3 class="h3">기업 정보(선택)</h3>
							<!-- 220615 추가 -->
							<div class="field">
								<span class="label">기업명</span>
								<div class="insert">
									<input type="search" title="기업을"  value="<?=$data['tm_company_name']?>" name="tm_company_name" class="input-text medium notvali caompany_pop" placeholder="업체를 검색해주세요.">
									<button type="button" class="btn search"><i class="ico search"><span class="blind">search</span></i></button>
								</div>
							</div>
							<!-- // 220615 추가 -->
<!--                            <div class="field">-->
<!--                                <span class="label">기업명</span>-->
<!--                                <div class="insert">-->
<!--									<input type="text" title="회사명을" class="input-text medium" value="--><?//=$data['tm_company_name']?><!--" name="tm_company_name" >-->
<!--                                </div>-->
<!--                            </div>-->
                            <div class="field">
                                <span class="label">사업자등록번호</span>
                                <div class="insert">
                                    <input type="text" class="input-text medium notvali" name="tm_business_number" value="<?=$enc->decrypt($data['tm_business_number'])?>" title="사업자등록번호를" placeholder="업체 검색 시 자동 입력되는 항목입니다." >
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">대표자명</span>
                                <div class="insert">
                                    <input type="text" class="input-text medium notvali" name="tm_company_represent_name" value="<?=$data['tm_company_represent_name']?>" title="대표자명을" placeholder="업체 검색 시 자동 입력되는 항목입니다." >
                                </div>
                            </div>
							<!-- 220622 회원 가입 시 없는 항목임. 삭제 -->
                            <!--<div class="field">
                                <span class="label">사업장 주소</span>
                                <div class="insert">
                                    <input type="search" class="input-text medium"  title="주소를" value="<?=$enc->decrypt($data['tm_address'])?> " name="tm_address" id="inp_address" placeholder="지번, 도로명, 건물명을 입력해주세요.">
                                    <input type="search" class="input-text medium"  title="상세주소를" value="<?=$enc->decrypt($data['tm_detailAdress'])?>" name="tm_detailAdress" id="searchInput" placeholder="상세 주소를 입력해주세요">
                                    <button type="button" class="btn search"><i class="ico search"><span class="blind">search</span></i></button>
									<input type="text" class="input-text medium"  title="주소를" value="<?=$enc->decrypt($data['tm_address'])?> " name="tm_address" id="inp_address" placeholder="업체 검색 시 자동 입력되는 항목입니다." >
									<input type="text" class="input-text medium" title="상세주소를" value="<?=$enc->decrypt($data['tm_detailAdress'])?>" name="tm_detailAdress" id="searchInput" placeholder="업체 검색 시 자동 입력되는 항목입니다." >
                                </div>
                            </div>-->
							<!-- // 220622 회원 가입 시 없는 항목임. 삭제 -->
                            <div class="field">
                                <span class="label">업종</span>
                                <div class="insert">
									<input type="text" class="input-text medium notvali" name="tm_industry" title="업종을" placeholder="업체 검색 시 자동 입력되는 항목입니다." value="<?=$data['tm_industry']?>" >
                                </div>
                            </div>
							<div class="field">
                                <span class="label">직책</span>
                                <div class="insert">
                                    <input type="text" title="직책을" class="input-text medium notvali" value="<?=$data['tm_position']?>" name="tm_position">
                                </div>
                            </div>

							<div class="rules">
								<div class="fs-16">
									<input type="checkbox" class="checkbox receive" name="rules" id="rules_s2" value="1" <?if($data['tm_agree2']=='Y'){?>checked<?}?>>
									<label for="rules_s2">(선택) <a href="javascript:void(0)" class="fc-grey">마케팅 정보 수신</a>에 동의합니다.</label>
								</div>
								<!-- 220622 add -->
								<p class="text">하이디플와 관련된 이벤트,마케팅 정보를 발송해 드립니다.</p>
								<ul class="agree-list">
                                    <?if(!empty($data['tm_marketing_date'])){?>
                                        <?if($data['tm_agree2']=='Y'){?>
                                            <li class="yes" style="display: block;">동의일자: <?=substr($data['tm_marketing_date'],0,4)?>년 <?=substr($data['tm_marketing_date'],5,2)?>월 <?=substr($data['tm_marketing_date'],8,2)?>일</li>
                                            <li class="no" style="display:none;">철회일자: <?=date('Y')?>년 <?=date('m')?>월 <?=date('d')?>일</li>

                                        <?}else{?>
                                            <li class="no" style="display: block;">철회일자: <?=substr($data['tm_marketing_date'],0,4)?>년 <?=substr($data['tm_marketing_date'],5,2)?>월 <?=substr($data['tm_marketing_date'],8,2)?>일</li>
                                            <li class="yes" style="display:none;">동의일자: <?=date('Y')?>년 <?=date('m')?>월 <?=date('d')?>일</li>
                                        <?}?>
                                    <?}else{?>
                                        <li class="yes" style="display:none;">동의일자: <?=date('Y')?>년 <?=date('m')?>월 <?=date('d')?>일</li>
                                    <?}?>
								</ul>
								<!-- // 220622 add -->
							</div>
                        </div>

                        <div class="btn-area ta-c">
							<button type="button" class="btn large normal open-pop" pop-target="#popupMemberWithdraw">탈퇴하기</button>
                            <button class="btn large dark" id="btn-submit1">수정하기</button>                        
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
            <strong>1. 탈퇴 시 회원 정보는 하이디플의 개인정보처리방침에 따라 처리·보유하며, 탈퇴 후 1개월동안 동일 아이디(이메일)로 가입이 제한됩니다.</strong>
                <dl>
                    <dt>- 보유 사항 : 가입 시 수집된 정보</dt>
                </dl>
                <dl>
                    <dt>- 보유 기간 : 회원 탈퇴 후 1개월</dt>
                </dl>
            <br>
        <strong>2. 탈퇴 시 아이디와 활동 내역(견적 문의, 스크랩 정보 등)은 복구할 수 없습니다.</strong><br><br>
        <strong>3. 회원 탈퇴 사유 (선택 항목)</strong>
            <div class="check-wrap">
                <label for="cReason1"><input type="radio" class="checkbox" value="설치 사례 정보 미흡" name="withdraw_type" id="cReason1">설치 사례 정보 미흡</label><br>
                <label for="cReason2"><input type="radio" class="checkbox" value="파트너스 정보 미흡" name="withdraw_type" id="cReason2">파트너스 정보 미흡</label><br>
                <label for="cReason3"><input type="radio" class="checkbox" value="파트너스 응대 불만족" name="withdraw_type" id="cReason3">파트너스 응대 불만족</label><br>
                <label for="cReason5"><input type="radio" class="checkbox" value="직접 입력" name="withdraw_type" id="cReason5">직접 입력</label>
            </div>
            <div class="text-area">
                <textarea name="withdraw_type_memo" id="" placeholder="상세 내용을 입력해 주세요. (최대 100자)" maxlength="100" class="textarea"></textarea>
                <div class="count-text">
                    <span class="count-current">0</span>
                    <span>/ 100</span>
                </div>
            </div>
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
                        <div class="label" id="change_title">상호/법인명</div>
                        <div class="insert mix search">
                            <input type="text" id="change_kwd" placeholder="상호/법인명을 입력해 주세요." name="kwd">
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
                            <li style="text-align: center; width: 100%">검색된 상호/법인명이 없습니다.<br>아래 ‘직접 입력하기’를 사용하여 정보를 입력해 주세요.</li>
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

    $("[name='cb']").change(function(){
        if($(this).val()==1){
            $('#change_title').text('상호/법인명');
            $('#change_kwd').attr('placeholder','상호/법인명을 입력해 주세요.');
        }else{
            $('#change_title').text('사업자주소');
            $('#change_kwd').attr('placeholder','사업자주소를 입력해 주세요.');
        }
    })

    $('#inp_certify').keypress(function (e) {
        if (e.which == 13){
            $('#btn_ph_certify').click();  // 실행할 이벤트
        }
    });

    
    $('#btn_go_search').click(function(){
        search_get_list();
    })

    function checkCorporateRegiNumber(number){
        var numberMap = number.replace(/-/gi, '').split('').map(function (d){
            return parseInt(d, 10);
        });

        if(numberMap.length == 10){
            var keyArr = [1, 3, 7, 1, 3, 7, 1, 3, 5];
            var chk = 0;

            keyArr.forEach(function(d, i){
                chk += d * numberMap[i];
            });

            chk += parseInt((keyArr[8] * numberMap[8])/ 10, 10);
            console.log(chk);
            return Math.floor(numberMap[9]) === ( (10 - (chk % 10) ) % 10);
        }

        return false;
    }

    function search_get_list(){
        var v = $('[name="kwd"]').val();
        type = $("[name='cb']:checked").val();
        if(type==2){
            if(!checkCorporateRegiNumber(v)){
                alert('유효한 사업자 번호가 아닙니다.');
                return false;
            }
        }
        $.ajax({
            url : '/nice_biz/get_biz',
            data : {'kwd':v , type: type},
            dataType : 'json',
            type : 'post',
            success: function (data) {
                html = '';
                if(data.length < 1 || data[0] == null){
                    html = ' <li style="text-align: center; width: 100%">검색된 상호/법인명이 없습니다.<br>아래 ‘직접 입력하기’를 사용하여 정보를 입력해 주세요.</li>';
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
                if(data.korentrnm=='' || data.bizno =='' || data.korreprnm =='' || data.korIdscdnm ==''){
                    if(confirm('검색하신 기업 정보중 하나 이상의 데이터가 없습니다.\n직접입력으로 추가 정보를 입력하시겠습니까?')){
                        $("#directly_korentrnm").val(data.korentrnm);
                        $("#directly_bizno").val(data.bizno);
                        $("#directly_korreprnm").val(data.korreprnm);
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
        industry = $("#directly_korIdscdnm").val();


        $("[name='tm_company_name']").val(name);
        $("[name='tm_business_number']").val(companyNumber);
        $("[name='tm_company_represent_name']").val(ceo);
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

    $('#inp_address').click(function(){
        new daum.Postcode({
            oncomplete: function(data) {
                // 팝업에서 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분입니다.
                // 예제를 참고하여 다양한 활용법을 확인해 보세요.
                var zonecode = data.zonecode;
                var address = data.roadAddress;
                $('#inp_address').val('['+zonecode+']'+' '+address);
                $('#inp_address').focus();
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

    $('.btn-address').click(function(e){
        e.preventDefault();
        sample4_execDaumPostcode();
    });
    $('#btn-userDelete').click(function(e){
        e.preventDefault();

        withdraw_type = $('[name="withdraw_type"]:checked').val();
        withdraw_memo = $('[name="withdraw_type_memo"]').val()
        if(withdraw_type=='' || withdraw_type ==undefined){
            alert('탈퇴사유를 선택해주세요.');
            return false;
        }

        if(withdraw_type=='직접 입력'){
            if(withdraw_memo == ''){
                alert('상세내용을 입력해주세요.');
                return false;
            }
        }

        if(confirm('정말 회원탈퇴를 하시겠습니까?')){
            var data = new FormData();
            data.append('seq',<?=$tm_seq?>);
            data.append('type',"회원삭제");
            data.append('withdraw_type',withdraw_type);
            data.append('withdraw_memo',withdraw_memo);
            fn_ajax("/collab/member/proc/proc_modify", data);
        }
    });



    var phone = '';
    var phone_duoble_check = false;
    var phone_check = false;

    $('#btn_verification_code').click(function(){
        if(phone_duoble_check){
            alert('인증번호를 이미 받으셨습니다.');
            return false;
        }
        phone_duoble_check = true;
        phone = $('[name="tm_phone"]').val();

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
                    $('#btn_verification_code').removeClass('weight');
                    $('#btn_ph_certify').addClass('weight');
                    $('[name="tm_phone"]').attr('readonly','ture');
                }
            }
        })
    });

    $('#btn_ph_certify').click(function(){
        number = $('#inp_certify').val();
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
                alert(data.msg);
                if(data.code){
                    $('#inp_certify').attr('readonly','ture');
                    $('#btn_ph_certify').text('인증 완료');
                    $('#btn_ph_certify').removeClass('weight');
                    $('[name="tm_phone"]').val(phone);
                    $('[name="tm_phone"]').attr("readonly", true);
                    phone_check = true;
                }
            }
        })
    })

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
                var form = $('#formSubmit1')[0];
                var data = new FormData(form);
                agree = $('#rules_s2:checked').val();
                if(agree){
                    data.append('agree','Y');
                }else{
                    data.append('agree','N');
                }
                data.append('seq',<?=$tm_seq?>);
                data.append('type',"전체수정");
                data.append('phone_check',phone_check);
                fn_ajax("/collab/member/proc/proc_modify", data);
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

    textarea = $('textarea[maxlength]');
    textarea.bind("keydown keyup click", function () {
        var max = $(this).attr("maxlength");
        if ($(this).val().length > max) {
            $(this).val($(this).val().substr(0, max));
        }
    });

        maxLength = 0;
        $('.text-area').each(function () {
            var textArea = $(this).find('.textarea');
            var count = $(this).find('.count-text .count-current');
            textArea.keyup(function () {
                var len = maxLength + $(this).val().length;
                count.text(len);
            });
        });

</script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
