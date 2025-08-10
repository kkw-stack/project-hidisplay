<?php
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    if (!Utils::get('phone', $_POST)) {
        throw new Exception('핸드폰 번호를 입력해주세요.');
    }

    if ('clientjoin' === Utils::get('target', $_POST)) {
        $target = 'clientjoin';
    } elseif ('partnerjoin' === Utils::get('target', $_POST)) {
        $target = 'partnerjoin';
    } else {
        $target = 'partner';
    }

    $result = Container::instance()->resolve(OtpService::class)->send(Utils::get('phone',$_POST), $target);

    if (!$result) {
        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '인증번호를 전송했습니다.',
        )
    );
} catch (Exception $e) {
    Utils::send_json(array(
        'code' => false,
        'msg' => $e->getMessage(),
    ));
}

include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
$phone = $_REQUEST['phone'];
$result['result_code'] = '-100';
$result['message'] = '잘못된 접근입니다.';
$number = rand(1000,9999);
$phone = str_replace('-','',$phone);
if(empty($phone)){
    $result['message'] = '핸드폰 번호를 입력해주세요.';
    echo json_encode($result);
    exit;
}
$sms_url = "https://apis.aligo.in/send/"; // 전송요청 URL
$sms['user_id'] = "hanbomstudio";
$sms['key'] = "fx3lv5jif2tmldc1080ba0rc1qo9i5zs";//인증키
/****************** 인증정보 끝 ********************/

/****************** 전송정보 설정시작 ****************/
$_POST['msg'] = '['.$site_name.' 모바일인증] 본인확인 인증번호['.$number."]입니다. \"타인 노출 금지\""; // 메세지 내용 : euc-kr로 치환이 가능한 문자열만 사용하실 수 있습니다. (이모지 사용불가능)
$_POST['receiver'] = $phone; // 수신번호
//$_POST['destination'] = '';
$_POST['sender'] ="07075254200"; // 발신번호
$_POST['rdate'] = ''; // 예약일자 - 20161004 : 2016-10-04일기준
$_POST['rtime'] = ''; // 예약시간 - 1930 : 오후 7시30분
$_POST['testmode_yn'] = 'N'; // Y 인경우 실제문자 전송X , 자동취소(환불) 처리
$_POST['subject'] = ''; //  LMS, MMS 제목 (미입력시 본문중 44Byte 또는 엔터 구분자 첫라인)
// $_POST['image'] = '/tmp/pic_57f358af08cf7_sms_.jpg'; // MMS 이미지 파일 위치 (저장된 경로)
$_POST['msg_type'] = 'SMS'; //  SMS, LMS, MMS등 메세지 타입을 지정
// ※ msg_type 미지정시 글자수/그림유무가 판단되어 자동변환됩니다. 단, 개행문자/특수문자등이 2Byte로 처리되어 SMS 가 LMS로 처리될 가능성이 존재하므로 반드시 msg_type을 지정하여 사용하시기 바랍니다.
/****************** 전송정보 설정끝 ***************/


$sms['msg'] = stripslashes($_POST['msg']);
$sms['receiver'] = $_POST['receiver'];
//$sms['destination'] = $_POST['destination'];
$sms['sender'] = $_POST['sender'];
//$sms['rdate'] = $_POST['rdate'];
//$sms['rtime'] = $_POST['rtime'];
$sms['testmode_yn'] = empty($_POST['testmode_yn']) ? '' : $_POST['testmode_yn'];
//$sms['title'] = $_POST['subject'];
$sms['msg_type'] = $_POST['msg_type'];


// 만일 $_FILES 로 직접 Request POST된 파일을 사용하시는 경우 move_uploaded_file 로 저장 후 저장된 경로를 사용하셔야 합니다.
if(!empty($_FILES['image']['tmp_name'])) {
	$tmp_filetype = mime_content_type($_FILES['image']['tmp_name']);
	if($tmp_filetype != 'image/png' && $tmp_filetype != 'image/jpg' && $tmp_filetype != 'image/jpeg') $_POST['image'] = '';
	else {
		$_savePath = "./".uniqid(); // PHP의 권한이 허용된 디렉토리를 지정
		if(move_uploaded_file($_FILES['file']['tmp_name'], $_savePath)) {
			$_POST['image'] = $_savePath;
		}
	}
}
// 이미지 전송 설정
if(!empty($_POST['image'])) {
	if(file_exists($_POST['image'])) {
		$tmpFile = explode('/',$_POST['image']);
		$str_filename = $tmpFile[sizeof($tmpFile)-1];
		$tmp_filetype = mime_content_type($_POST['image']);
		if ((version_compare(PHP_VERSION, '5.5') >= 0)) { // PHP 5.5버전 이상부터 적용
			$sms['image'] = new CURLFile($_POST['image'], $tmp_filetype, $str_filename);
			curl_setopt($oCurl, CURLOPT_SAFE_UPLOAD, true);
		} else {
			$sms['image'] = '@'.$_POST['image'].';filename='.$str_filename. ';type='.$tmp_filetype;
		}
	}
}
/*****/
$host_info = explode("/", $sms_url);
$port = $host_info[0] == 'https:' ? 443 : 80;




$oCurl = curl_init();
curl_setopt($oCurl, CURLOPT_PORT, $port);
curl_setopt($oCurl, CURLOPT_URL, $sms_url);
curl_setopt($oCurl, CURLOPT_POST, 1);
curl_setopt($oCurl, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($oCurl, CURLOPT_POSTFIELDS, $sms);
curl_setopt($oCurl, CURLOPT_SSL_VERIFYPEER, FALSE);
$ret = curl_exec($oCurl);
curl_close($oCurl);

//echo $ret;
echo $ret;
$retArr = json_decode($ret);
$phone = $enc->encrypt($phone);
if($retArr->message=='success'){
    $query = "insert tbl_phone_certification set
               tpc_phone = '{$phone}',
               tpc_number =  '{$number}',
               tpc_regdate = now()";
    _MQ_noreturn($query);
}
exit;
//$retArr = json_decode($ret); // 결과배열
//echo "<xmp>";
//print_r($retArr);
//echo "</xmp>";
// print_r($retArr); // Response 출력 (연동작업시 확인용)

/**** Response 항목 안내 ****
// result_code : 전송성공유무 (성공:1 / 실패: -100 부터 -999)
// message : success (성공시) / reserved (예약성공시) / 그외 (실패상세사유가 포함됩니다)
// msg_id : 메세지 고유ID = 고유값을 반드시 기록해 놓으셔야 sms_list API를 통해 전화번호별 성공/실패 유무를 확인하실 수 있습니다
// error_cnt : 에러갯수 = receiver 에 포함된 전화번호중 문자전송이 실패한 갯수
// success_cnt : 성공갯수 = 이동통신사에 전송요청된 갯수
// msg_type : 전송된 메세지 타입 = SMS / LMS / MMS (보내신 타입과 다른경우 로그로 기록하여 확인하셔야 합니다)
/**** Response 예문 끝 ****/

?>
