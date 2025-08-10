<?php
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
//$partner_seq = $_REQUEST['partner_seq'];
//$portfolio_seq = $_REQUEST['portfolio_seq'];

@$tm_seq = $_SESSION['tm_seq'];
if(empty($tm_seq)){
     $url = urlencode($_SERVER['REQUEST_URI']);
     echo "<script>go_login('".$url."');</script>";
};


if($_SESSION['member_info']['tm_type'] == 'P'){
    page_move('/','클라이언트만 접근가능합니다.');
};

$partner_seq = $_REQUEST['partner_seq']; //todo 임시
$portfolio_seq = $_REQUEST['portfolio_seq']; //todo 임시
if(empty($partner_seq)){
    page_move('/','파트너를 선택해주세요');
}
$query = "select * from tbl_partner where tp_seq = {$partner_seq}";
$p_data = _MQ($query);
if(!empty($portfolio_seq)){
    $query = "select * from tbl_portfolio where tp_seq = {$portfolio_seq}";
    $po_data = _MQ($query);
}


$query="SELECT * FROM tbl_member WHERE tm_seq = '{$_SESSION['tm_seq']}' ";
$m_data = _MQ($query);

?>
<div id="container" class="container request custom">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
				<div class="category blind">MY PAGE</div>
                <h2 class="h2 aside">견적 요청 하기</h2>
               <!--  <div class="location">
                    <a href="javascript:void(0)" class="home"><i class="ico home" title="HOME"></i></a>
                    <a href="javascript:void(0)">견적 의뢰하기</a>
                    <span class="current">맞춤형 설치 사례</span>
                </div> -->

