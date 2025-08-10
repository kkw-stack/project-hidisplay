<?php
Utils::check_admin_permission('quotation', true);

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(QuotationService::class)->delete_partner($_POST);

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '파트너스 연결 정보를 삭제하였습니다.',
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
