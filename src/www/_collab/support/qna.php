<?php
$og_title = '문의하기';
$site_title = '문의하기';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
$query="SELECT * FROM tbl_member WHERE tm_seq = '{$_SESSION['tm_seq']}' ";
$m_data = _MQ($query);
?>
<div id="container" class="container customer inquiry">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
				<h2 class="category blind">고객센터</h2>
                <h2 class="h2 aside">문의하기</h2>
                <div class="location">
                    <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                    <a href="/collab/support/faq">고객센터</a>
                    <span class="current">문의하기</span>
                </div>
            </div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <form class="form" id="view_form">
					<!-- 220615
						[D] qna 확인 필요
						폴더 faq > qna와 동일 한지
						form 테스트 시 잘못된 접근 alert 나타남
						input hidden, name = value 값이 달라 확인 필요.
					 -->
                    <input type="hidden" name="tq_mnum" value="<?=$_SESSION['tm_seq']?>">
<!--                    <input type="hidden" name="tq_name" value="--><?//=$m_data['tm_name']?><!--">-->
<!--                    <input type="hidden" name="tq_phone" value="--><?//=$enc->decrypt($m_data['tm_phone'])?><!--" >-->
<!--                    <input type="hidden" name="tq_email" value="--><?//=$enc->decrypt($m_data['tm_email'])?><!--" >-->
                    <fieldset class="fieldset">
					<div class="field-wrap">
                            <h3 class="h3">기본 정보 입력</h3>
                            <div class="field">
                                <span class="label">이름<em class="requisite">*</em></span>
                                <div class="insert">
                                    <input type="text" class="input-text medium" title="이름을" id="" name="tq_name" value="<?=$m_data['tm_name']?>"
                                        placeholder="이름을 입력해주세요.">
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">휴대폰 번호<em class="requisite">*</em></span>
                                <div class="insert">
                                    <input type="text" class="input-text medium" title="휴대폰 번호를" name="tq_phone" id="" maxlength="13" value="<?=$enc->decrypt($m_data['tm_phone'])?>"
                                        placeholder="'-'없이 숫자만 입력해주세요.">
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">이메일<em class="requisite">*</em></span>
                                <div class="insert">
                                    <input type="email" class="input-text medium" title="이메일을" name="tq_email" id="" value="<?=$enc->decrypt($m_data['tm_email'])?>"
                                        placeholder="이메일 주소를 입력해주세요.">
                                </div>
                            </div>
                        </div>
                        <div class="field-wrap">
                            <h3 class="h3">상세 항목 입력</h3>
                            <div class="field">
                                <span class="label">문의 유형</span>
                                <div class="insert">
                                    <select class="select small" name="tq_type" style="width:100%;">
                                        <option value="1">홈페이지 이용 ​</option>
                                        <option value="2">견적 문의 관련</option>
                                        <option value="3">파트너 등록 관련​</option>
                                        <option value="4">기타</option>
                                    </select>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">문의 내용</span>
                                <div class="insert">
                                    <textarea class="textarea input-text" name="tq_content" title="문의 내용을"
                                        placeholder="300자 이내로 입력해주세요."></textarea>
                                </div>
                            </div>
							<div class="field inquiry-check-field">