<!--				 <div class="notification">-->
<!--						<i class="ico notice_02"></i>-->
<!--						<span class="fc-red">--><?//=$p_data['tp_name']?><!--</span>에 <span class="fc-red">--><?//=$po_data['tp_title']?><!--</span> <br class="for-mo"> 포트폴리오를 참고로 견적을 요청 합니다.-->
<!--					</div>-->
		</div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <form class="form" id="view_form">
                    <fieldset class="fieldset">
						<!-- [D]  포트폴리오로 파트너에게 견적 요청하기 페이지에서 노출 -->
                        <?if(!empty($po_data)){?>
                            <input type="hidden" name="tq_pfseq" value="<?=$p_data['tp_seq']?>">
						<div class="contract-client">
							<div class="request-info-wrap">
								<div class="flex-between">
									<div class="info-area">
										<div class="img-area">
											<img src="<?=$p_data['tp_logo']?>" alt="">
										</div>
										<div class="request-data-list">
											<p class="client"><?=$p_data['tp_name']?></p>
											<span class="client-place"><?=$po_data['tp_title']?></span>
											<dl>
												<dt>업종</dt>
												<dd><?=$config['tp_business'][$po_data['tp_business']]?></dd>
											</dl>
											<dl>
												<dt>기술</dt>
												<dd><?=$config['tp_skill'][$po_data['tp_skill']]?></dd>
											</dl>
											<dl>
												<dt>고객사</dt>
												<dd><?=$po_data['tp_client']?></dd>
											</dl>
										</div>
									</div>
									<div class="info-area">
										<div class="img-wrap">
											<img src="<?=$po_data['tp_thumbnail']?>" alt=""
												class="img">
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- // [D]  포트폴리오로 파트너에게 견적 요청하기 페이지에서 노출 -->
	                    <?}else{?>
						<!-- [D] 파트너스 > 파트너에게 견적 요청하기 페이지에서 노출 -->
						<div class="contract-client">
							<div class="request-info-wrap">
								<div class="flex-between">
									<div class="info-area">
										<div class="img-area">
											<img src="<?=$p_data['tp_logo']?>" alt="">
										</div>
									</div>
									<div class="info-area">
										<div class="request-data-list">
											<p class="client"><?=$p_data['tp_name']?></p>
<!--											<span class="client-place">역삼 GS 타워 LF몰 스토어</span>-->
<!--											<dl>-->
<!--												<dt>업종</dt>-->
<!--												<dd>문화/공공</dd>-->
<!--											</dl>-->
<!--											<dl>-->
<!--												<dt>기술</dt>-->
<!--												<dd>투명OLED</dd>-->
<!--											</dl>-->
<!--											<dl>-->
<!--												<dt>고객사</dt>-->
<!--												<dd>LF 패션</dd>-->
<!--											</dl>-->
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- // [D] 파트너스 > 파트너에게 견적 요청하기 페이지에서 노출-->
                        <?}?>
                        <div class="estimate-info-wrap">
							<div class="estimate-check-wrap">
								<div class="item-list-wrap">
									<div class="field-wrap">
										<h3 class="h3">기본정보</h3>
										<div class="field-line">
											<div class="field">
												<span class="label">이름<em class="requisite">*</em></span>
												<div class="insert">
													<div class="input-wrap">
														<input type="text" title="이름을 입력해주세요." class="input-text medium input_check" name="tq_cl_name" value="<?=$m_data['tm_name']?>" readonly="">
													</div>
												</div>
											</div>
											<div class="field">
												<span class="label">이메일주소<em class="requisite">*</em></span>
												<div class="insert">
													<div class="input-wrap">
														<input type="text" title="이메일주소를 입력해주세요." class="input-text medium input_check" name="tq_cl_email" value="<?=$enc->decrypt($m_data['tm_email'])?>" readonly="">
													</div>
												</div>
											</div>
										</div>
										<div class="field-line">
											<div class="field">
												<span class="label">전화번호<em class="requisite">*</em></span>
												<div class="insert">
													<div class="input-wrap">
														<input type="tel" title="전화번호를 입력해주세요." class="input-text medium input_check" name="tq_cl_phone" value="<?=$enc->decrypt($m_data['tm_phone'])?>" readonly="">
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="field-wrap">
										<h3 class="h3">기업정보</h3>
										<div class="field">
											<div class="insert">
												<div class="select-group">
													<input type="radio" id="corporate" name="tq_request_type" data-highlightable="true"
														   data-show-container-if-checked=".additional" checked value="1">
													<label for="corporate" class="btn medium light">기업</label>
													<input type="radio" id="personal" name="tq_request_type"  value="2">
													<label for="personal" class="btn medium light">개인</label>
												</div>
											</div>
										</div>
										<div class="field-line additional">
											<div class="field">
												<span class="label">기업명<em class="requisite">*</em></span>
												<div class="insert">
													<div class="input-wrap">
														<input type="search" title="기업을 " class="input-text medium input_check caompany_pop" name="tq_ptn_cname" id="searchInput" placeholder="업체를 검색해 주세요">
														<button type="button" class="btn search"><i class="ico search"><span class="blind">search</span></i></button>
													</div>
												</div>
											</div>
											<div class="field">
												<span class="label">사업자등록번호<em class="requisite">*</em></span>
												<div class="insert">
													<div class="input-wrap">
														<input type="text" title="사업자등록번호를" class="input-text medium input_check " name="tq_ptn_business_number" placeholder="사업자등록번호를 입력해주세요.">
													</div>
												</div>
											</div>
										</div>
										<div class="field-line additional">
                                            <div class="field">
                                                <span class="label">대표자명<em class="requisite">*</em></span>
                                                <div class="insert">
                                                    <div class="input-wrap">
                                                        <input type="text" title="대표자명을" class="input-text medium input_check " name="tq_ptn_name" placeholder="대표자를 입력해주세요.">
                                                    </div>
                                                </div>
                                            </div>
											<div class="field">
												<span class="label">업종<em class="requisite">*</em></span>
												<!-- 220701 추가 -->
												<div class="insert">
													<div class="input-wrap">
														<input type="text" title="업종을" class="input-text medium input_check " name="tq_ptn_type1" placeholder="업종을 입력해주세요.">
													</div>
												</div>
												<!-- // 220701 추가 -->
												<!-- 220701 삭제 -->
												<!-- <div class="insert select-wrap">
													<select class="select medium input_check" title="업종 선택" name="tq_ptn_type1">
														<option>업종 선택</option>
														<?foreach($config['tp_business'] as $key => $val){?>
															<option value="<?=$val?>"><?=$val?></option>
														<?}?>
													</select>
												</div> -->
												<!-- // 220701 삭제 -->
											</div>

										</div>
									</div>
								</div>
								<div class="item-list-wrap">
									<div class="field-wrap">
										<h3 class="h3">문의정보</h3>
										<div class="field-line">
											<div class="field">
												<span class="label">예산</span>
												<div class="insert">
													<div class="input-wrap with-text">
														<input type="number" name="tq_price" class="input-text medium">
														<span class="text fc-grey">만원</span>
													</div>
												</div>
											</div>
											<div class="field">
												<span class="label">설치 주소/위치</span>
												<div class="insert">
													<input type="search" class="input-text medium" style="cursor: pointer" name="tq_address" id="inp_address" placeholder="지번, 도로명, 건물명을 입력해주세요.">
													<input type="search" class="input-text medium" name="tq_address_sub" id="searchInput" placeholder="상세 주소를 입력해주세요">
													<button type="button" class="btn search"><i class="ico search"><span class="blind">search</span></i></button>
												</div>
											</div>
										</div>
										<div class="field">
											<span class="label">문의업종</span>
											<div class="insert">
												<div class="select-group multiple">
													<input type="radio" id="business_t1" name="tq_type" value="기업" checked>
													<label for="business_t1" class="btn medium light">기업</label>
													<input type="radio" id="business_t2" name="tq_type" value="상업시설">
													<label for="business_t2" class="btn medium light">상업시설</label>
													<input type="radio" id="business_t3" name="tq_type" value="주거/숙박">
													<label for="business_t3" class="btn medium light">주거/숙박</label>
													<input type="radio" id="business_t4" name="tq_type" value="병원">
													<label for="business_t4" class="btn medium light">병원</label>
													<input type="radio" id="business_t5" name="tq_type" value="문화/공공">
													<label for="business_t5" class="btn medium light">문화/공공</label>
													<input type="radio" id="business_t6" name="tq_type" value="교육</">
													<label for="business_t6" class="btn medium light">교육</label>
													<input type="radio" id="business_t7" name="tq_type" value="교통">
													<label for="business_t7" class="btn medium light">교통</label>
													<input type="radio" id="business_t8" name="tq_type" value="기타">
													<label for="business_t8" class="btn medium light">기타</label>
												</div>
												<input type="text" class="input-text medium etc" name="tq_type_etc" placeholder="직접 입력해주세요.">
											</div>
										</div>
										<div class="field-line">
											<div class="field">
												<span class="label">구매 형태</span>
												<div class="insert">
													<div class="select-group">
														<input type="radio" id="purchase" name="tq_order_type" checked value="1">
														<label for="purchase" class="btn medium light">구매</label>
														<input type="radio" id="rental" name="tq_order_type" value="2">
														<label for="rental" class="btn medium light">렌탈</label>
													</div>
												</div>
											</div>
											<div class="field">
												<span class="label">견적희망일</span>
												<div class="insert">
													<div class="input-wrap">
														<input type="text" title="견적희망일를" class="input-text medium date " name="tq_cl_date" id="tq_cl_date"  placeholder="견적희망일을 입력해주세요.">
													</div>
												</div>
											</div>
											<div class="field">
												<span class="label">설치희망일</span>
												<div class="insert">
													<div class="input-wrap">
														<input type="text" class="input-text medium date"  name="tq_date" id="tq_date" placeholder="설치희망일을 입력해주세요.">
													</div>
												</div>
											</div>
										</div>
										<div class="field">
											<span class="label">문의 내용</span>
											<div class="insert">
												<textarea class="textarea " title="문의내용을" name="tq_content" placeholder="300자 이내로 입력해주세요." maxlength="300"></textarea>
											</div>
										</div>
										<div class="field">
											<span class="label">파일첨부</span>
											<div class="insert">
												<div class="file-wrap">
													<div class="file-upload">
														<div class="file-input">
															<button type="button" class="btn medium dark">파일찾기</button>
															<input type="file" name="tq_file1" class="file-hidden"
																   onchange="javascript: document.getElementById('fileName').value = this.value">
														</div>
														<input type="text" id="fileName" class="file-text" readonly="" placeholder="10MB 이하의 JPG,PNG,PDF,ZIP 파일 업로드가 가능합니다.">
													</div>
													<div class="file-upload">
														<div class="file-input">
															<button type="button" class="btn medium dark">파일찾기</button>
															<input type="file" name="tq_file2" class="file-hidden"
																   onchange="javascript: document.getElementById('fileName2').value = this.value">
														</div>
														<input type="text" id="fileName2" class="file-text" readonly="" placeholder="10MB 이하의 JPG,PNG,PDF,ZIP 파일 업로드가 가능합니다.">
													</div>
												</div>
											</div>
										</div>
										<div class="field inquiry-check-field">
											   <div class="check-area">
												<div class="asset">
													<input type="checkbox" class="checkbox" name="tq_agree1" id="cb2" value="1"><label for="cb2"><span class="fc-red">(필수)</span> <a href="#popupMemberWithdraw" class="underline btn open-pop" style="-webkit-text-stroke:#000; vertical-align: baseline;">개인정보 수집 및 이용</a>에
														동의</label>
												</div>
												<div class="asset">
													<input type="checkbox" class="checkbox" name="tq_agree2" id="cb3" value="1" ><label for="cb3"><span class="fc-red">(필수)</span> <a href="#popupMemberWithdraw2" class="underline btn open-pop" style="-webkit-text-stroke:#000; vertical-align: baseline;">개인정보 제3자 제공</a>에 동의</label>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
                        </div>
                        <div class="btn-area ta-c">
							<a href="javascript:void(0);" onclick="history.back();" class="btn large normal">나중에 하기</a> <!-- [D] RE: 추가 -->
                            <button class="btn large dark" id="btn_save" type="button">견적 요청</button>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->

