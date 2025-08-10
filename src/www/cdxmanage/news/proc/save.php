<?php
Utils::check_admin_permission('news');

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(NewsService::class)->save($_POST, Utils::format_file_inputs($_FILES));

    Container::instance()->resolve(SitemapService::class)->generate_newscast();
    Container::instance()->resolve(SitemapService::class)->generate_newscast_list();

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => 'D 이야기가 저장되었습니다.',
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
