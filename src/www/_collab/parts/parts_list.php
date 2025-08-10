<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$rows = 4;
if(empty($page)){
    $page=1;
}
@$tp_type = $_REQUEST['sphere'];
@$where = '';
if(!empty($tp_type)){
    if($tp_type == "all"){
        $searchType .= " instr(tp_type, '')  ";
    }else{
        $searchType = "";
        $tp_type = explode(',',$tp_type);
        foreach($tp_type as $index => $val){
            if(count($tp_type) == $index+1){
                $searchType .= " instr(tp_type, '{$val}') ";
            }else{
                $searchType .= " instr(tp_type, '{$val}') or ";
            }   
        }
    }
    $where .= " AND ({$searchType}) ";
}
$order_query = '  order by rand() desc ';
if(!empty($category)){
    if($category =='regdate'){
        $order_query = ' order by tpf.regdate desc';
    }else if($category == 'count'){
        $order_query = ' order by likeCount desc';
    }
}

$query ="select count(*) as cnt from tbl_parts where status <> 'N' and tp_show <> 'N' {$where}";
$list = _MQ_assoc($query);

$total_rows = $list[0]['cnt'];

if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select tp.* 
from tbl_parts tp
where tp.status <> 'N' and tp.tp_show <> 'N' {$where} {$order_query}";
$list = _MQ_assoc($query);
// echo('<pre>');print_r($query);echo('</pre>');
$subquery = "sphere={$_REQUEST['sphere']}";


$select_array = array();
foreach($list as $index => $val){
    array_push($select_array,$val['tp_seq']);
};
// echo('<pre>');print_r($select_array);echo('</pre>');
?>
<style>
    .active.hide .ico.like{ background: url("/@resource/images/common/ico_like.svg") 0 0 no-repeat;}
    @media (max-width: 768px){
        .active.hide .ico.like {
            background-size: contain;
        }
        .active.hide .ico.bookmark {
            -webkit-background-size: contain;
            background-size: contain;
        }
    }
