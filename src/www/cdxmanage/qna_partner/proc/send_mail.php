<?php
Utils::check_admin_permission('qna_partner', true);

try {
    if (empty(Utils::is_post()) || empty(Utils::get('seq', $_POST))) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(QnaPartnerService::class)->send_mail($_POST['seq']);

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
