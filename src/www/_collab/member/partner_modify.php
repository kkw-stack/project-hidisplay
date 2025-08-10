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
    $query="SELECT * FROM tbl_member as tm
    join tbl_partner as tp on tm.tm_refPartner = tp.tp_seq WHERE tm_seq = '{$tm_seq}' ";
    $ps = pdo_query($db,$query,array());
    $data = $ps->fetch(PDO::FETCH_ASSOC);

?>
<!-- figma 기준
	[D] 모든 영역 필수입력 체크 디폴트 비공개
-->
<div id="container" class="container my-page modify basic">
    <div id="content">
        <div class="content-header weight">
            <div class="header-wrap">
				<div class="category blind">MY PAGE</div>
                <h2 class="h2 aside">파트너 개인 정보 수정</h2> <!-- 220615 내 정보 수정 > 파트너 개인 정보 수정 -->
            </div>
            <ol class="tabs large line">
                <li class="li_target <?if($pageType==1){echo 'current';}?>" index=0><a href="javascript:void(0)">파트너 개인 정보 수정</a></li> <!-- 220615 기본 정보 수정 > 파트너 정보 수정 -->
                <li class="li_target <?if($pageType==2){echo 'current';}?>" index=1><a href="javascript:void(0)">파트너 정보 수정</a></li> <!-- 220615 업체 정보 수정 > 파트너 정보 수정 -->
            </ol>
        </div>
		<!-- 파트너 개인 정보 수정	-->
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="only-mo-title">
                    <h2 class="h2">파트너 개인 정보 수정</h2>
                </div>
                <form class="form" id="formSubmit1" name="formSubmit1" >
                    <fieldset class="fieldset">
                        <div class="field-wrap">
                            <!-- <h3 class="h3">개인 정보</h3> -->
                            <div class="field">
                                <span class="label">이름</span>
                                <div class="insert">
                                    <div class="insert">
                                        <input type="text" title="이름(상호명)을" name="tm_name" class="input-text medium notvali" placeholder="타이틀을 입력해주세요." value="<?=$data['tm_name']?>">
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
								<!-- 220615 직책 > 이메일 주소와 위치 변경 -->
								<span class="label">이메일</span> <!-- 220615 이메일 주소 > 이메일 -->
                                <div class="insert">
                                    <?if(empty($data['tm_email'])){?>
                                        <input type="email" title="이메일 주소를" class="input-text medium" name="tm_email" placeholder="이메일을 입력해주세요." value="">
                                    <?}else{?>
                                        <input type="email" title="이메일 주소를" class="input-text medium" name="tm_email" readonly value="<?=$enc->decrypt($data['tm_email'])?>">
                                    <?}?>
                                </div>
                            </div>
                        </div>
                        <div class="field-wrap">
                            <!-- <h3 class="h3">계정 정보</h3> -->
                            <div class="field">
								<span class="label">비밀번호(변경희망 시 입력해주세요)</span><!-- 220615 새로운 비밀번호 > 비밀번호(변경희망 시 입력해주세요) 변경   -->
                                <div class="insert">
                                    <input type="password" readonly onfocus="if(this.hasAttribute('readonly')){this.removeAttribute('readonly');this.blur();this.focus();}" name="tm_password" title="비밀번호를" placeholder="비밀번호를 입력해주세요." class="input-text medium notvali" maxlength="32">
                                </div>
								<!-- 220615 주석 -->
                                <!-- <p class="alert-text">8자~16자 영문(대/소문자), 숫자, 특수문자 3가지를 조합하여 사용하세요</p> -->
								<!-- // 220615 주석 -->
                            </div>
                            <div class="field">
								<span class="label">비밀번호 확인</span> <!-- 220615 새로운 비밀번호 확인 > 비밀번호 확인 -->
                                <div class="insert">
                                    <input type="password" readonly onfocus="if(this.hasAttribute('readonly')){this.removeAttribute('readonly');this.blur();this.focus();}" name="tm_password_confirm" title="비밀번호 확인을" placeholder="비밀번호를 다시 입력해주세요." class="input-text medium notvali" maxlength="32">
                                </div>
                            </div>

							<!-- 220615
								[D] 뉴스캐스트 및 마케팅 정보 수신 추가
							-->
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

                        <div class="btn-area ta-c triple">
							<a href="javascript:void(0);" class="btn large normal">회원탈퇴</a>
							<button class="btn large dark" id="btn-submit1" type="button">수정하기</button>
                            <!-- <button type="button" class="btn large normal open-pop"
                                pop-target="#popupMemberWithdraw">탈퇴하기</button> -->
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
		<!-- // 파트너 개인 정보 수정	-->
		<!-- 파트너 정보 수정	-->
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="only-mo-title">
                    <h2 class="h2">파트너 정보 수정</h2>
                </div>
                <form class="form" id="formSubmit2">
                    <fieldset class="fieldset">
                        <div class="field-wrap">
                            <!-- <h3 class="h3">업체 정보 입력<em class="requisite">*</em></h3> --> <!-- 220615 제거 -->
                            <!-- 220615
								[D] 기업 검색 후
								기업명, 사업자등록번호, 대표자명, 사업장 주소, 업종 불러오기
							-->
							<!-- 220622 요청으로 삭제 -->
							<div class="field">
                                <span class="label">기업명</span>
                                <div class="insert ">
                                    <div class="input-wrap ">
                                        <input type="search" class="input-text medium caompany_pop" name="tp_name" value="<?=$data['tp_name']?>" id="searchInput"  readonly title="기업명을" placeholder="업체를 검색해 주세요">
                                        <button type="button" class="btn search"><i class="ico search"><span class="blind">search</span></i></button>
                                    </div>
                                </div>
                            </div>
							<!-- // 220622 요청으로 삭제 -->
