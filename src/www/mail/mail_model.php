<?php
/**
 * 문의 답변  메일발송
 **/
function sendmail_qna($name,$email,$content){
    $to_name =  "[하이디플] 문의 주신 내용에 대해 답변 드립니다."; 
    $to_email = $email;
    $to_from = '하이디플';
    $mm_name = $name;
    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html lang="ko" xmlns="http://www.w3.org/1999/xhtml">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta content="IE=edge" http-equiv="X-UA-Compatible" />
	    <meta content="telephone=no" name="format-detection" />
        <title>'.$to_from.'</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no"/>
        <meta name="format-detection" content="telephone=no">
        <title>하이디플</title>
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>

    <body>
        <div style="width:100%;min-width:320px;max-width:1000px;margin:50px auto;overflow:hidden;box-shadow: 0 10px 20px rgba(0,0,0,0.19), 0 6px 6px rgba(0,0,0,0.23);">
        <!--[if mso]>
        <style type=”text/css”>
        .fallback-text {
        font-family: Arial, sans-serif;
        }
        </style>
        <![endif]-->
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
        <div style="margin:0;padding:32px 60px 0;width:100px;">
            <a href="https://hidipl.com" target="_blank">
                <img src="https://hidipl.com/@resource/images/common/logo_hidipl.svg" alt="하이디플" style="display:block;margin:0;width:100%;">
            </a>
        </div>
        <div style="margin:0;padding:40px 70px 120px;font-family: Helvetica, Arial, Calibri, sans-serif;font-size: 16px;line-height:1.4;text-align: left;color: #555">

            [답변 내용] <br /><br />
            '.$content.'
        </div>

            <div style="margin:0;padding:32px 60px;background:#f9f9f9;">
                <p class="fallback-text" style="margin:0;font-size: 12px;line-height:1.5;letter-spacing: .6px;text-align: left;color: #666;">Copyright 2022 하이디플 CO.,LTD. All Rights Reserved.</p>
            </div>
        </div>
        <script>
        console.log("zdsfsa");
        </script>
    </body>
    </html>';
//    $zzz = send_mail($mm_name, $to_email, $to_name, $html, null, null,$to_from);
    return $html;
}


/**
 * 임시비밀번호  메일발송
 **/
