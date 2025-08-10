<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);

// @$selectArray = json_decode($selectArray);
@$whereText = " ";
@$whereText2 = " ";
foreach($selectArray as $index => $val){
    if(count($selectArray) == $index+1){
        $whereText .= $val;
    }else{
        $whereText .= $val.",";
        
    }
}
if(!empty($selectArray)){
    $whereText = " and tp_seq not in({$whereText}) ";
}else{
    $whereText = " ";
}
if(!empty($thisVal)){
    $whereText2 .= " and tp_name like '%{$thisVal}%' ";
}

$query="SELECT * FROM tbl_partner  WHERE 1=1 {$whereText} {$whereText2} and status <> 'N' and tp_show='Y' ";
// echo('<pre>');print_r($query);echo('</pre>');exit;
$list_parter = _MQ_assoc($query);
// echo('<pre>');print_r($query);echo('</pre>');exit;
?>
<?
if(count($list_parter) > 0){
    foreach($list_parter as $index => $val){
?>
    <li class="select-partner" seq="<?=$val['tp_seq']?>" name="<?=$val['tp_name']?>"><a href="javascript:void(0);"><span class="keyword"><?=$val['tp_name']?></span></a></li>
<?}}else{?>
    <li class="select-partner-no"><a href="javascript:void(0);"><span class="keyword">검색결과가 없습니다.</span></a></li>
<?}?>