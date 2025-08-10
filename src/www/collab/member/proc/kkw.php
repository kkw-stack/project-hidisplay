<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

$set_query1 = "to_author = 29
            , to_pseq = 109
            , to_name = '정동영'
            , to_phone = '{$enc->encrypt('010-5613-1436')}'
            , to_email = '{$enc->encrypt('jdy@studio-jt.co.kr')}'
            , to_created = '2023-03-30'
            , to_regdate = '2023-04-27 10:54:15'";


$query1 = "insert tbl_otp set {$set_query1}";
pdo_query($db, $query1, array());

$set_query2 = "to_author = 20
            , to_pseq = 110
            , to_name = '황성종2'
            , to_phone = '{$enc->encrypt('010-5217-0527')}'
            , to_email = '{$enc->encrypt('sungjong.hwang@lgdisplay.com')}'
            , to_created = '2023-03-30'
            , to_regdate = '2023-04-27 13:17:13'";


$query2 = "insert tbl_otp set {$set_query2}";
pdo_query($db, $query2, array());

$set_query3 = "to_author = 23
            , to_pseq = 26
            , to_name = '최승일 차장'
            , to_phone = '{$enc->encrypt('010-2960-1981')}'
            , to_email = '{$enc->encrypt('expert@kioskkorea.kr')}'
            , to_created = '2021-07-22'
            , to_regdate = '2023-05-02 12:53:31'";


$query3 = "insert tbl_otp set {$set_query3}";
pdo_query($db, $query3, array());

$set_query4 = "to_author = 23
            , to_pseq = 26
            , to_name = '박장우 부장'
            , to_phone = '{$enc->encrypt('010-3168-8223')}'
            , to_email = '{$enc->encrypt('superman@kioskkorea.kr')}'
            , to_created = '2021-07-22'
            , to_regdate = '2023-05-02 13:22:38'";


$query4 = "insert tbl_otp set {$set_query4}";
pdo_query($db, $query4, array());

$set_query5 = "to_author = 23
            , to_pseq = 100
            , to_name = '정상혁 팀장'
            , to_phone = '{$enc->encrypt('010-9560-4792')}'
            , to_email = '{$enc->encrypt('sangj@oickorea.com')}'
            , to_created = '2022-11-04'
            , to_regdate = '2023-05-02 16:46:50'";


$query5 = "insert tbl_otp set {$set_query5}";
pdo_query($db, $query5, array());

$set_query6 = "to_author = 23
            , to_pseq = 100
            , to_name = '김성진 차장'
            , to_phone = '{$enc->encrypt('010-2718-9749')}'
            , to_email = '{$enc->encrypt('jamesk@oickorea.com')}'
            , to_created = '2022-11-04'
            , to_regdate = '2023-05-02 16:46:50'";


$query6 = "insert tbl_otp set {$set_query6}";
pdo_query($db, $query6, array());

$set_query7 = "to_author = 23
            , to_pseq = 73
            , to_name = '유준수팀장님'
            , to_phone = '{$enc->encrypt('010-7333-3336')}'
            , to_email = '{$enc->encrypt('jake@oriondisplay.net')}'
            , to_created = '2022-07-14'
            , to_regdate = '2023-05-10 16:52:06'";


$query7 = "insert tbl_otp set {$set_query7}";
pdo_query($db, $query7, array());

$set_query8 = "to_author = 23
            , to_pseq = 107
            , to_name = '김경진 주임'
            , to_phone = '{$enc->encrypt('010-6329-6527')}'
            , to_email = '{$enc->encrypt('akttlwl@joobong.net')}'
            , to_created = '2023-02-21'
            , to_regdate = '2023-05-16 10:22:12'";


$query8 = "insert tbl_otp set {$set_query8}";
pdo_query($db, $query8, array());

$set_query9 = "to_author = 23
            , to_pseq = 107
            , to_name = '공갑수 본부장'
            , to_phone = ''
            , to_email = '{$enc->encrypt('kks@joobong.net')}'
            , to_created = '2023-02-21'
            , to_regdate = '2023-05-16 10:22:12'";


$query9 = "insert tbl_otp set {$set_query9}";
pdo_query($db, $query9, array());

$set_query10 = "to_author = 23
            , to_pseq = 80
            , to_name = '엄준철 차장'
            , to_phone = '{$enc->encrypt('010-4207-2929')}'
            , to_email = '{$enc->encrypt('ejcmje@avavision.co.kr')}'
            , to_created = '2022-07-12'
            , to_regdate = '2023-05-19 13:22:36'";


$query10 = "insert tbl_otp set {$set_query10}";
pdo_query($db, $query10, array());

$set_query11 = "to_author = 29
            , to_pseq = 109
            , to_name = '김민서'
            , to_phone = '{$enc->encrypt('010-9577-4634')}'
            , to_email = '{$enc->encrypt('kms@studio-jt.co.kr')}'
            , to_created = '2023-03-30'
            , to_regdate = '2023-05-19 13:22:36'";


