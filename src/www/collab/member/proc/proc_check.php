<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

@$type = $_REQUEST['type'];
@$tm_name = $_REQUEST['tm_name'];
@$tm_seq = $_REQUEST['tm_seq'];
@$tm_email = $enc->encrypt($_REQUEST['tm_email']);
@$tm_password = $_REQUEST['tm_password'];

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

// echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;



if($type=="닉네임체크"){
    $query="SELECT count(A.tm_seq) as cnt,A.* FROM tbl_member as A
        WHERE A.tm_name = '{$tm_name}' AND A.tm_seq <> '{$tm_seq}'";
    $ps = pdo_query($db,$query,array());
    $data = $ps->fetch(PDO::FETCH_ASSOC);

    if($data['cnt']<1){
        $result = array(
            'code'=> true,
            'result' => "가능"
        );
    }else{
        $result = array(
            'code'=> true,
            'result' => "불가능"
        );
    }
}else if($type=="비밀번호체크"){
    $query="SELECT * FROM tbl_member WHERE tm_seq = '{$tm_seq}'";
    $ps = pdo_query($db,$query,array());
    $data = $ps->fetch(PDO::FETCH_ASSOC);

    @$tm_password = hash("sha256", $tm_password);
    if($data['tm_password'] != $tm_password){
        $result = array(
            'code'=> true,
            'result' => "불가능"
        );
    }else{
        $result = array(
            'code'=> true,
            'result' => "가능"
        );
    }
}else if($type=='이메일체크'){
    $query="SELECT count(A.tm_seq) as cnt,A.* FROM tbl_member as A
        WHERE A.tm_email = '{$tm_email}' AND A.tm_seq <> '{$tm_seq}'";
    $ps = pdo_query($db,$query,array());
    $data = $ps->fetch(PDO::FETCH_ASSOC);

    if($data['cnt']<1){
        $result = array(
            'code'=> true,
            'result' => "가능"
        );
    }else{
        $result = array(
            'code'=> true,
            'result' => "불가능"
        );
    }
}
echo json_encode($result);
?>

