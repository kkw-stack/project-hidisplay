<?php
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    if (Utils::get('tm_type', Session::get('member_info', [])) == 'P') {
        throw new Exception('잘못된 접근입니다.');
    }

    Container::instance()->resolve(QnaPartnerService::class)->modify($_POST, Utils::format_file_inputs($_FILES));

    Utils::send_json(
        array(
            'code' => true,
            'msg'  => '파트너 입점문의가 수정되었습니다.',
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