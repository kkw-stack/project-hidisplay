<?php
Utils::check_admin_permission('quotation');

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(SmsService::class)->self_send_sms($_POST);

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => 'SMS 직접 발송을 성공하였습니다.',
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