<!--							<div class="field">-->
<!--								<span class="label">기업명</span>-->
<!--								<div class="insert">-->
<!--									<div class="input-wrap">-->
<!--										<input type="text" class="input-text medium" name="tp_name" value="--><?//=$data['tp_name']?><!--" readonly>-->
<!--									</div>-->
<!--								</div>-->
<!--							</div>-->
                            <div class="field">
                                <span class="label">사업자등록번호 <!-- em 제거 --></span> 
                                <div class="insert ">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text medium " name="tp_companyNumber" value="<?=$enc->decrypt($data['tp_companyNumber'])?>"  title="사업자등록번호를" placeholder="업체 검색 시 자동 입력되는 항목입니다.">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">대표자명<!-- em 제거 --></span>
                                <div class="insert ">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text medium " value="<?=$data['tp_ceo']?>" name="tp_ceo" title="대표자명을"  placeholder="업체 검색 시 자동 입력되는 항목입니다.">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">업종</span>
                                <div class="insert ">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text medium "  value="<?=$data['tp_industry']?>" name="tp_industry"  title="업종을 " placeholder="업체 검색 시 자동 입력되는 항목입니다." >
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">설립일</span>
                                <div class="insert ">
                                    <div class="input-wrap">
                                        <input type="date" class="input-text medium date "  value="<?=substr($data['tp_foundation'],0,10)?>"  title="설립일을" name="tp_foundation" id="completeDate" onfocus="(this.type='date')" placeholder="업체 검색 시 자동 입력되는 항목입니다." >
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">업체 전화번호</span>
                                <div class="insert ">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text medium "  value="<?=$enc->decrypt($data['tp_tel'])?>"  title="업체전화번호를"  name="tp_tel" placeholder="업체 검색 시 자동 입력되는 항목입니다." >
                                        <!-- <input type="text" class="input-text medium date"  title="설립일을" name="tp_foundation" id="completeDate" onfocus="(this.type='date')"> -->
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">직책</span>
                                <div class="insert">
                                    <div class="insert">
                                        <input type="text" title="직책을" class="input-text medium" placeholder="직책을 입력해주세요." value="<?=$data['tp_position']?>" name="tp_position">
                                    </div>
                                </div>
                                <!--// 220615 직책 > 이메일 주소와 위치 변경 -->
                            </div>
							<!-- 220622 요청으로 삭제 -->
							<!--<div class="field">
                                <span class="label">업종</span>
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text medium"  value="<?=$data['tp_industry']?>" name="tp_industry" title="업종을" placeholder="업체 검색 시 자동 입력되는 항목입니다.">
                                    </div>
                                </div>
                            </div>-->
							<!-- //  220622 요청으로 삭제 -->
							<!-- // [D] 기업명 검색 후 -->
							<!-- 220622 추가 -->
							<div class="field">
								<span class="label">업력</span>
								<div class="insert">
									<div class="input-wrap">
										<input type="text" class="input-text medium notvali" value="<?=Fn_GoneTime($data['tp_foundation'])?>" placeholder="업력을 입력해주세요." value="5년" readonly>
									</div>
								</div>
							</div>
							<div class="field">
								<span class="label">담당자 연락처</span>
								<div class="insert">
									<div class="input-wrap">
										<input type="text" class="input-text medium notvali" maxlength="13" placeholder="담당자 연락처를 입력해주세요." name="tp_manage_phone" value="<?=$enc->decrypt($data['tp_manage_phone'])?>">
									</div>
								</div>
							</div>
							<div class="field">
								<span class="label">담당자 이메일</span>
								<div class="insert">
									<div class="input-wrap">
										<input type="text" class="input-text medium notvali" placeholder="담당자 이메일을 입력해주세요." name="tp_manage_email" value="<?=$enc->decrypt($data['tp_manage_email'])?>" >
									</div>
								</div>
							</div>
							<!-- // 220622 추가 -->
                        </div>

                        <div class="field-wrap">
                            <!-- <h3 class="h3"><em class="requisite"><br></em></h3> -->
							<!-- 220615 설립일, 전화번호 제거 -->
                            <!-- <div class="field">
                                <span class="label">설립일</span>
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="date" class="input-text medium date" value="<?=substr($data['tp_foundation'],0,10)?>"  title="설립일을" name="tp_foundation" id="completeDate" onfocus="(this.type='date')">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">전화번호<em class="requisite">*</em></span>
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="tel" class="input-text medium" value="<?=$enc->decrypt($data['tp_tel'])?>"  title="회사 전화번호를" name="tp_tel" >
                                    </div>
                                </div>
                            </div> -->
							<!-- // 220615 설립일, 전화번호 제거 -->
                            <div class="field">
                                <span class="label">프로젝트 수(3년 평균)<em class="notice">미입력 시 비공개로 처리됩니다.</em></span>
                                <div class="insert">
                                    <div class="input-wrap with-text">
                                        <input type="text" class="input-text medium notvali" value="<?=$data['tp_project_cnt']?>"  title="프로젝트 수를" placeholder="최대 건수" name="tp_project_cnt" >
										<span class="text">건</span>
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">매출 (3년 평균)<em class="notice">미입력 시 비공개로 처리됩니다.</em></span>
                                <div class="insert">
									<div class="input-wrap with-text">
                                        <input type="text" class="input-text medium notvali" value="<?=$data['tp_sales']?>"  title="매출을" placeholder="최대 금액" name="tp_sales" >
										<span class="text">억원</span>
                                    </div>
                                </div>
                            </div>
							<div class="field">
                                <span class="label">간단소개<!-- em 제거 --></span>
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text medium notvali" value="<?=$data['tp_short_content']?>" name="tp_short_content" title="간단소개를" placeholder="30자 이내로 입력해주세요." maxlength="30">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">회사 소개</span>
                                <div class="insert">
                                    <textarea class="textarea notvali"  name="tp_content" placeholder="300자 이내로 입력해주세요." title="회사소개를" maxlength="300" style="height: 200px"><?=$data['tp_content']?></textarea>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">배경이미지<em class="notice">000x000px</em></span>
                                <div class="insert">
                                    <div class="file-wrap">
                                        <div class="file-upload">
                                            <div class="file-input">
                                                <button type="button" class="btn medium dark">파일찾기</button>
                                                <input type="file" name="tp_thumbnail" id="tp_thumbnail" class="file-hidden"
                                                       onchange="javascript: document.getElementById('fileName1').value = this.value"> 
                                            </div>
                                            <input type="text" id="fileName1" class="file-text" readonly="" placeholder="JPG,PNG,PDF,ZIP 파일 업로드">
                                        </div>
                                    </div>
                                </div>
                            </div>

                                <div id="file1_area" class="field"  <?if(empty($data['tp_thumbnail'])){?>style="display: none" <?}?>>
                                    <div class="file-wrap">
                                        <div class="img-area" style="display: inline-block">
                                            <img src="<?=$data['tp_thumbnail']?>" width="300" id="file1">
                                        </div>
                                    </div>
                                </div>

                            <div class="field">
                                <span class="label">로고이미지<em class="notice">000x000px</em></span>
                                <div class="insert">
                                    <div class="file-wrap">
                                        <div class="file-upload">
                                            <div class="file-input">
                                                <button type="button" class="btn medium dark">파일찾기</button>
                                                <input type="file" name="tp_logo" id="tp_logo" class="file-hidden"
                                                       onchange="javascript: document.getElementById('fileName2').value = this.value">
                                            </div>
                                            <input type="text" id="fileName2" class="file-text" readonly="" placeholder="JPG,PNG,PDF,ZIP 파일 업로드">
                                        </div>
                                    </div>
                                </div>
                            </div>
                                <div id="file2_area" class="field" <?if(empty($data['tp_logo'])){?>style="display: none" <?}?> >
                                    <div class="file-wrap">
                                        <div class="img-area" style="display: inline-block">
                                            <img src="<?=$data['tp_logo']?>" width="300" id="file2">
                                        </div>
                                    </div>
                                </div>
							<div class="field-line">
                                <div class="field">
                                    <span class="label">노출 여부</span>
                                    <div class="insert">
                                        <div class="select-group">
                                            <input type="radio" id="tp_show1" name="tp_show" <?if($data['tp_show']=='Y' || empty($data)){?>checked<?}?> value="Y">
                                            <label for="tp_show1" class="btn medium light">가능</label>
                                            <input type="radio" id="tp_show2" name="tp_show" <?if($data['tp_show']=='N'){?>checked<?}?> value="N">
                                            <label for="tp_show2" class="btn medium light">불가</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="field">
                                </div>
                            </div>
                        </div>
                        <div class="contract-form-wrap">
                        </div>
                        <div class="btn-area ta-c triple">
							<!-- 220615 
								[D] 미리보기 추가
							-->
							<a href="javascript:void(0);" id="btn_preview" class="btn large normal">미리보기</a>
                            <button type="button" id="btn-submit2" class="btn large dark" type="button">수정하기</button>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
		<!-- // 파트너 정보 수정	-->
    </div><!-- // #content -->
