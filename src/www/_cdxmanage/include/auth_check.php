<?
session_start();
if (empty($_SESSION['admin_info'])) {
    page_move('/cdxmanage/login.php');
    exit;
}

$admin_idx = $_SESSION['admin_idx'];
$admin_info = $_SESSION['admin_info'];

//여기서 계정별 IP 체크
$query = "SELECT mmi_mm_ip FROM tbl_manager_member_ip WHERE mmi_mm_seq=?";
$ps = pdo_query($db, $query, array($admin_idx));
$data = $ps->fetch(PDO::FETCH_ASSOC);
@$ipList = $data['mmi_mm_ip'];
@$ipArray = explode("\n", $ipList);


$ipChkTrue = false;
for ($i = 0; $i < sizeof($ipArray); $i++) {
    if (rtrim(ltrim($ipArray[$i])) == getRealClientIp()) {
        $ipChkTrue = true;
    }
}

if(sizeof(array_filter($ipArray))==0){
    $ipChkTrue = true;
}

if ($ipChkTrue == false) {
//    session_unset();
//    page_move('/cdxmanage/login.php', '접근할 수 없는 IP 입니다.');
//    exit;
}

$query="SELECT mm_pwd_last_updatedate FROM tbl_manager_member WHERE mm_seq={$admin_idx}";
$pass_check_data = _MQ($query);
$from = new DateTime($pass_check_data['mm_pwd_last_updatedate']);
$to  = new DateTime(date('Y-m-d'));
$pass_update_date = $from -> diff( $to ) -> days;
if($pass_update_date >= 90 && strpos($_SERVER["PHP_SELF"], "manager_info") == false){
    page_move('/cdxmanage/manager_info','비밀번호 설정일이 90일을 경과했습니다. \n재설정 부탁드립니다.');
}


?>
