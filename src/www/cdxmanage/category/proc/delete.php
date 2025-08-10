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

    Container::instance()->resolve(CategoryService::class)->delete($_POST);

    Container::instance()->resolve(SitemapService::class)->generate_newscast_list();
    Container::instance()->resolve(SitemapService::class)->generate_partner_list();
    Container::instance()->resolve(SitemapService::class)->generate_portfolio_list();

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '카테고리가 삭제되었습니다.',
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
