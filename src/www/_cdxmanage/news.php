<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['news'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$where_query = ' where 1 = 1 and tn.status = "Y" ';

if(!empty($bCatagory)){
    $where_query.= " and instr( {$bCatagory},'".$tn_title."') ";
}

$rows = 10;
if(empty($page)){
    $page=1;
}
$query ="select count(*) as cnt from tbl_news tn left join tbl_manager_member tmm on tn.tn_mmseq = tmm.mm_seq {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select tn.*, tmm.mm_id  from tbl_news tn left join tbl_manager_member tmm on tn.tn_mmseq = tmm.mm_seq {$where_query} order by regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);


$mem_arr=array();
for($i=0;$i<sizeof($list);$i++){
	array_push($mem_arr,$list[$i]['tn_seq']);
}
$mem_arr_txt = implode(",",$mem_arr);
	$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='뉴스캐스트 조회 || 조회번호 : ".$mem_arr_txt ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));


$subquery = "&tn_title=".urlencode($tn_title);
?>
<style>
.onHonverImg{cursor:pointer;}
</style>

<section class="body">

	<!-- start: header -->
	<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_header.php'; ?>
	<!-- end: header -->

	<div class="inner-wrapper">
		<!-- start: sidebar -->
		<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_gnb_menu.php'; ?>
		<!-- end: sidebar -->

		<section role="main" class="content-body">
					<header class="page-header">
						<h2> 📺 뉴스캐스트 관리</h2>

						<div class="right-wrapper pull-right">
							<ol class="breadcrumbs">
								<li>
									<a href="/cdxmanage/main.php">
										<i class="fa fa-home"></i>
									</a>
								</li>

								<li><span>뉴스캐스트 관리</span></li>
							</ol>
						</div>
					</header>
		<!-- start: page -->
		<div class="row ">
			<section class="panel panel-featured col-md-12 " style="border:none;">
				<header class="panel-heading" >
					<div class="panel-actions">
						<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
					</div>

					<h2 class="panel-title">검색</h2>
				</header>
				<div class="panel-body  col-md-12 " style="display: block;">
                    <form class="form-horizontal" id="form_proccess" action="<?= $_SERVER['PHP_SELF']?>" method="get">
                        <div class=" input-group col-md-12"  >
                            <div class="form-group col-md-4">
                                <div class="col-md-4">
                                    <div class="input-group col-md-12">
                                        <select class="form-control mb-md" name="bCatagory">
                                            <option value="tn_title" <?=selected($bCatagory, 'tn_title')?>>제목</option>
                                            <option value="tn_content" <?=selected($bCatagory, 'tn_content')?>>내용</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="tn_title" value="<?=$tn_title?>">
                                </div>
                            </div>

                            <div class="col-md-6" >
                                <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i> </button>
                                <button  type='button' class="btn" onclick="location.href='news'">검색 초기화 <i class="fa fa-refresh"></i></button>
                            </div>
                        </div>

					</form>
				</div>
			</section>
			</div>
            <div class="row">
                <section class="panel">
                    <div class="panel-heading">
                        검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?=$data['cnt']?></span> 건
                        <button class="btn btn-view btn-default" data-seq = '' style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 뉴스캐스트 등록하기</button>
                        <button class="btn btn-primary " id="btn_delete" data-seq = '' style="float:right; position: relative; bottom: 5px;"> 삭제하기</button>
                    </div>
                    <div class="panel-body">
                        <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                            <thead>
                            <tr>
                                <th class="col-sm-1" style="text-align: center !important;">
                                    <input type="checkbox" id="all-chk" style="width:18px;height:18px;"/>
                                </th>
                                <th class="col-sm-1" style="text-align: center !important;">No.</th>
                                <th class="col-sm-2" style="text-align: center !important;">타입</th>
                                <th class="col-sm-2" style="text-align: center !important;">썸네일</th>
                                <th class="col-sm-6" style="text-align: center !important;">제목</th>
                                <th class="col-sm-2" style="text-align: center !important;">노출</th>
                                <th class="col-sm-2" style="text-align: center !important;">파트너 노출</th>
                                <th class="col-sm-2" style="text-align: center !important;">등록일</th>
                                <th class="col-sm-2" style="text-align: center !important;">조회수</th>
                                <th class="col-sm-2" style="text-align: center !important;">등록자</th>
                                <th class="col-sm-4" style="text-align: center !important;">비고</th>

                            </thead>
                            <tbody>
                            <?if(!empty($list)){?>
                                <?foreach ($list as $val){?>
                                    <tr style="max-height: 100px;">
                                        <td class="center">
                                            <input type="checkbox" class="class-chk" seq='<?=$val['tn_seq']?>' style="width:18px;height:18px;" />
                                        </td>
                                        <td class="center"><?=$numbering--?></td>
                                        <td class="center">
                                            <?if($val['tn_type']=='2'){?>
                                                외부링크
                                            <?}else{?>
                                                내부작성
                                            <?}?>
                                        </td>
                                        <td class="center" style="text-align: center !important;">
                                            <img class="onHonverImg" src="<?=$val['tn_thumbnail']?>" style="max-height: 60px;max-width: 60px;cursor:pointer;">
                                        </td>
                                        <td class="center">
                                            <?=$val['tn_title']?>
                                        </td>
                                        <td class="center" style="<?if($val['tn_show']=="N"){echo "color:red;";}?>"><?=$config['state'][$val['tn_show']]?></td>
                                        <td class="center" style="<?if($val['tn_p_show']=="N"){echo "color:red;";}?>"><?=$config['state'][$val['tn_p_show']]?></td>
                                        <td class="center"><?=substr($val['regdate'],0,10)?></td>
                                        <td class="center"><?=$val['tn_pv']?></td>
                                        <td class="center"><?=$val['mm_id']?></td>
                                        <td style="text-align: center !important;">
                                            <button type="button" class="btn btn-xs btn-default btn-view" data-seq=<?=$val['tn_seq']?>><i class="fas fa fa-edit"></i> 수정하기</button>
                                            <!--                                            <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq=--><?//=$val['tn_seq']?><!--<i class="fa fas fa-trash-o"></i> 삭제하기</button>-->
                                        </td>
                                    </tr>
                                <?}?>
                            <?}else{?>
                                <tr>
                                    <td colspan="10" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
                                </tr>
                            <?}?>
                            </tbody>
                        </table>
                        <div class="col-sm-12 col-md-12">
                            <!--                        <div class="row" style="margin-top: 20px;">-->
                            <!--                            <button class="btn btn-default btn-show" type="노출" style="float:left;">선택 노출 처리</button>-->
                            <!--                            <button class="btn btn-danger btn-show" type="비노출" style="float:left; margin-left: 14px;">선택 비노출 처리</button>-->
                            <!--                            <button class="btn btn-primary btn-view" data-seq="" style="float:right;"><i class="fas fa fa-plus"></i> 정보 등록</button>-->
                            <!--                        </div>-->

                            <div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
                                <?=get_page_html_for_admin($page, $total_rows, $rows,10,$subquery)?>
                            </div>

                        </div>
                    </div>
                </section>
            </div>
</section>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
<script>
var page ="<?=$page?>";
var subquery = "<?=$subquery?>";

jQuery.viewImage({
  'target': '.onHonverImg'
});

$('.btn-show').click(function(){
    let $type_result;
    let $type = $(this).attr('type');
    if($type=="노출"){
        $type_result="Y";
    }else if($type=="비노출"){
        $type_result="N";
    };
    let $data = [];
    $('.class-chk:checked').each(function(i,e){
        $data.push($(e).attr('seq'));
    });
    if($data.length<1){
        return alert('최소 하나의 게시물을 선택해주세요.');

    }
    if(confirm('해당 게시물들을 '+$type+'처리 하시겠습니까?')){
        $.ajax({
            url : '/cdxmanage/proc/proc_news',
            data : {
                type: "노출처리",
                tn_show : $type_result,
                seq_array : $data,
                returntext : $type
            },
            type : 'post',
            dataType : 'json',
            success : function(data){
                alert(data.msg);
                if(data.code){
                    $('#form_proccess').submit();
                }
            }
        })
    }
});


$('#btn_delete').click(function(){
    sel_array = [];
    $('.class-chk:checked').each(function(i,e){
        sel_array.push($(e).attr('seq'));
    });

    if(sel_array.length<1){
        return alert('최소 하나의 게시물을 선택해주세요.');
    }

    if(confirm('해당 게시물들을 삭제 처리 하시겠습니까?')){
        $.ajax({
            url : '/cdxmanage/proc/delete_news',
            data : {
                seq_array : sel_array,
            },
            type : 'post',
            dataType : 'json',
            success : function(data){
                alert(data.msg);
                if(data.code){
                    location.reload();
                }
            }
        })
    }

})

$('.btn-view').click(function(){
    seq = $(this).data('seq');
    location.href = 'news_view?seq='+seq;
});

$('#all-chk').click(function(){
    if($(this).hasClass('active')){
        $(this).removeClass('active');
        $('.class-chk').prop('checked',false);
        $('.class-chk').attr('checked',false);
    }else{
        $(this).addClass('active');
        $('.class-chk').prop('checked',true);
        $('.class-chk').attr('checked',true);
    }
});
$('.class-chk').click(function(){
    if($(this).is(':checked')){
        $(this).prop('checked',true);
        $(this).attr('checked',true);

    }else{
        $(this).prop('checked',false);
        $(this).attr('checked',false);
    }
})

$('.btn_delete').click(function(){
    if(confirm('정말로 삭제하시겠습니까?')){
        seq =$(this).data('seq');
        $.ajax({
            url : '/cdxmanage/proc/delete_news',
            data : {seq:seq},
            type : 'post',
            dataType : 'json',
            success : function(data){
                alert(data.msg);
                if(data.code){
                    $('#form_proccess').submit();
                }
            }
        })
    }

})


</script>