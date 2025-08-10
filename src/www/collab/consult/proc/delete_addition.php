<?php
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    if (Utils::get('seq', $_POST) && !in_array(Utils::get('seq', $_POST, 0), Session::get('quotation', array()))) {
        Utils::page_move('/collab/consult/consult_form', '잘못된 접근입니다.');
    }

    $result = Container::instance()->resolve(QuotationService::class)->delete_addition($_POST);

    if (!$result) {
        throw new Exception('처리 중 오류가 발생했습니다.');
    }
} catch (Exception $e) {
    Utils::page_back($e->getMessage());
}
