<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$query = "select * from tbl_manager_member_otp where mmo_mmseq = '{$mm_seq}'";
$otp_data = _MQ_assoc($query);
?>



<!-- <div class="modal-content">
    <span class="close">&times;</span>
        <h4>OTP 인증</h4>
    <form id="view_form">
        <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:20px; ">
            <tr>
                <th class="col-sm-2" style="text-align: center !important;">휴대전화번호</th>
                <td class="col-sm-4"  style="text-align: left !important;">
                    <select name="to_phone">
                        <option>수신번호</option>
                        <?foreach ($otp_data as $key => $val){?>
                            <option value="<?=$enc->decrypt($val['mmo_phone'])?>"><?=$enc->decrypt($val['mmo_phone'])?></option>
                        <?}?>
                    </select>
                    <button type="button" class="btn dark medium btn4" id="btn_verification_code">OTP 발송</button>
                </td>
            </tr>
            <tr>
                <th class="col-sm-2" style="text-align: center !important;">OTP 번호</th>
                <td class="col-sm-4"  style="text-align: left !important;">
                    <input type="text" style="width: 70%; float: left ;" id="inp_certify" name="inp_certify"  class="form-control" >
                        <div class="time" style="float: left">
                           03:00
                        </div>
                   
                </td>
            </tr>
            <tr style="margin-top:10px;">
                <td  colspan="2" class="col-sm-6"  style="text-align: center !important;padding-top:10px;">
                    <button type="button" class="btn dark medium btn4"   id="btn_ph_certify">인증</button>
					<button type="button" class="btn dark medium btn5" onclick="phone_reset()">시간연장</button>
                </td>
            </tr>
        </table>
    </form>
</div> -->

<div class="popup">
	<div class="popup-header">
		<h3 class="h3">SMS 인증</h3>
		<button type="button" class="btn-close close" title="팝업 닫기"><i class="ico close"></i></button>
	</div>
	<div class="popup-body">
		<form class="form" id="view_form">
			<fieldset class="fieldset">
				<div class="otp-certify">
					<div class="field-wrap">
						<div class="field">
							<span class="label">수신번호/이메일</span>
							<div class="insert">
								<div class="input-wrap with-btn">
                                    <input type="text" readonly name="to_phone" value="<?=$enc->decrypt($otp_data[0]['mmo_phone'])?>">
<!--									<select  class="select medium light" name="to_phone">-->

<!--										<option>수신번호</option>-->
<!--										--><?//foreach ($otp_data as $key => $val){?>
<!--											<option value="--><?//=$enc->decrypt($val['mmo_phone'])?><!--">--><?//=$enc->decrypt($val['mmo_phone'])?><!--</option>-->
<!--										--><?//}?>
<!--									</select>-->
									<button type="button" class="btn dark medium" id="btn_verification_code">OTP 발송</button>
								</div>
							</div>
						</div>
						<div class="field">
							<span class="label">OTP 번호</span>
							<div class="insert">
								<div class="input-wrap with-btn">
									<input type="text" class="input-text medium form-control" id="inp_certify" name="inp_certify">
									<div class="certify-offer">
										<div class="time fc-red">
											03:00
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
		</form>
	</div>
	<div class="btn-area full">
		<button type="button" class="btn dark large" onclick="phone_reset()">시간연장</button>
	</div>
</div>