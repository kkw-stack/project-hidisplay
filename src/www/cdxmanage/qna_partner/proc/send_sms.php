<?php
try {
    $result = Container::instance()->resolve(QnaPartnerService::class)->send_sms(Utils::get('phone', $_POST));

    if (empty($result)) {
        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    Utils::send_json(
        array(
            'code' => true,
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
