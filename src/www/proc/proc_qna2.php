<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

// [201] 2022-12-21 CMS > 견적 상담하기 Null 데이터 인입 증상 수정
if (strtolower($_SERVER['REQUEST_METHOD']) != 'post') {
    header("{$_SERVER['SERVER_PROTOCOL']} 404 Not Found");
    exit;
}

$result = array(
    'code'  => false,
    'msg'   => '잘못된 접근입니다.'
);

// 필수값 체크
if (1 &&
    !empty($_POST['call']) && // 전화 상담 여부
    !empty($_POST['tq2_name']) && // 이름
    !empty($_POST['tq2_phone']) && // 전화번호
    !empty($_POST['tq2_email']) && // 이메일
    !empty($_POST['tq2_content']) && // 내용
    !empty($_POST['check_1']) && // 개인정보 수집 및 이용에 동의
    !empty($_POST['check_2']) && // 개인정보 제3자 제공 동의
1) {
    $call = $_POST['call'];
    $tq2_name = $_POST['tq2_name'];
    $tq2_phone = $_POST['tq2_phone'];
    $tq2_email = $_POST['tq2_email'];
    $tq2_content = $_POST['tq2_content'];
    $check_1 = $_POST['check_1'];
    $check_2 = $_POST['check_2'];

    $add_query = '';

    $file_dir = 'quotation';
    $file_data = upload_file('tq2_file', $file_dir, '1');

    if (!empty($file_data)) {
        $file_query = ", tq_file1 = '{$file_data['location']}', tq_file1_name = '{$file_data['org_file_name']}' ";
    }

    if (!empty($tq2_date)) {
        $add_query .= ", tq_date = '{$tq2_date}' ";
    }

    $tq_mnum = $_SESSION['tm_seq'];


    if (!empty($tq_mnum)) {
        $add_query .= ", tq_mnum = '{$tq_mnum}' ";
    }

    $add_query .= ", tq_type = '{$call}' ";
    $set_query = "tq_name = '{$enc->encrypt($tq2_name)}'
                , tq_phone = '{$enc->encrypt($tq2_phone)}'
                , tq_email = '{$enc->encrypt($tq2_email)}'
                , tq_company = '{$tq2_company}'
                , tq_content = '{$tq2_content}'
                {$add_query}
                {$file_query}
                , tq_regdate = now()
    ";

    $query = " INSERT tbl_qna_2 SET {$set_query} ";
    $ps = pdo_query($db, $query, array());

    // // [201] 2022-12-21 메인>견적 상담하기 > SMS 문구 수정
    // // $msg_clinet = '작성하신 문의가 등록 되었습니다. 담당자가 확인한 후, 답변 드리도록 하겠습니다. 감사합니다.'; // AS-IS
    // $msg_clinet = '고객님께서 작성하신 견적상담 신청이 등록되었습니다. 빠른 시일내에 답변 드리도록 하겠습니다.'; // TO-BE
    // order_send_sms($tq2_phone,$msg_clinet);

    // foreach ($manage_qna_phone_number as $key => $val) {
    //     // [201] 2022-12-21 메인>견적 상담하기 > 관리자 SMS 문구 수정
    //     // order_send_sms($val, '하이디플 ' . $site_name . $tq2_name . ' 고객으로부터 견적 상담 문의가 등록되었습니다.', $msg_clinet); // AS-IS
    //     order_send_sms($val, '하이디플 ' . $tq2_name . ' 고객으로부터 견적 상담 문의가 등록되었습니다.', $msg_clinet); // TO-BE
    // }

    $result = array(
        'code'  => true,
        'msg'   => '문의가 등록되었습니다.',
    );
}

echo json_encode($result);