<!--                                <div class="all-check-area">-->
<!--                                    <input type="checkbox" class="checkbox" name="cb" id="cb1"><label for="cb1">전체 동의</label>-->
<!--                                </div>-->
                                <div class="check-area">
                                <div class="asset">
                                    <p>※ 문의하신 내용은 빠른 시일 내에 기입된 이메일을 통해 안내해 드리겠습니다.</p>
                                </div>
                                </div>
                                <div class="check-area">
                                    <div class="asset">
                                        <input type="checkbox" class="checkbox" name="agree1" id="cb2" value="1"><label for="cb2"><span class="fc-red">(필수)</span> <a href="#popupMemberWithdraw" class="underline btn open-pop" style="-webkit-text-stroke:#000; vertical-align: baseline;">개인정보 수집 및 이용</a>에
                                            동의</label>
                                    </div>
                                    <div class="asset">
                                        <input type="checkbox" class="checkbox" name="agree2" id="cb3" value="1" ><label for="cb3"><span class="fc-red">(선택)</span> <a href="#popupMemberWithdraw2" class="underline btn open-pop" style="-webkit-text-stroke:#000; vertical-align: baseline;">개인정보 제3자 제공동의</a> – 고객 문의 상담</label>
                                        <p class="text">※ 미 동의시 공식 파트너사를 통한 상담이 제한될 수 있습니다.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="btn-area ta-c">
                            <button id="btn-submit" class="btn large dark">문의하기</button>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->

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
											<dd>- 이름, 휴대전화번호, 이메일 </dd>
										</dl>
										<div class="notice-wrap">
											<p class="text">※필수항목은 개인정보 처리를 위한 최소한의 항목입니다. </p>
										</div>
									</li>
									<li>
										<p class="text list">
											개인정보의 수집•이용 목적
											<br> 하이디플는 다음과 같은 목적을 위하여 개인정보를 수집하고 있습니다.
										</p>
										<ul>
											<li>
												- 문의 사항 처리(홈페이지 이용, 견적 문의 관련, 파트너 등록 관련, 기타)
											</li>
										</ul>
									</li>
									<li>
										<p class="text list">
											수집 개인정보의 보유 및 이용기간
											<br>
											하이디플는 개인정보 수집•이용 목적이 달성된 후에는 해당 정보를 지체 없이 파기합니다. <br>
											단, 관련 법률의 규정 및 내부방침에 의해 일정기간 보유해야 할 필요가 있을 경우 다음과 같이 보유합니다.
										</p>
										<dl>
											<dt class="title">[문의 사항 처리]</dt>
											<dd>- 보유 사항 : 수집항목</dd>
											<dd>- 보유 이유 : 내부방침</dd>
											<dd>- 보유 기간 : <span class="impor-title">문의 사항 접수 후 1년</span></dd>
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
									하이디플는 위 동의 받은 사항이 변경되는 경우, 공지 또는 재동의 받도록 하겠습니다. <br>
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


