<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/lib/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/mail/mail_model.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/mail/mail_daum.php';

$encryptService = Container::instance()->resolve(EncryptService::class);

foreach ($_REQUEST as $key => $value) {
    ${$key} = $value;
}
//공통
@$type = $_REQUEST['type'];
@$seq = $_REQUEST['seq'];
$org_tm_phone = $_REQUEST['tm_phone'];
@$tm_phone = $encryptService->encode($_REQUEST['tm_phone']);
@$tm_password = hash("sha256", $_REQUEST['tm_password']);
@$tm_email = $encryptService->encode($_REQUEST['tm_email']);

//클라이언트
@$tm_name = $_REQUEST['tm_name'];
@$tm_name = $_REQUEST['tm_name'];
@$tm_company_name = $_REQUEST['tm_company_name'];
@$tm_position = $_REQUEST['tm_position'];
@$tm_address = $encryptService->encode($_REQUEST['tm_address']);
@$tm_detailAdress = $encryptService->encode($_REQUEST['tm_detailAdress']);
@$tm_space = json_encode($_REQUEST['tm_space']);
@$tm_space_etc = $_REQUEST['tm_space_etc'];
@$tm_use = json_encode($_REQUEST['tm_use']);
@$tm_use_etc = $_REQUEST['tm_use_etc'];
@$tm_partner = $_REQUEST['tm_partner'];
@$file_List = $_FILES['tm_profile'];
@$ajaxCall = $_REQUEST['ajaxCall'];


//파트너
@$tp_name = $_REQUEST['tp_name'];
@$tp_companyNumber = $encryptService->encode($_REQUEST['tp_companyNumber']);
@$tp_foundation = $_REQUEST['tp_foundation'];
@$tp_texEmail = $encryptService->encode($_REQUEST['tp_texEmail']);
@$tp_seq = $_REQUEST['tp_seq'];
@$tp_field = json_encode($_REQUEST['tp_field']);
@$tp_area = json_encode($_REQUEST['tp_area']);
@$tp_hopePrice = $_REQUEST['tp_hopePrice'];
@$tp_hopePrice2 = $_REQUEST['tp_hopePrice2'];
if (!empty($tp_hopePrice2)) {
    $tp_hopePrice = $tp_hopePrice2;
}
@$tp_companyFile = $_FILES['tp_companyFile'];


$result = [
    'code' => false,
    'msg'  => '잘못된 접근입니다.',
];

// echo('<pre>');print_r($_FILES);echo('</pre>');
// echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;

$save_path = $_SERVER['DOCUMENT_ROOT'] . "/data/member/" . DATE('Y') . "/" . DATE('m');
if (!file_exists($save_path)) {
    mkdir($save_path, 0777, true);
}
chmod($save_path, 0777);

$save_path2 = $_SERVER['DOCUMENT_ROOT'] . "/data/partner/" . DATE('Y') . "/" . DATE('m');
if (!file_exists($save_path2)) {
    mkdir($save_path2, 0777, true);
}
chmod($save_path2, 0777);

