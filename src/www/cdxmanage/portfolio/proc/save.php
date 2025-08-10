<?php
Utils::check_admin_permission('portfolio', true);

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(PortfolioService::class)->save($_POST, Utils::format_file_inputs($_FILES));

    Container::instance()->resolve(SitemapService::class)->generate_portfolio();
    Container::instance()->resolve(SitemapService::class)->generate_portfolio_list();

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
