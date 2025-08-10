<?php
Utils::check_admin_permission('quotation', true);

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(QuotationService::class)->send_partner($_POST);

    Utils::send_json(
        [
            'code'   => true,
            'msg'    => '파트너스 연결 SMS 및 메일 발송 완료하였습니다.',
            'sended' => date('Y.m.d H:i 발송완료'),
        ]
    );
} catch (Exception $e) {
    Utils::send_json(
        [
            'code' => false,
            'msg'  => $e->getMessage(),
        ]
    );
}
