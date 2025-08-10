<?php
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    $result = Container::instance()->resolve(QnaService::class)->create($_POST);

    if ($result) {
        Session::set('qna', array_merge(Session::get('qna', array()), array($result)));

        Utils::send_json(
            array(
                'code'  => true,
                'key'   => $result,
                'msg'   => '문의가 등록되었습니다.',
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
