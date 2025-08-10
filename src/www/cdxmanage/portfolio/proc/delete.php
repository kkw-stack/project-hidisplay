<?php
Utils::check_admin_permission('portfolio');

try {
    if (!Utils::is_post() || !Utils::get('seq', $_POST)) {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(PortfolioService::class)->remove($_POST['seq']);

    Container::instance()->resolve(SitemapService::class)->generate_portfolio();
    Container::instance()->resolve(SitemapService::class)->generate_portfolio_list();

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '성공적으로 삭제되었습니다.',
        )
    );
} catch (Exception $e) {
    Utils::send_json(
        array(
            'code' => true,
            'msg'  => $e->getMessage(),
        )
    );
}
