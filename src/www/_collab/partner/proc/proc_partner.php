<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';


foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

if($type == "추천"){
    if(empty($tc_tp_seq)){
        $tc_tp_seq = $seq;
    }
    $query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='L' and tc_tp_seq='{$tc_tp_seq}' and tc_tm_seq='{$tc_tm_seq}' ";

    // echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;
    $data_like = _MQ($query);

    if($data_like['cnt']>0){
        $query ="UPDATE tbl_choice SET tc_like='{$flag}' where tc_seq='{$data_like['tc_seq']}'";    
    }else{
        $query ="INSERT tbl_choice SET 
            tc_like='{$flag}',
            tc_type='L',
            tc_tp_seq='{$tc_tp_seq}',
            tc_tm_seq='{$tc_tm_seq}' ";    
    }
}else if($type == "즐찾"){
    if(empty($tc_tpo_seq)){
        $tc_tpo_seq = $seq;
    }
    $query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='F' and tc_tpo_seq='{$tc_tpo_seq}' and tc_tm_seq='{$tc_tm_seq}' ";

    // echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;
    $data_like = _MQ($query);

    if($data_like['cnt']>0){
        $query ="UPDATE tbl_choice SET tc_like='{$flag}' where tc_seq='{$data_like['tc_seq']}'";    
    }else{
        $query ="INSERT tbl_choice SET 
            tc_like='{$flag}',
            tc_type='F',
            tc_tpo_seq='{$tc_tpo_seq}',
            tc_tm_seq='{$tc_tm_seq}' ";    
    }
}else if($type == "뉴스"){
    if(empty($tc_tn_seq)){
        $tc_tn_seq = $seq;
    }
    $query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='N' and tc_tn_seq='{$tc_tn_seq}' and tc_tm_seq='{$tc_tm_seq}' ";

    // echo('<pre>');print_r($_REQUEST);echo('</pre>');exit;
    $data_like = _MQ($query);

    if($data_like['cnt']>0){
        $query ="UPDATE tbl_choice SET tc_like='{$flag}' where tc_seq='{$data_like['tc_seq']}'";
    }else{
        $query ="INSERT tbl_choice SET 
            tc_like='{$flag}',
            tc_type='N',
            tc_tn_seq='{$tc_tn_seq}',
            tc_tm_seq='{$tc_tm_seq}' ";
    }
}
_MQ_noreturn($query);
?>

