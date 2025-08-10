<?php
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    $result = Container::instance()->resolve(AdminAuthService::class)->login($_POST);

    /*
    if (Utils::is_jt()) { // JT
        Utils::send_json(
            array(
                'code'   => true,
                'opt'    => false,
                'mm_seq' => $result['mm_seq'],
                'msg'    => "[JT] {$result['mm_name']}님 환영합니다.",
            )
        );
    }

    if (Utils::get('otp_phone', $result)) {
        Utils::send_json(
            array(
                'code'   => true,
                'otp'    => true,
                'mm_seq' => $result['mm_seq'],
            )
        );
    } else {
        throw new Exception('등록된 OTP 휴대폰번호가 존재하지 않습니다.');
    }
    */

    Utils::send_json(
        array(
            'code'   => true,
            'otp'    => false,
            'mm_seq' => $result['mm_seq'],
        )
    );
} catch (Exception $e) {
    Container::instance()->resolve(AdminAuthService::class)->remove_admin_session();

    Utils::send_json(
        array(
            'code' => false,
            'msg'  => $e->getMessage(),
        )
    );
}
