<?php
Utils::check_admin_permission('popup', true);

try {
    if (!Utils::is_post())
        throw new Exception('잘못된 접근입니다.');

    Container::instance()->resolve(PopupService::class)->update_show_status($_POST);


    Utils::send_json(
        array(
            'code' => true,
            'msg'  => "{$_POST['returntext']}처리 되었습니다.",
        )
    );
} catch (Exception $e) {
    $result['msg'] = $e->getMessage();
    Utils::send_json(
        array(
            'code' => false,
            'msg'  => $e->getMessage(),
        )
    );
}
