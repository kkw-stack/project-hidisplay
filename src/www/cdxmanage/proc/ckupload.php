<?php
Utils::check_admin_permission('', true);

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    $result = Container::instance()->resolve(CKEditorService::class)->upload(Utils::format_file_inputs($_FILES));
    $path_info = pathinfo($result);

    Utils::send_json(
        array(
            'uploaded' => true,
            'filename' => Utils::get('basename', $path_info),
            'url'      => $result,
        )
    );

    throw new Exception('잘못된 접근입니다.');
} catch (Exception $e) {
    Utils::send_json(
        array(
            'uploaded' => false,
            'error'    => array(
                'message' => $e->getMessage(),
            ),
        )
    );
}