function sendmail_temporaryPW($name,$email,$content){
    $to_name =  "하이디플 임시비밀번호 전달";
    $to_email = $email;
    $to_from = '하이디플';
    $mm_name = $name;
    $html = '<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<title>하이디플</title>
	<meta content="IE=edge" http-equiv="X-UA-Compatible" />
	<meta content="telephone=no" name="format-detection" />
</head>

<body style="margin: 0; padding:0;">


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
						<table cellpadding="0" cellspacing="0" style="width:100%; background-color:#fafafa;">
                            <tbody>
                                <tr>
                                    <td style="padding:52px 0">
                                        <!--  폰트 -->
                                        <div style="max-width:1380px;width: 100%;margin:0 auto">
                                            <table cellpadding="0" cellspacing="0"
                                                style="max-width:1380px;width:100%;background-color:#fff;border: 1px solid #ededed;-webkit-text-size-adjust:100%;text-align:left">
                                                <tbody>
                                                    <!-- Header -->
                                                    <tr>
                                                        <td
                                                            style="max-width:1380px;width:100%;font-size: 18px; line-height: 1.5; letter-spacing: -0.36px; color: #000; text-align: center; padding: 120px 0 0;">
                                                            <img src="https://hidipl.com/@resource/images/mail/logo_hidipl.png" alt="하이디플" style="display:block; margin: 0 auto">
                                                            <p style="font-weight: 500; margin: 32px auto 0;">하이디플 관리자 발신 이메일 입니다.</p>
                                                        </td>
                                                    </tr>
                                                    <!-- //Header -->

                                                    <tr>
                                                        <td >
                                                            <table cellpadding="0" cellspacing="0" style="width:100%;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="padding:64px 0;font-size: 16px; line-height: 1.5; letter-spacing: -0.36px; color: #7f7f7f; text-align: center;">
                                                                            안녕하세요, 하이디플 관리자 입니다.<br>
                                                                            <br>
                                                                            본 메일은 <span><?php Utils::the("tm_name", $member); ?>(<?php Utils::the("tm_email", $member); ?>)</span> 회원님의 임시 비밀번호를 안내해 드리기 위한 메일입니다.
                                                                            <br>
                                                                            <br>
                                                                            임시 비밀번호 : <?php echo $new_password; ?>
                                                                            <br>
                                                                            <br>
                                                                            임시 비밀번호를 사용해서 로그인 하신후 마이페이지에서 바로 비밀번호를 변경해주세요.
                                                                            <br>
                                                                            <br>
                                                                            감사합니다.
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td
                                                                            style="padding-top:64px; border-top: 1px solid  #ededed; font-size: 16px; line-height: 1.5; letter-spacing: -0.36px; color: #000; text-align: center;">
                                                                            <div style="font-weight: 500;">임시 비밀번호 : <?php echo $new_password; ?></div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td height="32"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-bottom: 175px;">
                                                                            <table cellpadding="0" cellspacing="0" style="width:100%;">
                                                                                <tr>
                                                                                    <td width="414" height="88"></td>
                                                                                    <td width="472" height="88">
                                                                                        <div style="width: 100%; height: 100%; text-align: center;">
                                                                                            <a href="https://hidipl.com/collab/member/login" style="display: inline-block;  background-color: #000; font-size: 20px; letter-spacing: -0.44px; color: #fff; text-align: center; text-decoration: none; margin: 0 auto;">
                                                                                                <span style="display: inline-block; width: 472px; height: 88px; line-height: 88px; ">로그인 하기</span>
                                                                                            </a>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td width="414" height="88"></td>
                                                                                </tr>
                                                                            </table>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                                <!-- FOOTER -->
                                <tr>
                                    <td style="background-color: #202020;">
                                        <table cellpadding="0" cellspacing="0" style="max-width: 1380px;width: 100%;margin: 0 auto;">
                                            <tr>
                                                <td style="height: 56px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="width: 100%;vertical-align: top;text-align: center;">
                                                    <table cellpadding="0" cellspacing="0" style="width:100%;">
                                                        <tr>
                                                            <td style="font-size: 12px;line-height: 21px;letter-spacing: -0.28px;color: #8c8b8c;">
                                                                <div>하이디플<span style="display: inline-block;width: 26px;text-align: center;">|</span>대표 임경호<span style="display: inline-block;width: 26px;text-align: center;">|</span>사업자등록번호 000-00-00000 </div>
                                                                <div>서울시 00000000<span style="display: inline-block;width: 26px;text-align: center;">|</span><a href="mailto:khlim@hidipl.com" style="color: #8c8b8c;text-decoration: none;">khlim@hidipl.com</a><span style="display: inline-block;width: 26px;text-align: center;">|</span>통신판매업신고번호 제0000-서울영등포-000-0000호</div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size: 11px;line-height: 21px;letter-spacing: -0.24px;color: #646364;">Copyright 2025. 하이디플 Co. All Rights Reserved.</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="height: 45px;"></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <!-- // FOOTER -->
                            </tbody>
                        </table>
</body>

</html>
';
//    $zzz = send_mail($mm_name, $to_email, $to_name, $html, null, null,$to_from);
    
   return $html;
}

/**
 * 계약 재검토
 **/
function sendmail_temporary_reassess($name,$email,$content){
    $to_name =  "[하이디플] 견적 검토 요청";
    $to_email = $email;
    $to_from = '하이디플';
    $mm_name = $name;
    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta content="IE=edge" http-equiv="X-UA-Compatible" />
	    <meta content="telephone=no" name="format-detection" />
        <title>'.$to_from.'</title>
    </head>

    <body>
        <div style="width:100%;min-width:320px;max-width:1000px;margin:50px auto;overflow:hidden;box-shadow: 0 10px 20px rgba(0,0,0,0.19), 0 6px 6px rgba(0,0,0,0.23);">
        <!--[if mso]>
        <style type=”text/css”>
        .fallback-text {
        font-family: Arial, sans-serif;
        }
        </style>
        <![endif]-->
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
        <div style="margin:0;padding:32px 60px 0;width:100px;">
            <a href="https://hidipl.com" target="_blank">
                <img src="https://hidipl.com/@resource/images/common/logo_hidipl.svg" alt="하이디플" style="display:block;margin:0;width:100%;">
            </a>
        </div>
        <div style="margin:0;padding:40px 70px 120px;font-family: Helvetica, Arial, Calibri, sans-serif;font-size: 16px;line-height:1.4;text-align: left;color: #555">

            '.$content.'
        </div>

            <div style="margin:0;padding:32px 60px;background:#f9f9f9;">
                <p class="fallback-text" style="margin:0;font-size: 12px;line-height:1.5;letter-spacing: .6px;text-align: left;color: #666;">Copyright 2022 파라솔 CO.,LTD. All Rights Reserved.</p>
            </div>
        </div>
    </body>
    </html>';
    $zzz = send_mail($mm_name, $to_email, $to_name, $html, null, null,$to_from);


}

