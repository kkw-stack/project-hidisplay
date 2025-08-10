<?php
Utils::check_admin_permission('quotation', true);

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(QuotationService::class)->save_partner_content($_POST, Utils::format_file_inputs($_FILES));

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '파트너스 전달 정보를 저장하였습니다.',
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
