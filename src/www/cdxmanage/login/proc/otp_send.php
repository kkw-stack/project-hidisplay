<?php
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    if (!Utils::get('phone', $_POST)) {
        throw new Exception('핸드폰 번호를 입력해주세요.');
    }

    $result = Container::instance()->resolve(OtpService::class)->send(Utils::get('phone',$_POST), 'admin');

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
    Utils::send_json(
        array(
            'code' => false,
            'msg'  => $e->getMessage(),
        )
    );
}