$query11 = "insert tbl_otp set {$set_query11}";
pdo_query($db, $query11, array());

$set_query12 = "to_author = 29
            , to_pseq = 109
            , to_name = '김민서_N'
            , to_phone = ''
            , to_email = '{$enc->encrypt('mseo0324@naver.com')}'
            , to_created = '2023-03-30'
            , to_regdate = '2023-05-25 10:10:31'";


$query12 = "insert tbl_otp set {$set_query12}";
pdo_query($db, $query12, array());

$set_query13 = "to_author = 29
            , to_pseq = 109
            , to_name = '정동영_N'
            , to_phone = ''
            , to_email = '{$enc->encrypt('dmdkrehddud@naver.com')}'
            , to_created = '2023-03-30'
            , to_regdate = '2023-05-25 10:10:31'";


$query13 = "insert tbl_otp set {$set_query13}";
pdo_query($db, $query13, array());

$set_query14 = "to_author = 23
            , to_pseq = 26
            , to_name = '최형석 부장'
            , to_phone = '{$enc->encrypt('010-9248-0566')}'
            , to_email = '{$enc->encrypt('cyclamen@kioskkorea.kr')}'
            , to_created = '2021-07-22'
            , to_regdate = '2023-05-25 13:47:58'";


$query14 = "insert tbl_otp set {$set_query14}";
pdo_query($db, $query14, array());

$set_query15 = "to_author = 23
            , to_pseq = 30
            , to_name = '남상민 대표'
            , to_phone = '{$enc->encrypt('010-4366-3123')}'
            , to_email = '{$enc->encrypt('sangmin.nam@ds-oa.co.kr')}'
            , to_created = '2021-07-22'
            , to_regdate = '2023-05-31 16:44:27'";


$query15 = "insert tbl_otp set {$set_query15}";
pdo_query($db, $query15, array());

$set_query16 = "to_author = 23
            , to_pseq = 76
            , to_name = '안덕근 대표'
            , to_phone = '{$enc->encrypt('010-9117-9009')}'
            , to_email = '{$enc->encrypt('ceo@elivision.com')}'
            , to_created = '2022-07-14'
            , to_regdate = '2023-06-08 10:33:48'";


$query16 = "insert tbl_otp set {$set_query16}";
pdo_query($db, $query16, array());

$set_query17 = "to_author = 23
            , to_pseq = 70
            , to_name = '김지영 부장'
            , to_phone = '{$enc->encrypt('010-3639-8495')}'
            , to_email = '{$enc->encrypt('jasonk@wmds.co.kr')}'
            , to_created = '2022-07-14'
            , to_regdate = '2023-06-19 15:49:25'";


$query17 = "insert tbl_otp set {$set_query17}";
pdo_query($db, $query17, array());

$set_query18 = "to_author = 23
            , to_pseq = 118
            , to_name = '김형수 대표'
            , to_phone = '{$enc->encrypt('010-2028-0683')}'
            , to_email = '{$enc->encrypt('khso2000@nate.com')}'
            , to_created = '2023-06-08'
            , to_regdate = '2023-06-26 13:29:01'";


$query18 = "insert tbl_otp set {$set_query18}";
pdo_query($db, $query18, array());

$set_query_test = "to_author = 23
            , to_pseq = 117
            , to_name = '경원'
            , to_phone = '{$enc->encrypt('010-1111-2222')}'
            , to_email = '{$enc->encrypt('19kyungwon@studio-jt.co.kr')}'
            , to_created = '2023-06-08'
            , to_regdate = '2023-06-26 13:29:01'";


$query_test = "insert tbl_otp set {$set_query_test}";
pdo_query($db, $query_test, array());

$otp_type1 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 117";
_MQ_noreturn($otp_type1);


/*
$otp_type1 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 109";
_MQ_noreturn($otp_type1);
$otp_type2 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 110";
_MQ_noreturn($otp_type2);
$otp_type3 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 26";
_MQ_noreturn($otp_type3);
$otp_type4 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 100";
_MQ_noreturn($otp_type4);
$otp_type5 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 73";
_MQ_noreturn($otp_type5);
$otp_type6 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 107";
_MQ_noreturn($otp_type6);
$otp_type7 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 80";
_MQ_noreturn($otp_type7);
$otp_type8 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 109";
_MQ_noreturn($otp_type8);
$otp_type9 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 30";
_MQ_noreturn($otp_type9);
$otp_type10 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 76";
_MQ_noreturn($otp_type10);
$otp_type11 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 70";
_MQ_noreturn($otp_type11);
$otp_type12 = "update tbl_member set tm_otp_type = 2 where tm_refPartner = 118";
_MQ_noreturn($otp_type12);
*/



echo json_encode($result);
?>

