<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);
if(empty($tp_name)){
//    $result['msg'] = '파트너 이름은 필수입력입니다.';
//    echo json_encode($result);
//    exit;
}
if(empty($tp_ceo)){
//    $result['msg'] = '대표자 이름은 필수입력입니다.';
//    echo json_encode($result);
//    exit;
}

if(empty($tm_email)){
    $result['msg'] = '이메일은 필수입력입니다.';
    echo json_encode($result);
    exit;
}

if($confirmPW == "T"){
//    if(empty($tm_password)){
//        $result['msg'] = '비밀번호는 필수입력입니다.';
//        echo json_encode($result);
//        exit;
//    }
//    if($tm_password != $tm_password_confirm){
//        $result['msg'] = '비밀번호가 서로 다릅니다.';
//        echo json_encode($result);
//        exit;
//    }
}
if(empty($_FILES['tp_thumbnail']['name']) && empty($seq)){
//    $result['msg'] = '썸네일은 필수입력입니다.';
//    echo json_encode($result);
//    exit;
}
if(empty($_FILES['tp_logo']['name']) && empty($seq)){
//    $result['msg'] = '로고는 필수입력입니다.';
//    echo json_encode($result);
//    exit;
}

@$tm_email =  $enc->encrypt($tm_email);
@$tp_companyNumber =  $enc->encrypt($tp_companyNumber);
@$tm_phone =  $enc->encrypt($tm_phone);
@$tp_tel =  $enc->encrypt($tp_tel);
@$tm_snsPhone =  $enc->encrypt($tm_snsPhone);
@$tp_texEmail =  $enc->encrypt($tp_texEmail);
// echo('<pre>');print_r($_FILES);echo('</pre>');exit;

if(!empty($seq)){
    $query = "select count(*) as cnt from tbl_member where tm_email ='{$tm_email}' and tm_seq <> '{$tm_seq}' and tm_isDel='FALSE' ";
    $data =_MQ($query);
}else{
    $query = "select count(*) as cnt from tbl_member where tm_email ='{$tm_email}' and tm_isDel='FALSE' ";
    $data =_MQ($query);
}
// echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;

if($data['cnt'] > 0){
    $result['msg'] = '가입되어있는 이메일이 있습니다.';
    echo json_encode($result);
    exit;
}

$save_path = $_SERVER['DOCUMENT_ROOT']."/data/partner/".DATE('Y')."/".DATE('m');
$dir_path = "/data/partner/".DATE('Y')."/".DATE('m');
if (!file_exists($save_path)) {
    mkdir($save_path, 0777 ,true); 
}
@chmod($save_path, 0777);
$file_query="";
$file_query2="";
$file_query3="";
if(!empty($_FILES['tp_companyFile']['name'])){
    $filelocation1 = upload_file_V2($_FILES['tp_companyFile'],$save_path,$dir_path,$hidden_tp_companyFile,1);
    $file_query = " , tp_companyFile = '{$filelocation1['location']}' ";
}
if(!empty($_FILES['tp_thumbnail']['name'])){
    $filelocation2 = upload_file_V2($_FILES['tp_thumbnail'],$save_path,$dir_path,$hidden_tp_thumbnail,2);
    $file_query2 = " , tp_thumbnail = '{$filelocation2['location']}' ";
    $data['image_510'][1] = array(510,306,'Y');
    $data['image_1200'][1] = array(1200,550,'Y');
    $data['image_1920'][1] = array(1920,550,'Y');
    $data['file_path'] = $save_path."/";
    $data['full_path'] = $save_path.'/'.$filelocation2['file_name'].'.'.$filelocation2['file_ext'];
    $data['raw_name'] = $filelocation2['file_name'];
    $data['file_ext'] = '.'.$filelocation2['file_ext'];
    $data['image_type'] = $filelocation2['file_ext'];
    $image_size = getimagesize($data['full_path']);
    $data['image_width'] =$image_size[0];
    $data['image_height'] = $image_size[1];

    create_thumb_image($data, $filelocation2['location'], $data['image_510'], true);
    create_thumb_image($data, $filelocation2['location'], $data['image_1200'], true);
    create_thumb_image($data, $filelocation2['location'], $data['image_1920'], true);
}
if(!empty($_FILES['tp_logo']['name'])){
    $filelocation3 = upload_file_V2($_FILES['tp_logo'],$save_path,$dir_path,$hidden_tp_logo,3);
    $file_query3 = " , tp_logo = '{$filelocation3['location']}' ";
}

@$tm_password = hash("sha256", $tm_password);

// echo('<pre>');print_r($tm_password);echo('</pre>');exit;

$set_query = "tp_name = '{$tp_name}'
            , tp_sales = '{$tp_sales}'
            , tp_project_cnt = '{$tp_project_cnt}'
            , tp_content = '{$tp_content}'
            , tp_short_content = '{$tp_short_content}'
            , tp_ceo = '{$tp_ceo}'
            , tp_tel = '{$tp_tel}'
            , tp_position = '{$tp_position}'
            , tp_address = '{$enc->encrypt($tp_address)}'
            , tp_address_sub = '{$enc->encrypt($tp_address_sub)}'
            , tp_manage_email = '{$enc->encrypt($tp_manage_email)}'
            , tp_manage_phone = '{$enc->encrypt($tp_manage_phone)}'
            , tp_companyNumber = '{$tp_companyNumber}'
            , tp_texEmail = '{$tp_texEmail}'
            , tp_show = '{$tp_show}'
            , tp_foundation = '{$tp_foundation}'
            , tp_industry = '{$tp_industry}'
            , regdate = '{$regdate}'
            {$file_query}
            {$file_query2}
            {$file_query3}";

$set_memberquery = "tm_type = 'P'
    , tm_site = 1
    , tm_phone = '{$tm_phone}'
    , tm_email = '{$tm_email}'
    , tm_agree1 = 'Y'";

if($confirmPW == "T"){
    $set_memberquery .= ", tm_password = '{$tm_password}' , pass_last_date = now() ";
}
if(empty($seq)){
    $query = "insert tbl_partner set 
           {$set_query}";
    _MQ_noreturn($query);
    $query_title = "등록";

    @$seq = $db->lastInsertId();
    $query = "insert tbl_member set 
           {$set_memberquery},
           regdate = now(),
           tm_refPartner = '{$seq}'";
    _MQ_noreturn($query);
}else{
    $query = "update tbl_partner set 
            {$set_query}
            where tp_seq = {$seq}";

            // echo('<pre>');print_r($query);echo('</pre>');exit;
    _MQ_noreturn($query);
    $query_title = "수정";

    $query = "update tbl_member set 
            {$set_memberquery}
            where tm_refPartner = {$seq}";
    _MQ_noreturn($query);
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='파트너 ".$query_title." || ".$query_title." 파트너 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

