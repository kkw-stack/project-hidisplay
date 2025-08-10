<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';

if(!admin_auth_check($config['site_auth']['event'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$where_query = ' where 1 = 1 and status = "Y" ' ;
if(!empty($te_title)){
    $where_query .= " and te_title like '%{$te_title}%' ";
}
$rows = 10;
if(empty($page)){
    $page=1;
}
$query ="select count(*) as cnt from tbl_event {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select * from tbl_event {$where_query} order by regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
$subquery = "&te_title=".$te_title;

$mem_arr=array();
for($i=0;$i<sizeof($list);$i++){
    array_push($mem_arr,$list[$i]['te_seq']);
}

$mem_arr_txt = implode(",",$mem_arr);
$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='이벤트 조회 || 조회이벤트 : ".$mem_arr_txt ." ',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));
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
                <h2> 🎉 이벤트 관리</h2>
                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>
                        <li><span>이벤트 관리</span></li>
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
                            <div class="form-group col-md-12">
                                <label class="col-md-1 control-label " style="line-height: 30px;">제목</label>
                                <div class="col-md-3">
                                    <div class="input-daterange input-group col-md-12"  >
                                        <input type="text"  class="form-control mb-md" name="te_title" value="<?=$te_title?>">
                                    </div>
                                </div>
                                <div class="col-md-3" >
                                <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i> </button>
                                <button  type='button' class="btn" onclick="location.href='event'">검색 초기화 <i class="fa fa-refresh"></i></button>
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
								<button class="btn btn-primary btn-view" data-seq = '' style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-plus"></i> 등록하기</button>
								
							</div>
							<div class="panel-body">
								<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                                    <thead>
										<tr>
											<th class="col-sm-1" style="text-align: center !important;">번호</th>
											<th class="col-sm-1" style="text-align: center !important;">이벤트 제목</th>
                                            <th class="col-sm-1" style="text-align: center !important;">이벤트 기간</th>
                                            <th class="col-sm-1" style="text-align: center !important;">진행상태</th>
											<th class="col-sm-1" style="text-align: center !important;">썸네일</th>
                                            <th class="col-sm-1" style="text-align: center !important;">노출여부</th>
											<th class="col-sm-1" style="text-align: center !important;">관리</th>
                                        </tr>
                                    </thead>
										<tbody>
                                        <?if(!empty($list)){?>
                                            <?foreach ($list as $val){?>
                                                <tr>
                                                    <td class="center" style="text-align: center !important;"><?=$numbering--?></td>
                                                    <td class="center" ><?=$val['te_title']?></td>
                                                    <td class="center" ><?=substr($val['te_sdate'],0,10)?> ~ <?=substr($val['te_edate'],0,10)?></td>
                                                    <?
                                                        if(strtotime(date("Y-m-d"))<strtotime($val['te_sdate'])){
                                                    ?><td class="center green" >예정</td>
                                                    <?}else if(strtotime(date("Y-m-d"))<=strtotime($val['te_edate'])){
                                                    ?><td class="center blue" >진행중</td>
                                                    <?}else{
                                                        ?><td class="center black">종료</td>
                                                    <?}
                                                    ?>
                                                    
                                                    <td class="center"  style="text-align: center !important;"><img src="<?=$val['te_thumbnail']?>" class="onHonverImg" style="max-height: 60px;max-width: 60px;cursor:pointer;"></td>
                                                    <td class="center" style="<?if($val['te_show']=="N"){echo "color:red;";}?>"><?=$get_te_show[$val['te_show']]?></td>

                                                    <td class="center"  style="text-align: center !important;">
														<button type="button" class="btn btn-xs btn-default btn-view" data-seq=<?=$val['te_seq']?>><i class="fas fa fa-edit"></i> 수정하기</button>
														<button type="button" class="btn btn-xs btn-dark btn_delete" data-seq=<?=$val['te_seq']?>><i class="fa fas fa-trash-o"></i> 삭제하기</button>
													</td>
                                                </tr>
                                            <?}?>
                                        <?}else{?>
											<tr>
												<td colspan="7" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
											</tr>
                                        <?}?>
										</tbody>
								</table>
								<div class="col-sm-12 col-md-12">
                                    <div class="row" style="margin-top: 20px;">
                                        <button class="btn btn-primary btn-view" data-seq = '' style="float:right;"><i class="fas fa fa-plus"></i> 등록하기</button>
                                    </div>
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

jQuery.viewImage({
  'target': '.onHonverImg'
});

$('.btn-view').click(function(){
    seq = $(this).data('seq');
    location.href = 'event_view?seq='+seq;
})
$('.btn_delete').click(function(){
    if(confirm('정말로 삭제하시겠습니까?')){
        seq =$(this).data('seq');
        $.ajax({
            url : '/cdxmanage/proc/delete_event',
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