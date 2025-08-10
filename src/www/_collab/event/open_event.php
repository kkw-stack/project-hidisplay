<?

$og_title = '하이디플 오픈 기념 EVENT';
?>
<?$site_title = '하이디플 오픈 기념 EVENT'; ?>
<?$og_image = '/data/event/thumbnail_20220914084435.jpg'; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; 
if(!jhDebug()){
//    page_move("/","이벤트가 종료 되었습니다.");
}
?>
    <div id="container" class="container launch evnet">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
                    <div class="category blind">이벤트</div>
                </div>
            </div>
            <div class="content-primary">
                <div class="section visual">
                    <div class="primary-wrap">
                        <div class="img-wrap ta-c">
                            <picture>
                                <source media="(max-width: 768px)" srcset="/@resource/images/event/title01_mo.png">
                                <source media="(min-width: 769px)" srcset="/@resource/images/event/title01.png">
                                <img src="/@resource/images/event/title01.png" alt="" class="img title">
                            </picture>
                            <picture>
                                <source media="(max-width: 768px)" srcset="/@resource/images/event/visual_mo.png">
                                <source media="(min-width: 769px)" srcset="/@resource/images/event/visual.png">
                                <img src="/@resource/images/event/visual.png" alt="" class="img coffee">
                            </picture>
                        </div>
                    </div>
                    <div class="for-mo"><img src="/@resource/images/event/bg01_mo.jpg" alt=""></div>
                </div>
                <div class="section participate">
                    <div class="primary-wrap">
                        <div class="img-wrap ta-c">
                            <picture>
                                <source media="(max-width: 768px)" srcset="/@resource/images/event/participate_mo.png">
                                <source media="(min-width: 769px)" srcset="/@resource/images/event/participate.png">
                                <img src="/@resource/images/event/participate.png" alt="" class="img">
                            </picture>
                        </div>
                    </div>
                    <div class="for-mo"><img src="/@resource/images/event/bg02_mo.jpg" alt=""></div>
                </div>
                <div class="section content">
                    <div class="primary-wrap">
                        <div class="img-wrap ta-c">
                            <picture>
                                <source media="(max-width: 768px)" srcset="/@resource/images/event/title02_mo.png">
                                <source media="(min-width: 769px)" srcset="/@resource/images/event/title02.png">
                                <img src="/@resource/images/event/title02.png" alt="" class="img title">
                            </picture>
                            <picture>
                                <source media="(max-width: 768px)" srcset="/@resource/images/event/contents_mo.png">
                                <source media="(min-width: 769px)" srcset="/@resource/images/event/contents.png">
                                <img src="/@resource/images/event/contents.png" alt="" class="img content">
                            </picture>
                        </div>
                    </div>
                    <div class="for-mo"><img src="/@resource/images/event/bg03_mo.jpg" alt=""></div>
                </div>
                <div class="section quiz">
                    <div class="primary-wrap">
                        <div class="video-wrap">
                            <div class="video-title">
                                <picture>
                                    <source media="(max-width: 768px)" srcset="/@resource/images/event/quiz01_mo.png">
                                    <source media="(min-width: 769px)" srcset="/@resource/images/event/quiz01.png">
                                    <img src="/@resource/images/event/quiz01.png" alt="" class="img content">
                                </picture>
                                <img src="/@resource/images/event/pt01.png" alt="" class="position-img pos-img01">
                            </div>
                            <div class="data-wrap">
                                <video muted >
                                    <source src="/@resource/images/main/220914_info.mp4">
                                </video>
                                <div class="util-wrap">
                                    <div class="ta-c">
                                        <span class="text">처음 만나는 디스플레이 그라운드</span>
                                        <div class="img-wrap">
                                            <img src="/@resource/images/event/logo.png" alt="" class="img">
                                        </div>
                                        <button type="button" class="btn play">
                                            <i class="ico play-event"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="quiz">
                            <div class="quiz-title ta-c">
                                <div class="img-wrap">
                                    <img src="/@resource/images/event/quiz_title.png" alt="" class="img">
                                </div>
                                <span class="text">Q. 언제 어디서나 원하는 다양한 정보, <br class="for-mo"> 사람들과 연결될 수 있는 최고의 <br class="for-mo"> 디스플레이 플랫폼은 무엇일까요?</span>
                            </div>
                            <div class="quiz-btn ta-c">
                                <button type="button" class="btn large" value="1">
                                    <span>1</span> ME DISPLAY
                                </button>
                                <button type="button" class="btn large" value="2">
                                    <span>2</span> 하이디플
                                </button>
                                <button type="button" class="btn large" value="3">
                                    <span>3</span> YOU DISPLAY
                                </button>
                            </div>
                            <form class="form" id="form_data">
                                <fieldset class="fieldset">
                                    <div class="field-wrap">
                                        <div class="field">
                                            <span class="label">이름<em class="requisite">*</em></span>
                                            <div class="insert">
                                                <div class="insert">
                                                    <input title="이름을"  type="text" readonly onfocus="if(this.hasAttribute('readonly')){this.removeAttribute('readonly');this.blur();this.focus();}"  value="" name="tm_name" class="input-text medium" maxlength="50" placeholder="이름을 입력해주세요." >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field">
                                            <span class="label">휴대전화번호<em class="requisite">*</em></span>
                                            <div class="insert">
                                                <div class="input-wrap with-btn">
                                                    <input type="text" title="전화번호를" class="input-text medium" name="tm_phone" maxlength="13">
                                                    <button class="btn dark medium" id="btn_verification_code" type="button">인증번호 발송</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field">
                                            <span class="label">인증 번호</span>
                                            <div class="insert">
                                                <div class="input-wrap with-btn" id="certification_area" style="display: block">
                                                    <input type="number" class="input-text medium" id="inp_certify" name="phone_check_num">
                                                    <button class="btn complete medium" type="button" id="btn_ph_certify_complete" style="display: none" readonly="">인증완료</button>
                                                    <button class="btn dark medium" type="button" id="btn_ph_certify">확인</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="field-wrap">
                                        <div class="field">
                                            <span class="label">이메일<em class="requisite">*</em> (로그인 ID로 사용됩니다.)</span>
                                            <div class="insert">
                                                <div class="input-wrap full with-text">
                                                    <input title="이메일을" readonly onfocus="if(this.hasAttribute('readonly')){this.removeAttribute('readonly');this.blur();this.focus();}"  type="email" value=""  name="tm_email" class="input-text medium" maxlength="50" placeholder="이메일을 입력해주세요.">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field">
                                            <span class="label">비밀번호<em class="requisite">*</em></span>
                                            <div class="insert">
                                                <input title="비밀번호를" type="password" name="tm_password" class="input-text medium" maxlength="32" placeholder="비밀번호를 입력해주세요.">
                                            </div>
                                            <p class="alert-text">영문(대/소문자), 숫자, 특수문자 3가지 조합 8자리 이상</p>
                                        </div>

                                        <div class="rules">
                                            <div class="fs-16">
                                                <input type="checkbox" class="checkbox" name="tm_agree1" id="rules_s1">
                                                <label for="rules_s1">(필수) <a href="#popupEventWithdraw" class="fc-red btn open-pop">이용약관</a> 및 <a href="#popupEventWithdraw2" class="fc-red btn open-pop">개인정보 처리방침</a>에 동의합니다.</label>
                                            </div>
                                            <div class="fs-16">
                                                <input type="checkbox" class="checkbox receive" name="tm_agree2" id="rules_s2">
                                                <label for="rules_s2">(선택) <a href="#popupEventWithdraw3" class="fc-red btn open-pop">개인정보 제3차 제공동의</a> - 상품 발송 대행 (주)퍼틸레인,  11번가(주), (주)케이티알파, (주)윈큐브마케팅</span></label>
                                            </div>
                                            <p class="text">※ 미 동의시 당첨자에서 제외되며 상품이 발송되지 않습니다.​</p>
                                            <div class="fs-16">
                                                <input type="checkbox" class="checkbox receive" name="tm_agree3" id="rules_s3">
                                                <label for="rules_s3">(선택) <a href="javascript:void(0)" class="fc-grey" style="cursor: default">마케팅 정보 수신</a>에 동의합니다.</label>
                                            </div>
                                            <p class="text">하이디플와 관련된 이벤트,마케팅 정보를 발송해 드립니다. <br class="for-pc"> 마이페이지에서 수신 동의 여부를 관리하실 수 있습니다.</p>
                                        </div>
                                    </div>
                                </fieldset>
                                <div class="btn-area ta-c triple">
                                    <button type="button" id="btn_save" class="btn">
                                        <picture>
                                            <source media="(max-width: 768px)" srcset="/@resource/images/event/participation_btn_mo.png">
                                            <source media="(min-width: 769px)" srcset="/@resource/images/event/participation_btn.png">
                                            <img src="/@resource/images/event/participation_btn.png" alt="">
                                        </picture>
                                    </button>
                                </div>
                            </form>
                            <div class="pos-img-wrap">
                                <img src="/@resource/images/event/pt01.png" alt="" class="position-img pos-img01">
                                <img src="/@resource/images/event/pt01.png" alt="" class="position-img pos-img02">
                                <img src="/@resource/images/event/pt02.png" alt="" class="position-img pos-img03">
                            </div>
							<div class="event-end">
								<div class="title-wrap ta-c">
									<div class="img-wrap">
										<img src="/@resource/images/event/logo.png" alt="" class="img">
									</div>
									<p class="title">
										런칭기념 이벤트가 종료되었습니다.
									</p>
								</div>
							</div>
                        </div>
                        <div class="notice-wrap">
                            <p class="title">이벤트 유의사항</p>
                            <ul>
                                <li>상기 이벤트는 당사 사정에 따라 변경될 수 있습니다.</li>
                                <li>정보 입력시 이벤트 참여 및 개인정보 이용/수집/위탁에 동의로 간주, 이벤트에 응모 됩니다.</li>
                                <li>본 이벤트는 중복 참여가 불가능하며, 이벤트 당첨 시 기프티콘의 1차 지급은 2022.10.14(금)에 개인 정보상의 휴대폰 번호로 발송되며,
                                    <br class="for-pc"> 불법적인 방법을 사용해 당첨 시 취소될 수 있습니다.</li>
                                <li>고객 부주의로 인한 불이익은 책임지지 않으며, 기프티콘의 정상 지급 이후의 재발송 및 고객센터 응대는 불가합니다.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->

