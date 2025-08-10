<?php
$og_title = '이용약관';
$site_title = '이용약관';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
session_start();

// echo('<pre>');print_r($_SESSION);echo('</pre>');
$where_query = " where  1 = 1 ";
if(!empty($ver)){
    $where_query .= " and ta_ver = '{$ver}' ";
}

$query = "select * from tbl_agreement {$where_query} and ta_type = 1 and status = 'Y' order by ta_ver desc";
$data = _MQ($query);

$query = "select * from tbl_agreement where ta_type = 1  and status = 'Y' order by ta_ver desc";
$list = _MQ_assoc($query);
?>
    <div id="container" class="container policy">
        <div id="content">
            <div class="content-primary">
                <div class="primary-wrap">
                    <div class="policy-header">
                        <h2 class="h2 title ta-c">이용약관</h2>
                    </div>
                    <div class="policy-body">
                        <?=$data['ta_content']?>
                    </div>
                    <select class="select large" id="change_ver" style="margin-top : 50px">
                        <?foreach($list as $key => $val){?>
                            <option <?if($val['ta_ver']==$ver){?>selected<?}?> value="<?=$val['ta_ver']?>"><?=$val['ta_ver']?></option>
                        <?}?>
                    </select>
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
       $('#change_ver').change(function(){
        ver = $(this).val();
        location.href='/collab/member/policy?ver='+ver
    })
</script>
