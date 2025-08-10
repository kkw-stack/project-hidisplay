<?php
try {
    $result = Container::instance()->resolve(QnaService::class)->send(Utils::get('phone', $_POST));
    //$result = Container::instance()->resolve(QnaService::class)->send('010-5613-1436');

    if (!$result) {
        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    Utils::send_json(
        array(
            'code' => true,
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
