<?php
Utils::check_admin_permission('quotation', true);

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(QuotationService::class)->save_partner($_POST);

    Utils::send_json(
        [
            'code' => true,
            'msg'  => '파트너스 연결 정보를 저장하였습니다.',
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
