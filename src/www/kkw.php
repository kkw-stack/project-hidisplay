<?php 
include $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';
echo "";
$container = Container::instance();
$encrypt = $container->resolve(EncryptService::class);
$sender = $container->resolve(SendService::class);
$db = $container->resolve(DataBase::class);
$main_db = $db->getDB('main');
$withdraw_db = $db->getDB('withdraw');

$withdraw_db->startTransaction();

$date_format = 'Y-m-d 00:00:00';

// 처리 결과 안내 메일 발송 대상자
$result_mail_targets = [
    '19kyungwon@studio-jt.co.kr',
];


// 탈퇴회원 개인정보 1개월 파기
// $withdraw_db->where('tm_agree2', 'Y', '<>'); // 마케팅 동의 회원 따로 보관
$withdraw_db->where('tm_withdraw_date', date($date_format, strtotime('-30 DAY')), '<');
$result_withdraw = array_column($withdraw_db->get('tbl_member_withdraw_collab', null, 'tm_seq'), 'tm_seq');

// 탈퇴회원 개인정보 파기 이메일 리스트
$withdraw_db->where('tm_withdraw_date', date($date_format, strtotime('-30 DAY')), '<');
$result_withdraw_email = array_column($withdraw_db->get('tbl_member_withdraw_collab', null, 'tm_email'), 'tm_email');
foreach ($result_withdraw_email as $key => $row) {
    if (!empty($row)) {
        if ($key < 10) {
            $withdraw_email_list  .= $encrypt->decode($row) . '<br>';
        }
    }
}

if (empty($result_withdraw_email)) {
    $withdraw_email_list  = 'X';
}

$withdraw_db->where('tm_withdraw_date', date($date_format, strtotime('-180 DAY')), '<');
$result_marketing = array_column($withdraw_db->get('tbl_member_withdraw_collab_marketing', null, 'tm_seq'), 'tm_seq');

// 마케팅 수신 동의 회원 개인정보 파기 이메일 리스트
$withdraw_db->where('tm_withdraw_date', date($date_format, strtotime('-180 DAY')), '<');
$result_marketing_email = array_column($withdraw_db->get('tbl_member_withdraw_collab_marketing', null, 'tm_email'), 'tm_email');
foreach ($result_marketing_email as $key => $row) {
    if (!empty($row)) {
        if ($key < 10) {
            $marketing_email_list  .= $encrypt->decode($row) . '<br>';
        }
    }
}

if (empty($result_marketing_email)) {
    $marketing_email_list  = 'X';
}


// 문의하기 데이터 3년 파기
$main_db->where('created', date($date_format, strtotime('-3 YEAR')), '<');
$result_qna = array_column($main_db->get('jt_qna', null, 'id'), 'id');

// 문의하기 데이터 파기 이메일 리스트
foreach ($result_qna as $key => $row) {
    if (!empty($row)) {
        if ($key < 10) {
            $qna_email_list  .= $row . '<br>';
        }
    }
}

if (empty($result_qna)) {
    $qna_email_list  = 'X';
}


// 파트너 입점문의 데이터 6개월 파기
$main_db->where('created', date($date_format, strtotime('-180 DAY')), '<');
$result_qna_partner = array_column($main_db->get('jt_qna_partner', null, 'id'), 'id');

// 파트너 입점문의 데이터 파기 이메일 리스트
foreach ($result_qna_partner as $key => $row) {
    if (!empty($row)) {
        if ($key < 10) {
            $qna_partner_email_list  .= $row . '<br>';
        }
    }
}

if (empty($result_qna_partner)) {
    $qna_partner_email_list  = 'X';
}

// 견적문의 데이터 5년 파기
$main_db->where('created', date($date_format, strtotime('-5 YEAR')), '<');
$result_quotation = array_column($main_db->get('jt_quotation', null, 'id'), 'id');

