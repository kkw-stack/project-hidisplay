<?

	header("Content-Type: text/html; charset=UTF-8");
	include $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

    ini_set('display_errors', 1); // 에러 표시해제

    //$container = Container::instance();
    //$encrypt = $container->resolve(EncryptService::class);

// TYPE 1

$query = "SELECT * FROM tbl_member where 1 ORDER BY tm_seq asc ";
$ps = pdo_query($db, $query, array());
while ($data = $ps->fetch(PDO::FETCH_ASSOC)) {

	$uquery="UPDATE tbl_member_dec SET
    tm_email = '".$enc->decrypt($data['tm_email'])."'
    ,tm_phone = '".$enc->decrypt($data['tm_phone'])."'
    WHERE tm_seq = '".$data['tm_seq']."' ";
    //$ps = pdo_query($db,$uquery,array());
	_MQ_noreturn($uquery);


	echo 'LOG : '.$enc->decrypt($data['tm_email']).'<br>';

}

exit('hhh');


/*


// TYPE 2
$query = "SELECT * FROM tbl_qna where 1 ORDER BY tq_seq asc ";
$ps = pdo_query($db, $query, array());
while ($data = $ps->fetch(PDO::FETCH_ASSOC)) {


	$uquery="UPDATE tbl_qna_dec SET
    tq_name = '".$enc->decrypt($data['tq_name'])."'
    ,tq_phone = '".$enc->decrypt($data['tq_phone'])."'
    ,tq_email = '".$enc->decrypt($data['tq_email'])."'
    WHERE tq_seq = '".$data['tq_seq']."' ";
    //$ps = pdo_query($db,$uquery,array());
	_MQ_noreturn($uquery);


	//echo 'LOG : '.$enc->decrypt($data['tm_name']).'<br>';

}
*/