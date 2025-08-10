<?
header("Content-Type: text/html; charset=UTF-8");
date_default_timezone_set('Asia/Seoul');

ini_set('display_errors', 0); // 에러 표시해제
ini_set('log_errors', 0); // 에러 기록해제

// 보안설정이나 프레임이 달라도 쿠키가 통하도록 설정
header('P3P: CP="ALL CURa ADMa DEVa TAIa OUR BUS IND PHY ONL UNI PUR FIN COM NAV INT DEM CNT STA POL HEA PRE LOC OTC"');
function ip_check(){
	//관리자 접속 가능 IP 리스트


    $aChkIp = array('203.247.147.131','203.247.147.133','203.247.144.146','14.36.130.144','14.52.209.77', '115.22.23.125', '13.125.170.97');
    if(in_array(getRealClientIp(),$aChkIp)){ return true; }else{ return false; }
}

include $_SERVER['DOCUMENT_ROOT'].'/lib/config.php';
include $_SERVER['DOCUMENT_ROOT'].'/lib/lib.php';
include $_SERVER['DOCUMENT_ROOT'].'/lib/mailUtil.php';

include $_SERVER['DOCUMENT_ROOT'].'/lib/encryption.php';
include $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/constants.php';
include $_SERVER['DOCUMENT_ROOT'].'/lib/var.php';


 if(!ip_check()){
     page_move('/','접근 권한이 없습니다.');
 }


/*접속 가능한 시간대*/
//if( date('H') > 23 || date('H') < 6 ) page_move('/','접속 가능한 시간이 아닙니다.');
//if(  date('H') < 6 ) page_move('/','접속 가능한 시간이 아닙니다.');

$db=db_con($_cfg['dsn']);
$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->exec("set names utf8");
$enc = new encryption();

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$my_ip = getRealClientIp();

?>