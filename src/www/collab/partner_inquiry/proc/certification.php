<?php
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }
    
    $otpService = Container::instance()->resolve(OtpService::class);

    if (Utils::get('action', $_POST) == 'send_certification') {
        $otpService->send(Utils::get('phone', $_POST), 'inquiry');

        Utils::send_json([
            'code' => true,
            'msg'  => '인증번호가 발송되었습니다.',
        ]);
    }

    if (Utils::get('action', $_POST) == 'certification') {
        $otpService->verify($_POST);

        Utils::send_json([
            'code' => true,
            'msg'  => '인증되었습니다.',
        ]);
    }

    throw new Exception('잘못된 접근입니다.');
} catch (Exception $e) {
    Utils::send_json([
        'code' => false,
        'msg'  => $e->getMessage(),
    ]);
}