if ($type == "이미지수정") {
    $tmp_file_check = file_check_fn($file_List);
    for ($i = 0; $i < sizeof($tmp_file_check); $i++) {
        if ($tmp_file_check[$i]['result'] == 'FALSE') {
            $result['msg'] = '이미지 파일이 업로드 할 수 없는 형식의 파일입니다.';
            echo json_encode($result);
            exit;
        }
    }
    $query = "SELECT * FROM tbl_member WHERE tm_seq = '{$seq}' ";
    $ps = pdo_query($db, $query, []);
    $data = $ps->fetch(PDO::FETCH_ASSOC);

    $pre_path = $_SERVER['DOCUMENT_ROOT'] . $data['tm_profile'];
    unlink($pre_path);

    [$_ori_filename, $ext] = explode('.', $file_List['name']);
    $ext = pathinfo($file_List['name'], PATHINFO_EXTENSION);
    $filename = @$seq . '_' . date('YmdHis');
    $photo = $file_List['tmp_name'];

    move_uploaded_file($photo, $save_path . "/" . $filename . "." . $ext);
    $location = "/data/member/" . DATE('Y') . "/" . DATE('m') . "/" . $filename . "." . $ext;

    $query = "UPDATE tbl_member SET
    tm_profile = '{$location}'
    WHERE tm_seq = {$seq}";
    $ps = pdo_query($db, $query, []);
} elseif ($type == "전체수정") {
    $query = "select count(*) as cnt from tbl_member where tm_email ='{$tm_email}' and tm_seq <> '{$seq}' AND tm_isDel = 'FALSE'";
    $data = _MQ($query);

    if (!empty($tm_phoneCheck)) {
        $phone_check = str_replace('-', '', $org_tm_phone);
        $phone_check = $encryptService->encode($phone_check);
        $query = "select * from tbl_phone_certification where tpc_phone = '{$phone_check}' order by tpc_regdate desc";
        $phone_check_data = _MQ($query);
        if ($phone_check_data['tpc_number'] != $tm_phoneCheck) {
            $result['msg'] = '인증번호를 다시 확인해주세요.';
            echo json_encode($result);
            exit;
        }
    }

    if ($data['cnt'] > 0) {
        $result['msg'] = '가입되어있는 이메일이 있습니다.';
        echo json_encode($result);
        exit;
    }

    $query = "select * from tbl_member where tm_seq = '{$seq}'";
    $data = _MQ($query);
    $add_query = '';
    if ($data['tm_agree2'] != $agree) {
        $add_query = " , tm_marketing_date = now()";
    }

    //휴대폰 비교
    $query = "select * from tbl_member where tm_email ='{$tm_email}' and tm_seq = '{$seq}'";
    $data = _MQ($query);

    if ($data['tm_phone'] != $tm_phone && $phone_check == "false" && !empty($data['tm_phone'])) {
        $result['msg'] = '휴대폰 번호를 수정 시 인증을 완료해주세요.';
        echo json_encode($result);
        exit;
    }

    @$pw_where = " ";
    if (!$_REQUEST['tm_password'] == "") {
        @$pw_where .= " ,tm_password = '{$tm_password}' , pass_last_date = now() ";
        @$pw_where .= " , tm_reseted = null ";
    }

    $tm_business_number = str_replace("-", "", $tm_business_number);

    $query = "UPDATE tbl_member set
        tm_name = '{$tm_name}',
        tm_phone = '{$tm_phone}',
        tm_address = '{$tm_address}',
        tm_company_name = '{$tm_company_name}',
        tm_position = '{$tm_position}',
        tm_detailAdress = '{$tm_detailAdress}',
        tm_email = '{$tm_email}',
        tm_agree2 = '{$agree}'
        , tm_company_name = '{$tm_company_name}'
        , tm_business_number = '{$encryptService->encode($tm_business_number)}'
        , tm_company_represent_name = '{$tm_company_represent_name}'
        , tm_address = '{$tm_address}'
        , tm_detailAdress = '{$tm_detailAdress}'
        , tm_industry = '{$tm_industry}'
        {$add_query}
        {$pw_where}
        where tm_seq = {$seq}";
    _MQ_noreturn($query);
} elseif ($type == "회원삭제") {

    $db2 = db_con($_cfg3['dsn']);
    $db2->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $db2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db2->exec("set names utf8mb4");

    $query = "SELECT * FROM tbl_member WHERE tm_seq = '{$seq}' ";
    $ps = pdo_query($db, $query, []);
    $data = $ps->fetch(PDO::FETCH_ASSOC);
    $insert_query = "";
    foreach ($data as $key => $val) {
        if ($key == 'pass_last_date' || $key == 'tm_marketing_date' || $key == 'tm_company_date' || $key == 'tm_reseted') {
            if ($val == '') {
                continue;
            }
        }
        $insert_query .= "{$key} = '{$val}' , ";
    }
    $insert_query .= "tm_withdraw_date = now(),
				tm_withdraw_type  = '{$withdraw_type}' ,
				tm_withdraw_memo = '{$withdraw_memo}'";
    $query = "insert tbl_member_withdraw_collab set {$insert_query}";
    _MQ_noreturn($query, $db2);

    // 마케팅 테이블에 추가
    if ($data['tm_agree2'] == 'Y') {
        $query = "
        INSERT tbl_member_withdraw_collab_marketing
        SET
            tm_seq = '{$data['tm_seq']}',
            tm_email = '{$data['tm_email']}',
            tm_agree2 = '{$data['tm_agree2']}',
            tm_marketing_date = '{$data['tm_marketing_date']}',
            tm_withdraw_date = NOW()
        ";
        _MQ_noreturn($query, $db2);
    }

    $code = $encryptService->encode('-');
    $query = "update tbl_member
    set
        tm_name = '{$code}',
        tm_email ='{$code}' ,
        tm_sns_id ='{$code}' ,
        tm_phone ='{$code}' ,
        tm_company_name = '{$code}',
        tm_business_number = '{$code}',
        tm_company_represent_name = '{$code}',
        tm_industry = '{$code}',
        tm_position = NULL,
        tm_isDel ='TRUE',
        tm_secret ='TRUE'
    where tm_seq ='{$seq}'";
    _MQ_noreturn($query);

    //    $query = "DELETE FROM tbl_member
//        where tm_seq = {$seq}";
//    _MQ_noreturn($query);


    $result = [
        'code' => true,
        'type' => "회원삭제",
        'msg'  => '회원 탈퇴되었습니다.',
    ];
    $_SESSION['tm_seq'] = "";
    $_SESSION['member_info'] = "";
    echo json_encode($result);
    exit;
} elseif ($type == "분야수정") {
    // echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;
    $query = "UPDATE tbl_member set
        tm_space = '{$tm_space}',
        tm_space_etc = '{$tm_space_etc}',
        tm_use = '{$tm_use}',
        tm_use_etc = '{$tm_use_etc}'
        where tm_seq = {$seq}";
    _MQ_noreturn($query);

    $query = "UPDATE tbl_choice set
        tc_like = 'FALSE'
        where tc_tm_seq = '{$seq}' AND tc_isDel='FALSE' and tc_type='L' ";
    _MQ_noreturn($query);

    foreach ($tm_partner as $index => $val) {
        $query = "SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='L' and tc_tp_seq='{$val}' and tc_tm_seq='{$seq}' ";
        $data_like = _MQ($query);

        if ($data_like['cnt'] > 0) {
            $query = "UPDATE tbl_choice set
            tc_like = 'TRUE'
            where tc_tm_seq = '{$seq}' AND tc_tp_seq='{$val}' AND tc_isDel='FALSE' AND tc_type='L' ";
        } else {
            $query = "INSERT tbl_choice SET
                tc_like='TRUE',
                tc_type='L',
                tc_tp_seq='{$val}',
                tc_tm_seq='{$seq}' ";
        }
        _MQ_noreturn($query);
    }
} elseif ($type == "파트너전체수정") {

    $query = "select count(*) as cnt from tbl_member where tm_email ='{$tm_email}' and tm_seq <> '{$seq}' AND tm_isDel = 'FALSE'";
    $data = _MQ($query);

    if (!empty($tm_phoneCheck)) {
        $phone_check = str_replace('-', '', $org_tm_phone);
        $phone_check = $encryptService->encode($phone_check);
        $query = "select * from tbl_phone_certification where tpc_phone = '{$phone_check}' order by tpc_regdate desc";
        $phone_check_data = _MQ($query);
        if ($phone_check_data['tpc_number'] != $tm_phoneCheck) {
            $result['msg'] = '인증번호를 다시 확인해주세요.';
            echo json_encode($result);
            exit;
        }
    }

    
    if ($data['cnt'] > 0) {
        $result['msg'] = '가입되어있는 이메일이 있습니다.';
        echo json_encode($result);
        exit;
    }
    
    // echo('<pre>');print_r($_FILES);echo('</pre>');
    // echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;

    //휴대폰 비교
    $query = "select * from tbl_member where tm_email ='{$tm_email}' and tm_seq = '{$seq}'";
    $data = _MQ($query);

    if ($data['tm_phone'] != $tm_phone && $phone_check == "false" && !empty($data['tm_phone'])) {
        $result['msg'] = '휴대폰 번호를 수정 시 인증을 완료해주세요.';
        echo json_encode($result);
        exit;
    }

    $query = "select * from tbl_member where tm_seq = '{$seq}'";
    $data = _MQ($query);
    $add_query = '';
    if ($data['tm_agree2'] != $agree) {
        $add_query = " , tm_marketing_date = now()";
    }

    @$pw_where = " ";
    if (!$_REQUEST['tm_password'] == "") {
        @$pw_where .= " ,tm_password = '{$tm_password}', pass_last_date = now() ";
        @$pw_where .= " , tm_reseted = null ";
    }


    $query = "SELECT * FROM tbl_partner WHERE tp_seq = '{$tp_seq}' ";
    $ps = pdo_query($db, $query, []);
    $data = $ps->fetch(PDO::FETCH_ASSOC);

    if (!empty($tp_companyFile['name'])) {
        $pre_path = $_SERVER['DOCUMENT_ROOT'] . $data['tp_companyFile'];
        unlink($pre_path);

        [$_ori_filename, $ext] = explode('.', $tp_companyFile['name']);
        $ext = pathinfo($tp_companyFile['name'], PATHINFO_EXTENSION);
        $filename = @$tp_seq . '_' . date('YmdHis');
        $photo = $tp_companyFile['tmp_name'];

        move_uploaded_file($photo, $save_path2 . "/" . $filename . "." . $ext);
        $location = "/data/partner/" . DATE('Y') . "/" . DATE('m') . "/" . $filename . "." . $ext;
    } else {
        $location = $data['tp_companyFile'];
    }

    $query = "UPDATE tbl_member set
        tm_phone = '{$tm_phone}',
        tm_name = '{$tm_name}',
        tm_email = '{$tm_email}',
        tm_agree2 = '{$agree}'
        , tm_position = '{$tm_position}'
        {$add_query}
        {$pw_where}
        where tm_seq = {$seq}";
    // echo('<pre>');print_r($query);echo('</pre>');exit;
    _MQ_noreturn($query);

    if (!empty($tp_seq)) {
        /*
        if (count(Utils::get('tp_authentication', $_POST)) == 0) {
            throw new Exception('OTP 담당자 인증수단의 휴대폰 또는 이메일 최소 1개 이상 선택해 주세요.');
        } elseif (count(Utils::get('tp_authentication', $_POST)) == 1) {
            $auth_authentication = Utils::get('tp_authentication', $_POST)[0];
        } else {
            $auth_authentication = 'A';
        }
        */
        $auth_authentication = 'A';

        $query = "UPDATE tbl_partner set
        tp_authentication = '{$auth_authentication}'
        where tp_seq = {$tp_seq}";
        _MQ_noreturn($query);
    }
} elseif ($type == "파트너분야수정") {

    $save_path = $_SERVER['DOCUMENT_ROOT'] . "/data/partner/" . DATE('Y') . "/" . DATE('m');
    $dir_path = "/data/partner/" . DATE('Y') . "/" . DATE('m');
    if (!file_exists($save_path)) {
        mkdir($save_path, 0777, true);
    }
    @chmod($save_path, 0777);

    $file_query2 = "";
    $file_query3 = "";
    if (!empty($_FILES['tp_thumbnail']['name'])) {
        $filelocation2 = upload_file_V2($_FILES['tp_thumbnail'], $save_path, $dir_path, $hidden_tp_thumbnail, 2);
        $file_query2 = " , tp_thumbnail = '{$filelocation2['location']}' ";

        $data['image_510'][1] = [510, 306, 'Y'];
        $data['image_1200'][1] = [1200, 550, 'Y'];
        $data['image_1920'][1] = [1920, 550, 'Y'];
        $data['file_path'] = $save_path . "/";
        $data['full_path'] = $save_path . '/' . $filelocation2['file_name'] . '.' . $filelocation2['file_ext'];
        $data['raw_name'] = $filelocation2['file_name'];
        $data['file_ext'] = '.' . $filelocation2['file_ext'];
        $data['image_type'] = $filelocation2['file_ext'];
        $image_size = getimagesize($data['full_path']);
        $data['image_width'] = $image_size[0];
        $data['image_height'] = $image_size[1];

        create_thumb_image($data, $filelocation2['location'], $data['image_510'], true);
        create_thumb_image($data, $filelocation2['location'], $data['image_1200'], true);
        create_thumb_image($data, $filelocation2['location'], $data['image_1920'], true);
    }
    if (!empty($_FILES['tp_logo']['name'])) {
        $filelocation3 = upload_file_V2($_FILES['tp_logo'], $save_path, $dir_path, $hidden_tp_logo, 3);
        $file_query3 = " , tp_logo = '{$filelocation3['location']}' ";
    }
    $add_query = '';
    if (!empty($tp_foundation)) {
        $add_query = " , tp_foundation = '{$tp_foundation}' ";
    }

    $set_query = "
    tp_name = '{$tp_name}'
    , tp_companyNumber = '{$tp_companyNumber}'
    , tp_ceo = '{$tp_ceo}'
    , tp_address = '{$encryptService->encode($tp_address)}'
    , tp_address_sub = '{$encryptService->encode($tp_address_sub)}'
    , tp_tel    = '{$encryptService->encode($tp_tel)}'
    , tp_manage_email    = '{$encryptService->encode($tp_manage_email)}'
    , tp_manage_phone    = '{$encryptService->encode($tp_manage_phone)}'
    , tp_project_cnt = '{$tp_project_cnt}'
    , tp_industry = '{$tp_industry}'
    , tp_position = '{$tp_position}'
    , tp_sales = '{$tp_sales}'
    , tp_show = '{$tp_show}'
    , tp_short_content = '{$tp_short_content}'
    , tp_content = '{$tp_content}'
    {$add_query}
    {$file_query2}
    {$file_query3}";

    $query = "UPDATE tbl_partner set
        {$set_query}
        where tp_seq = '{$tp_seq}'";

    _MQ_noreturn($query);
    $result = [
        'code' => true,
        'type' => "partner",
        'msg'  => '파트너 정보가 수정되었습니다.',
    ];
    echo json_encode($result);
    exit;
} elseif ($type == "비밀번호찾기") {
    $query = "select * from tbl_member where tm_email = '{$tm_email}'";
    $data = _MQ($query);
    if (empty($data)) {
        $result = [
            'code' => false,
            'msg'  => '가입된 이메일이 아닙니다. 회원가입을 진행해주세요.',
        ];
        echo json_encode($result);
        exit;
    }
    @$temporaryPW = create_random_string(8);
    $content = sendmail_temporaryPW($encryptService->decode($tm_email), $encryptService->decode($tm_email), $temporaryPW);
    $result_mail = send_mail_daum('하이디플', $data['tm_name'], $encryptService->decode($tm_email), '하이디플 비밀번호 설정하기', $content, '', '');

    $temporaryPW = hash("sha256", $temporaryPW);
    $query = "UPDATE tbl_member set
        tm_password = '{$temporaryPW}'
        where tm_email = '{$tm_email}'";
    _MQ_noreturn($query);

    $content = addslashes($content);
    $query = "insert tbl_mail_send_list
             set
                tms_email = '{$encryptService->decode($tm_email)}'
                , tms_title = '비밀번호 찾기'
                , tms_content = '{$content}'
                , tms_status  = '{$result_mail['status']}'
                , tms_message  = '{$result_mail['msg']}'
                , tms_regdate = now()";
    _MQ_noreturn($query);

    $result = [
        'code' => true,
        'msg'  => '임시 비밀번호가 메일로 발송되었습니다.',
    ];
    echo json_encode($result);
    exit;
}

$query = "SELECT pass_last_date FROM tbl_member where tm_seq = {$_SESSION['tm_seq']} ";
$data = _MQ($query);

$_SESSION['member_info']['pass_last_date'] = $data['pass_last_date'];
$_SESSION['member_info']['tm_reseted'] = null;

$result = [
    'code' => true,
    'msg'  => '수정되었습니다.',
];
echo json_encode($result);
