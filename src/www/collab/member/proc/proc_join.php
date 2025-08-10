<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';
$is_jt_server = $_SERVER['SERVER_NAME'] == Container::instance()->resolve(Config::class)->get('domain');

$encryptService = Container::instance()->resolve(EncryptService::class);

// echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;
foreach ($_REQUEST as $key => $value) {
    ${$key} = $value;
}
$result = [
    'code' => false,
    'msg'  => '잘못된 접근입니다.',
];

if (!empty($tm_arrival) && $tm_arrival == 'open_event') {
    $result['msg'] = '이벤트가 종료되었습니다.';
    echo json_encode($result);
    exit;
}

if (empty($tm_name)) {
    $result['msg'] = '이름을 입력해주세요.';
    echo json_encode($result);
    exit;
}

@$org_tm_phone = $tm_phone;
@$tm_email = $encryptService->encode($tm_email);
@$tm_phone = $encryptService->encode($tm_phone);
@$tm_business_number = $encryptService->encode($tm_business_number);
@$tm_address = $encryptService->encode($tm_address);
@$tm_detailAdress = $encryptService->encode($tm_detailAdress);
@$tm_company_tel = $encryptService->encode($tm_company_tel);
@$tm_password = hash("sha256", $tm_password);
@$tm_space = json_encode($tm_space);
@$tm_use = json_encode($tm_use);

$query = "select count(*) as cnt from tbl_member where tm_email ='{$tm_email}' and tm_isDel='FALSE' and tm_seq <> '{$seq}' ";
$data = _MQ($query);

// 응답 변조를 통해 인증 우회 방지 서버에서 한번더 체크
$phone_check = str_replace('-', '', $org_tm_phone);
$phone_check = $encryptService->encode($phone_check);
$query = "select * from tbl_phone_certification where tpc_phone = '{$phone_check}' order by tpc_regdate desc";
$phone_check_data = _MQ($query);
if ($phone_check_data['tpc_number'] != $phone_check_num) {
    $result['msg'] = '인증번호를 다시 확인해주세요.';
    echo json_encode($result);
    exit;
}

if ($data['cnt'] > 0) {
    $result['msg'] = '가입되어있는 이메일이 있습니다.';
    echo json_encode($result);
    exit;
}

$query = "select count(*) as cnt from tbl_member where tm_phone ='{$tm_phone}' and tm_isDel='FALSE' and tm_seq <> '{$seq}' ";
$data = _MQ($query);


if ($data['cnt'] > 0) {
    $result['msg'] = '가입되어있는 휴대전화번호가 있습니다.';
    echo json_encode($result);
    exit;
}

if (!$is_jt_server) {
    $query = "select count(*) as cnt from `j12hidisplay-dev-plus_exit`.`tbl_member_withdraw_collab` where tm_email ='{$tm_email}' and tm_withdraw_date >= date_add(now(),interval -1 month) ";
    $data = _MQ($query);

    if ($data['cnt'] > 0) {
        $result['msg'] = "회원 탈퇴 이력이 있어 한달 간
해당 아이디(이메일)로 재가입이 제한됩니다.
관련하여 문의 사항이 있을 경우
khlim@hidipl.com로 연락해 주시기 바랍니다.";
        echo json_encode($result);
        exit;
    }
}


$add_query = '';
if ($tm_agree1 == 'on') {
    $tm_agree1 = "Y";
} else {
    $tm_agree1 = "N";
}
if ($tm_agree2 == 'on') {
    $tm_agree2 = "Y";
    $add_query = " , tm_marketing_date = now()";
} else {
    $tm_agree2 = "N";
}
if ($tm_agree3 == 'on' || !empty($tm_agree3)) {
    $tm_agree3 = "Y";
} else {
    $tm_agree3 = "N";
}

if (empty($sns_code)) {
    $add_set = ", tm_password = '{$tm_password}' , pass_last_date = now() ";
}

if (!empty($sns_code)) {
    $query = "select * from tbl_sns_info where tsi_code = '{$sns_code}'";
    $sns_data = _MQ($query);

    if (!$is_jt_server) {
        $query = "select count(*) as cnt from `j12hidisplay-dev-plus_exit`.`tbl_member_withdraw_collab` where tm_sns_id ='{$sns_data['tsi_sns_id']}' and tm_withdraw_date >= date_add(now(),interval -1 month) ";
        $data = _MQ($query);

        if ($data['cnt'] > 0) {
            $result['msg'] = "회원 탈퇴 이력이 있어 한달 간
해당 아이디(이메일)로 재가입이 제한됩니다.
관련하여 문의 사항이 있을 경우
khlim@hidipl.com로 연락해 주시기 바랍니다.";
            echo json_encode($result);
            exit;
        }
    }

    $add_query .= ", tm_site = '{$sns_data['tsi_sns_type']}'  ";
    $add_query .= ", tm_sns_id = '{$sns_data['tsi_sns_id']}'  ";
    $add_query .= ", tm_sns_token  = '{$sns_data['tsi_sns_token']}'  ";
} else {
    $add_query .= " , tm_site = 1 ";
}

$tm_business_number = str_replace("-", "", $tm_business_number);

$set_query = "tm_name = '{$tm_name}'
            , tm_email = '{$tm_email}'
            , tm_phone = '{$tm_phone}'
            , tm_agree1 = '{$tm_agree1}'
            , tm_agree2 = '{$tm_agree2}'
            , tm_agree3 = '{$tm_agree3}'
            , tm_company_name = '{$tm_company_name}'
            , tm_business_number = '{$tm_business_number}'
            , tm_company_represent_name = '{$tm_company_represent_name}'
            , tm_address = '{$tm_address}'
            , tm_detailAdress = '{$tm_detailAdress}'
            , tm_industry = '{$tm_industry}'
            #, tm_company_date = '{$tm_company_date}'
            , tm_company_tel = '{$tm_company_tel}'
            , tm_position = '{$tm_position}'
            , tm_arrival = '{$tm_arrival}'
            {$add_set}
            {$add_query}
            , tm_lastLogin = now()
            , regdate = now()";

if (empty($seq)) {
    $query = "insert tbl_member set
           {$set_query} ";
    $ps = pdo_query($db, $query, []);

    @$lastseq = $db->lastInsertId();
    $query = "SELECT A.* FROM tbl_member as A WHERE tm_seq='{$lastseq}'";
    // echo('<pre>');print_r($query);echo('</pre>');exit;
    $data = _MQ($query);
} else {
    $query = "update tbl_member set
            {$set_query}
            where tm_seq = {$seq}";
    _MQ_noreturn($query);

    $query = "SELECT A.* FROM tbl_member as A WHERE tm_seq='{$seq}'";
    $data = _MQ($query);
}

$_SESSION['tm_seq'] = $data['tm_seq'];
$_SESSION['member_info'] = $data;

$result = [
    'code' => true,
    'msg'  => '회원가입이 완료되었습니다.',
];

echo json_encode($result);
?>
