<?php
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    if (Utils::get('tm_type', Session::get('member_info', [])) == 'P') {
        throw new Exception('잘못된 접근입니다.');
    }

    if (Utils::get('seq', $_POST) && !in_array(Utils::get('seq', $_POST, 0), Session::get('entered', array()))) {
        Utils::page_move('/collab/partner_inquiry/form', '잘못된 접근입니다.');
    }

    $result = Container::instance()->resolve(QnaPartnerService::class)->save($_POST, Utils::format_file_inputs($_FILES));

    if ($result) {
        Session::set('entered', array_merge(Session::get('entered', array()), array($result)));

        Utils::page_move('/collab/partner_inquiry/complete' . Utils::get_querystring('?', array('seq' => $result)));
    } else {
        throw new Exception('처리 중 오류가 발생했습니다.');
    }
} catch (Exception $e) {
    Utils::page_move('/collab/partner_inquiry/form', $e->getMessage());
}
