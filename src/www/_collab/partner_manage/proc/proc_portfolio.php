<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';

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

if(!empty($file_data)){
    $file_query = " , tp_thumbnail = '{$file_data['location']}' ";
}
$image_array = array();
foreach ($_FILES['tp_image']['name'] as $f => $name) {
    $file_data1 = upload_file_multi('tp_image',$file_dir,$f);
    if(!empty($file_data1)){
        array_push($image_array,$file_data1['location']);
        $data['image_375'][1] = array(375,360,'Y');
        $data['image_1200'][1] = array(1200,600,'Y');
        $data['file_path'] = '/var/www/html/data/'.$file_dir.'/';
        $data['full_path'] = '/var/www/html/data/'.$file_dir.'/'.$file_data1['file_name'].'.'.$file_data1['file_ext'];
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
if(empty($tp_solution)){
    $result['msg'] =  '솔루션 범위를 선택해주세요.';
    echo json_encode($result);
    exit;
}
$tp_solution = implode(',',$tp_solution);

$set_query = "tp_partner_seq = '{$tp_seq}'
            , tp_title = '{$tp_title}'
            , tp_sub_title = '{$tp_sub_title}'
            , tp_use_where = '{$tp_use_where}'
            , tp_use = '{$tp_use}'
            , tp_address = '{$tp_address}'
            , tp_client = '{$tp_client}'
            , tp_complete_date = '{$tp_complete_date}'
            , tp_rental_date = '{$tp_rental_date}'
            , tp_solution = '{$tp_solution}'
            , tp_content = '{$tp_content}'
            , tp_price = '{$tp_price}'
            , tp_real = '{$tp_real}'
            , tp_type = '{$tp_type}'
            , regdate = '{$regdate}'
            , tp_show = '{$tp_show}'
            {$add_query}
            {$file_query}";
if(empty($seq)){
    $query = "insert tbl_portfolio set 
           {$set_query}";
    _MQ_noreturn($query);
}else{
    $query = "update tbl_portfolio set 
            {$set_query}
            where tp_seq = {$seq}";
    _MQ_noreturn($query);
}


$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