// 견적문의 데이터 파기 이메일 리스트
foreach ($result_quotation as $key => $row) {
    if (!empty($row)) {
        if ($key < 10) {
            $quotation_email_list  .= $row . '<br>';
        }
    }
}

if (empty($result_quotation)) {
    $quotation_email_list  = 'X';
}

// 휴면유저 1년 탈퇴 처리
$main_db->where('tm_type', 'C');
$main_db->where('tm_isDel', 'FALSE');
$main_db->where('tm_lastLogin', date($date_format, strtotime('-1 YEAR')), '<');
$result_sleep = array_column($main_db->get('tbl_member', null, 'tm_seq'), 'tm_seq');

// 휴면회원 탈퇴 처리 이메일 리스트
$main_db->where('tm_type', 'C');
$main_db->where('tm_isDel', 'FALSE');
$main_db->where('tm_lastLogin', date($date_format, strtotime('-1 YEAR')), '<');
$result_sleep_email = array_column($main_db->get('tbl_member', null, 'tm_email'), 'tm_email');
foreach ($result_sleep_email as $key => $row) {
    if (!empty($row)) {
        if ($key < 10) {
            $sleep_email_list  .= $encrypt->decode($row) . '<br>';
        }
    }
}

if (empty($result_sleep_email)) {
    $sleep_email_list  = 'X';
}


$result_total_cnt  = count($result_withdraw) + count($result_marketing) + count($result_qna) + count($result_qna_partner) + count($result_quotation) + count($result_sleep);
if ( $result_total_cnt > 0 ) {
    $result_check = 'O';
} else {
    $result_check = 'X';
}

$result_mail_title = sprintf('개인정보 처리 스케줄러 결과 %s (%s)', $result_check, date('Y-m-d'));
$result_mail_content = implode(PHP_EOL, [
    sprintf('탈퇴회원 1개월 경과 삭제처리 : %d명', count($result_withdraw)),
    sprintf('마케팅 수신 동의 6개월 경과 삭제처리 : %d명', count($result_marketing)),
    sprintf('문의하기 3년 경과 삭제처리 : %d명', count($result_qna)),
    sprintf('입점문의 6개월 경과 삭제처리 : %d명', count($result_qna_partner)),
    sprintf('견적문의 5년 경과 삭제처리 : %d명', count($result_quotation)),
    sprintf('휴면유저 1년 경과 탈퇴처리 : %d명', count($result_sleep)),
    '<br># 탈퇴회원 1개월 경과 삭제 이메일 리스트' . '<br>' . $withdraw_email_list,
    '# 마케팅 수신 동의 6개월 경과 삭제 이메일 리스트' . '<br>' . $marketing_email_list,
    '# 문의하기 3년 경과 삭제 이메일 리스트' . '<br>' . $qna_email_list,
    '# 입점문의 6개월 경과 삭제 이메일 리스트' . '<br>' . $qna_partner_email_list,
    '# 견적문의 5년 경과 삭제 이메일 리스트' . '<br>' . $quotation_email_list,
    '# 휴면유저 1년 경과 탈퇴 이메일 리스트' . '<br>' . $sleep_email_list,
]);

if (!empty($result_mail_targets)) {
    foreach ($result_mail_targets as $mail_target) {
        $sender->send_public_mail($mail_target, 7, $result_mail_title, nl2br($result_mail_content), [], '하이디플', true);
    }
}


exit;

