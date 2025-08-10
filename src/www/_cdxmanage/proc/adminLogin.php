<?php
/*************************
파일명 : login_proc.php
기 능  : 로그인 처리
**************************/
header("Content-Type: text/html; charset=UTF-8");
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/common.php';

if (!session_id()) session_start();

// 2022-12-20 JJW DEV ADMIN PASS MODE
if ($_SERVER['REMOTE_ADDR'] == "59.20.140.229") {
    $query = "  SELECT
                    COUNT(*) as cnt,
                    mem.*
                FROM tbl_manager_member as mem
                WHERE 1=1
                    AND mem.mm_seq = 29
    ";
    $ps = pdo_query($db, $query, array());
    $data = $ps->fetch(PDO::FETCH_ASSOC);

    $_SESSION['admin_idx'] = $data['mm_seq'];
    $_SESSION['admin_name'] = $data['mm_name'];
    $_SESSION['mm_auth_num'] = $data['mm_auth_num'];
    $_SESSION['admin_info'] = $data;

    echo json_encode(array(
        'code'      => 'TRUE',
        'otp'       => false,
        'mm_seq'    => $data['mm_seq'],
        'msg'       => '개발용 관리자 접근입니다.',
    ));
    exit;
}

foreach ($_SESSION as $key => $val) {
    $_SESSION[$key] = '';
}

$result = array(
    'code'  => 'FALSE',
    'msg'   => '잘못된 접근입니다.',
);

$id = $_REQUEST['id'];
$pwd = hash("sha256", $_REQUEST['pwd']);

if (empty($id) || empty($pwd)) {
    echo json_encode($result);
    exit;
}

$is_id_check = false;
$mm_wrong_cnt = 0;
$mm_id = '';

$query = "  SELECT
                COUNT(*) AS cnt,
                mem.mm_id,
                mem.mm_wrong_cnt,
                mm_lock,
                status,
                mm_master_yn
            FROM tbl_manager_member as mem
            WHERE mem.mm_id = ?
";
$ps = pdo_query($db, $query, array($id));
$data = $ps->fetch(PDO::FETCH_ASSOC);

if ($data['cnt'] > 0) {
    $is_id_check = true;
    $mm_id = $data['mm_id'];
    $mm_wrong_cnt = $data['mm_wrong_cnt'];
    $mm_master_yn = $data['mm_master_yn'];
}

if ($data['mm_lock'] == 'N') {
    $query = "  INSERT INTO tbl_manage_log
                SET
                    ml_act_Type = ' 잠금된 계정 로그인 || ID : {$id} ',
                    ml_act_ip = ?,
                    ml_act_date = NOW()
    ";
    @$ps = pdo_query($db, $query, array($my_ip));
    $result['msg'] = '잠금된 계정입니다. 관리자에게 문의해주세요.';
    echo json_encode($result);
    exit;
} elseif ($data['status']=='N') {
    $query="    INSERT INTO tbl_manage_log
                SET
                    ml_mm_seq = 5,
                    ml_act_Type = ' 삭제된 계정 로그인 || ID : {$id} ',
                    ml_act_ip = ?,
                    ml_act_date = NOW()
    ";
    @$ps = pdo_query($db, $query, array($my_ip));

    $result['msg'] = '삭제된 계정입니다. 관리자에게 문의해주세요.';
    echo json_encode($result);
    exit;
}

$query="    SELECT
                COUNT(*) as cnt,
                mem.*
            FROM tbl_manager_member as mem
            WHERE 1=1
                AND mem.mm_id = ?
                AND mem.mm_pwd = ?
";
$ps = pdo_query($db, $query, array($id, $pwd));
$data = $ps->fetch(PDO::FETCH_ASSOC);

if ($is_id_check) {
    if (!empty($_COOKIE['time_check'])) {
        $someTime = strtotime(date("Y-m-d H:i:s")) - strtotime($_COOKIE['time_check'] . " GMT");
        $second = date('s', $someTime);
        if ($second < 30) {
            $result['msg']= abs(($second-30)) . "초 이후 로그인 가능합니다.";
            echo json_encode($result);
            exit;
        }
    }
}

if ($data['cnt'] < 1) {
    if ($is_id_check) {
        if ($mm_wrong_cnt >= 9 && $mm_master_yn == "N") {
            //5회 이상 틀린경우 차단
            $query = "  UPDATE tbl_manager_member
                        SET mm_lock = 'N'
                        WHERE mm_id = ?
            ";
            $ps = pdo_query($db, $query, array($mm_id));

            $query="    INSERT INTO tbl_manage_log
                        SET
                            ml_act_Type = ' 계정 잠김 || ID : {$mm_id} ',
                            ml_act_ip = ?,
                            ml_act_date = NOW()
            ";
            @$ps = pdo_query($db, $query, array($my_ip));
        } else {
            if ($mm_wrong_cnt >= 4) {
                setcookie('time_check', date('Y-m-d H:i:s'), time() + 30, '/');
            }

            $query="    UPDATE tbl_manager_member
                        SET mm_wrong_cnt=mm_wrong_cnt + 1
                        WHERE mm_id = ?
            ";
            $ps = pdo_query($db, $query, array($mm_id));
            $query="    INSERT INTO tbl_manage_log
                        SET
                            ml_act_Type = ' 계정 비밀번호 틀림 || ID : {$mm_id} ',
                            ml_act_ip = ?,
                            ml_act_date = NOW()
            ";
            @$ps = pdo_query($db, $query, array($my_ip));
        }
    } else {
        $query = "  INSERT INTO tbl_manage_log
                    SET
                        ml_act_Type = ' 없는 계정 || ID : {$id} ',
                        ml_act_ip = ?,
                        ml_act_date = NOW()
        ";
        @$ps = pdo_query($db, $query, array($my_ip));
    }

    $result['msg'] = '일치하는 정보가 없습니다.';
    echo json_encode($result);
    exit;
}

$query="    SELECT
                COUNT(*) AS cnt
            FROM tbl_manager_member_otp
            WHERE 1=1
                AND mmo_mmseq = {$data['mm_seq']}
";
$otp_cnt = _MQ($query);

if ($otp_cnt['cnt'] > 0) {
    $result['code'] = 'TRUE';
    $result['otp'] = true;
    $result['mm_seq'] = $data['mm_seq'];

    echo json_encode($result);
    exit;
}

$_SESSION['admin_idx'] = $data['mm_seq'];
$_SESSION['admin_name'] = $data['mm_name'];
$_SESSION['mm_auth_num'] = $data['mm_auth_num'];
$_SESSION['admin_info'] = $data;

$query="    UPDATE tbl_manager_member
            SET mm_wrong_cnt = 0
            WHERE mm_id = ?
";
$ps = pdo_query($db, $query, array($mm_id));

$query="    INSERT INTO tbl_manage_log
            SET
                ml_mm_seq = ?,
                ml_act_Type = '관리자 로그인',
                ml_act_ip = ?,
                ml_act_date = NOW()
";
@$ps = pdo_query($db, $query, array($data['mm_seq'], $my_ip));

$result['code'] = 'TRUE';
$result['msg'] = $data['mm_name'] . "님 환영합니다.";
echo json_encode($result);
