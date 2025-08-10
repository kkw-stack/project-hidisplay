<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

@$sns_typeArray = array('파라솔'=>1,"K"=>2,"N"=>3,"G"=>4,"F"=>5);
@$sns_type = $sns_typeArray[$_REQUEST['type']];
@$sns_id = $_REQUEST['response']['id'];
@$sns_token = $_REQUEST['token'];

$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);
// 2023-03-30 SNS 로그인 및 회원가입 제거
echo json_encode($result); exit;

// echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;

$query="SELECT count(A.tm_seq) as cnt,A.* FROM tbl_member as A
        WHERE A.tm_sns_id = '{$sns_id}' and tm_site = '{$sns_type}' ";
$ps = pdo_query($db,$query,array());
$data = $ps->fetch(PDO::FETCH_ASSOC);

if($data['cnt']<1){
    $add_query = "";
    $add_query_name = "";
    if($_REQUEST['type']=='K'){
        if(!empty($_REQUEST['response']['properties']['nickname'])){
            $add_query_name .= " , tsi_name = '{$_REQUEST['response']['properties']['nickname']}' ";
        }
        if(!empty($_REQUEST['response']['kakao_account']['email'])){
            $add_query .= " , tsi_email = '{$enc->encrypt($_REQUEST['response']['kakao_account']['email'])}' ";
        }

    }else if($_REQUEST['type']=='N' || $_REQUEST['type']=='G' || $_REQUEST['type']=='F'){
        if(!empty($_REQUEST['response']['name'])){
            $add_query_name .= " , tsi_name = '{$_REQUEST['response']['name']}' ";
        }
        if(!empty($_REQUEST['response']['email'])){
            $add_query .= " , tsi_email = '{$enc->encrypt($_REQUEST['response']['email'])}' ";
        }
    }

    $code = auth_code_create();

    $query="INSERT tbl_sns_info SET
    tsi_sns_type = '{$sns_type}'
    ,tsi_sns_id = '{$sns_id}'
    {$add_query}
    {$add_query_name}
    ,tsi_sns_token = '{$sns_token}'
    ,tsi_code = '{$code}'  ";
    $ps = pdo_query($db,$query,array());

    $code = $code;
    $result = array(
        'code'=> true,
        'type'=> "신규회원",
        'data_code' => $code
    );

    echo json_encode($result);
}else{
    $result = array(
        'code'=> true,
        'type'=> "기존회원",
        'data' => $data
    );

    $query="UPDATE tbl_member SET
    tm_site = '{$sns_type}',
    tm_sns_token = '{$sns_token}',
    tm_lastLogin = now()
    WHERE tm_sns_id = '{$sns_id}' ";
    $ps = pdo_query($db,$query,array());

    echo json_encode($result);
}

$_SESSION['tm_seq'] = $data['tm_seq'];
$_SESSION['member_info'] = $data;
?>
