<?php
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    $result = Container::instance()->resolve(PartnerService::class)->get_download_save($_POST);

    if ($result) {
        $bot_mail = Utils::get_antispambot($result);

        Utils::send_json(
            array(
                'code'  => true,
                'msg'   => '다운로드 되었습니다.'
            )
        );
    }

    throw new Exception('처리 중 오류가 발생했습니다.');
} catch (Exception $e) {
    Utils::send_json(
        array(
            'code' => false,
            'msg'  => $e->getMessage(),
        )
    );
}