</div><!-- // #container -->
    <div id="popSearchCompany" class="overlay pop-search-company">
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
                                <!-- <div class="check-wrap">
                                    <input type="checkbox" class="checkbox" name="cb2" id="cb2_1"><label for="cb2_1">연관검색</label>
                                </div> -->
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
                                <div class="insert"><input type="text" id="directly_korIdscdnm" placeholder="업종을 입력해주세요." ></div>
                            </div>
                            <div class="field">
                                <div class="label">설립일</div>
                                <div class="insert"><input type="date" id="directly_etbDate" class="date"  onfocus="(this.type='date')" placeholder="설립일을 입력해주세요." ></div>
                            </div>
                            <div class="field">
                                <div class="label">업체 전화번호</div>
                                <div class="insert"><input type="text" id="directly_tel" placeholder="전화번호를 입력해주세요."></div>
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

    $('[name="tp_manage_phone"]').keydown(function(event) {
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
    })

    $('.caompany_pop').click(function(){
        $('#popSearchCompany').addClass('active')
        $('#result_search').html('');
        $('[name="kwd"]').val('');
        $("#directly_korentrnm").val('');
        $("#directly_bizno").val('');
        $("#directly_korreprnm").val('');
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
    $('#inp_certify').keypress(function (e) {
        if (e.which == 13){
            $('#btn_ph_certify').click();  // 실행할 이벤트
        }
    });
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
                if(data.korentrnm=='' || data.bizno =='' || data.korreprnm ==''  || data.korIdscdnm =='' || data.etbDate =='' || data.tel ==''){
                    if(confirm('검색하신 기업 정보중 하나 이상의 데이터가 없습니다.\n직접입력으로 추가 정보를 입력하시겠습니까?')){
                        $("#directly_korentrnm").val(data.korentrnm);
                        $("#directly_bizno").val(data.bizno);
                        $("#directly_korreprnm").val(data.korreprnm);
                        $("#directly_korIdscdnm").val(data.korIdscdnm);
                        $("#directly_etbDate").val(YMDFormatter(data.etbDate));
                        $("#directly_tel").val(data.tel);
                        $('#cb3_1').trigger('click');
                        setTimeout(function() {
                            $('#popSearchCompany').animate({scrollTop : $('#directly_area').offset().top-$(window).height()/5}, 300);
                        }, 100);
                    }
                }else{
                    $("[name='tp_name']").val(data.korentrnm);
                    $("[name='tp_companyNumber']").val(data.bizno);
                    $("[name='tp_ceo']").val(data.korreprnm);
                    $("[name='tp_industry']").val(data.korIdscdnm);
                    $("[name='tp_foundation']").val(YMDFormatter(data.etbDate));
                    $("[name='tp_tel']").val(data.tel);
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
        foundation = $("#directly_etbDate").val();
        tel = $("#directly_tel").val();
        if(name==''){
            alert('기업명을 입력해주세요.');
            $("#directly_korentrnm").focus();
            return false;
        }
        if(companyNumber==''){
            alert('사업자등록번호를 입력해주세요.');
            $("#directly_bizno").focus();
            return false;
        }
        if(ceo==''){
            alert('대표자명을 입력해주세요.');
            $("#directly_korreprnm").focus();
            return false;
        }
        if(industry==''){
            alert('업종을 입력해주세요.');
            $("#directly_korIdscdnm").focus();
            return false;
        }
        if(foundation==''){
            alert('설립일을 입력해주세요.');
            $("#directly_etbDate").focus();
            return false;
        }
        if(tel==''){
            alert('전화번호를 입력해주세요.');
            $("#directly_tel").focus();
            return false;
        }

        $("[name='tp_name']").val(name);
        $("[name='tp_companyNumber']").val(companyNumber);
        $("[name='tp_ceo']").val(ceo);
        $("[name='tp_industry']").val(industry);
        $("[name='tp_foundation']").val(foundation);
        $("[name='tp_tel']").val(tel);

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

    var file = document.querySelector('#tp_thumbnail');

    file.onchange = function () {
        var fileList = file.files ;
        // 읽기
        var reader = new FileReader();
        reader.readAsDataURL(fileList[0]);

        //로드 한 후
        reader.onload = function  () {
            document.querySelector('#file1').src =  reader.result;
            $('#file1_area').show();
        };

    };

    var file2 = document.querySelector('#tp_logo');

    file2.onchange = function () {
        var fileList2 = file2.files ;
        // 읽기
        var reader2 = new FileReader();
        reader2.readAsDataURL(fileList2[0]);

        //로드 한 후
        reader2.onload = function  () {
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
	$('#formSubmit1').keypress(function(e){
		if(e.keyCode==13){
			e.preventDefault();
			return;
		}
	});

    $('.btn.medium.light').click(function(){
        let $target = $('input[name="tp_field[]"]:checked');
        if($target.length >= 2){
            
            $($target).eq(1).prop('checked',false);
        }
    })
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
    $('#btn-userDelete').click(function(e){
        e.preventDefault();
        alert('별도로 문의해주세요.');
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
        $validation1= true;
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
                // alert('인증을 완료해주세요.');
                // return false;
            // }
            let pw = $('input[name="tm_password"]').val(); //비밀번호
            let pw2 = $('input[name="tm_password_confirm"]').val(); // 확인 비밀번호
            agree = $('#rules_s2:checked').val();
            if(pw == "" && pw2 == ""){
                pw_passed = true;
            }else{
                pw_passed = fn_pw_check();
            }
            if(pw_passed){
                let $target = $('input[name="tm_name"]').val();
                var form = $('#formSubmit1')[0];
                var data = new FormData(form);
                data.append('seq',<?=$tm_seq?>);
                data.append('tp_seq',<?=$data['tp_seq']?>);
                data.append('phone_check',phone_check);
                if(agree){
                    data.append('agree','Y');
                }else{
                    data.append('agree','N');
                }
                data.append('type',"파트너전체수정");
                fn_ajax("/collab/member/proc/proc_modify", data);
            }
        }
    });
    $('#btn-submit2').click(function(e){
        e.preventDefault();
        // $('#formSubmit2 .input-text').each(function(i,e){
        //     let $title = $(e).attr('title');
        //     if(!$(e).hasClass('notvali')){
        //         if($(e).val()==""){
        //             $validation1=false;
        //             alert($title+' 입력해주세요.');
        //             $(e).focus();
        //             return false;
        //         }else{
        //             $validation1=true;
        //         }
        //     }
        // });
        // if(!$validation1){
        //     return false;
        // }

        var form = $('#formSubmit2')[0];
        var data = new FormData(form);
        data.append('seq',<?=$tm_seq?>);
        data.append('tp_seq',<?=$data['tp_seq']?>);
        data.append('type',"파트너분야수정");
        fn_ajax("/collab/member/proc/proc_modify", data);
    })

    $('#btn_preview').click(function(e){
        e.preventDefault();

        var form = $('#formSubmit2')[0];
        var data = new FormData(form);
        data.append('seq',<?=$tm_seq?>);
        data.append('tp_seq',<?=$data['tp_seq']?>);
        data.append('type',"파트너분야수정");
        $.ajax({
            url: '/collab/member/proc/proc_modify_temp',
            type: "post",
            data: data,
            dataType: "json",
            contentType: false,
            processData: false,
            async: false,
            success: function (result) {
                window.open('/collab/partner/partner_view_temp?seq='+result.seq);
            },
            error: function (xhr, errorName, error) {
                alert("에러입니다." + xhr.statusText);
            },
        });
    })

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


	/* 220615 추가 */
	function titleChange(){
		const tabsElem = document.querySelectorAll('.container.my-page.modify > .tabs li');
		const changeH2 = document.querySelector('.container.my-page.modify .header-wrap > h2.h2');
		for(let i = 0; i < tabsElem.length; i++){
			tabsElem[i].onclick = function(){
				if(i == 0){
					changeH2.innerText = "파트너 개인 정보 수정";
				}else if(i == 1){
					changeH2.innerText = "파트너 정보 수정";
				}
			}
		}
	}
	titleChange();
	/* // 220615 추가 */

</script>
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
                    관련 법령에 따라 아래의 종류에 해당하는 기록이 있는 경우, 회원정보 및 관련 기록을 정해진 기간 동안 보관하며, 보관 기간 내에는 동일한 아이디 및 이메일로 재가입이
                    불가능 합니다. 이후 보관기간이 종료되었을 시 회원 정보 및 관련 기록은 지체 없이 파기됩니다.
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
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>