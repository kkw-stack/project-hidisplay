<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    //$result = Container::instance()->resolve(OtpService::class)->send_email($_POST);

    if (!$result) {
        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '인증번호 이메일을 전송했습니다.',
        )
    );
} catch (Exception $e) {
    Utils::send_json(
        array(
            'code' => false,
            'msg'  => $e->getMessage(),
        )
    );
}