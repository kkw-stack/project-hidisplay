<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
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

$file_dir = 'rental';
$file_query ='';
$file_data = upload_file('tr_thumbnail',$file_dir);

if(!empty($file_data)){
    $file_query = " , tr_thumbnail = '{$file_data['location']}' ";
}


$file_dir = 'rental';
$file_query2 ='';
$file_data2 = upload_file('tr_draft',$file_dir,2);

if(!empty($file_data2)){
    $file_query2 = " , tr_draft = '{$file_data2['location']}' ";
}




$set_query = "tr_partner_seq = '{$tp_seq}'
            , tr_amount = '{$tr_amount}'
            , tr_cnt = '{$tr_cnt}'
            , tr_period = '{$tr_period}'
            , tr_recall_amount = '{$tr_recall_amount}'
            , tr_payment = '{$tr_payment}'
            , tr_s_rental = '{$tr_s_rental}'
            , tr_e_rental = '{$tr_e_rental}'
            , tr_install = '{$tr_install}'
            , tr_recall = '{$tr_recall}'
            , tr_support = '{$tr_support}'
            , tr_product_type = '{$tr_product_type}'
            , tr_product_ratio = '{$tr_product_ratio}'
            , tr_display_size = '{$tr_display_size}'
            , tr_display_resolution = '{$tr_display_resolution}'
            , tr_touch_presence = '{$tr_touch_presence}'
            , tr_protective_glass = '{$tr_protective_glass}'
            , tr_os = '{$tr_os}'
            , tr_cms = '{$tr_cms}'
            , tr_content = '{$tr_content}'
            , tr_power_consumption = '{$tr_power_consumption}'
            , tr_weight = '{$tr_weight}'
            , tr_appearance = '{$tr_appearance}'
            , tr_usb = '{$tr_usb}'
            , tr_hdmi = '{$tr_hdmi}'
            , tr_dp = '{$tr_dp}'
            , tr_vga = '{$tr_vga}'
            , tr_speaker = '{$tr_speaker}'
            , tr_remote_control = '{$tr_remote_control}'
            , tr_minimum_rental = '{$tr_minimum_rental}'
            , tr_location = '{$tr_location}'
            , tr_title = '{$tr_title}'
            , regdate = '{$regdate}'
            , tr_show = '{$tr_show}'
           
            {$file_query}
            {$file_query2}";
if(empty($seq)){
    $query = "insert tbl_rental set 
           {$set_query}";
    _MQ_noreturn($query);

    $query_title = "등록";
    @$seq = $db->lastInsertId();
}else{
    $query = "update tbl_rental set 
            {$set_query}
            where tr_seq = {$seq}";
    _MQ_noreturn($query);

    $query_title = "수정";
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='렌탈 ".$query_title." || ".$query_title." 렌탈 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$result = array(
    'code'=> true,
    'msg' => '성공적으로 저장되었습니다.'
);

echo json_encode($result);
?>

