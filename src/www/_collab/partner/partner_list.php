<?php
$og_title = '파트너스';
$site_title = '파트너스';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$add_order = '';
$rows = 4;
if(empty($page)){
    $page=1;
}
@$tp_field = $_REQUEST['sphere'];
@$where = '';
if(!empty($tp_field)){
    if($tp_field == "all"){
        $searchType .= " instr(tp_field, '')  ";
    }else{
        $searchType = "";
        $tp_field = explode(',',$tp_field);
        foreach($tp_field as $index => $val){
            if(count($tp_field) == $index+1){
                $searchType .= " instr(tp_field, '{$val}') ";
            }else{
                $searchType .= " instr(tp_field, '{$val}') or ";
            }
        }
    }
    $where .= " AND ({$searchType}) ";
}

if(!empty($seq)){
//    $add_order = " tp.tp_seq = '{$seq}' desc , ";
}

$order_query = ' tpf.order_tpf ';
if(!empty($category)){
//    if($category =='regdate'){
//        $order_query = '  tpf.regdate desc';
//    }else
    if($category == 'count'){
        $order_query = '  port_cnt desc';
    }
}




$query ="select count(*) as cnt from tbl_partner tp join tbl_member tm on tp.tp_seq = tm.tm_refPartner where status <> 'N' and tp_show <> 'N' {$where}";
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
,(select count(*) from tbl_portfolio tpf where tpf.tp_partner_seq = tp.tp_seq and  tpf.tp_show = 'Y' and tpf.status ='Y') as port_cnt
from tbl_partner tp join tbl_member tm on tp.tp_seq = tm.tm_refPartner
left join (select tp_partner_seq, @rownum:=@rownum+1 AS order_tpf from(
  select distinct(tp_partner_seq) as tp_partner_seq  from tbl_portfolio t1 where t1.tp_show = 'Y' and t1.status ='Y' order by regdate desc , tp_partner_seq desc
) T1 WHERE (@rownum:=0)=0) tpf on tpf.tp_partner_seq = tp.tp_seq
where tp.status <> 'N' and tp.tp_show <> 'N' and tm_isDel ='FALSE' {$where} order by {$add_order} {$order_query}";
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
    <div id="container" class="container partner">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
					<div class="category blind">파트너스</div>
                    <h2 class="h2 aside">파트너스</h2>
                    <div class="location">
                        <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                        <span class="current">파트너스</span>
                    </div>
                </div>
            </div>
            <div class="content-primary">
                <div class="primary-wrap">
                    <form class="form" action="/collab/partner/partner_list" method="get" id="search_form">
                        <input type="hidden" id="inp-category" value="<?=$category?>" name="category">
                    </form>
                    <div class="sort-area">
                        <div class="result-text">총 <strong><?=$total_rows?>개</strong>의 파트너가 검색 되었습니다.</div>
                         <div class="select-wrap">
                             <select class="select medium light" id="search_category">
                                 <option <?if($category=='default' ){?>selected
                                     <?}?> value="default">기본순
                                 </option>
                                 <option <?if($category=='count' ){?>selected
                                     <?}?> value="count">설치 사례 많은 순
                                 </option>
<!--                                 <option --><?//if($category=='regdate'){?><!--selected-->
<!--                                     --><?//}?><!-- value="regdate">최신 설치 사례 업로드 순-->
<!--                                 </option>-->
                             </select>
                        </div>
                    </div>
                    <div class="item-wrap partner">
                        <?foreach ($list as $key =>$val){
                            $thumbText = explode('.',$val['tp_thumbnail']);
                            $query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='L' and tc_tp_seq='{$val['tp_seq']}' and tc_tm_seq='{$_SESSION['tm_seq']}' ";
                            $data_like = _MQ($query);
                        ?>
                        <div class="item partner <?if($val['tp_seq']==$seq){?>scroll<?=$val['tp_seq']?><?}?>"  data-aos="fade-up"     data-aos-anchor-placement="top-bottom" data-aos-delay="100">
                            <div class="thumb go_detail" style="cursor: pointer"   seq="<?=$val['tp_seq']?>">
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
                                    <a href="javascript:void(0)" seq="<?=$val['tp_seq']?>" class="btn detail go_detail" data-aos="zoom-in"     data-aos-anchor-placement="top-bottom"  data-aos-delay="600">자세히 알아보기<i class="ico arrow"></i></a>
                                </div>
                                <div>
                                    <span class="company">
                                        <span class="go_detail" style="cursor: pointer"  seq="<?=$val['tp_seq']?>">
                                        <?=$val['tp_name']?>
                                            </span>
                                        <?if($_SESSION['member_info']['tm_type']!="P"){?>
                                        <button tcseq='<?=$data_like['tc_seq']?>' seq="<?=$val['tp_seq']?>" class="btn like <?if($data_like['cnt']>0 && $data_like['tc_like']=="TRUE"){ echo "active";};?>" title="좋아요"><ico class="ico like"></ico></button>
                                        <?}?>
                                    </span>
                                    <p><?=$val['tp_content']?></p>
                                </div>
                            </div>
                        </div>
                        <?}?>
                    </div>
                    <? if($total_rows > 4){?>
                    <!-- <div class="btn-area ta-c">
                        <button id="btn-more" class="btn more" title="더보기"><i class="ico plus"></i></button>
                    </div> -->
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
    var category = '<?=$_REQUEST['category']?>';
    seq = '<?=$seq?>'
    $(document).ready(function(){
        if(seq != ''){
            var offset = $(".scroll"+seq).offset();
            var winH = $(window).height(); $('html, body').animate({scrollTop : (offset.top - winH/6)}, 400);
        }
    })

    $('#search_category').change(function(e) {
        $('#inp-category').val($("#search_category").val());
        $('#search_form').submit();
    })

    $('input[name="sphere"]').click(function(){
        let $thisVal = $(this).val();

        if($(this).parent().hasClass('active')){
            if($thisVal == "all") {
                $getSphere = "";
                return location.href="./partner_list?sphere="+$getSphere;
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

                return location.href="./partner_list?sphere="+$getSphere;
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

        location.href="./partner_list?sphere="+$getSphere;
    });

    $(document).on('click',".go_detail",function(e){
        e.preventDefault();
        let $seq = $(this).attr('seq');
        location.href="/collab/partner/partner_view?seq="+$seq+"&category="+category;
    });
    $('#btn-more').click(function(e){
        e.preventDefault();
        $.ajax({
            url : '/collab/partner/proc/proc_partner_list',
            data : {select_array:$select_array,where:$where},
            type : 'post',
            dataType : 'html',
            success : function(data){
                $('.item-wrap.partner').append(data);
                $('#btn-more').hide();
            }
        });
    });

    $(document).on('click',".btn.like",function(){
        let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
        let $tc_tp_seq = $(this).attr('seq');
        if($tc_tm_seq == ""){
            alert('로그인을 해주세요.');
            <?if(strpos($_SERVER['REQUEST_URI'],'?')){?>
            location.href = "/collab/member/login?link="+"<?=urlencode($_SERVER['REQUEST_URI']."&seq=")?>"+$tc_tp_seq;
            <?}else{?>
            location.href = "/collab/member/login?link="+"<?=urlencode($_SERVER['REQUEST_URI']."?seq=")?>"+$tc_tp_seq;
            <?}?>
            return false;
        }else{
            let $tc_seq = $(this).attr('tcseq');
            let $flag="FALSE";
            if(!$(this).hasClass('active')){
                $flag="TRUE";
            }
            $.ajax({
                url : '/collab/partner/proc/proc_partner',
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

// nav
nav.current(2,0);
</script>