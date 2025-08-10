<?php
// Wedisplay 개인 정보 파기 스케줄러
/*
① 탈퇴회원 개인정보 분리보관 및 파기
1. 확인 요청 : 현재 탈퇴 후 1개월(30일)이 지나도, 동일 아이디로 가입이 안되는지 여부
2. 개발 요청 탈퇴 또는 휴면(1년 미접속) 발생 즉시 별도 테이블에 분리 보관(별도 테이블 존재 여부, 1개월 이 후 파기 로직 적용 여부 확인)
  - 탈퇴 또는 휴면회원 시점으로부터 1개월 이 후 데이터 영구 파기
  - 1개월간 유지되는 탈퇴회원 정보는 관리자 페이지 없이 DB에 쌓이게만 개발 부탁드립니다.

② 마케팅 수신 동의 데이터
 - 로직 : 탈퇴일로부터 6개월(마케팅 수신동의) 분리 보관, 기간 도래시 익일 00시에 파기
 - 마케팅 수신동의는 6개월 보관을 위해 회원 테이블과 별도 테이블(데이터 분리 보관)이 필요할 듯 싶습니다.
 - 이름, 휴대전화번호, 이메일 주소, 탈퇴일시, 마케팅 동의 일자 함께 보관
 - 관리자 페이지 페이지 없이 DB에 쌓이게만 개발 부탁드립니다.

③ 회원/비회원 문의하기, 견적 상담하기 데이터
 - 로직 : 접수일로부터 3년(문의하기), 5년(견적상담) 분리 보관, 기간 도래시 익일 00시에 파기
 - 이름, 휴대전화번호, 이메일 주소도 함께 보관
 - 관리자 페이지 페이지 없이 DB에 쌓이게만 개발 부탁드립니다.

④ 휴면회원 전환 로직, 메일 발송 내용
 - 휴면회원 로직 : 1년간 미 로그인 고객
 - 정책 : 휴면 1개월 전 메일 고지, 휴면일까지 미접속시 익일 00시 탈퇴 처리
   (탈퇴 후 1개월간 동일 아이디로 재가입 금지 정책 적용되겠지요?)
 - 메일 발송 로직 : 11개월간 미 로그인 시 익일 09:00 메일 발송
 - 발송 내용 : 메일로 송부드리겠습니다.
*/

// CRON :: 0 0/9 * * * su - root -c 'php /var/www/html/cron-privacy.php'

ini_set('display_errors', 0); // 에러 표시해제
ini_set('log_errors', 0); // 에러 기록해제

date_default_timezone_set('Asia/Seoul');

if (file_exists(__DIR__ . '/app/index.php')) {
    require_once __DIR__ . '/app/index.php';
} else {
    throw new Exception('Wrong Approach');
}

// $is_test = true; // 처리 sql 출력 및 데이터 복원
$is_test = true; // false; // 실제 데이터 파기 및 휴면회원 처리
$container = Container::instance();
$db = $container->resolve(DataBase::class);
$encrypt = $container->resolve(EncryptService::class);
$sender = $container->resolve(SendService::class);

$main_db = $db->getDB('main');
$withdraw_db = $db->getDB('withdraw');

$now = date('Y-m-d H:i:s');
$date_format = 'Y-m-d 00:00:00';

$process_destroy = date('H') == '00'; // 개인 정보 파기 처리 일시
$process_mail = date('H') == '09'; // 휴면 회원 전환 안내 처리 일시

if ($is_test) {
    $process_destroy = true;
    $process_mail = true;
}

$process_destroy = true;

// 처리 결과 안내 메일 발송 대상자
$result_mail_targets = [
    //'201@studio-jt.co.kr',
    'jjw@studio-jt.co.kr',
    '19kyungwon@studio-jt.co.kr',
];

function send_mail_failed($data) {
    global $sender;

    ob_start();
    echo '<pre>'; print_r($data); echo '</pre>';
    $content = (string) ob_get_clean();

    try {
        //$sender->send_mail('201@studio-jt.co.kr', null, '[하이디플] 스케줄러 오류 발생', $content, [], 'WEDISPLAY');
        //$sender->send_mail('jjw@studio-jt.co.kr', null, '[하이디플] 스케줄러 오류 발생', $content, [], 'WEDISPLAY');
        //$sender->send_mail('19kyungwon@studio-jt.co.kr', null, '[하이디플] 스케줄러 오류 발생', $content, [], 'WEDISPLAY');
    } catch (Exception $e) {}
}

