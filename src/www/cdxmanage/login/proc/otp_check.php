<?php
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    $result = Container::instance()->resolve(AdminAuthService::class)->login_with_otp($_POST);

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => "{$result['mm_name']}님 환영합니다.",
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
