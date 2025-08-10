<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/mail/mail_model.php';

$seq = getRequestDataBody()['seq'];
$csType = getRequestDataBody()['csType'];
$tq_name = getRequestDataBody()['tq_name'];
$csType = getRequestDataBody()['csType'];
$tq_category = getRequestDataBody()['tq_category'];
$tq_companyName = getRequestDataBody()['tq_companyName'];
$tq_phone = getRequestDataBody()['tq_phone'];
$tq_mail = getRequestDataBody()['tq_mail'];
$tq_contents = getRequestDataBody()['tq_contents'];
$tq_managerName = getRequestDataBody()['tq_managerName'];
$file_data = getRequestDataBody()['file_data'];
$email = getRequestDataBody()['email'];
$tq_address = getRequestDataBody()['tq_address'];

//echo('<pre>');print_r($file_data);echo('</pre>');exit;

if(empty($csType) || empty($email) || empty($seq)){
    exit;
}



/**
 * 메일발송
 **/
$get_question_title = array('C'=>"고객 문의",'P'=>"협력업체 문의",'A'=>"가맹 문의",'M'=>"제휴·마케팅 문의");
$get_category_title = array('1'=>"문의",'2'=>"칭찬",'3'=>"제안",'4'=>"불만");
$tq_category = $get_category_title[$tq_category];
$to_name =  $get_question_title[$csType]."가 접수되었습니다.";
$to_name2 = $get_question_title[$csType];
// echo('<pre>');print_r($to_name);echo('</pre>');exit;
$to_email = $email;
$to_from = "DAL.KOMM";
$html = "";
function sendmail_custom_customer($email,$to_name,$tq_name,$tq_phone,$tq_mail,$tq_category,$tq_contents,$seq,$csType,$to_name2){
    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta content="IE=edge" http-equiv="X-UA-Compatible" />
	    <meta content="telephone=no" name="format-detection" />
        <title>DAL.KOMM</title>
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
            @import url("https://cdn.jsdelivr.net/gh/moonspam/NanumSquare@1.0/nanumsquare.css");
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
            <img src="https://dalkomm.com/@resource/images/Logo_Dalkomm100px.png" alt="DAL.KOMM" style="display:block;margin:0;width:100%;">
        </div>
        <div style="margin:0;padding:40px 70px 60px;font-family: "NanumSquare", sans-serif;font-size: 16px;line-height:1.4;text-align: left;color: #000">

            <p class="fallback-text" style="font-size: 32px;text-align: left;color: #000;font-weight:bold;margin: 40px 0;">
                <span style="color:#ff6f00">'.$to_name2.'</span>가 접수되었습니다.
            </p>

            <div>
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                    성함
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_name.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                    번호
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_phone.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                    메일
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_mail.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                    문의종류
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_category.'
                </span>
            </div>
            <div style="margin-top: 19px;margin-bottom: 60px;">
                <p class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:block; margin-bottom: 19px;">
                    문의 내용
                </p>
                <span class="fallback-text" style="font-size: 16px;text-align: left; line-height: 1.75;">
                    '.$tq_contents.'
                </span>
            </div>

        </div>

        <div style="margin:0;padding:32px 60px;background:#f9f9f9;">
            <p class="fallback-text" style="margin:0;font-size: 12px;line-height:1.5;letter-spacing: .6px;text-align: left;color: #666;">Copyright DAL.KOMM CO.,LTD. All Rights Reserved.</p>
        </div>
    </body>
    </html>';
    $zzz = send_mail2("DAL.KOMM", $email, $to_name, $html, null, null,'DAL.KOMM');
}
function sendmail_custom_partner($email,$to_name,$tq_companyName,$tq_managerName,$tq_phone,$tq_mail,$tq_contents,$seq,$csType,$file_data,$to_name2){
    $file_query = "";
    if(!empty($file_data)){
        $file_query .= '
        <div style="margin-top: 19px;">
            <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
            관련자료
            </span>
            <span class="fallback-text" style="font-size: 16px;text-align: left;">
                <a href="https://dalkomm.com'.$file_data.'" download>다운로드</a>
            </span>
        </div>';
    }
    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta content="IE=edge" http-equiv="X-UA-Compatible" />
	    <meta content="telephone=no" name="format-detection" />
        <title>DAL.KOMM</title>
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
            @import url("https://cdn.jsdelivr.net/gh/moonspam/NanumSquare@1.0/nanumsquare.css");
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
            <img src="https://dalkomm.com/@resource/images/Logo_Dalkomm100px.png" alt="DAL.KOMM" style="display:block;margin:0;width:100%;">
        </div>
        <div style="margin:0;padding:40px 70px 60px;font-family: "NanumSquare", sans-serif;font-size: 16px;line-height:1.4;text-align: left;color: #000">

            <p class="fallback-text" style="font-size: 32px;text-align: left;color: #000;font-weight:bold;margin: 40px 0;">
                <span style="color:#ff6f00">'.$to_name2.'</span>가 접수되었습니다.
            </p>

            <div>
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                업체명
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_companyName.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                담당자 이름
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_managerName.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                연락처
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_phone.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                이메일
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_mail.'
                </span>
            </div>
            '.$file_query.'
            <div style="margin-top: 19px;margin-bottom: 60px;">
                <p class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:block; margin-bottom: 19px;">
                    문의 내용
                </p>
                <span class="fallback-text" style="font-size: 16px;text-align: left; line-height: 1.75;">
                    '.$tq_contents.'
                </span>
            </div>

        </div>

            <div style="margin:0;padding:32px 60px;background:#f9f9f9;">
                <p class="fallback-text" style="margin:0;font-size: 12px;line-height:1.5;letter-spacing: .6px;text-align: left;color: #666;">Copyright DAL.KOMM CO.,LTD. All Rights Reserved.</p>
            </div>
    </body>
    </html>';
    $zzz = send_mail2("DAL.KOMM", $email, $to_name, $html, null, null,'DAL.KOMM');
}
function sendmail_custom_franchisee($email,$to_name,$tq_name,$tq_phone,$tq_mail,$tq_address,$tq_contents,$seq,$csType,$to_name2){
    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta content="IE=edge" http-equiv="X-UA-Compatible" />
	    <meta content="telephone=no" name="format-detection" />
        <title>DAL.KOMM</title>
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
            @import url("https://cdn.jsdelivr.net/gh/moonspam/NanumSquare@1.0/nanumsquare.css");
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
            <img src="https://dalkomm.com/@resource/images/Logo_Dalkomm100px.png" alt="DAL.KOMM" style="display:block;margin:0;width:100%;">
        </div>
        <div style="margin:0;padding:40px 70px 60px;font-family: "NanumSquare", sans-serif;font-size: 16px;line-height:1.4;text-align: left;color: #000">

            <p class="fallback-text" style="font-size: 32px;text-align: left;color: #000;font-weight:bold;margin: 40px 0;">
                <span style="color:#ff6f00">'.$to_name2.'</span>가 접수되었습니다.
            </p>

            <div>
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                    성함
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_name.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                    번호
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_phone.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                가맹 희망지역
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_address.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                메일
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_mail.'
                </span>
            </div>
            <div style="margin-top: 19px;margin-bottom: 60px;">
                <p class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:block; margin-bottom: 19px;">
                    문의 내용
                </p>
                <span class="fallback-text" style="font-size: 16px;text-align: left; line-height: 1.75;">
                    '.$tq_contents.'
                </span>
            </div>
        </div>

        <div style="margin:0;padding:32px 60px;background:#f9f9f9;">
            <p class="fallback-text" style="margin:0;font-size: 12px;line-height:1.5;letter-spacing: .6px;text-align: left;color: #666;">Copyright DAL.KOMM CO.,LTD. All Rights Reserved.</p>
        </div>
    </body>
    </html>';
    $zzz = send_mail2("DAL.KOMM", $email, $to_name, $html, null, null,'DAL.KOMM');
}
function sendmail_custom_marketing($email,$to_name,$tq_companyName,$tq_managerName,$tq_phone,$tq_mail,$tq_contents,$seq,$csType,$file_data,$to_name2){
    $file_query = "";
    if(!empty($file_data)){
        $file_query .= '
        <div style="margin-top: 19px;">
            <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
            관련자료
            </span>
            <span class="fallback-text" style="font-size: 16px;text-align: left;">
                <a href="https://dalkomm.com'.$file_data.'" download>다운로드</a>
            </span>
        </div>';
    }
    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta content="IE=edge" http-equiv="X-UA-Compatible" />
	    <meta content="telephone=no" name="format-detection" />
        <title>DAL.KOMM</title>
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
            @import url("https://cdn.jsdelivr.net/gh/moonspam/NanumSquare@1.0/nanumsquare.css");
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
            <img src="https://dalkomm.com/@resource/images/Logo_Dalkomm100px.png" alt="DAL.KOMM" style="display:block;margin:0;width:100%;">
        </div>
        <div style="margin:0;padding:40px 70px 60px;font-family: "NanumSquare", sans-serif;font-size: 16px;line-height:1.4;text-align: left;color: #000">

            <p class="fallback-text" style="font-size: 32px;text-align: left;color: #000;font-weight:bold;margin: 40px 0;">
                <span style="color:#ff6f00">'.$to_name2.'</span>가 접수되었습니다.
            </p>

            <div>
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                업체명
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_companyName.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                담당자 이름
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_managerName.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                연락처
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_phone.'
                </span>
            </div>
            <div style="margin-top: 19px;">
                <span class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:inline-block;">
                이메일
                </span>
                <span class="fallback-text" style="font-size: 16px;text-align: left;">
                    '.$tq_mail.'
                </span>
            </div>
            '.$file_query.'
            <div style="margin-top: 19px;margin-bottom: 60px;">
                <p class="fallback-text" style="font-size: 16px; font-weight: bold;width: 120px;text-align: left;display:block; margin-bottom: 19px;">
                    문의 내용
                </p>
                <span class="fallback-text" style="font-size: 16px;text-align: left; line-height: 1.75;">
                    '.$tq_contents.'
                </span>
            </div>
        </div>

        <div style="margin:0;padding:32px 60px;background:#f9f9f9;">
            <p class="fallback-text" style="margin:0;font-size: 12px;line-height:1.5;letter-spacing: .6px;text-align: left;color: #666;">Copyright DAL.KOMM CO.,LTD. All Rights Reserved.</p>
        </div>
    </body>
    </html>';
    $zzz = send_mail2("DAL.KOMM", $email, $to_name, $html, null, null,'DAL.KOMM');
}

if($csType == "C"){
    sendmail_custom_customer($email,$to_name,$tq_name,$tq_phone,$tq_mail,$tq_category,$tq_contents,$seq,$csType,$to_name2);
}else if($csType == "P"){
    sendmail_custom_partner($email,$to_name,$tq_companyName,$tq_managerName,$tq_phone,$tq_mail,$tq_contents,$seq,$csType,$file_data,$to_name2);
}else if($csType == "A"){
    sendmail_custom_franchisee($email,$to_name,$tq_name,$tq_phone,$tq_mail,$tq_address,$tq_contents,$seq,$csType,$to_name2);
}else if($csType == "M"){
    sendmail_custom_marketing($email,$to_name,$tq_companyName,$tq_managerName,$tq_phone,$tq_mail,$tq_contents,$seq,$csType,$file_data,$to_name2);
}
        
?>