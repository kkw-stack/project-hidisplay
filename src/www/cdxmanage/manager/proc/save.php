<?php
try {
    $result = Container::instance()->resolve(AdminAuthService::class)->save($_POST);

    if (!$result) {
        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    Utils::add_admin_log("내정보수정 : {$result}");

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '성공적으로 저장되었습니다.',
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