<!-- 220707 개인정보 팝업 -->
<div id="popupMemberWithdraw" class="overlay member-withdraw-popup policy">
		<div class="popup">
			<div class="popup-header">
				<h3 class="h3">개인정보 수집•이용 동의서</h3>
				<button type="button" class="btn-close" title="팝업 닫기"><i class="ico close"></i></button>
			</div>
			<div class="popup-body">
				<div class="primary-wrap">
					<div class="policy-body">
						<p class="intro-title">
							‘wedisplay.solutions'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 하이디플 업무 수행에 필요한 범위 내에서 귀하의 개인정보를 수집•이용하는데 동의를 받고자 합니다.
						</p>
						<div class="text-wrap">
							<h3>1. 개인정보의 수집•이용에 대한 동의 </h3>
							<ol class="text">
								<li>
									<p class="text list">
										수집하는 개인정보 항목
										<br>
										하이디플는 아래와 같은 개인정보를 수집하고 있습니다.
									</p>
									<dl>
										<dt class="title">[필수항목]</dt>
										<dd class="text">- 이름, 휴대전화번호, 이메일, 기업명, 사업자번호, 대표자명, 업종</dd>
									</dl>
									<dl>
										<dt class="title">[선택항목]</dt>
										<dd class="text">- 설치장소 주소</dd>
									</dl>
									<div class="notice-wrap">
										<p class="text">※필수항목은 개인정보 처리를 위한 최소한의 항목입니다.</p>
									</div>
								</li>
								<li>
									<p class="text list">
										개인정보의 수집•이용 목적
										<br>하이디플는 다음과 같은 목적을 위하여 개인정보를 수집하고 있습니다.
									</p>
									<ul>
										<li>- 견적 문의 서비스 제공 </li>
									</ul>
								</li>
								<li>
									<p class="text list">
										수집 개인정보의 보유 및 이용기간
										<br>
										하이디플는 개인정보 수집•이용 목적이 달성된 후에는 해당 정보를 지체 없이 파기합니다.<br>
										단, 관련 법률의 규정 및 내부방침에 의해 일정기간 보유해야 할 필요가 있을 경우 다음과 같이 보유합니다.
									</p>
									<dl>
										<dt class="title">[재화 또는 서비스 제공]</dt>
										<dd>- 보유 사항 : 수집항목</dd>
										<dd>- 보유 이유 : 거래 관계 확인</dd>
										<dd>- 관련 법령 : 전자상거래법 제 6조</dd>
										<dd class="impor-wrap">
											- 보유 기간 :
											<ul>
												<li class="impor-title">1)소비자의 불만 또는 분쟁처리에 관한 기록 : 3년</li>
												<li class="impor-title">2)계약 또는 청약철회 등에 관한 기록 : 5년</li>
											</ul>
										</dd>
									</dl>
								</li>
								<li>
									<p class="text list">
										개인정보 수집 동의 거부 권리 및 불이익 사항
										<br> 정보주체는 개인정보 수집에 대한 동의를 거부할 권리가 있습니다.
										단, 미동의 시 고객이 요청하신 문의사항 답변이 제한될 수 있습니다.
									</p>
								</li>
							</ol>
							<p class="text">
								또한 위 동의 사항은 홈페이지 메인 하단 ‘개인정보처리방침’을 통해 언제든지 확인할 수 있습니다.
							</p>
						</div><!-- text-wrap -->
					</div>
				</div>

			</div>
			<div class="btn-area between">
				<button class="btn dark large cancel" style="flex:1">확인</button>
			</div>
		</div>
	</div>
	<!-- // 220707 개인정보 팝업 -->

	<!-- 220727 제3자 제공 팝업 -->
	<div id="popupMemberWithdraw2" class="overlay member-withdraw-popup2 policy">
		<div class="popup">
			<div class="popup-header">
				<h3 class="h3">개인정보 제3자 제공에 대한 동의</h3>
				<button type="button" class="btn-close" title="팝업 닫기"><i class="ico close"></i></button>
			</div>
			<div class="popup-body">
				<div class="primary-wrap">
					<div class="policy-body">
						<p class="intro-title">
							‘wedisplay.solutions'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 하이디플 업무 수행에 필요한 범위 내에서 귀하의 개인정보를 수집•이용하는데 동의를 받고자 합니다.
						</p>
						<div class="text-wrap">
							<ol class="text">
								<li>
									<p class="text list">
										개인정보 제3자 제공에 대한 사항
										<br>
										하이디플는 정보주체의 개인정보를 '개인정보의 수집•이용 목적’에서 고지한 범위 내에서 제3자에게 제공하며, 동 범위를 초과하여 제공하지 않습니다. 다만, 아래의 경우에는 예외로 합니다.
									</p>
									<ul>
										<li>- 정보주체로부터 사전에 개인정보를 목적 외의 용도로 제공하는 것에 대한 동의를 받은 경우 </li>
										<li>- 법률의 규정에 의거하거나, 수사 목적으로 법률에서 정해진 절차와 방법에 따라 수사기관의 요구가 있는 경우</li>
										<li>- 정보주체 또는 그 법정대리인이 의사표시를 할 수 없는 상태에 있거나 주소불명 등으로 사전 동의를 받을 수 없는 경우로서 명백히 정보주체 또는 제3자의 급박한 생명, 신체, 재산의 이익을 위하여 필요하다고 인정되는 경우 </li>
										<li>- 통계작성 및 학술연구 등의 목적을 위하여 필요한 경우로서 특정 개인을 알아볼 수 없는 형태로 개인정보를 제공하는 경우</li>
									</ul>
									<div class="notice-wrap">
										<p>위 사항을 제외한 하이디플의 개인정보 제3자 제공 기관은 다음과 같습니다.</p>
										<p>※ 개인정보 제3자 제공은 신청자 또는 해당자에 한하여 처리됩니다.</p>
									</div>
								</li>
								<li>
									<div class="data-table">
										<ul class="tbody">
											<li>
												<p class="title">제공 <br class="for-mo"> 받는 자</p>
												<p class="text"><span class="impor-title">인텔리안시스템즈, 이로즈, 아바비젼, SQISOFT, 오리온디스플레이, 엠디에스코리아, 이제이정보시스템, 라인어스, 엘리비젼, 바이널아이, 성흥티에스, 디스플레이앤라이프, 키오스크코리아, 에이번, 현선디스플레이, 디지털서울오에이, 이지위드, GPO, 제이솔루션, 키노톤코리아, 다올씨앤씨, 디벨로퍼그룹, OICKOREA, 시스메이트, 에이스뷰테크, 사운드그래프, 도브투래빗</span> </p>
											</li>
											<li>
												<p class="title">제공 <br class="for-mo"> 목적</p>
												<p class="text"><span class="impor-title">디스플레이 솔루션 견적 상담</span> </p>
											</li>
											<li>
												<p class="title">제공 <br class="for-mo"> 항목</p>
												<p class="text">이름, 휴대전화번호, 이메일, 기업명, 사업자등록번호, 대표자명, 업종, 설치 주소</p>
											</li>
											<li>
												<p class="title">보유 및 <br class="for-mo"> 이용기간</p>
												<p class="text"><span class="impor-title">서비스 이용 시까지. 단, 관계법령에서 일정 기간 동안 정보보관 의무를 부과하는 경우 해당 기간 동안 보유</span></p>
											</li>
										</ul>
									</div>
									<!-- <table class="data-table">
										<colgroup>
											<col width="25%">
											<col width="25%">
											<col width="25%">
											<col width="25%">
										</colgroup>
										<thead>
											<tr>
												<th scope="col">제공 <br class="for-mo"> 받는 자</th>
												<th scope="col">제공 <br class="for-mo"> 목적</th>
												<th scope="col">제공 <br class="for-mo"> 항목</th>
												<th scope="col">보유 및 <br class="for-mo"> 이용기간</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td><p class="impor-title">인텔리안 시스템즈, 이로즈, 아바비젼, SQISOFT, 오리온 디스플레이, 엠디에스코리아, 이제이정보시스템, 라인어스, 엘리비젼, 바이널아이, 성흥TS, DAL, 키오스크코리아, 에이번, 현선디스플레이, DSOA, 이지위드 </p></td>
												<td><p class="impor-title">디스플레이 솔루션 견적 상담 </p></td>
												<td>이름, 휴대전화번호, 이메일, 기업명, 사업자등록번호, 대표자명, 업종, 설치 주소 </td>
												<td><p class="impor-title">서비스 이용 시까지. 단, 관계법령에서 일정 기간 동안 정보보관 의무를 부과하는 경우 해당 기간 동안 보유 </p></td>
											</tr>
										</tbody>
									</table> -->
								</li>
								<li>
									<p class="text list">
										개인정보 제3자 제공에 대한 동의 거부 권리 및 불이익 사항
										<br> 정보주체는 제3자 제공에 대한 동의를 거부할 권리가 있습니다.
										단, 미동의 시 견적 문의 서비스 제공이 제한될 수 있습니다.
									</p>
								</li>
							</ol>
							<p class="text">
								또한 위 동의사항은 홈페이지 메인 하단  ‘개인정보처리방침’을 통해 언제든지 위 사항을 확인할 수 있습니다.
							</p>
						</div><!-- text-wrap -->
					</div>
				</div>

			</div>
			<div class="btn-area between">
				<button class="btn dark large cancel" style="flex:1">확인</button>
			</div>
		</div>
	</div>
	<!-- // 220727 제3자 제공 팝업 -->

