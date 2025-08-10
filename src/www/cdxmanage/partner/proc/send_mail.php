<?php
Utils::check_admin_permission('partner', true);

try {
    if (!Utils::is_post() || !Utils::get('seq', $_POST))
        throw new Exception('잘못된 접근입니다.');

    Container::instance()->resolve(PartnerService::class)->send_mail($_POST['seq']);

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '메일 전송에 성공하였습니다.',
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