try {
    if ($is_test) {
        $withdraw_db->setTrace(true);
        $main_db->setTrace(true);
    }

    $withdraw_db->startTransaction();
    $main_db->startTransaction();

    if ($process_destroy) {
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

        if (!empty($result_withdraw)) {
            $withdraw_db->where('tm_seq', $result_withdraw, 'IN')->delete('tbl_member_withdraw_collab');
            // $main_db->where('tm_seq', $result_withdraw, 'IN')->delte('tbl_member');

            if (!empty($withdraw_db->getLastError())) {
                throw new Exception($withdraw_db->getLastError());
            }
        }

        // 마케팅 수신 동의 회원 6개월 파기
        // $withdraw_db->where('tm_agree2', 'Y', '=');
        // $withdraw_db->where('tm_withdraw_date', date($date_format, strtotime('-180 DAY')), '<');
        // $result = array_column($withdraw_db->get('tbl_member_withdraw_collab', null, 'tm_seq'), 'tm_seq');
        // if (!empty($result)) {
        //     $withdraw_db->where('tm_seq', $result, 'IN')->delete('tbl_member_withdraw_collab');
        // }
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

        if (!empty($result_marketing)) {
            $withdraw_db->where('tm_seq', $result_marketing, 'IN')->delete('tbl_member_withdraw_collab_marketing');

            if (!empty($withdraw_db->getLastError())) {
                throw new Exception($withdraw_db->getLastError());
            }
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

        if (!empty($result_qna)) {
            $main_db->where('id', $result_qna, 'IN')->delete('jt_qna');

            if (!empty($main_db->getLastError())) {
                throw new Exception($main_db->getLastError());
            }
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

        if (!empty($result_qna_partner)) {
            $main_db->where('id', $result_qna_partner, 'IN')->delete('jt_qna_partner');

            if (!empty($main_db->getLastError())) {
                throw new Exception($main_db->getLastError());
            }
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

        if (!empty($result_quotation)) {
            $main_db->where('id', $result_quotation, 'IN')->delete('jt_quotation');
            $main_db->where('quotation', $result_quotation, 'IN')->delete('jt_quotation_partner');

            if (!empty($main_db->getLastError())) {
                throw new Exception($main_db->getLastError());
            }
        }

        // 휴면유저 1년 탈퇴 처리
        $main_db->where('tm_seq', '7582');
        //$main_db->where('tm_isDel', 'FALSE');
        //$main_db->where('tm_lastLogin', date($date_format, strtotime('-1 YEAR')), '<');
        $result_sleep = array_column($main_db->get('tbl_member', null, 'tm_seq'), 'tm_seq');

        // 휴면회원 탈퇴 처리 이메일 리스트
        $main_db->where('tm_seq', '7582');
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

        if (!empty($result_sleep)) {
            // 탈퇴 테이블에 추가
            $main_db->where('tm_seq', $result_sleep, 'IN');
            $target = $main_db->get('tbl_member', null, "*, now() AS `tm_withdraw_date`, '서버 스케줄러' AS `tm_withdraw_type` , '휴면회원 탈퇴 처리' AS `tm_withdraw_memo`");

            $withdraw_db->insertMulti('tbl_member_withdraw_collab', $target);

            if (!empty($withdraw_db->getLastError())) {
                throw new Exception($withdraw_db->getLastError());
            }

            // 마케팅 테이블에 추가
            $main_db->where('tm_seq', $result_sleep, 'IN');
            $main_db->where('tm_agree2', 'Y');
            $marketing_target = $main_db->get('tbl_member', null, 'tm_email, tm_agree2, tm_marketing_date');
            $withdraw_db->insertMulti('tbl_member_withdraw_collab_marketing', $marketing_target);

            if (!empty($withdraw_db->getLastError())) {
                throw new Exception($withdraw_db->getLastError());
            }

            // 기존 데이터 제거
            $main_db->where('tm_seq', $result_sleep, 'IN');
            $main_db->update('tbl_member', [
                'tm_name'                   => '-',
                'tm_email'                  => $encrypt->encode('-'),
                'tm_sns_id'                 => $encrypt->encode('-'),
                'tm_phone'                  => $encrypt->encode('-'),
                'tm_company_name'           => '-',
                'tm_business_number'        => $encrypt->encode('-'),
                'tm_company_represent_name' => '-',
                'tm_industry'               => '-',
                'tm_position'               => '-',
                'tm_isDel'                  => 'TRUE',
                'tm_secret'                 => 'TRUE',
            ]);

            if (!empty($main_db->getLastError())) {
                throw new Exception($main_db->getLastError());
            }
        }

        // TITLE : 개인정보 처리 스케줄러 결과 (2023-xx-xx)
        // 탈퇴회원 1개월 경과 : x명 $result_withdraw
        // 마케팅 수신 동의 6개월 경과 : x명 $result_marketing
        // 문의하기 3년 경과 : x명 $result_qna
        // 입점문의 6개월 경과 : x명 $result_qna_partner
        // 견적문의 5년 경과 : x명 $result_quotation
        // 휴면유저 1년 경과 탈퇴처리 : x명 $result_sleep

		// 대상자 체크해서 1명이라도 있을때 메일 제목에 표시 - 2023-05-04 JJW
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
                try {
                    //$sender->send_public_mail($mail_target, 7, $result_mail_title, nl2br($result_mail_content), [], '하이디플', true);
                } catch (Exception $e) {
                    send_mail_failed([
                        "target" => $mail_target,
                        "title" => $result_mail_title,
                        "content" => nl2br($result_mail_content),
                    ]);
                }
            }
        }
    }

    if ($process_mail) {
        // 장기 미접속 유저 휴면전환 알림 메일 11개월
        $main_db->where('tm_seq', '7582');
        //$main_db->where('tm_isDel', 'FALSE');
        //$main_db->where('tm_lastLogin', date($date_format, strtotime('-330 DAY')), '<');
        //$main_db->where('tm_lastLogin', date($date_format, strtotime('-330 DAY -1 DAY')), '>=');
        $result = $main_db->get('tbl_member', null);
        $success_targets = [];
        $fail_targets = [];

        if (!empty($result)) {
            $template = Template::get('mails/member_will_sleep.php');
            $mail_title = '[하이디플] 장기 미사용에 따른 개인정보 파기 안내';
            foreach ($result as $item) {
                $email = $encrypt->decode($item['tm_email']);
                $last_date = strtotime("+1 YEAR", strtotime($item['tm_lastLogin']));
                $destroy_date = date("Y-m-d", $last_date);
                //$destroy_date = date('Y-m-d', strtotime('+30 DAY'));
                $name = $item['tm_name'];

                ob_start();
                include $template;
                $content = ob_get_clean();

                try {
                    //$mail_result = $sender->send_public_mail('jjw@studio-jt.co.kr', 8, $mail_title, $content, [], '하이디플', false);  // 2023-05-04 JJW 고객 실제메일 발송부분.
                    //$mail_result = $sender->send_public_mail($email, 8, $mail_title, $content, [], '하이디플', false);  // 2023-05-04 JJW 고객 실제메일 발송부분.
                } catch (Exception $e) {
                    send_mail_failed([
                        "target" => $email,
                        "title" => $mail_title,
                        "content" => nl2br($content),
                    ]);

                    $mail_result = false;
                }

                if ($mail_result) {
                    $success_targets[] = $email;
                } else {
                    $fail_targets[] = $email;
                }

                $send_email_array[] = $email;

				if ($is_test) { // 2023-05-04 JJW 테스트메일은 한건만 받아보게 break 처리
					break;
				}
            }
        }

        // TITLE : 휴면 회원 안내 처리 스케줄러 결과 (2023-xx-xx)
        // 성공 : x명 $success_targets
        // 실패 : x명 $fail_targets
		// 대상자 체크해서 1명이라도 있을때 메일 제목에 표시 - 2023-05-04 JJW
		$result_total_cnt  = count($success_targets) + count($fail_targets);
		if ( $result_total_cnt > 0 ) {
			$result_check = 'O';
		} else {
			$result_check = 'X';
		}

        foreach ($send_email_array as $key => $row) {
            if ($key < 100) {
                $send_email_list .= $row . '<br>';
            }
        }

        $result_mail_title = sprintf('휴면 회원 안내 처리 스케줄러 결과 %s (%s)', $result_check, date('Y-m-d'));
        $result_mail_content = implode(PHP_EOL, [
            sprintf('성공 : %d명', count($success_targets)),
            sprintf('실패 : %d명', count($fail_targets)),
            '전송 이메일 리스트 : ' . '<br>' . $send_email_list,
        ]);

        if (!empty($result_mail_targets)) {
            foreach ($result_mail_targets as $mail_target) {
                try {
                    //$sender->send_public_mail($mail_target, 6, $result_mail_title, nl2br($result_mail_content), [], '하이디플', true);
                } catch (Exception $e) {
                    send_mail_failed([
                        "target" => $mail_target,
                        "title" => $result_mail_title,
                        "content" => nl2br($result_mail_content),
                    ]);
                }
            }
        }
    }
} catch (Exception $e) {
    send_mail_failed($e);

    $main_db->rollback();
    $withdraw_db->rollback();
} finally {
    if ($is_test) {
        Utils::pre($withdraw_db->trace, 'WITHDRAW DATABASE TRACE');
        Utils::pre($main_db->trace, 'MAIN DATABASE TRACE');

        $main_db->rollback();
        $withdraw_db->rollback();
    } else {
        $main_db->commit();
        $withdraw_db->commit();
    }
}
