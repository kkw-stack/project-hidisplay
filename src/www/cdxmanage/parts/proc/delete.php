<?php
Utils::check_admin_permission('parts');

try {
    if (!Utils::is_post() || !Utils::get('seq', $_POST))
        throw new Exception('잘못된 접근입니다.');

    $result = Container::instance()->resolve(PartService::class)->remove($_POST['seq']);

    Utils::add_admin_log("부품업체 삭제 || 삭제 부품업체 : {$result}");

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '성공적으로 삭제되었습니다.',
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
