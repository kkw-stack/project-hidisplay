<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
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
    $result['msg'] = '부품업체 이름은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($tp_ceo)){
    $result['msg'] = '대표자 이름은 필수입력입니다.';
    echo json_encode($result);
    exit;
}

if(empty($_FILES['tp_thumbnail']['name']) && empty($seq)){
    $result['msg'] = '썸네일은 필수입력입니다.';
    echo json_encode($result);
    exit;
}
if(empty($_FILES['tp_logo']['name']) && empty($seq)){
    $result['msg'] = '로고는 필수입력입니다.';
    echo json_encode($result);
    exit;
}

@$tp_phone =  $enc->encrypt($tp_phone);
@$tp_email =  $enc->encrypt($tp_email);
@$tp_companyNumber =  $enc->encrypt($tp_companyNumber);
@$tm_snsPhone =  $enc->encrypt($tm_snsPhone);
@$tp_texEmail =  $enc->encrypt($tp_texEmail);



$save_path = $_SERVER['DOCUMENT_ROOT']."/data/parts/".DATE('Y')."/".DATE('m');
$dir_path = "/data/parts/".DATE('Y')."/".DATE('m');
$file_dir = 'parts';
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


$image_array = array();
if(!empty($seq)) {
    $query = "select * from tbl_parts where tp_seq = {$seq}";
    $org_data = _MQ($query);
    if (!empty($org_data['tp_image'])) {
        $image_array = json_decode($org_data['tp_image']);
    }
}
foreach ($_FILES['tp_image']['name'] as $f => $name) {
    $file_data1 = upload_file_multi('tp_image',$file_dir,$f);
    if(!empty($file_data1)){
        array_push($image_array,$file_data1['location']);
        $data['image_375'][1] = array(375,360,'Y');
        $data['image_1200'][1] = array(1200,600,'Y');
        $data['file_path'] = '/var/www/html/collab/data/'.$file_dir.'/';
        $data['full_path'] = '/var/www/html/collab/data/'.$file_dir.'/'.$file_data1['file_name'].'.'.$file_data1['file_ext'];
        $data['raw_name'] = $file_data1['file_name'];
        $data['file_ext'] = '.'.$file_data1['file_ext'];
        $data['image_type'] = $file_data1['file_ext'];
        $image_size = getimagesize($data['full_path']);
        $data['image_width'] =$image_size[0];
        $data['image_height'] = $image_size[1];

        create_thumb_image($data, $file_data1['location'], $data['image_375'], true);
        create_thumb_image($data, $file_data1['location'], $data['image_1200'], true);
    }
}
$add_query ='';
if(!empty($image_array)){
    $tp_image = json_encode($image_array);
    $add_query = ", tp_image = '{$tp_image}'";
}

@$tm_password = hash("sha256", $tm_password);

// echo('<pre>');print_r($tm_password);echo('</pre>');exit;

$set_query = "tp_name = '{$tp_name}'
            , tp_content = '{$tp_content}'
            , tp_ceo = '{$tp_ceo}'
            , tp_address = '{$tp_address}'
            , tp_address_sub = '{$tp_address_sub}'
            , tp_type = '{$tp_type}'
            , tp_phone = '{$tp_phone}'
            , tp_email = '{$tp_email}'
            , tp_show = '{$tp_show}'
            , regdate = '{$regdate}'
            {$file_query}
            {$file_query2}
            {$file_query3}
            {$add_query}";

if(empty($seq)){
    $query = "insert tbl_parts set 
           {$set_query}";
    _MQ_noreturn($query);
    $query_title = "등록";

    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_parts set 
            {$set_query}
            where tp_seq = {$seq}";

            // echo('<pre>');print_r($query);echo('</pre>');exit;
    _MQ_noreturn($query);
    $query_title = "수정";
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='부품업체 ".$query_title." || ".$query_title." 부품업체 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

