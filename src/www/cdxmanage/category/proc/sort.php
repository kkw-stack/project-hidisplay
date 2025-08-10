<?php
if (Utils::get('type', $_POST) == 'N') {
    Utils::check_admin_permission(array('news'), true);
} else {
    Utils::check_admin_permission(array('portfolio', 'news'), true);
}

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(CategoryService::class)->update_sort($_POST);

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '카테고리 순서가 저장되었습니다.',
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