/**
 * 타입변경  메일발송
 **/
function sendmail_changeType($title,$name,$email,$content){
    $to_name =  $title;
    $to_email = $email;
    $to_from = '하이디플';
    $mm_name = $name;
    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html lang="ko" xmlns="http://www.w3.org/1999/xhtml">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta content="IE=edge" http-equiv="X-UA-Compatible" />
	    <meta content="telephone=no" name="format-detection" />
        <title>'.$to_from.'</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no"/>
        <meta name="format-detection" content="telephone=no">
        <title>하이디플</title>
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>

    <body>
        <div style="width:100%;min-width:320px;max-width:1000px;margin:50px auto;overflow:hidden;box-shadow: 0 10px 20px rgba(0,0,0,0.19), 0 6px 6px rgba(0,0,0,0.23);">
        <!--[if mso]>
        <style type=”text/css”>
        .fallback-text {
        font-family: Arial, sans-serif;
        }
        </style>
        <![endif]-->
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
        <div style="margin:0;padding:32px 60px 0;width:100px;">
            <a href="https://hidipl.com/" target="_blank">
                <img src="https://hidipl.com/@resource/images/common/logo_hidipl.svg" alt="하이디플" style="display:block;margin:0;width:100%;">
            </a>
        </div>
        <div style="margin:0;padding:40px 70px 120px;font-family: Helvetica, Arial, Calibri, sans-serif;font-size: 16px;line-height:1.4;text-align: left;color: #555">

            '.$content.'
        </div>

            <div style="margin:0;padding:32px 60px;background:#f9f9f9;">
                <p class="fallback-text" style="margin:0;font-size: 12px;line-height:1.5;letter-spacing: .6px;text-align: left;color: #666;">Copyright 2022 하이디플 CO.,LTD. All Rights Reserved.</p>
            </div>
        </div>
    </body>
    </html>';
    $zzz = send_mail($mm_name, $to_email, $to_name, $html, null, null,$to_from);
    
    
}

/**
 * 견적취소  메일발송
 **/
function sendmail_cancleQuotation($name,$email,$content){
    $to_name =  "[하이디플] 프로젝트 취소 알림";
    $to_email = $email;
    $to_from = '하이디플';
    $mm_name = $name;
    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta content="IE=edge" http-equiv="X-UA-Compatible" />
	    <meta content="telephone=no" name="format-detection" />
        <title>'.$to_from.'</title>
    </head>

    <body>
        <div style="width:100%;min-width:320px;max-width:1000px;margin:50px auto;overflow:hidden;box-shadow: 0 10px 20px rgba(0,0,0,0.19), 0 6px 6px rgba(0,0,0,0.23);">
        <!--[if mso]>
        <style type=”text/css”>
        .fallback-text {
        font-family: Arial, sans-serif;
        }
        </style>
        <![endif]-->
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
        <div style="margin:0;padding:32px 60px 0;width:100px;">
            <a href="https://hidipl.com/" target="_blank">
                <img src="https://hidipl.com/@resource/images/common/logo_hidipl.svg" alt="하이디플" style="display:block;margin:0;width:100%;">
            </a>
        </div>
        <div style="margin:0;padding:40px 70px 120px;font-family: Helvetica, Arial, Calibri, sans-serif;font-size: 16px;line-height:1.4;text-align: left;color: #555">

            '.$content.'
        </div>

            <div style="margin:0;padding:32px 60px;background:#f9f9f9;">
                <p class="fallback-text" style="margin:0;font-size: 12px;line-height:1.5;letter-spacing: .6px;text-align: left;color: #666;">Copyright 2022 하이디플 CO.,LTD. All Rights Reserved.</p>
            </div>
        </div>
    </body>
    </html>';
    $zzz = send_mail($mm_name, $to_email, $to_name, $html, null, null,$to_from);
    
    
}
?>