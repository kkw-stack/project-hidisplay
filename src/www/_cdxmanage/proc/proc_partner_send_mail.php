<?php

include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/auth_check.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_daum.php';

$seq = $_REQUEST['seq'];
$query  = "select * from tbl_member tm join tbl_partner tp on tm.tm_refPartner = tp.tp_seq where tp_seq  = '{$seq}'";
$data = _MQ($query);
$email = $enc->decrypt($data['tm_email']);
$code = $enc->encrypt($seq);
$content = '
<table align="center" border="0" cellpadding="0" cellspacing="0" style="width:100%; background-color:#fafafa;">
		<tbody>
			<tr>
				<td align="center" style="padding:52px 0">
					<!--  폰트 -->
					<style>
						a[x-apple-data-detectors] {
							color: inherit !important;
							text-decoration: none !important;
							font-size: inherit !important;
							font-family: inherit !important;
							font-weight: inherit !important;
							line-height: inherit !important;
						}
					</style>
					<!-- 아웃룩용 폰트 -->
					<!--[if mso]>
					<style type=”text/css”>
					.fallback-text {
						font-family: Arial, sans-serif;
						font-family: \'Noto Sans KR\', sans-serif;
					}
					</style>
					<![endif]-->

					<!-- 아웃룩용 max-width 핵 -->
					<!--[if (gte mso 9)|(IE)]>
						<table border="0" cellpadding="0" cellspacing="0">
							<tr>
								<td width="640">
					<![endif]-->
					<div style="max-width:1380px;width: 100%;margin:0 auto">
						<table align="center" border="0" cellpadding="0" cellspacing="0" style="max-width:1380px;width:100%;font-family:\'돋움\', Dotum, \'굴림\', Gulim, Verdana, Arial, sans-serif;background-color:#fff;border: 1px solid #ededed;-webkit-text-size-adjust:100%;text-align:left">
							<tbody>
								<!-- Header -->
								<tr>
									<td class="fallback-text" style="max-width:1380px;width:100%; font-family:\'돋움\', Dotum, \'굴림\', Gulim, Verdana, Arial, sans-serif;font-size: 18px; line-height: 1.5; letter-spacing: -0.36px; color: #000; text-align: center; padding: 120px 0 0;">
										<img src="https://plus.wedisplay.solutions/plus/@resource/images/mail/logo_we-display.jpg" alt="하이디플" style="display:block; margin: 0 auto">
										<p style="font-weight: 500; margin: 32px auto 0;">하이디플 관리자 발신 이메일 입니다.</p>
									</td>
								</tr>
								<!-- //Header -->

								<tr>
									<td style="padding:0 40px">
										<table border="0" cellpadding="0" cellspacing="0" style="width:100%;">
											<tbody>
												<tr>
													<td class="fallback-text" style="padding:64px 0; font-family:\'돋움\', Dotum, \'굴림\', Gulim, Verdana, Arial, sans-serif;; font-size: 16px; line-height: 1.5; letter-spacing: -0.36px; color: #7f7f7f; text-align: center;">
														안녕하세요, 하이디플 관리자 입니다.<br>
														<br>
														하이디플와 함께 해주셔서 감사합니다. 파트너사의 계정 보안 강화를 위하여 가입 메일을 별도로 발송해
														드리고 있습니다.<br>
														본 메일로 발송드리는 설정하기 URL을 클릭하여 비밀번호과&nbsp;기업정보를 입력해 주시기 바랍니다.<br>
														<br>
														관련하여 궁금하신 사항은 하이디플 담당자 혹은&nbsp;<a href="mailto:admin@wedisplay.solutions" style="display: inline-block; border: 0; font-size: 16px; letter-spacing: -0.36px; color: #7f7f7f; text-decoration: none;">admin@wedisplay.solutions</a>로
														문의 해 주시기 바랍니다.<br>
														<br>
														감사합니다.
													</td>
												</tr>
												<tr>
													<td class="fallback-text" style="padding-top:64px; border-top: 1px solid  #ededed; font-family:\'돋움\', Dotum, \'굴림\', Gulim, Verdana, Arial, sans-serif;; font-size: 16px; line-height: 1.5; letter-spacing: -0.36px; color: #000; text-align: center;">
														<div style="font-weight: 500;">가입 정보</div>
														<div style="margin-top: 24px;">아이디: '.$email.'</div>
													</td>
												</tr>
												<tr>
													<td height="32"></td>
												</tr>
												<tr>
													<td class="fallback-text" style="padding-bottom: 175px;">
														<table border="0" cellpadding="0" cellspacing="0" style="width:100%;">
															<tbody><tr>
																<td width="414" height="88"></td>
																<td width="472" height="88">
																	<div style="width: 100%; height: 100%; text-align: center;">
																		<a href="'.$site_https_link.'/collab/member/join_partner?code='.urlencode($code).'" style="display: inline-block;  background-color: #000; font-size: 20px; letter-spacing: -0.44px; color: #fff; text-align: center; text-decoration: none; margin: 0 auto;">
																			<span style="display: inline-block; width: 472px; height: 88px; line-height: 88px; ">계정 설정하기</span>
																		</a>
																	</div>
																</td>
																<td width="414" height="88"></td>
															</tr>
														</tbody></table>
													</td>
												</tr>
											</tbody>
										</table>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<!--[if mso]>
								</td>
							</tr>
						</table>
					<![endif]-->
				</td>
			</tr>
			<!-- FOOTER -->
			<tr>
				<td style="background-color: #202020;">
					<table style="max-width: 1380px;width: 100%;margin: 0 auto;">
						<tbody><tr>
							<td style="height: 56px;"></td>
						</tr>
						<tr>
							<td style="width: 100%;vertical-align: top;text-align: center;">
								<table style="margin: 0 auto;">
									<tbody><tr>
										<td style="font-size: 12px;line-height: 21px;letter-spacing: -0.28px;color: #8c8b8c;font-family:\'돋움\', Dotum, \'굴림\', Gulim, Verdana, Arial, sans-serif;">
											<div>하이디플<span style="display: inline-block;width: 26px;text-align: center;">|</span>대표이사 정호영<span style="display: inline-block;width: 26px;text-align: center;">|</span>사업자등록번호:120-81-55297 </div>
											<div>서울시 영등포구 여의대로 128 LG 트윈타워<span style="display: inline-block;width: 26px;text-align: center;">|</span><a href="mailto:admin@wedisplay.solutions" style="color: #8c8b8c;text-decoration: none;">admin@wedisplay.solutions</a><span style="display: inline-block;width: 26px;text-align: center;">|</span>통신판매업신고번호: 제 1234-123456호</div>
										</td>
									</tr>
									<tr>
										<td style="font-size: 11px;line-height: 21px;letter-spacing: -0.24px;color: #646364;font-family:\'돋움\', Dotum, \'굴림\', Gulim, Verdana, Arial, sans-serif;">COPYRIGHT ⓒ LG DISPLAY CO., LTD. ALL RIGHTS RESERVED.</td>
									</tr>
									<tr>
										<td style="height: 45px;"></td>
									</tr>
								</tbody></table>
							</td>
						</tr>
					</tbody></table>
				</td>
			</tr>
			<!-- // FOOTER -->
		</tbody>
	</table>
';
/*
$result_mail = send_mail_daum('하이디플',$data['tp_name'],$email,'WE_DISPLAY 계정 설정하기',$content,'','');

$content = addslashes($content);
$query ="insert tbl_mail_send_list
             set 
                tms_email = '{$email}'
                , tms_mmseq = '{$_SESSION['admin_idx']}'
                , tms_title = '유통사 계정 설정 메일'
                , tms_content = '{$content}'
                , tms_status  = '{$result_mail['status']}'
                , tms_message  = '{$result_mail['msg']}'
                , tms_regdate = now()";
_MQ_noreturn($query);

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='파트너 메일전송 || 전송파트너 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));


echo json_encode($result_mail);
*/
?>