</style>
    <div id="container" class="container my-page partner">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
					<div class="category blind">MY PAGE</div>
                    <h2 class="h2 aside">부품업체</h2>
                    <!--  RE : .location 삭제 
					<div class="location">
                        <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                        <span class="current">부품업체 살펴보기</span>
                    </div> -->
                </div>
            </div>
            <div class="content-primary">
                <div class="primary-wrap">
                    <form class="form" action="/collab/parts/parts_list" method="get" id="search_form">
                        <fieldset class="fieldset">
                            <div class="filter-wrap">
                                <dl class="check-wrap">
                                    <dt class="blind">부품업체 선택</dt>
                                    <dd>
                                        <label for="sphere1" class="<?if($tp_type=="all"){echo 'active';};?>">ALL<input type="checkbox" value="all" class="checkbox round all" name="sphere" id="sphere1" <?if($tp_type == "all"){echo 'checked';};?>></label>
                                    </dd>
                                    <?foreach($config['parts_type'] as $key => $val){?>
                                    <dd>
                                        <label for="sphere<?=$key+1?>" class="<?if( $tp_type == "all" || in_array($key,$tp_type) ){echo 'active';};?>"><?=$val?><input type="checkbox" value="<?=$key?>" class="checkbox round" name="sphere" id="sphere<?=$key+1?>" <?if( $tp_type == "all" || in_array($key,$tp_type) ){echo 'checked';}?>></label>
                                        <div class="tooltip-wrap question" style="<?if( $tp_type == "all" || in_array("1",$tp_type) ){echo 'display: none;';};?>">
                                        </div>
                                    </dd>
                                    <?}?>
                                </dl>
                                <!-- <dl class="tag-wrap filter">
                                    <dt>선택필터</dt>
                                    <dd class="tag medium red">
                                        하드웨어
                                        <button class="btn remove" title="삭제"><i class="ico remove"></i></button>
                                    </dd>
                                    <dd class="tag medium red">
                                        경기
                                        <button class="btn remove" title="삭제"><i class="ico remove"></i></button>
                                    </dd>
                                    <dd class="tag medium red">
                                        경상
                                        <button class="btn remove" title="삭제"><i class="ico remove"></i></button>
                                    </dd>
                                </dl> -->
                            </div>
                        </fieldset>
                    </form>
                    <div class="item-wrap partner">
                        <?foreach ($list as $key =>$val){
                            $thumbText = explode('.',$val['tp_thumbnail']);
                            $query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='L' and tc_tp_seq='{$val['tp_seq']}' and tc_tm_seq='{$_SESSION['tm_seq']}' ";
                            $data_like = _MQ($query);
                        ?>
                        <div class="item partner"  data-aos="fade-up"     data-aos-anchor-placement="top-bottom" data-aos-delay="100">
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
                                    <a href="javascript:void(0)" seq="<?=$val['tp_seq']?>" class="btn detail" data-aos="zoom-in"     data-aos-anchor-placement="top-bottom"  data-aos-delay="600">자세히 알아보기<i class="ico arrow"></i></a>
                                </div>
                                <div>
                                    <span class="company">
                                        <?=$val['tp_name']?>
                                    </span>
									<div class="category">
										 <?=$config['parts_type'][$val['tp_type']]?>
									</div>
                                    <p><?=$val['tp_content']?></p>
                                </div>
                            </div>
                        </div>
                        <?}?>
                    </div>
                    <? if($total_rows > 4){?>
                    <div class="btn-area ta-c">
                        <button id="btn-more" class="btn more" title="더보기"><i class="ico plus"></i></button>
                    </div>
                    <?}?>
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
    var $getSphere = '<?=$_REQUEST['sphere']?>';
    var $select_array = <?=json_encode($select_array)?>;
    var $where = "<?=$where?>";

    $('#search_category').change(function(e) {
        $('#inp-category').val($("#search_category").val());
        $('#search_form').submit();
    })

    $('input[name="sphere"]').click(function(){
        let $thisVal = $(this).val();

        if($(this).parent().hasClass('active')){
            if($thisVal == "all") {
                $getSphere = "";
                return location.href="./parts_list?sphere="+$getSphere;
            }
            if($getSphere.length<2 && $getSphere != "all"){
                $getSphere = $getSphere.replace($thisVal,"");
            }else if($('#sphere1:checked')){
                $getSphere = "";
                $('input[name="sphere"]:checked').each(function(i,e){
                    if($(e).val()==$thisVal || $(e).val()=='all'){
                        return true;
                    }else{
                        $getSphere += $(e).val()+",";
                    }
                });
                $getSphere = $getSphere.substr(0,$getSphere.length-1);
            }else{
                $getSphere = $getSphere.replace(","+$thisVal,"");
            }
        }else{
            if($thisVal == "all") {
                $getSphere = "all";

                return location.href="./parts_list?sphere="+$getSphere;
            }
            $getSphere="";
            $('input[name="sphere"]:checked').each(function(i,e){
                if($getSphere.length<1 && $getSphere != "all"){
                    $getSphere += $(e).val();
                }else{
                    $getSphere += ","+$(e).val();
                }
                if($(e).val() == "all"){
                    $getSphere = "all";
                    return false;
                }
            });
        }

        location.href="./parts_list?sphere="+$getSphere;
    });
    $(document).on('click',".btn.detail",function(e){
        e.preventDefault();
        let $seq = $(this).attr('seq');
        location.href="/collab/parts/parts_view?seq="+$seq+"&sphere="+$getSphere;
    });
    $('#btn-more').click(function(e){
        e.preventDefault();
        $.ajax({
            url : '/collab/parts/proc/proc_parts_list',
            data : {select_array:$select_array,where:$where},
            type : 'post',
            dataType : 'html',
            success : function(data){
                $('.item-wrap.parts').append(data);
                $('#btn-more').hide();
            }
        });
    });

    $(document).on('click',".btn.like",function(){
        let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
        let $tc_tp_seq = $(this).attr('seq');
        if($tc_tm_seq == ""){
            alert('로그인을 해주세요.');
            location.href="/collab/member/login";
            $('.btn.like').addClass('hide');
        }else{
            let $tc_seq = $(this).attr('tcseq');
            let $flag="FALSE";
            if(!$(this).hasClass('active')){
                $flag="TRUE";
            }
            $.ajax({
                url : '/collab/parts/proc/proc_parts',
                data : {
                    type: "추천",
                    tc_seq: $tc_seq,
                    flag: $flag,
                    tc_tm_seq: $tc_tm_seq,
                    tc_tp_seq: $tc_tp_seq,
                },
                type : 'post',
                dataType : 'json',
                success : function(data){
                    
                }
            });
        }
    });
</script>