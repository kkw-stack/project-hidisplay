<?php
Utils::check_admin_permission('partner', true);

try {
    if (!Utils::is_post() || !Utils::get('seq', $_POST))
        throw new Exception('잘못된 접근입니다.');

    Container::instance()->resolve(QnaService::class)->send_mail($_POST['seq']);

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
