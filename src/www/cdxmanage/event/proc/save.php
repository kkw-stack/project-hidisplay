<?php
Utils::check_admin_permission('event', true);

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(EventService::class)->save($_POST, Utils::format_file_inputs($_FILES));

    Container::instance()->resolve(SitemapService::class)->generate_event();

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