$container = Container::instance();
$sender = $container->resolve(SendService::class);

    // 처리 결과 안내 메일 발송 대상자
    $result_mail_targets = [
        '19kyungwon@studio-jt.co.kr',
    ];

    $email = [

        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',
        '19kyungwon@studio-jt.co.kr',

    ];


    foreach ($email as $key => $row) {
        if ($key < 10) {
            $test .= $row . '<br>';
        }
    }
 
    $result_mail_title = sprintf('휴면 회원 안내 처리 스케줄러 결과 %s (%s)', 'X', date('Y-m-d'));
    $result_mail_content = implode(PHP_EOL, [
        sprintf('성공 : %d명', count($success_targets)),
        sprintf('실패 : %d명', count($fail_targets)),
        '전송 이메일 리스트 : ' . '<br>' . $test,
    ]);

    if (!empty($result_mail_targets)) {
        foreach ($result_mail_targets as $mail_target) {
            try {
                $sender->send_public_mail($mail_target, 6, $result_mail_title, nl2br($result_mail_content), [], '하이디플', true);
            } catch (Exception $e) {
                send_mail_failed([
                    "target" => $mail_target,
                    "title" => $result_mail_title,
                    "content" => nl2br($result_mail_content),
                ]);
            }
        }
    }

exit;

$container = Container::instance();
$sender = $container->resolve(SendService::class);
//$mail_title = '[하이디플] 장기 미사용에 따른 개인정보 파기 안내';
//$result_mail_title = sprintf('휴면 회원 안내 처리 스케줄러 결과 %s (%s)', $result_check, date('Y-m-d'));
$result_mail_title = sprintf('개인정보 처리 스케줄러 결과 %s (%s)', 'X', date('Y-m-d'));

//$sender->send_public_mail('19kyungwon@studio-jt.co.kr', 8, $mail_title, 'test', [], '하이디플', false);
//$sender->send_mail('19kyungwon@studio-jt.co.kr', null, '[하이디플] 스케줄러 오류 발생', 'test', [], 'WEDISPLAY');
//$sender->send_public_mail('19kyungwon@studio-jt.co.kr', 6, $result_mail_title, nl2br('test'), [], '하이디플', true);
$sender->send_public_mail('19kyungwon@studio-jt.co.kr', 7, $result_mail_title, 'test', [], '하이디플', true);

exit;
$container = Container::instance();
$encrypt = $container->resolve(EncryptService::class);
$sender = $container->resolve(SendService::class);
$db = $container->resolve(DataBase::class);
$main_db = $db->getDB('main');

$date_format = 'Y-m-d 00:00:00';

$main_db->where('tm_type', 'C');
$main_db->where('tm_isDel', 'FALSE');
$main_db->where('tm_lastLogin', date($date_format, strtotime('-11 MONTH')), '<');
//$main_db->where('tm_lastLogin', date($date_format, strtotime('-11 MONTH -1 DAY')), '>=');
$result = $main_db->get('tbl_member', null);

if (!empty($result)) {
    $template = Template::get('mails/member_will_sleep.php');
    $mail_title = '[하이디플] 장기 미사용에 따른 개인정보 파기 안내';
    foreach ($result as $item) {
        $email = $encrypt->decode($item['tm_email']);
        $destroy_date = date('Y-m-d', strtotime('+1 MONTH'));
        $name = $item['tm_name'];

        ob_start();
        include $template;
        $content = ob_get_clean();

        
        print_r($email);

        try {
            //$sender->send_public_mail($email, $mail_title, $content, [], '하이디플', true);
        } catch (Exception $e) {
            echo $e;
        }

    }
}


/*
$container = Container::instance();
$db = $container->resolve(DataBase::class);
$main_db = $db->getDB('main');

$date_format = 'Y-m-d 10:30:00';


// 파트너 입점문의 데이터 3년 파기
$main_db->where('created', date($date_format, strtotime('-3 YEAR')), '<');
$result_qna_partner = array_column($main_db->get('jt_qna_partner', null, 'id'), 'id');
if (!empty($result_qna_partner)) {
    //$main_db->where('id', $result_qna_partner, 'IN')->delete('jt_qna_partner');
}


$main_db->where('tm_type', 'C');
$main_db->where('tm_isDel', 'FALSE');
$main_db->where('tm_lastLogin', date($date_format, strtotime('-1 YEAR')), '<');
$result_sleep = array_column($main_db->get('tbl_member', null, 'tm_seq'), 'tm_seq');

print_r($result_sleep);
*/