<div id="popupMemberWithdraw2" class="overlay member-withdraw-popup policy">
    <!-- <div class="popup">
        <div class="popup-header">
            <h3 class="h3">개인정보 제3자 제공에 대한 동의</h3>
            <button type="button" class="btn-close" title="팝업 닫기"><i class="ico close"></i></button>
        </div>
        <div class="popup-body">
            <div class="primary-wrap">
                <p>
                    개인정보 제3자 제공에 대한 사항<br><br>
                    파라솔은 정보주체의 개인정보를 '개인정보의 수집•이용 목적’에서 고지한 범위 내에서 제3자에게 제공하며, 동 범위를 초과하여 제공하지 않습니다. 다만, 아래의 경우에는 예외로
                    합니다.<br><br>

                    - 정보주체로부터 사전에 개인정보를 목적 외의 용도로 제공하는 것에 대한 동의를 받은 경우 <br>
                    - 법률의 규정에 의거하거나, 수사 목적으로 법률에서 정해진 절차와 방법에 따라 수사기관의
                    요구가 있는 경우<br>
                    - 정보주체 또는 그 법정대리인이 의사표시를 할 수 없는 상태에 있거나 주소불명 등으로 사전 동의를 받을
                    수 없는 경우로서 명백히 정보주체 또는 제3자의 급박한 생명, 신체, 재산의 이익을 위하여 필요하다고
                    인정되는 경우<br>
                    - 통계작성 및 학술연구 등의 목적을 위하여 필요한 경우로서 특정 개인을 알아볼 수 없는 형태로 개인정보를
                    제공하는 경우<br><br>

                    위 사항을 제외한 파라솔의 개인정보 제3자 제공 기관은 다음과 같습니다.<br>
                    ※ 개인정보 제3자 제공은 신청자 또는 해당자에 한하여 처리됩니다.<br><br>

                    <a style="color: blue" href="/collab/member/privacy2" target="_blank">개인정보 제3자 제공 현황 자세히
                        보기</a><br><br>


                    개인정보 제3자 제공에 대한 동의 거부 권리 및 불이익 사항<br>
                    정보주체는 제3자 제공에 대한 동의를 거부할 권리가 있습니다<br>
                    단, 미동의 시 견적의뢰, 제화 또는 서비스 제공이 제한될 수 있습니다.<br><br>

                    파라솔은 위 동의 받은 사항이 변경되는 경우, 공지 또는 재동의 받도록 하겠습니다. <br>
                    또한 위 동의사항은 홈페이지 메인 하단 ‘개인정보처리방침’을 통해 언제든지 위 사항을 확인할 수 있습니다.<br><br>
                </p>
            </div>
        </div>
        <div class="btn-area between">
            <button class="btn dark large cancel" style="flex:1">확인</button>
        </div>
    </div> -->
    <div class="popup">
        <div class="popup-header">
            <h3 class="h3">개인정보 제3자 제공에 대한 동의</h3>
            <button type="button" class="btn-close" title="팝업 닫기"><i class="ico close"></i></button>
        </div>
        <div class="popup-body">
            <div class="primary-wrap">
                <div class="policy-body">
                    <p class="intro-title">
                        ‘wedisplay.solutions'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 문의하신 내용에 대한 자세한 답변을 위해 귀하의 개인정보를 수집•이용하는데 동의를 받고자 합니다.
                    </p>
                    <div class="text-wrap">
                        <h3>동의하지 않는 경우 하이디플 공식 파트너와 견적 관련 상담이 제한되며, 상담을 원할 시 ‘파트너에게 견적 문의하기 ‘기능을 활용해 주셔야 합니다.
                        </h3>
                        <ol class="text">
                            <li>1. 개인정보를 제공 받는자 : 인텔리안시스템즈, 이로즈, 아바비젼, SQISOFT, 오리온디스플레이, 엠디에스코리아, 이제이정보시스템, 라인어스, 엘리비젼, 바이널아이, 성흥티에스, 디스플레이앤라이프, 키오스크코리아, 에이번, 현선디스플레이, 디지털서울오에이, 이지위드, GPO, 제이솔루션, 키노톤코리아, 다올씨앤씨, 디벨로퍼그룹, OICKOREA, 시스메이트, 에이스뷰테크, 사운드그래프, 도브투래빗
                            </li>
                            <li>2. 개인정보를 제공 받는 자의 개인정보 이용 목적 : 견적 상담 및 문의 사항 대응
                            </li>
                            <li>3. 제공하려는 개인정보의 항목 : 이름, 휴대전화번호, 이메일주소
                            </li>
                            <li>4. 개인정보를 제공 받는 자의 개인정보 보유 및 이용기간 : 개인정보 이용 목적 달성 시(서비스 이용 시)까지. 단, 관계법령에서 일정 기간 동안 정보보관 의무를 부과하는 경우 해당 기간 동안 보유</li>
                        </ol>
                    </div><!-- text-wrap -->
                </div>
            </div>

        </div>
        <div class="btn-area between">
            <button class="btn dark large cancel" style="flex:1">확인</button>
        </div>
    </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>

    $('[name="tq_phone"]').keydown(function(event) {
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
    // nav
nav.current(5,2);


	let validation = true;

	$(document).on('click', '#btn-submit', function(e) {
		e.preventDefault();
        if($('[name="agree1"]:checked').val() != 1){
            alert('개인정보 수집 및 이용에 동의해주세요.');
            return false;
        }

        // if($('[name="agree2"]:checked').val() != 1){
        //     alert('개인정보 제3자 제공에 동의해주세요.');
        //     return false;
        // }

		fn_inputCheck()

		if (validation) {
			var email = $("input[name='tq_email']").val();
			if (!email_check(email)) {
				alert("이메일 형식에 맞게 입력해주세요");
				validation = false;
				$("input[name='tq_email']").focus();
				return false;
			}
				var form = $('#view_form')[0];
				var data = new FormData(form);
				fn_ajax("/collab/support/proc/proc_qna", data);

		};
	});

	function fn_callBack(data) {
		if (data.code) {
			alert(data.msg);
            <?if (!empty($m_data)) {?>
            location.href='/collab/member/my_qna_list';
			<?}else{?>
            location.href='/';
            <?}?>
		} else {
			alert(data.msg);
		}
	}
</script>