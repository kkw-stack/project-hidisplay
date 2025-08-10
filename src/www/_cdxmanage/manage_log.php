<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['manage_log'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

//$where_query = ' where 1 = 1 ';
//
//if(!empty($bCatagory)){
//    $where_query.= " and instr( {$bCatagory},'".$tf_question."') ";
//}

$where_query = ' where 1 = 1 ';

if(!empty($s_date)){
    $where_query.=" and date(ml_act_date) >='".$s_date."'";
}
if(!empty($e_date)){
    $where_query.=" and date(ml_act_date) <='".$e_date."'";
}

$rows = 10;
if(empty($page)){
    $page=1;
}
$query ="select count(*) as cnt from tbl_manage_log as tml
left join tbl_manager_member as tmm on tmm.mm_seq = tml.ml_mm_seq {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select * from tbl_manage_log as tml
left join tbl_manager_member as tmm on tmm.mm_seq = tml.ml_mm_seq {$where_query} order by ml_act_date desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
$subquery = "&tf_question=".urlencode($tf_question);
$exl_subquery = http_build_query($_REQUEST);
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
						<h2> 🧑‍🤝‍🧑 관리자 접속로그 관리</h2>
					
						<div class="right-wrapper pull-right">
							<ol class="breadcrumbs">
								<li>
									<a href="/cdxmanage/main.php">
										<i class="fa fa-home"></i>
									</a>
								</li>
								
								<li><span>관리자 접속로그 관리</span></li>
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

                        <div class="form-group col-md-5">

                            <div class="input-daterange input-group "  data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:600px;">
											<span class="input-group-addon" style="border-width:1px;">
												<i class="fa fa-calendar"></i>
											</span>
                                <input type="text" readonly="" class="form-control" name="s_date"   value="<?=$s_date?>" id="s_date" placeholder="시작일자" >
                                <span class="input-group-addon"> ~ </span>
                                <input type="text" readonly="" class="form-control" name="e_date"  value="<?=$e_date?>" id="e_date" placeholder="종료일자" >

                            </div>

                        </div>
                        <div class="col-md-3">
                            <button tabindex="-1" class="btn btn-primary" type="submit">검색하기 <i class="fa fa-search"></i> </button>
                            <button tabindex="-1" class="btn btn-default"  id="btn-re-search">검색 초기화 </button>
                            <button tabindex="-1" class="btn btn-default"  id="btn-excel-down">로그 다운로드 <i class="fa fa-download"></i> </button>
                        </div>
                    </form>
                </div>
<!--				<div class="panel-body  col-md-12 " style="display: block;">-->
<!--                    <form class="form-horizontal" id="form_proccess" action="--><?//= $_SERVER['PHP_SELF']?><!--" method="get">-->
<!--                        <div class=" input-group col-md-12"  >-->
<!--                            <div class="form-group col-md-4">-->
<!--                                <div class="col-md-4">-->
<!--                                    <div class="input-group col-md-12">-->
<!--                                        <select class="form-control mb-md" name="bCatagory">-->
<!--                                            <option value="mm_name" --><?//=selected($bCatagory, 'mm_name')?><!--이름</option>-->
<!--                                            <option value="mm_email" --><?//=selected($bCatagory, 'mm_email')?><!--이메일</option>-->
<!--                                            <option value="ml_act_ip" --><?//=selected($bCatagory, 'ml_act_ip')?><!--IP</option>-->
<!--                                            <option value="ml_act_Type" --><?//=selected($bCatagory, 'ml_act_Type')?><!--내용</option>-->
<!--                                        </select>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="col-md-8">-->
<!--                                    <input type="text" class="form-control" name="tf_question" value="--><?//=$tf_question?><!--">-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            -->
<!--                            <div class="col-md-6" >-->
<!--                                <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i> </button>-->
<!--                                <button  type='button' class="btn" onclick="location.href='/cdxmanage/manage_log'">검색 초기화 <i class="fa fa-refresh"></i></button>-->
<!--                            </div>-->
<!--                        </div>-->
<!---->
<!--					</form>-->
<!--				</div>-->
			</section>
			</div>
		<div class="row">
            <section class="panel">
                <div class="panel-heading">
                    검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?=$data['cnt']?></span> 건
                </div>
                <div class="panel-body">
                    <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                            <thead>
                            <tr>
                                <th class="col-sm-1" style="text-align: center !important;">No.</th>
                                <th class="col-sm-1" style="text-align: center !important;">이름</th>
								<th class="col-sm-1" style="text-align: center !important;">이메일</th>
                                <th class="col-sm-1" style="text-align: center !important;">IP</th>
                                <th class="col-sm-4" style="text-align: center !important;">내용</th>
                                <th class="col-sm-1" style="text-align: center !important;">처리일시</th>

                            </thead>
                            <tbody>
                            <?if(!empty($list)){?>
                                <?foreach ($list as $val){?>
                                    <tr style="max-height: 100px;">
                                        <td class="center"><?=$numbering--?></td>
                                        <td class="center"><?=$val['mm_name']?></td>
										<td class="center"><?=$val['mm_email']?></td>
                                        <td class="center"><?=$val['ml_act_ip']?></td>
                                        <td class="center" ><?=$val['ml_act_Type']?></td>
                                        <td class="center"><?=$val['ml_act_date']?></td>
                                    </tr>
                                <?}?>
                            <?}else{?>
                                <tr>
                                    <td colspan="6" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
                                </tr>
                            <?}?>
                            </tbody>
                    </table>
                    <div class="col-sm-12 col-md-12">                        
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
var subquery = "<?=$exl_subquery?>";

jQuery.viewImage({
  'target': '.onHonverImg'
});

$('#btn-re-search').click(function(e){
    e.preventDefault();
    location.href="/cdxmanage/manage_log";
});

$('#btn-excel-down').click(function(e){
    e.preventDefault();
    location.href = '/cdxmanage/excel/excel_manage_log?'+ subquery;
    // 여기에 엑셀 다운로드 새창 window.open()
});

</script>