<!-- 이용약관 팝업 -->
<div id="popupEventWithdraw" class="overlay event-withdraw-popup policy">
    <div class="popup">
        <div class="popup-header">
            <h3 class="h3">이용약관</h3>
            <button type="button" class="btn-close" title="팝업 닫기"><i class="ico close"></i></button>
        </div>
        <div class="popup-body">
            <div class="primary-wrap">
                <div class="policy-body">
                    <div class="text-wrap">
                        <h3>제1조 (목적)</h3>
                        <p class="text">본 약관은 엘지디스플레이 주식회사(이하 "회사"라 한다)가 운영하는 'wedisplay.solutions"'(이하 “하이디플”라 합니다)가 회원과 파트너에게 제공하는 서비스를 이용함에 있어 이용자의 권리, 의무, 책임사항 및 기타 필요한 사항을 규정함을 목적으로 합니다.</p>

                        <h3>제2조 (정의)</h3>
                        <p class="text">본 약관에서 사용하는 용어의 정의는 다음과 같습니다.</p>
                        <ol class="text">
                            <li>(1)"회원"은 본 약관에 동의하고, 하이디플<a href="https://wedisplay.solutions" class="text">(https://wedisplay.solutions)</a>의 회원가입 절차를 완료한 자를 의미합니다.</li>
                            <li>(2)"파트너”는 회원들에게 자신의 포트폴리오를 제공하고, 회원의 견적문의 의뢰를 받아 수행하기 위하여 하이디플의 승인을 받아 회원이 된 자를 의미합니다.</li>
                            <li>(3)"서비스"는 파트너들이 적합한 고객을 찾을 수 있도록 작성한 포트폴리오와 회사 정보를 '하이디플' 홈페이지에 게시할 수 있도록 하는 온라인 서비스, 회원이 파트너에게 디스플레이 솔루션 견적을 문의하는 온라인 서비스를 의미합니다.</li>
                            <li>(4)"계정"이라 함은 회원 식별과 회원의 본 서비스 이용을 위하여 회원이 선정하고 회사가 승인하는 문자와 숫자의 조합을 말합니다. 본 서비스에서는 E-mail 주소를 ID로 사용합니다.</li>
                            <li>(5)"비밀번호"라 함은 회원이 부여 받은 계정(ID)과 일치되는 회원임을 확인하고 회원의 정보 및 권익보호를 위해 회원 자신이 선정하여 비밀로 관리하는 문자, 숫자 또는 특수 문자의 조합을 의미합니다.</li>
                            <li>(6)"계정정보"라 함은 회원의 계정(ID), 이름, 전화번호, 비밀번호 등 회원이 하이디플에 제공한 일반정보 및 서비스 이용정보 등 생성 정보를 통칭합니다.</li>
                        </ol>

                        <h3>제3조 (약관의 명시와 개정)</h3>
                        <ol class="text">
                            <li>1. 하이디플는 이 약관의 내용을 회원이 알 수 있도록 하이디플 홈페이지에 게시하거나 연결화면을 제공하는 방법으로 회원에게 공지합니다.</li>
                            <li>2. 하이디플는 회원이 하이디플와 이 약관의 내용에 관하여 질의 및 응답을 할 수 있도록 조치를 취합니다.</li>
                            <li>3. 하이디플는 「약관의 규제에 관한 법률」 등 관련 법령에 위배하지 않는 범위에서 본 약관을 개정할 수 있습니다.</li>
                            <li>4. 하이디플는 약관을 개정할 경우에는 적용일자 및 개정내용, 개정 사유 등을 명시하여 그 적용일자로부터 최소한 7일 이전(회원에게 불리하거나 중대한 사항의 변경은 30일 이전)부터 그 적용일자 경과 후 상당한 기간이 경과할 때까지 초기화면 또는 초기화면과의 연결화면을 통해 공지합니다.</li>
                            <li>5. 하이디플는 약관을 개정할 경우에는 원칙적으로 개정약관 공지 후 개정약관의 적용에 대한 회원의 동의 여부를 확인합니다. 다만 개정약관 공지 시 회원이 동의 또는 거부의 의사표시를 하지 않으면 승낙한 것으로 간주하겠다는 내용도 함께 공지한 경우에는 회원이 약관 시행일까지 거부의사를 표시하지 않는다면 개정약관에 동의한 것으로 간주할 수 있습니다.</li>
                            <li>6. 회원이 개정약관의 적용에 동의하지 않는 경우 회원은 하이디플 서비스 이용계약을 해지할 수 있습니다.</li>
                        </ol>

                        <h3>제4조 (회원가입)</h3>
                        <ol class="text">
                            <li>1. 회원이 되려고 하는 자는 약관의 내용에 대하여 동의를 하고, 하이디플의 회원가입 페이지에서 제공하는 양식을 작성하여 회원가입 하는 방법으로 이용신청을 하여야 합니다.</li>
                            <li>2. 제1항의 회원가입이 완료된 이후에도 회원이 디스플레이 솔루션의 견적문의 서비스를 이용하기 위하여 전화번호, 설치 장소 주소 등 추가적인 정보를 입력하여야 하며, 추가적인 정보를 입력하지 아니한 경우 견적문의 서비스 이용이 제한될 수 있습니다.</li>
                            <li>3. 하이디플는 회원이 되려고 하는 자에게 실명확인 및 본인인증, 기타 필요한 정보를 요구할 수 있으며, 그 절차와 방식은 관련 법령에 따릅니다.</li>
                            <li>4. 회원이 되려고 하는 자는 이용 신청 시 제1항 및 제2항, 제3항에서 요구하는 정보 항목에 대하여 실제 정보를 기재하여야 합니다. 실명 또는 정보를 허위로 기재하거나 타인의 명의를 도용한 경우 이 약관에 의한 회원의 권리를 주장할 수 없고, 하이디플는 서비스 이용계약을 취소하거나 해지할 수 있습니다.</li>
                            <li>5. 회원가입은 회원의 이용 약관에 대한 동의와 회원의 이용 신청에 대한 하이디플의 승낙으로 성립합니다. 이용 약관에 관한 동의는 이용 신청 당시 하이디플 이용약관에 동의함을 선택하거나 기타 동의 버튼 또는 서명 등을 통해 의사표시를 합니다.</li>
                        </ol>

                        <h3>제5조 (이용신청의 승낙과 제한)</h3>
                        <ol class="text">
                            <li>1. 회원이 되려는 자가 제4조에서 정하는 바에 따라 정당히 이용신청을 한 경우에 상당한 이유가 없는 한 하이디플는 이용신청을 승낙합니다.</li>
                            <li>2. 하이디플는 다음 각 호의 어느 하나에 해당하는 이용신청에 대해서는 승낙을 하지 않을 수 있습니다.
                                <ol class="text">
                                    <li>(1) 제4조에 위반하여 이용신청을 하는 경우</li>
                                    <li>(2) 자신의 책임 있는 사유에 의한 이용제한 기록이 있는 자가 이용신청을 하는 경우</li>
                                    <li>(3) 법령에서 금지하는 위법행위를 할 목적으로 이용신청을 하는 경우</li>
                                    <li>(4) 하이디플의 이익을 저해하려는 목적으로 신청하는 경우</li>
                                    <li>(5) 이전에 회원의 자격을 상실한 적이 있는 자로서 하이디플의 회원 재가입 승낙을 얻지 못한 경우</li>
                                    <li>(6) 그 밖에 1호 내지 5호에 준하는 사유로서 승낙이 부적절하다고 판단되는 경우</li>
                                </ol>
                            </li>
                            <li>
                                3. 하이디플는 다음 각 호의 어느 하나에 해당하는 경우에는 그 사유가 해소될 때까지 승낙을 유보할 수 있습니다.
                                <ol class=" class=" text""="">
                            <li>(1) 서비스 관련 제반 용량의 부족함 등 하이디플의 설비에 여유가 없는 경우</li>
                            <li>(2) 기술상 장애 사유가 있는 경우</li>
                            <li>(3) 그 밖에 위 각 호에 준하는 사유로 이용신청의 승낙이 곤란한 경우</li>
                        </ol>
                        </li>
                        <li>4. 회원이 한 제5조의 이용신청에 대하여 하이디플가 승낙한 경우 회원이 본 약관 및 관련 법령을 위반하지 않은 이상 회원과 하이디플 간에 유효하게 서비스 이용계약이 체결된 것으로 봅니다.</li>
                        </ol>

                        <h3>제6조 (회원 계정(ID) 및 비밀번호)</h3>
                        <ol class="text">
                            <li>
                                1. 하이디플는 회원에 대하여 계정(ID)을 부여합니다. 본 서비스에서는 E-mail 주소를 ID로 사용합니다.
                            </li>
                            <li>
                                2. 하이디플는 계정정보를 통하여 당해 회원의 서비스 이용가능 여부 등을 판단하는 등 제반 회원 관리업무를 수행할 권한이 있으며, 다음과 같은 이유로 회원의 아이디 및 비밀번호 변경을 요구하거나 변경 할 수 있습니다.
                                <ol class="space-19">
                                    <li>(1) 타인에게 혐오감을 주거나 미풍양속에 저해할 목적으로 신청한 경우</li>
                                    <li>(2) 보안 및 아이디 정책, 서비스의 원활한 제공 등의 목적으로 변경할 필요성이 있는 경우</li>
                                    <li>(3) 기타 하이디플가 필요하다고 인정되는 경우</li>
                                </ol>
                            </li>
                            <li>
                                3. 회원은 자신의 계정정보를 선량한 관리자로서의 주의 의무를 다하여 관리하여야 합니다. 회원이 본인의 계정정보를 소홀히 관리하거나 제3자에게 이용을 승낙함으로써 발생하는 손해에 대하여는 회원에게 책임이 있으며 하이디플의 고의 또는 과실이 없는 한 하이디플는 책임을 부담하지 않습니다.
                            </li>
                            <li>
                                4. 비밀번호의 관리책임은 회원에게 있으며, 회원이 원하는 경우에는 보안상의 이유 등으로 언제든지 변경이 가능합니다.
                            </li>
                            <li>5. 회원은 정기적으로 비밀번호를 변경하여야 합니다.</li>
                            <li>6. 회원은 계정 정보가 도용되거나 제3자가 이를 사용하고 있음을 인지한 경우 이를 즉시 하이디플에 통지하고 하이디플의 안내에 따라야 합니다. 회원이 이를 인지하고서도 통지하지 않거나, 통지한 경우에도 하이디플의 안내에 따르지 않아 발생한 피해에 대해 하이디플는 고의 또는 과실이 없는 한 책임지지 않습니다.</li>
                            <li>7. 회원은 매 접속 종료 시 확실히 로그아웃을 하여야 합니다.</li>
                        </ol>

                        <h3>제7조 (회원 정보의 제공 및 변경)</h3>
                        <ol class="text">
                            <li>1. 회원은 본 약관에 의하여 에 정보를 제공하여야 하는 경우에는 진실된 정보를 제공하여야 하며, 허위정보 제공으로 인해 발생한 불이익에 대해서는 보호받지 못합니다.</li>
                            <li>2. 회원은 하이디플 홈페이지를 통하여 언제든지 자신의 개인정보를 열람하고 수정할 수 있습니다. 다만, 서비스 관리를 위해 필요한 계정(ID) 등은 수정이 제한될 수 있습니다. 이러한 경우에는 새로운 계정(ID)으로 재가입해야 하며, 회원탈퇴한 계정(ID)은 재가입이 제한됩니다.</li>
                            <li>3. 회원은 하이디플에 제공한 정보가 변경되었을 경우 지체 없이 온라인으로 수정을 하거나 스스로 수정이 불가능한 경우 하이디플에 대하여 그 변경사항을 알려야 합니다.</li>
                            <li>4. 회원이 회원정보의 변경사항을 제2항에 의하여 수정하지 아니하거나 제3항에 의하여 하이디플에 알리지 아니하여 발생한 불이익에 대하여 하이디플는 책임을 지지 아니하며, 수정하지 아니하여 발생하는 문제의 책임은 회원에게 있습니다.</li>
                        </ol>

                        <h3>제8조 (개인정보의 보호 및 관리)</h3>
                        <ol class="text">
                            <li>1. 하이디플는 관련 법령이 정하는 바에 따라 계정정보 등을 포함한 회원의 개인정보를 보호하기 위해 노력합니다. 회원의 개인정보의 보호 및 사용에 대해서는 관련 법령 및 하이디플가 별도로 고지하는 개인정보 처리방침이 적용됩니다.</li>
                            <li>2. 하이디플는 회원이 안전하게 서비스를 이용할 수 있도록 개인정보, 신용정보의 보호를 위해 보안시스템을 갖추어야 하며 개인정보 처리방침을 공시하고 준수합니다. 하이디플는 관련 법령, 본 약관 및 개인정보 처리방침에서 정한 경우를 제외하고는 회원의 개인정보가 제3자에게 공개 또는 제공되지 않도록 합니다.</li>
                            <li>3. 하이디플는 회원의 귀책사유로 인하여 노출된 회원의 계정정보를 포함한 타인의 모든 개인정보, 비밀정보에 대해서 일체의 책임을 지지 않습니다.</li>
                            <li>4. 하이디플 내 서비스를 확장/추가하는 경우 회원의 개인정보 및 데이터를 이전할 수 있고, 이전한 개인정보 및 데이터를 이용할 수 있습니다.</li>
                        </ol>

                        <h3>제9조 (하이디플의 의무)</h3>
                        <ol class="text">
                            <li>1. 하이디플는 관련 법령과 본 약관이 정하는 권리의 행사와 의무의 이행을 신의에 좇아 성실하게 하여야 합니다.</li>
                            <li>2. 하이디플는 계속적이고 안정적인 서비스의 제공을 위하여 서비스 개선을 하던 중 설비에 장애가 생기거나 데이터 등이 멸실된 때에는 천재지변, 비상사태, 해결이 곤란한 기술적 결함 등 부득이한 사유가 없는 한 지체 없이 이를 수리 또는 복구하도록 최선의 노력을 다합니다. 다만 협력사의 설비에 장애가 생기거나 협력사의 고의 또는 과실로 인하여 데이터 등이 멸실된 때에는 하이디플에 고의 또는 중과실이 없는 한 하이디플는 면책됩니다.</li>
                            <li>3. 하이디플가 제공하는 서비스로 인하여 회원에게 손해가 발생한 경우 그러한 손해가 하이디플의 고의나 과실에 기해 발생한 경우에 한하여 책임을 부담하며, 그 책임의 범위는 통상손해에 한합니다.</li>
                            <li>4. 하이디플는 회원으로부터 제기되는 의견이나 불만이 정당하다고 인정할 경우에는 신속히 처리하여야 합니다. 다만, 신속한 처리가 곤란한 경우에는 회원에게 그 사유와 처리일정을 통보하여야 합니다.</li>
                        </ol>

                        <h3>제10조 (회원의 의무)</h3>
                        <ol class="text">
                            <li>
                                1. 회원은 다음 행위(또는 이에 준하는 행위를 포함함)를 하여서는 안 됩니다.
                                <ol class="text">
                                    <li>
                                        (1) 비정상적인 시스템 접근
                                        <ul class="text">
                                            <li>- 악성코드, 바이러스 등의 프로그램을 고의 또는 과실로 설치, 유포하는 행위</li>
                                            <li>- 프로젝트의 정보 및 파트너의 정보를 수집하기 위해 크롤링을 하는 행위</li>
                                            <li>- 리버스엔지니어링, 디컴파일, 디스어셈블 및 기타 일체의 가공행위를 통하여 서비스를 복제, 분해 또는 모방 기타 변형하는 행위</li>
                                        </ul>
                                    </li>
                                    <li>
                                        (2) 비정상적인 서비스 이용
                                        <ul class="text">
                                            <li>- 허위 또는 타인의 정보로 가입을 하는 행위</li>
                                            <li>- 정당한 사유 없이 다수의 계정으로 활동을 하는 행위</li>
                                            <li>- 계정 내 불리한 정보를 삭제하기 위해 의도적으로 계정을 탈퇴/재가입하는 행위</li>
                                            <li>- 상습적으로 디스플레이 솔루션 계약 진행 의사 없이 견적 및 구현 가능 여부를 판단하기 위한 목적으로 서비스를 이용하는 행위</li>
                                            <li>- 회원이 견적문의 중에 의뢰 내용을 상습적으로 변경, 조정하는 행위</li>
                                            <li>- 하이디플의 의사에 반하여 동일 또는 유사한 내용(비용 및 기간을 포함)의 견적문의를 반복하여 등록하는 행위</li>
                                        </ul>
                                    </li>
                                    <li>
                                        (3) 허위 또는 과장된 정보 입력
                                        <ul class="text">
                                            <li>- 파트너가 자신이 참여하지 않은 포트폴리오를 입력하는 행위</li>
                                            <li>- 회원이 견적문의 시 허위 내용을 입력하는 행위</li>
                                            <li>- 기타 하이디플 서비스 이용 시 회원이 입력하는 정보 일체에 대하여 허위 또는 과장된 정보를 입력하는 행위</li>
                                        </ul>
                                    </li>
                                    <li>
                                        (4) 타인의 서비스 이용 방해
                                        <ul class="text">
                                            <li>- 사전협의 없이 상습적으로 회원-파트너와의 미팅 일정을 지연시키커나, 미팅 일정을 준수하지 않는 행위, 미팅 시 등록된 의뢰 내용과 다른 요구를 하는 행위</li>
                                            <li>- 서비스 내에서 체결한 계약을 정당한 사유 없이 이행하지 않는 행위</li>
                                        </ul>
                                    </li>
                                    <li>
                                        (5) 업무 방해
                                        <ul class="text">
                                            <li>- 도배 광고, 홍보 스팸 등을 보내는 행위</li>
                                            <li>- 파트너가 상습적으로 세금계산서(영수증, 계산서, 거래명세서 등 일체의 거래에 관한 증명서류를 포함)를 발행하지 않거나 거래일자보다 늦게 발행하는 행위</li>
                                        </ul>
                                    </li>
                                    <li>
                                        (6) 공공질서 위반
                                        <ul class="text">
                                            <li>- 성별, 정치, 종교, 장애, 연령, 사회적 신분, 인종, 지역, 직업 등을 차별하거나 이에 대한 편견을 조장하는 행위</li>
                                            <li>- 하이디플 또는 다른 회원, 제3자를 차별 또는 비방하거나 명예를 훼손하는 행위</li>
                                            <li>- 하이디플 또는 다른 회원, 제3자에게 욕설, 폭언, 협박을 하는 행위</li>
                                            <li>- 과도한 신체 노출이나 음란한 행위를 묘사하거나, 성매매 관련 정보를 공유하거나, 타인에게 성적 수치심이나 불쾌감을 유발할 수 있는 내용을 게시하는 등 미풍양속에 반하는 정보를 하이디플 사이트에 등록하는 행위</li>
                                            <li>- 혐오스러운 사진 또는 내용을 게시하거나, 욕설, 비속어, 은어를 사용하는 등 사회 통념에 반하는 비정상적인 활동을 하는 행위</li>
                                        </ul>
                                    </li>
                                    <li>
                                        (7) 타인의 권리 침해
                                        <ul class="text">
                                            <li>- 하이디플 및 다른 회원, 제3자의 특허권, 상표권, 저작권 등 지적재산권을 침해하는 행위 또는 침해할 우려가 있는 행위</li>
                                            <li>- 타인의 개인정보를 침해하는 행위</li>
                                            <li>- 기타 웹 해킹 프로그램, 매크로 프로그램, 보이스 피싱을 위한 미러링 사이트 등 타인의 권리를 침해하거나 침해할 우려가 있는 모든 행위</li>
                                        </ul>
                                    </li>
                                    <li>
                                        (8) 계정 거래, 양도, 대리, 교환 등
                                        <ul class="text">
                                            <li>- 계정 및 계정 내 컨텐츠를 타인에게 판매, 양도, 대여하거나, 타인에게 그 이용을 허락 또는 이를 시도하는 행위 및 이를 알선하는 행위</li>
                                        </ul>
                                    </li>
                                    <li>
                                        (9) 명의 사칭, 도용 등
                                        <ul class="text">
                                            <li>-다른 회원, 제3자 또는 하이디플 직원을 사칭하는 행위</li>
                                        </ul>
                                    </li>
                                    <li>
                                        (10) 기타
                                        <ul class="text">
                                            <li>- 본 조에 준하는 행위로서 하이디플의 이익(영업)을 저해하는 행위</li>
                                            <li>- 하이디플의 동의 없이 영리, 영업, 광고, 정치활동 등을 목적으로 서비스를 사용하는 행위</li>
                                            <li>- 자기 또는 타인에게 재산상의 이익을 주거나 타인에게 손해를 가할 목적으로 허위의 정보를 유통시키는 행위</li>
                                            <li>- 관련 법령에서 금지하거나 선량한 풍속 기타 사회통념상 허용되지 아니하거나 원활한 서비스 제공에 악영향을 끼치는 행위</li>
                                        </ul>
                                    </li>
                                </ol>
                            </li>
                            <li>
                                2. 회원은 본 약관의 규정, 이용안내 및 서비스와 관련하여 공지한 주의사항, 하이디플가 통지하는 사항 등을 확인하고 준수할 의무가 있습니다.
                            </li>
                        </ol>

                        <h3>제11조 (회원의 의무 위반에 대한 제재)</h3>
                        <ol class="text">
                            <li>
                                1. 회원이 제10조의 의무를 위반한 경우에 하이디플는 사안의 중요성과 다른 회원, 파트너, 제3자, 하이디플가 입은 손해를 고려하여 회원에게 다음과 같은 제재를 할 수 있습니다.
                                <ol class="text">
                                    <li>
                                        (1) 서면경고
                                        <p>
                                            하이디플는 제10조의 의무를 위반한 회원에게 의무 위반의 내용, 위반 시기 등을 기재하여 서면으로 경고할 수 있습니다.
                                        </p>
                                    </li>
                                    <li>
                                        (2) 이용의 제한
                                        <p>
                                            하이디플는 일정한 기간을 정하여 견적문의 및 지원, 로그인 등을 제한할 수 있습니다.
                                        </p>
                                    </li>
                                    <li>
                                        (3) 영구 정지
                                        <p>하이디플는 회원의 계정을 영구적으로 정지할 수 있습니다.</p>
                                    </li>
                                </ol>
                            </li>
                            <li>
                                2. 하이디플는 제10조의 의무를 위반하여 제재 대상이 된 회원들에게 이메일 등을 통하여 제재 내용을 고지합니다.
                            </li>
                        </ol>

                        <h3>제12조 (회원에 대한 정보 제공 서비스)</h3>
                        <p class="text">회원과 파트너는 하이디플를 통하여 다음과 같은 서비스를 제공받을 수 있습니다. 본 조의 서비스는 하이디플를 통하여 무상으로 진행됩니다.</p>
                        <ol class="text">
                            <li>(1) 회원은 디스플레이 솔루션 견적문의 서비스를 이용 할 수 있습니다. 견적문의 이후의 진행사항에 대해서는 회원과 파트너 간 협의에 따라 진행하며 하이디플는 이 후 과정에 대해 서비스 제공을 하지 않으며 이에 따른 책임을 지지 않습니다.</li>
                            <li>(2) 파트너는 디스플레이 솔루션 견적문의를 받고, 또한 수행하기 위하여 자신의 프로필 및 포트폴리오를 등록할 수 있습니다.</li>
                        </ol>

                        <h3>제13조 (서비스의 변경 및 내용 수정)</h3>
                        <p class="text">
                            하이디플는 운영상, 기술상의 필요에 따라 서비스 내용을 수정하거나 변경할 수 있으며, 이 경우 변경 사항을 하이디플에 공지합니다. 이에 대하여 하이디플는 회원 또는 제3자에 어떠한 책임도 부담하지 않습니다.
                        </p>

                        <h3>제14조 (서비스의 제공 및 중단 등)</h3>
                        <ol class="text">
                            <li>1. 하이디플는 회원의 제5조에 따라 이용 신청을 승낙한 때부터 서비스를 개시합니다. 단, 하이디플가 필요한 경우 일부 서비스는 특정 시점부터 개시할 수 있습니다. 이러한 경우 하이디플는 사전 또는 사후에 이를 공지합니다. 회원으로 가입한 이후라도 일부 서비스는 하이디플가 필요한 경우 특정 회원에게만 서비스를 제공할 수 있습니다. 하이디플는 서비스를 일정 범위로 분할하여 각 범위 별로 이용 가능 시간을 별도로 정할 수 있습니다. 이 경우 그 내용을 사전 또는 사후에 이를 사이트에 공시하거나 회원에게 이를 통지합니다.</li>
                            <li>
                                2. 서비스는 연중무휴, 1일 24시간을 원칙으로 합니다. 다만 서비스 성격에 따라 토요일, 일요일, 공휴일과 평일 오후 5시 이후에는 제공이 제한될 수 있습니다.
                            </li>
                            <li>
                                3. 제2항에도 불구하고, 다음 각 호의 어느 하나에 해당하는 경우에는 일정한 시간 동안 서비스가 제공되지 아니할 수 있으며, 해당 시간 동안 하이디플는 서비스를 제공할 의무가 없습니다.
                                <ol class="text">
                                    <li>(1) 컴퓨터 등 정보통신설비의 보수점검, 교체, 정기점검 또는 서비스의 수정을 위하여 필요한 경우</li>
                                    <li>(2) 해킹 등의 전자적 침해사고, 통신 사고, 회원들의 비정상적인 서비스 이용행태, 예상할 수 없는 서비스의 불안정성에 대응하기 위하여 필요한 경우</li>
                                    <li>(3) 관련 법령에서 특정 시간 또는 방법으로 서비스 제공을 금지하는 경우</li>
                                    <li>(4) 천재지변, 국가비상사태, 정전, 서비스 설비의 장애 또는 서비스 이용의 폭주 등으로 정상적인 서비스 제공이 불가능할 경우</li>
                                </ol>
                            </li>
                            <li>
                                4. 하이디플는 제3항 각호의 경우, 1주일 전에 그 사실을 회원에게 개별 서비스 초기 화면이나 하이디플 공지사항에 사전 고지하며, 이 기간 동안 회원이 고지 내용을 인지하지 못한데 대하여 하이디플는 책임을 부담하지 아니합니다. 사전에 통지할 수 없는 부득이한 사정(긴급한 시스템 점검/증설/교체, 시스템 관리자의 고의, 과실 없는 디스크 장애/시스템 다운, 제3자인 PC통신 회사, 기간통신사업자 등의 사정으로 인한 서비스 제공의 불가 등 하이디플가 통제할 수 없는 사정)이 있는 경우에는 그 사정이 종료된 후에 즉시 사후에 통지를 할 수 있습니다. <br>
                                또한 위 서비스 중지에 의하여 본 서비스에 보관되거나 전송된 메시지 및 기타 통신 메시지 등의 내용이 보관되지 못하였거나 삭제, 미전송, 기타 통신 데이터의 손실이 발생할 수 있으므로 회원은 중요한 메시지 등을 별도로 보관하고 서비스 중지 기간 이후 메시지 등의 전송 여부를 확인하여야 합니다. 하이디플의 고의 또는 과실이 없는 한 하이디플는 이에 대하여 책임을 부담하지 않습니다.
                            </li>
                        </ol>

                        <h3>제15조 (정보 제공 및 광고의 게재)</h3>
                        <ol class="text">
                            <li>1. 하이디플는 회원의 편의를 위하여 회원이 서비스 이용 중 필요하다고 인정되는 다양한 정보 및 광고를 배너 게재, 전자우편, 서신우편, 휴대폰 문자메시지, 전화 등의 방법으로 회원에게 제공할 수 있습니다. 회원은 이를 원하지 않을 경우에 하이디플가 제공하는 방법에 따라 수신을 거부할 수 있습니다. <br>
                                전항 단서에 따른 수신 거부 회원의 경우라도 이용약관, 개인정보보호정책, 기타 회원의 이익에 영향을 미칠 수 있는 중요한 사항의 변경 등 회원이 반드시 알고 있어야 하는 사항에 대해서는 전항의 방법으로 정보의 제공 등을 할 수 있습니다.</li>
                            <li>2. 하이디플에는 배너와 링크(Link) 등 다양한 형태의 광고가 포함될 수 있으며, 이는 제 3자가 제공하는 페이지와 연결될 수 있습니다. 제3항에 따라 제3자가 제공하는 페이지로 연결될 경우 해당 페이지는 하이디플의 서비스 영역이 아니므로 하이디플가 신뢰성, 안정성 등을 보장하지 않으며 그로 인한 회원의 손해에 대하여도 하이디플는 책임을 지지 않습니다.</li>
                            <li>3. 하이디플는 서비스 상에 게재되어 있거나 서비스를 통한 제3자와의 판촉활동에 회원이 참여하거나 교신 또는 거래의 결과로서 발생하는 모든 손실 또는 손해에 대해 관련 법에 특별한 규정이 있거나 하이디플의 고의 또는 중과실로 인한 경우가 아닌 한 책임을 지지 않습니다.</li>
                        </ol>

                        <h3>제16조 (회원의 해지)</h3>
                        <p class="text">회원은 하이디플를 통하여 서비스 이용계약을 해지(이하 “회원탈퇴”라 합니다)할 수 있습니다. 회원이 회원탈퇴를 신청한 경우 하이디플는 회원 본인의 신청인지 여부를 확인할 수 있으며, 하이디플는 확인 완료 후에 회원의 신청에 따른 조치를 취합니다. 단, 파트너의 회원탈퇴의 경우 회원과 다르게 하이디플와 별도 협의에 의해 진행 될 수 있습니다.  </p>


                        <h3>제17조 (하이디플의 해지)</h3>
                        <ol class="text">
                            <li>
                                1. 하이디플는 회원이 본 약관을 위반한 경우 또는 다음 각 호의 경우에는 회원에 대하여 10일의 기간을 정하여 시정할 것을 권고하고 그 기간 동안 시정되지 않을 경우 서비스 이용 계약을 해지할 수 있습니다. 다만, 회원이 현행법 위반 및 고의 또는 중대한 과실로 하이디플에 손해를 입힌 경우에는 사전통보 없이 서비스 이용계약을 해지할 수 있습니다.
                                <ol class="text">
                                    <li>(1) 견적문의 시 제공하는 주소, 이름, 기업정보, 전화번호 도용 등 회원이 제공한 데이터가 허위임이 판명된 경우</li>
                                    <li>(2) 범죄적 행위에 관련되는 경우</li>
                                    <li>(3) 국익 또는 사회적 공익을 저해할 목적으로 서비스 이용을 계획 또는 실행할 경우</li>
                                    <li>(4) 타인의 서비스 아이디 및 비밀번호를 도용한 경우</li>
                                    <li>(5) 타인의 명예를 손상시키거나 불이익을 주는 경우</li>
                                    <li>(6) 같은 사용자가 다른 아이디로 이중 등록을 한 경우</li>
                                    <li>(7) 서비스에 위해를 가하는 등 서비스의 건전한 이용을 저해하는 경우</li>
                                    <li>(8) 기타 관련법령이나 하이디플가 정한 이용조건에 위배되는 경우</li>
                                </ol>
                            </li>
                            <li>
                                2. 제1항에 의하여 계약이 해지되는 경우 회원에게 제공되는 서비스는 모두 중단되며, 회원의 활동과 관련하여 누적된 사항은 모두 비공개 처리됩니다.
                            </li>
                        </ol>

                        <h3>제18조 (하이디플의 회원에 대한 제재)</h3>
                        <ol class="text">
                            <li>1. 회원이 본 약관의 내용에 위배되는 행동을 한 경우, 임의로 서비스 사용을 제한 및 중지할 수 있습니다. 이 경우 하이디플는 회원의 접속을 금지할 수 있으며, 회원이 게시한 내용의 전부 또는 일부를 임의로 삭제 할 수 있습니다.</li>
                            <li>2. 1년 이상 휴면 회원인 경우에는 안내 메일 또는 공지사항 발표 후 1주일 간의 통지 기간을 거쳐 서비스 사용을 중지할 수 있습니다.</li>
                            <li>3. 회원이 제공하는 정보의 내용이 허위인 것으로 판명되거나, 허위가 있다고 의심할 만한 합리적인 사유가 발생할 경우 회원의 본 서비스 사용을 일부 또는 전부 이용 정지할 수 있으며, 이로 인해 발생하는 불이익에 대해 하이디플는 책임을 부담하지 아니합니다.</li>
                        </ol>

                        <h3>제19조 (양도 금지)</h3>
                        <p class="text">회원은 본 약관에 의한 서비스의 이용권한 등 기타 이용계약 상의 권리, 지위 등을 타인에게 양도 및 증여할 수 없으며, 이를 담보로 제공할 수 없습니다.</p>

                        <h3>제20조 (면책)</h3>
                        <ol class="text">
                            <li>
                                1. 하이디플는 다음 각 호의 경우에는 면책 됩니다.
                                <ol class="text">
                                    <li>(1) 전시, 사변, 천재지변, 국가비상사태, 해결이 곤란한 기술적 결함 기타 불가항력적 사유로 서비스를 제공할 수 없는 경우</li>
                                    <li>(2) 회원의 귀책사유로 인한 서비스의 중지, 이용 장애 및 서비스 이용계약이 해지된 경우</li>
                                    <li>(3) 기간통신 사업자가 전기통신서비스를 중지하거나 정상적으로 제공하지 아니한 경우</li>
                                    <li>(4) 사전에 공지된 서비스용 설비의 보수, 교체, 정기점검, 공사 등 부득이한 사유로 서비스가 중지되거나 장애가 발생한 경우</li>
                                    <li>(5) 회원의 컴퓨터 환경으로 인하여 발생하는 제반 문제 또는 하이디플의 고의 또는 중대한 과실이 없는 네트워크 환경으로 인하여 발생하는 문제로 인한 경우</li>
                                    <li>(6) 하이디플의 고의 또는 중과실 없이 회원-파트너 상호간 또는 회원과 제3자간에 서비스를 매개로 분쟁이 발생한 경우</li>
                                    <li>(7) 무료서비스와 관련하여 하이디플의 고의 또는 중대한 과실이 없는 경우</li>
                                    <li>(8) 하이디플가 아닌 다른 사업자가 제공하는 서비스와 관련하여 하이디플의 고의 또는 중대한 과실이 없는 경우</li>
                                    <li>(9) 서비스가 정상적으로 제공되었음에도 불구하고 회원이 주관적으로 기대하는 이익, 결과를 얻지 못하거나 상실한 경우 또는 회원의 취사선택으로 발생한 손해의 경우</li>
                                    <li>(10) 회원의 컴퓨터 오류에 의한 손해가 발생한 경우 또는 신상정보 및 전자우편주소를 부정확하게 기재하거나 미 기재하여 손해가 발생한 경우</li>
                                    <li>(11) 관련 법령, 정부 정책 등에 따라 서비스를 제공할 수 없는 경우</li>
                                    <li>(12) 회원 또는 파트너, 제3자가 서비스 내 또는 웹사이트 상에 게시 또는 전송한 정보, 자료, 사실의 신뢰도, 정확성 등의 내용에 대해서 하이디플의 고의 또는 중대한 과실이 없는 경우</li>
                                </ol>
                            </li>
                            <li>2. 하이디플에 게시된 프로필 등 정보 기재사항은 회원과 파트너가 직접 기재한 것으로 하이디플는 그에 대한 검증이나 진실성을 보증하지 아니하며, 이에 관하여 일체 책임을 부담하지 아니합니다.</li>
                            <li>3. 회원과 파트너는 자기의 권한 및 책임으로 하이디플에 정보 및 의견을 게시하며 하이디플는 서비스 과정에서 회원이나 제3자에 의해 표시된 정보 및 의견의 사실 여부를 검증하거나 이를 승인할 의무가 없습니다. 하이디플는 회원 또는 파트너, 기타 유관기관이 서비스에 게재한 정보(회원 맟 파트너의 경력, 회사정보, 포트폴리오 등 게시물을 포함하며 이에 제한되지 아니합니다) 및 의견의 진실성, 정확성, 신뢰도를 보장하지 않습니다. 따라서 하이디플는 회원이 위 정보 및 의견을 신뢰함으로 인하여 입게 된 모든 종류의 손실이나 손해에 대하여 책임을 부담하지 아니합니다.</li>
                            <li>4. 회원의 불법적인 행위 또는 본 약관에 위반되는 행위로 인하여 WE DISPAY에 손해가 발생하거나 수사기관, 행정청으로부터 형사처벌 또는 제재를 받은 경우 회원은 회원의 비용(손해배상금, 소송비용, 변호사 비용 등을 포함하되 이에 한정하지 아니함)으로 손해를 전보하고 하이디플는 면책하여야 합니다.</li>
                            <li>5. 하이디플는 제12조에 의한 회원의 견적문의 서비스와 파트너의 업무 수행으로 인한 결과물에 대하여 검수하거나 검사할 의무가 없습니다.</li>
                        </ol>

                        <h3>제21조 (손해배상)</h3>
                        <p class="text">하이디플는 회원과 파트너 간 견적문의 서비스와 관련하여 어떠한 손해가 발생하더라도 하이디플의 고의 또는 중과실에 의한 손해를 제외하고는 어떠한 책임도 부담하지 아니합니다.</p>

                        <h3>제22조 (재판관할)</h3>
                        <p class="text">하이디플의 서비스 제공과 관련하여 하이디플와 회원,파트너 사이에 분쟁이 발생한 경우, 하이디플와 회원,파트너는 발생한 분쟁을 원만하게 해결하기 위하여 필요한 모든 노력을 하여야 합니다. 발생한 분쟁에 대하여 소송이 제기될 경우에는 당사자의 주소지를 관할하는 법원을 관할 법원으로 합니다. 다만 본 조의 규정은 중재로 해결하는 경우에는 적용되지 아니합니다.</p>

                        <h3>제23조 (하이디플 컨텐츠)</h3>
                        <ol class="text">
                            <li>
                                1. 파트너가 게시한 모든 컨텐츠의 저작권은 파트너가 소유하며, 하이디플는 홈페이지 내에 이를 게시(변형, 가공, 요약, 발췌, 취합 행위를 포함)할 수 있는 권리를 갖습니다. 하이디플는 다음 각 호에 해당하는 컨텐츠의 게시를 금지합니다. 이를 위반한 경우, 하이디플는 해당 컨텐츠에 대해 사전통지 없이 삭제, 이동 또는 등록 거부의 조치를 취할 수 있습니다.
                                <ol class="text">
                                    <li>(1) 서비스 이용 목적에 부합하지 않는 경우</li>
                                    <li>(2) 일치하거나 유사한 내용이 있어 중복되는 경우</li>
                                    <li>(3) 본 서비스를 통하지 않고 직접 거래를 유도하거나 권유, 제안하는 경우</li>
                                    <li>(4) 본 서비스 약관에 위배되거나 상용 또는 불법, 음란, 저속하다고 판단되는 내용인 경우</li>
                                    <li>(5) 다른 회원 또는 제 3자를 비방하거나 중상모략으로 명예를 손상시키는 내용인 경우</li>
                                    <li>(6) 공공질서 및 미풍양속에 위반되는 내용인 경우</li>
                                    <li>(7) 범죄적 행위에 결부된다고 인정되는 내용일 경우</li>
                                    <li>(8) 제3자의 초상권, 저작권 등 기타 권리를 침해하는 내용인 경우</li>
                                    <li>(9) 서비스 성격에 부합하지 않는 정보의 경우</li>
                                    <li>(10) 기타 관계 법령에 위배되는 경우</li>
                                </ol>
                            </li>
                            <li>2. 하이디플는 컨텐츠가 게시된 지 상당한 기간 이상 경과되어, 컨텐츠로서의 효용성이 없어진 경우 해당 콘텐츠를 이동 또는 삭제할 수 있습니다.</li>
                            <li>3. 하이디플는 타인의 저작권을 침해하는 콘텐츠에 대하여 저작권법에 정해진 절차에 의하여 저작권자 또는 파트너의 요청에 의해 해당 콘텐츠를 삭제하거나 다시 게시할 수 있으며, 이 경우 하이디플는 면책됩니다. 파트너의 컨텐츠가 타인의 저작권을 침해함으로써 발생하는 민, 형사상의 책임은 전적으로 파트너가 부담하여야 합니다.</li>
                            <li>4. 회원은 서비스를 이용하여 얻은 정보를 가공, 판매하는 행위 등 하이디플에 게재된 컨텐츠를 상업적으로 사용할 수 없습니다.</li>
                            <li>5. 하이디플가 제공하는 서비스, 이미지, 마크, 로고, 디자인, 서비스 명칭, 정보 및 상표 등과 관련된 지적재산권 및 기타 권리는 하이디플에게 있습니다. 회원과 파트너는 하이디플가 명시적으로 승인한 경우를 제외하고는 상기 항에 기재한 소정의 각 재산에 대한 전부 또는 일부의 수정, 대여, 대출, 판매, 배포, 제작, 양도, 재라이센스, 담보권설정행위, 상업적 이용행위를 할 수 없으며, 제3자로 하여금 이와 같은 행위를 하도록 허락할 수 없습니다.
                            </li>
                        </ol>

                        <h3>제24조 (지적재산권)</h3>
                        <ol class="text">
                            <li>1. 파트너는 하이디플 회원에게 견적 업무를 수행함에 있어서 특허권, 상표권, 저작권 등 제3자의 지적재산권을 침해하여서는 아니 됩니다. 만일 업무에 따른 결과물이 제3자의 지적재산권을 침해하여 클라이언트 또는 제3자에게 손해를 끼칠 경우에 파트너는 민/형사상의 모든 책임을 지게 됩니다.</li>
                            <li>2. 제1항의 경우 회원 또는 하이디플가 제3자로부터 이의제기, 경고, 민/형사상 소송, 행정 구제 절차 등의 청구를 받은 경우 파트너는 자신의 비용으로 지적재산권을 침해 당한 제3자에게 배상하여야 하며, 회원 또는 하이디플는 면책(손해배상금, 소송비용, 변호사 비용 등을 포함하되 이에 한정하지 아니함)하여야 합니다.</li>
                            <li>3. 하이디플는 파트너의 포트폴리오와 결과물이 제3자의 지적재산권을 침해하는지 여부에 대해 조사하지 않습니다.</li>
                        </ol>


                        <p class="text">본 약관은 2022년 7월 15일부터 시행됩니다.</p>

                    </div>
                </div>
            </div>
        </div>
        <div class="btn-area between">
            <button class="btn dark large cancel" style="flex:1">확인</button>
        </div>
    </div>
</div>
<!-- // 이용약관 팝업 -->

<!-- 개인정보처리방침 -->
<div id="popupEventWithdraw2" class="overlay event-withdraw-popup2 policy">
    <div class="popup">
        <div class="popup-header">
            <h3 class="h3">개인정보 수집•이용 동의서 </h3>
            <button type="button" class="btn-close" title="팝업 닫기"><i class="ico close"></i></button>
        </div>
        <div class="popup-body">
            <div class="primary-wrap">
                <div class="policy-body">
                    <p class="intro-title">
                        ‘wedisplay.solutions'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 하이디플 업무 수행에 필요한 범위 내에서 귀하의 개인정보를 수집•이용하는데 동의를 받고자 합니다.
                    </p>
                    <div class="text-wrap">
                        <h3>1. 개인정보의 수집 • 이용에 대한 동의 </h3>
                        <ol class="text">
                            <li>
                                <p class="text list">
                                    수집하는 개인정보 항목
                                    <br>
                                    하이디플는 아래와 같은 개인정보를 수집하고 있습니다.
                                </p>
                                <ul class="text">
                                    <li>
                                        <p>&lt;홈페이지 회원가입 및 관리&gt;</p>
                                        <ul>
                                            <li>필수항목 : 이름, 휴대전화번호, 아이디(이메일), 비밀번호</li>
                                            <li>선택항목 : 기업명, 사업자등록번호, 대표자명, 업종, 직책</li>
                                        </ul>
                                    </li>
                                </ul>
                                <div class="notice-wrap">
                                    <p class="text">※필수항목은 개인정보 처리를 위한 최소한의 항목입니다. </p>
                                </div>
                            </li>
                            <li>
                                <p class="text list">
                                    개인정보의 수집•이용 목적
                                    <br>하이디플는 다음과 같은 목적을 위하여 개인정보를 수집하고 있습니다.
                                </p>
                                <ul>
                                    <li>- 홈페이지 회원가입 및 관리</li>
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
                                    <dt class="title">[홈페이지 회원가입 및 관리]</dt>
                                    <dd>- 보유 사항 : 수집항목 </dd>
                                    <dd>- 보유 이유 : 회원에서 탈퇴한 후 회원 재가입, 임의해지 등을 반복적으로 행하여 회사가 제공하는 이벤트 혜택 등으로 경제상의 이익을 취하거나, 또는 명의를 무단으로 사용하는 편법과 불법행위, 이용약관에 위배되는 행위를 한 회원을 차단 하고자 회원 탈퇴 후 1개월 동안 보관합니다.</dd>
                                    <dd>- 보유 기간 : <span class="impor-title">회원 탈퇴 후 1개월</span> </dd>
                                </dl>
                            </li>
                            <li>
                                <p class="text list">
                                    개인정보 처리 위탁
                                </p>
                                <ul>
                                    <li>- 하이디플는 이용자의 개인정보를 아래와 같이 제3자에게 제공하는 것에 관하여 안내하고 동의 여부를 확인하고자 합니다.</li>
                                    <li>- 하이디플는 개인정보 취급 업무 중 서비스 제공에 필요한 필수적 업무를 아래와 같이 외부 전문업체에 위탁하여 운영하고 있으며, 해당업체는 서비스 이행을 목적으로만 사용됩니다.</li>
                                </ul>
                            </li>
                            <li>
                                <table class="data-table">
                                    <colgroup>
                                        <col width="50%">
                                        <col width="50%">
                                    </colgroup>
                                    <thead>
                                    <tr>
                                        <th scope="col">제공 <br class="for-mo"> 받는 자 </th>
                                        <th scope="col">제공 <br class="for-mo"> 목적 </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td class="text">한봄스튜디오</td>
                                        <td class="text">시스템 관리/개발, 서비스 제공 및 운영관리, <br>
                                            서버 및 보안 시스템 관리 </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </li>
                            <li>
                                <p class="text list">
                                    개인정보 수집 동의 거부 권리 및 불이익 사항
                                    <br> 정보주체는 개인정보 수집에 대한 동의를 거부할 권리가 있습니다.
                                    단, 미동의 시 고객이 회원가입 및 서비스 제공에 제한될 수 있습니다.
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
<!-- // 개인정보처리방침 -->

<!-- 개인정보 제3자 동의 -->
<div id="popupEventWithdraw3" class="overlay event-withdraw-popup3 policy">
    <div class="popup">
        <div class="popup-header">
            <h3 class="h3">개인정보 제3자 제공에 대한 동의</h3>
            <button type="button" class="btn-close" title="팝업 닫기"><i class="ico close"></i></button>
        </div>
        <div class="popup-body">
            <div class="primary-wrap">
                <div class="policy-body">
                    <p class="intro-title">
                        ‘wedisplay.solutions'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 하이디플 런칭 이벤트 진행기간 동안 상품의 발송업무 수행을 위해 귀하의 개인정보를 수집•이용하는데 동의를 받고자 합니다.
                    </p>
                    <div class="text-wrap">
                        <h3>동의하지 않는 경우 런칭 이벤트 당첨자에서 제외되며 상품이 발송되지 않습니다.</h3>
                        <ol class="text">
                            <li>1.개인정보를 제공 받는자 : ㈜퍼틸레인, 11번가(주), (주)케이티알파, (주)윈큐브마케팅</li>
                            <li>2.개인정보를 제공받는자의 개인정보 이용 목적 : 이벤트 상품 발송</li>
                            <li>3.제공하려는 개인정보의 항목 : 휴대전화 번호</li>
                            <li>4.개인정보를 제공받는자의 개인정보 보유 및 이용기간 : 이벤트 종료 및 상품 발송 완료시점 이후 파기</li>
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
<!-- // 개인정보 제3자 동의 -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script src="/@resource/js/hanbomIn.js"></script>
<script>

    $('#inp_certify').keypress(function (e) {
        if (e.which == 13){
            $('#btn_ph_certify').click();  // 실행할 이벤트
        }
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

    var phone = '';
    var phone_duoble_check = false;
    phone_check = false;
    $('#btn_verification_code').click(function(){

        if(phone_duoble_check){
            alert('인증번호를 이미 받으셨습니다.');
            return false;
        }
        phone = $('[name="tm_phone"]').val();
        if(phone==''){
            alert('휴대전화번호를 입력해주세요.');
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
                    phone_duoble_check = false;
                }else{
                    alert('인증번호를 전송했습니다.');
                    // $('#certification_area').show();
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
                if(data.code){
                    $('#btn_ph_certify').remove();
                    $('#btn_ph_certify_complete').show();
                    $('[name="tm_phone"]').val(phone);
                    $('[name="tm_phone"]').attr("readonly", true);
                    phone_check = true;
                }else{
                    alert(data.msg);
                }
            }
        })
    })


    function fn_pw_check() {
        var pw = $('input[name="tm_password"]').val(); //비밀번호
        var pattern1 = /[0-9]/;
        var pattern2 = /[a-zA-Z]/;
        var pattern3 = /[~!@\#$%<>^&*]/; // 원하는 특수문자 추가 제거

        if (pw.length == 0) {
            alert("비밀번호를 입력해주세요");
            return false;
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
            alert("영문+숫자+특수기호 8자리 이상으로 구성하여야 합니다.");
            return false;
        }
        return true;
    }


    var validation = true;
    $(document).on('click','#btn_save',function(){

        if(!$('.fieldset').hasClass('active')){
            alert('정답을 맞춰주세요.');
            return false;
        }

        if($('[name="tm_name"]').val()==''){
            alert('이름을 입력해주세요.');
            return false;
        }


        if(!phone_check){
            alert('핸드폰인증을 완료해주세요.');
            return false;
        }


        if($('[name="tm_email"]').val()==''){
            alert('이메일을 입력해주세요.');
            return false;
        }


        if($('[name="tm_password"]').val()==''){
            alert('비밀번호를 입력해주세요.');
            return false;
        }

        if(!fn_pw_check()){
            return false;
        }
        fn_inputCheck()
        if(validation) {
                if ($('input[name="tm_agree1"]').is(":checked")) {
                    let $target = $('input[name="tm_email"]').val();
                    $.ajax({
                        url: "/collab/member/proc/proc_check",
                        dataType: "json",
                        data: {
                            type: "이메일체크",
                            tm_email: $target,
                        },
                        success: function (result) {
                            if (email_check($('input[name="tm_email"]').val())) {
                                if (result.code) {
                                    if (result.result == "불가능") {
                                        return alert('중복된 이메일이 있습니다.');
                                    } else {
                                        var form = $('#form_data')[0];
                                        var data = new FormData(form);
                                        data.append('tm_arrival', 'open_event');
                                        fn_ajax("/collab/member/proc/proc_join", data);
                                    }
                                }
                            } else return alert('이메일 형식이 잘못되었습니다.');
                        }
                    });
                } else {
                    return alert('이용약관 및 개인정보 수집 및 이용에 동의해주세요.');
                }
        }
    });

    function fn_callBack(data){
        if(data.code){
            alert(data.msg);
            $(window).unbind('beforeunload');
            location.href="/";
        }else {
            alert(data.msg);
        }
    }



    var includeCallback = function(){
        nav.init();
    };

    $(function(){

        $('.quiz-btn .btn').click(function(){
            if($(this).val() == 2){
                $('.container.launch .quiz .form .fieldset').addClass('active');
            }else{
                $('.container.launch .quiz .form .fieldset').removeClass('active');
            }
            $(this).addClass('active');
            $('.quiz-btn .btn').not(this).removeClass('active');
        });

        $('.util-wrap .btn.play').click(function(){
            $('.video-wrap video').get(0).play();
            $('.video-wrap video').attr("controls", true);
            $('.util-wrap').hide();
        })
        function videoEndCheck(){
            setInterval(function(){
                if($('.video-wrap video').prop('ended')){
                    $('.video-wrap video').attr("controls", false);
                    $('.util-wrap').show();
                }
            }, 100)
        }
        videoEndCheck();

    });
</script>