<div id="popSearchCompany" class="overlay pop-search-company ">
    <div class="bg-pop"></div>
    <div class="popup max-1088">
        <div class="popup-header">
            <h2 class="h2">기업정보 조회</h2>
            <button type="button" class="btn-close"><span class="blind">팝업 닫기</span></button>
        </div>
        <div class="popup-body write-form">
            <form class="form" autocomplete="off">
                <fieldset class="fieldset">
                    <h3 class="h3 ta-l">정보 입력</h3>
                    <div class="field">
                        <div class="label">항목 선택</div>
                        <div class="insert multiple">
                            <div class="check-wrap">
                                <input type="radio" class="checkbox" name="cb" id="cb1" value="1" checked><label for="cb1">상호/법인명</label>
                            </div>
                            <div class="check-wrap">
                                <input type="radio" class="checkbox" name="cb" id="cb4" value="2" ><label for="cb4">사업자번호</label>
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
<style>
    .hasDatepicker {
        position: relative;
        z-index: 9999;
    }
</style>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script src="/@resource/js/lib/jquery-ui.js"></script>
<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
<script>

    datePicker_limit();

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

    $("[name='cb']").change(function(){
        if($(this).val()==1){
            $('#change_title').text('상호/법인명');
            $('#change_kwd').attr('placeholder','상호/법인명을 입력해 주세요.');
        }else{
            $('#change_title').text('사업자주소');
            $('#change_kwd').attr('placeholder','사업자주소를 입력해 주세요.');
        }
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
                    $("[name='tq_ptn_cname']").val(data.korentrnm);
                    $("[name='tq_ptn_business_number']").val(data.bizno);
                    $("[name='tq_ptn_name']").val(data.korreprnm);
                    $("[name='tq_ptn_type1']").val(data.korIdscdnm);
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

        $("[name='tq_ptn_cname']").val(name);
        $("[name='tq_ptn_business_number']").val(companyNumber);
        $("[name='tq_ptn_name']").val(ceo);
        $("[name='tq_ptn_type1']").val(industry);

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



    var partner_seq = '<?=$partner_seq?>';
    var portfolio_seq = '<?=$portfolio_seq?>';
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

    $('#btn_save').click(function(){
        if(fn_input_check()) {
            if($('[name="tq_agree1"]:checked').val() != 1){
                alert('개인정보 수집 및 이용에 동의해주세요.');
                return false;
            }

            if($('[name="tq_agree2"]:checked').val() != 1){
                alert('개인정보 제3자 제공에 동의해주세요.');
                return false;
            }
            var form = $('#view_form')[0];
            var data = new FormData(form);
            data.append('partner_seq', partner_seq);
            data.append('portfolio_seq', portfolio_seq);
            fn_ajax("/collab/quotation/proc/proc_quotation_request", data);
        }
    })
    function fn_callBack(data){
        alert(data.msg);
        if(data.code){
            location.href='/collab/quotation/quotation_list';
        }
    }

</script>