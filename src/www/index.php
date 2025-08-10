<?php
// 서버단에서 include 하는 페이지
// 프론트 홈 >> collab/index.php

// 기존 위디플 세팅 - START
header("Content-Type: text/html; charset=UTF-8");

if (empty($_REQUEST['debug'])) { // 디버그 체크용
    ini_set('display_errors', 0); // 에러 표시해제
    ini_set('log_errors', 0); // 에러 기록해제
}

date_default_timezone_set('Asia/Seoul');
// 보안설정이나 프레임이 달라도 쿠키가 통하도록 설정
header('P3P: CP="ALL CURa ADMa DEVa TAIa OUR BUS IND PHY ONL UNI PUR FIN COM NAV INT DEM CNT STA POL HEA PRE LOC OTC"');
// 기존 위디플 세팅 - END

// 세션 시작
if (!session_id()) {
    session_start();
}

// Upload Max Size(10MB * 10)
ini_set('post_max_size', '200M');
ini_set('upload_max_filesize', '200M');

// $path = !empty($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '';
$request_uri = rtrim(explode('?', $_SERVER['REQUEST_URI'])[0], '/');

// PHP_SELF 가 index.php 로 잡히기때문에 REQUEST_URI 를 기준으로 변경해줌
// 오류 발생시 삭제해주세요!!
$_SERVER['PHP_SELF'] = $request_uri;

require_once __DIR__ . '/../app/index.php';

if (true) {
    $sms_params = explode("/", trim($request_uri, "/"));
    $tmp_seq = preg_replace("/[^0-9]*/s", "", $sms_params);

    if (count($sms_params) == 1 && intVal($tmp_seq[0]) > 0) {
        if(strpos($sms_params[0], 'consult') !== false) {
            Utils::page_move('/collab/member/connect_consult_view?q=' . $tmp_seq[0], '');
        } elseif (strpos($sms_params[0], 'partner') !== false) {
            Utils::page_move('/collab/partner/partner_view?seq=' . $tmp_seq[0], '');
        }
    }
}

// 관리자 IP 접근 제한 처리 config.php admin_allowed_ip 참고
/*
if (strpos($request_uri, 'cdxmanage') !== false) {
    if (!in_array(Utils::get_client_ip(), Container::instance()->resolve(Config::class)->get('admin_allowed_ip', []))) {
        Utils::page_move('/', '접근 권한이 없습니다.');
        exit;
    }
}
*/

// 템플릿 로드 >> {REQUEST_URI}.php > {REQUEST_URI}/index.php > (홈 접속시) collab/index.php > 404 Header
if (empty($request_uri)) {
    include $_SERVER['DOCUMENT_ROOT'] . '/collab/index.php';
} elseif (file_exists($_SERVER['DOCUMENT_ROOT'] . $request_uri . '.php')) {
    include $_SERVER['DOCUMENT_ROOT'] . $request_uri . '.php';
} elseif (file_exists($_SERVER['DOCUMENT_ROOT'] . $request_uri . '/index.php')) {
    include $_SERVER['DOCUMENT_ROOT'] . $request_uri . '/index.php';
} else {
    http_response_code(404);

    // 커스텀 404페이지가 필요하다면 여기 추가해주세요!!
    if (file_exists(__DIR__ . '/404.php')) {
        include __DIR__ . '/404.php';
    }
}

// 세션 잠금
if (session_id()) {
    session_write_close();
}
