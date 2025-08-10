<?php
Utils::check_admin_permission('partner', true);

try {
    if (!Utils::is_post() || !Utils::get('seq', $_POST))
        throw new Exception('잘못된 접근입니다.');

    Container::instance()->resolve(PartnerService::class)->partner_member_remove($_POST['seq'], $_POST['mem'], $_POST['pseq']);

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '성공적으로 삭제되었습니다.'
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
