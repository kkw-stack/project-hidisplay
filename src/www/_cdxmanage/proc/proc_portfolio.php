<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
// echo('<pre>');print_r($_FILES);echo('</pre>');exit;
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);
$file_dir = 'portfolio';
$file_query ='';
$file_data = upload_file('tp_thumbnail',$file_dir);

//exit;

if(!empty($file_data)){
    $file_query = " , tp_thumbnail = '{$file_data['location']}' ";
}

$image_array = array();
if(!empty($seq)) {
    $query = "select * from tbl_portfolio where tp_seq = {$seq}";
    $org_data = _MQ($query);
    if (!empty($org_data['tp_image'])) {
        $image_arr = json_decode($org_data['tp_image']);
        foreach($image_check as $key =>$val){
            $image_array[$image_sort_update[$key]] = $image_arr[$val];
        }
    }
}


$insert_image_array = array();
foreach ($_FILES['tp_image']['name'] as $f => $name) {
    $file_data1 = upload_file_multi('tp_image',$file_dir,$f);
    if(!empty($file_data1)){
        $insert_image_array[] = $file_data1['location'];
        $data['image_375'][1] = array(375,360,'Y');
        $data['image_1200'][1] = array(1200,600,'Y');
        $data['file_path'] = '/var/www/html/wedisplay/data/'.$file_dir.'/';
        $data['full_path'] = '/var/www/html/wedisplay/data/'.$file_dir.'/'.$file_data1['file_name'].'.'.$file_data1['file_ext'];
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

$temp_image_array = array();
foreach($image_sort as $key =>$val){
    $temp_image_array[$key] = $insert_image_array[$val];
}

foreach($image_sort_insert as $key => $val){
    $image_array[$val] = $temp_image_array[$key];
}

$re_image_array = array();
$add_query ='';
if(!empty($image_array)){
    ksort($image_array);
    foreach($image_array as $val){
        $re_image_array[] = $val;
    }
    $tp_image = json_encode($re_image_array);
    $add_query = ", tp_image = '{$tp_image}' ";
}


if(empty($tp_solution)){
    $tp_solution = implode(',',$tp_solution);
}

if(!empty($tp_complete_date)){
    $add_query .= ", tp_complete_date = '{$tp_complete_date}' ";
}


$set_query = "tp_partner_seq = '{$tp_seq}'
            , tp_title = '{$tp_title}'
            , tp_sub_title = '{$tp_sub_title}'
            , tp_use_where = '{$tp_use_where}'
            , tp_use = '{$tp_use}'
            , tp_address = '{$tp_address}'
            , tp_client = '{$tp_client}'
            , tp_rental_date = '{$tp_rental_date}'
            , tp_solution = '{$tp_solution}'
            , tp_content = '{$tp_content}'
            , tp_content2 = '{$tp_content2}'
            , tp_price = '{$tp_price}'
            , tp_skill = '{$tp_skill}'
            , tp_recommend = '{$tp_recommend}'
            , tp_business = '{$tp_business}'
            , tp_rental_type = '{$tp_rental_type}'
            , regdate = '{$regdate}'
            , tp_show = '{$tp_show}'
            , tp_show_main = '{$tp_show_main}'
            {$add_query}
            {$file_query}";
if(empty($seq)){
    $query = "insert tbl_portfolio set 
           {$set_query}";
    _MQ_noreturn($query);
    $query_title = "등록";
    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_portfolio set 
            {$set_query}
            where tp_seq = {$seq}";
    _MQ_noreturn($query);
    $query_title = "수정";
}
$query="INSERT INTO tbl_manage_log SET
            ml_mm_seq=?,
            ml_act_Type='설치 사례 ".$query_title." || ".$query_title." 설치 사례 : ".$seq ." ',
            ml_act_ip=?,
            ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

