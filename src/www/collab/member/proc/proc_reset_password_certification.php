<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';
try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    $memberService = Container::instance()->resolve(MemberService::class);
    $otpService = Container::instance()->resolve(OtpService::class);
    $sendService = Container::instance()->resolve(SendService::class);

    $member = $memberService->get_user_by_name_email_phone($_POST);

    if (!Utils::get('tm_seq', $member) || !Utils::get('tm_phone', $member)) {
        throw new Exception('일치하는 계정을 찾지 못했습니다. 회원정보를 다시 확인해주세요.');
    }

    if (Utils::get('action', $_POST) == 'send_certification') {
        $otpService->send(Utils::get('tm_phone', $member), 'passwordcheck');

        Utils::send_json([
            'code' => true,
            'msg'  => '인증번호가 발송되었습니다.',
        ]);
    }

    if (Utils::get('action', $_POST) == 'certification') {
        $otpService->verify($_POST);

        Utils::send_json([
            'code' => true,
            'msg'  => '인증되었습니다.',
        ]);
    }

    if (Utils::get('action', $_POST) == 'reset_password') {
        $otpService->verify($_POST);
        $sendService->send_reset_password($member, $memberService->update_user_password(Utils::get('tm_seq', $member)));

        Utils::send_json([
            'code' => true,
            'msg' => '임시 비밀번호가 메일로 발송되었습니다.',
        ]);
    }

    throw new Exception('잘못된 접근입니다.');
} catch (Exception $e) {
    Utils::send_json([
        'code' => false,
        'msg'  => $e->getMessage(),
    ]);
}
