<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/include/common.php';


foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$result = array(
    'code'=> false,
    'msg' => '잘못된 접근입니다.'
);
$select_where = '';
foreach($select_array as $index => $val){
    if(count($select_array) == $index+1){
        $select_where .= $val;
    }else{
        $select_where .= $val.",";
    }
}
$query ="select * from tbl_partner where status <> 'N' and tp_show <> 'N' and tp_seq not in(".$select_where.")".$where." order by regdate desc";
$list = _MQ_assoc($query);
?>

    <?foreach ($list as $key =>$val){
        $thumbText = explode('.',$val['tp_thumbnail']);
        $query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_tp_seq='{$val['tp_seq']}' and tc_tm_seq='{$_SESSION['tm_seq']}' ";
        $data_like = _MQ($query);
    ?>
        <div class="item partner">
            <div class="thumb">
                <picture>
                    <source srcset="<?=$val['tp_thumbnail']?>" media="(max-width: 768px)" />
                    <img src="<?=$thumbText[0]."_1200.jpeg"?>" alt="">
                </picture>
            </div>
            <div class="text-wrap">
                <div>
                    <div class="logo">
                        <img src="<?=$val['tp_logo']?>" alt="">
                    </div>
                    <a href="javascript:void(0);" seq="<?=$val['tp_seq']?>" class="btn detail">자세히 알아보기<i class="ico arrow"></i></a>
                </div>
                <div>
                    <span class="company"><?=$val['tp_name']?> <button tcseq='<?=$data_like['tc_seq']?>' seq="<?=$val['tp_seq']?>" class="btn like <?if($data_like['cnt']>0 && $data_like['tc_like']=="TRUE"){ echo "active";};?>" title="좋아요"><ico class="ico like"></ico></button></span>
                    <div class="category">
                        <?
                            foreach(json_decode($val['tp_field']) as $index => $value){
                                
                                foreach($config['field'] as $key2 => $val2){
                                    if(count(json_decode($val['tp_field'])) == $index+1){
                                        if($value==$key2){echo $val2;};
                                    }else{
                                        if($value==$key2){echo $val2.",";};
                                    }
                                    
                                }
                            }        
                        ?>
                    </div>
                    <p><?=$val['tp_content']?></p>
                </div>
            </div>
        </div>
    <?}?>
