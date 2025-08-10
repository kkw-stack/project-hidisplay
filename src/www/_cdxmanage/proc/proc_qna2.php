<?php
header("Content-Type: text/html; charset=UTF-8");
include_once $_SERVER['DOCUMENT_ROOT'].'/lib/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
include $_SERVER['DOCUMENT_ROOT'].'/mail/mail_model.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_daum.php';


$db=db_con($_cfg['dsn']);
$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->exec("set names utf8");


// echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;

// $mEmail = $enc->encrypt("kimjun@hanbom.com");
// $mPhone = $enc->encrypt("01025466499");
// $mName = $enc->encrypt("김준엽");

$result['code']='FALSE';
$result['msg']='잘못된 접근입니다.'; 
 
@$type = $_REQUEST['type'];
@$tq_seq = $_REQUEST['tq_seq'];
@$tq_status = $_REQUEST['tq_status'];
@$tq_reContent = $_REQUEST['tq_reContent'];
//@$tq_reContent = $_REQUEST['tq_re_title'];
@$text = $_REQUEST['text'];
@$email = $_REQUEST['email'];
@$name = $_REQUEST['name'];
@$phone = $_REQUEST['phone'];


if(empty($type)){
	echo json_encode($result);
	exit;
}
$add_redate = '';
if($tq_status=='C'){
    $add_redate = ' , tq_redate = now()';
}
if($type == "삭제"){
    $query="UPDATE tbl_qna_2 SET
    tq_isDel = 'TRUE'
    WHERE tq_seq = '{$tq_seq}' ";
    $ps = pdo_query($db,$query,array());

    $result['msg']='해당 견적상담가 삭제되었습니다.';

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='견적상담 삭제 || 삭제 견적상담 : ".$tq_seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));
}else if($type=="업데이트"){
    $query="UPDATE tbl_qna_2 SET
    tq_status = '{$tq_status}'
    {$add_redate}
    WHERE tq_seq = '{$tq_seq}' ";
    $ps = pdo_query($db,$query,array());

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='견적상담 수정 || 수정 견적상담 : ".$tq_seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

    $result['msg']='해당 견적상담가 '.$text.'(으)로 변경되었습니다.';
}else if($type=="저장하기"){
    $query="UPDATE tbl_qna_2 SET
    tq_status = '{$tq_status}',
    tq_reContent = '{$tq_reContent}'
    {$add_redate}
    WHERE tq_seq = '{$tq_seq}' ";
    $ps = pdo_query($db,$query,array());
    $result['msg']='해당 견적상담가 저장되었습니다.';

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='견적상담 수정 || 수정 견적상담 : ".$tq_seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

}else if($type=="메일전송"){
    $query="UPDATE tbl_qna_2 SET
    tq_status = '{$tq_status}',
    tq_reContent = '{$tq_reContent}'
    WHERE tq_seq = '{$tq_seq}' ";
    $ps = pdo_query($db,$query,array());

    $tq_reContent = nl2br($tq_reContent);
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
									</td>
								</tr>
								<!-- //Header -->

								<tr>
									<td style="padding:0 40px">
										<table border="0" cellpadding="0" cellspacing="0" style="width:100%;">
											<tbody>
												<tr>
													<td class="fallback-text" style="padding:64px 0; font-family:\'돋움\', Dotum, \'굴림\', Gulim, Verdana, Arial, sans-serif;; font-size: 16px; line-height: 1.5; letter-spacing: -0.36px; color: #7f7f7f; text-align: center;">
														'.$tq_reContent.'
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
																		<a href="'.$site_https_link.'/collab/member/login" style="display: inline-block;  background-color: #000; font-size: 20px; letter-spacing: -0.44px; color: #fff; text-align: center; text-decoration: none; margin: 0 auto;">
																			<span style="display: inline-block; width: 472px; height: 88px; line-height: 88px; ">로그인 바로가기</span>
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
							<td style="width: 24%;text-align: left;vertical-align: top;">
								<img src="https://plus.wedisplay.solutions/plus/@resource/images/common/logo_wedisplay_02.svg" alt="하이디플">
							</td>
							<td style="width: 76%;vertical-align: top;">
								<table>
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
    $result_mail = send_mail_daum('하이디플',$name,$email,'하이디플 견적상담하기 답변 메일입니다. ',$content,'','');
    $content = addslashes($content);
    $query ="insert tbl_mail_send_list
             set 
                tms_email = '{$email}'
                , tms_mmseq = '{$_SESSION['admin_idx']}'
                , tms_title = '제휴견적상담 답변'
                , tms_content = '{$content}'
                , tms_status  = '{$result_mail['status']}'
                , tms_message  = '{$result_mail['msg']}'
                , tms_regdate = now()";
    _MQ_noreturn($query);
	*/

    //order_send_sms($phone,'고객님께서 등록하신 견적상담 내용에 대한 답변 메일이 발송되었습니다. 등록하신 이메일을 확인해 주세요. ',array(),$enc);

    $result['msg']='메일이 발송되었습니다.';

}
// else{
//     $query="INSERT tbl_qna_2 SET
//     tq_name = '{$mName}',
//     tq_phone = '{$mPhone}',
//     tq_email = '{$mEmail}',
//     tq_type = '1',
//     tq_content = '테스트데이터입니다2.',
//     tq_regdate = now()";
//     $ps = pdo_query($db,$query,array());
// }
 
$result['code']='TRUE';
echo json_encode($result);

?>