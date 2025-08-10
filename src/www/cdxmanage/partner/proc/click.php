<?php
Utils::check_admin_permission('partner', true);

try {
    if (!Utils::is_post())
        throw new Exception('잘못된 접근입니다.');

    $count = Container::instance()->resolve(PartnerService::class)->get_click_data($_POST);

    Utils::send_json(
        array(
            'code'  => true,
            'count' => $count,
            'msg'   => '불러오기 성공.',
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
