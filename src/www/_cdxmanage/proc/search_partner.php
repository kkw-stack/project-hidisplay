<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

//$query ="select * from tbl_partner where tp_name like '%{$kwd}%' and status <> 'N' and tp_show='Y' ";
$query ="select * from tbl_partner where tp_name like '%{$kwd}%' and status <> 'N' and tp_show='Y' ";
$list = _MQ_assoc($query);

?>


<?foreach ($list as $key =>$val){?>
    <tr>
        <div>
            <td class="center">
                <input type ="checkbox" <?if(in_array($val['tp_seq'], $seq)){?>checked<?}?> class="chk-select" id="check_<?=$val['tp_seq']?>" data-text="<?=$val['tp_name']?>" data-seq = "<?=$val['tp_seq']?>">
            </td>
            <td>
                <ul>
                    <li><?=$val['tp_name']?></li>
                </ul>
            </td>
        </div>
    </tr>
<?}?>
