<?php
Utils::check_admin_permission('partner', true);

try {
    if (!Utils::is_post())
        throw new Exception('잘못된 접근입니다.');

    Container::instance()->resolve(PartnerService::class)->add_partner_member($_POST);

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '구성원이 등록되었습니다.',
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
