<?php
Utils::check_admin_permission('quotation', true);

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(QuotationService::class)->save_answer($_POST);

    if (Utils::get('prevent_send', $_POST)) {
        Utils::send_json(
            array(
                'code' => true,
                'msg'  => '답변 내용이 저장되었습니다.',
            )
        );
    } else {
        Utils::send_json(
            array(
                'code' => true,
                'msg'  => 'SMS 및 메일 발송 완료하였습니다.',
            )
        );
    }
} catch (Exception $e) {
    Utils::send_json(
        array(
            'code' => false,
            'msg'  => $e->getMessage(),
        )
    );
}
