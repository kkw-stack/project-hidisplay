<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$query = "select * from tbl_otp where to_pseq = '{$pseq}'";
$otp_data = _MQ_assoc($query);
?>



<div class="popup">
    <div class="popup-header">
        <h3 class="h3">SMS 인증</h3>
        <button type="button" class="btn-close" title="팝업 닫기"><i class="ico close"></i></button>
    </div>
    <div class="popup-body">

        <!-- <ul>
            <li>1. 수신번호, 선택 후 OTP 발송 버튼 클릭</li>
            <li>2. 수신한 OTP 번호 입력 후 인증 버튼 클릭</li>
        </ul> -->


            <fieldset class="fieldset">
				<!--
                <div class="otp-code-wrap">
                    <ul class="data-list">
                        <li>
                            <div class="title">수신 번호</div>
                            <div class="select-wrap">
                                <select class="select small light" name="to_phone">
                                    <?foreach ($otp_data as $key => $val){?>
                                    <option value="<?=$enc->decrypt($val['to_phone'])?>"><?=$val['to_name']?> (<?=$enc->decrypt($val['to_phone'])?>)</option>
                                    <?}?>
                                </select>
                            </div>
                            <div class="btn-area">
                                <button type="button" class="btn normal light" id="btn_verification_code">OTP 발송</button> <!-- [D]: 버튼 비활성화일 경우 normal -> light 클래스 변경
                            </div>
                        </li>
                        <li>
                            <div class="title">OTP 번호</div>
                            <div class="field">
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="text" class="input-text medium" placeholder="인증번호입력" id="inp_certify">
                                    </div>
                                </div>
                            </div>
                            <div class="btn-area">
                                <button type="button" class="btn normal light" id="btn_ph_certify">인증</button> [D]: 버튼 비활성화일 경우 normal -> light 클래스 변경
                            </div>
                        </li>
                    </ul>

                    <p class="text ta-c">인증번호 수신 후 3분내 인증 완료 해 주시기 바랍니다.</p>
                    <div class="time-wrap">
                        <span class="time">03:00</span>
                        <button type="button" class="btn normal light" onclick="phone_reset()">시간연장</button>
                    </div>
                </div>
				-->

				<div class="otp-certify">
					<div class="field-wrap">
						<div class="field">
							<span class="label">수신번호/이메일</span>
							<div class="insert">
								<div class="input-wrap with-btn">
									 <select class="select medium light" name="to_phone">
										<?foreach ($otp_data as $key => $val){?>
										<option value="<?=$enc->decrypt($val['to_phone'])?>"><?=$val['to_name']?> (<?=$enc->decrypt($val['to_phone'])?>)</option>
										<?}?>
									</select>
									 <button type="button" class="btn dark medium" id="btn_verification_code">OTP 발송</button>
								</div>
							</div>
						</div>

						<div class="field">
							<span class="label">OTP 번호</span>
							<div class="insert">
								<div class="input-wrap with-btn">
									 <input type="text" class="input-text medium"  name="phone_check_num" placeholder="OTP 번호를 입력해주세요." id="inp_certify">

									 <div class="certify-offer">
									 	<div class="time">
											<span class="fc-red">03:00</span>
										</div>
									 </div>
									 <button type="button" class="btn dark medium" id="btn_ph_certify">인증</button>
								</div>
							</div>
						</div>
					</div>

					 <p class="text ta-c">인증번호 수신 후 3분내 인증 완료 해 주시기 바랍니다.</p>

                </div>

            </fieldset>
    </div>
	<div class="btn-area full">
		 <button type="button" class="btn dark large" onclick="phone_reset()">시간연장</button>
	</div>
</div>