<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?

@$page = $_REQUEST['page'];
@$searchTitle = $_REQUEST['searchTitle'];


$rows = 30;
if(empty($page)){
	$page=1;
}


$where=" WHERE 1=1 and pIsDel='FALSE'";

if(!empty($searchTitle)){
	$where.= " and instr( pTitle,'".$searchTitle."') ";
}



$query="SELECT COUNT(pseq ) as cnt FROM tbl_poll 
				 ".$where;
$ps = pdo_query($db,$query,array());


$data = $ps->fetch(PDO::FETCH_ASSOC);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
	$total_page = ceil($total_rows / $rows);
} else {
	$total_page = 1;
}

$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;


$query="SELECT * FROM 
				 tbl_poll ";
$query.=$where;
$query.=" ORDER BY pRegdate desc limit ".$from .",".$rows;
$ps = pdo_query($db, $query, array());
$list = array();
while($data = $ps->fetch(PDO::FETCH_ASSOC)){
	array_push($list, $data);
}

//Param set
$subquery="&searchTitle=".urlencode($searchTitle);

?>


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
				<h2>계약취소 설문 관리</h2>
			
				<div class="right-wrapper pull-right">
					<ol class="breadcrumbs">
						<li>
							<a href="/cdxmanage/main.php">
								<i class="fa fa-home"></i>
							</a>
						</li>
						
						<li><span>계약취소 설문 관리</span></li>
					</ol>
				</div>
			</header>
			<div class="row">
				<section class="panel panel-featured col-md-12 " style="border:none;">
					<header class="panel-heading">
						<div class="panel-actions">
							<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
						</div>

						<h2 class="panel-title">검색</h2>
					</header>
					<div class="panel-body  col-md-12 " style="display: block;">
						<form class="form-horizontal" id="form_proccess" action="/cdxmanage/poll.php" method="get">

							<div class="form-group col-md-3">
								<label class="col-md-4 control-label" style="line-height: 20px;">제목</label>
								<div class="col-md-8">
									<input type="text" class="form-control" name="searchTitle" id="searchTitle" value="<?=$searchTitle?>">
								</div>
							</div>
							
							<div class="col-md-2" >
								<button tabindex="-1" class="btn btn-primary " type="submit"><i class="fa fa-search"></i>검색하기</button>
							</div>
						
						</form>
						
					</div>
					<div><u><span style="color:red;">*</span> 설문은 사용하는 1가지 문항만 적용 됩니다.</u></div>
				</section>
			</div>
				<div class="row">
				<section class="panel">
					<div class="panel-heading">
						검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?=number_format($total_rows)?></span> 건
					</div>
					<div class="panel-body">
						<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
								<thead>
								<tr>
									<th class="col-sm-1" style="text-align: center !important;">No.</th>
									<th class="col-sm-1" style="text-align: center !important;">사용여부</th>
									<th class="col-sm-3" style="text-align: center !important;">제목</th>
									<th class="col-sm-2" style="text-align: center !important;">조사기간</th>
									<th class="col-sm-2" style="text-align: center !important;">등록일</th>
									<th class="col-sm-4" style="text-align: center !important;">처리</th>
								</tr>
							</thead>
							<tbody>
							<? if(isset($list) && count($list) > 0) { 
								for($i=0;$i<sizeof($list);$i++){?>
								<tr <?if($list[$i]['pShowYn']=='FALSE'){?>style="background-color:#ffe1e1;"<?}?> >
									<td class="center"><?=$numbering?></td>
									<td class="center"> <?if($list[$i]['pShowYn']=='TRUE'){?>사용<?}else{?>미사용<?}?></td>
									<td class="center" ><?=$list[$i]['pTitle']?></td>
									<td class="center" ><?if($list[$i]['pDateLimit']=="FALSE"){?>무제한<?}else{ echo substr($list[$i]['pSdate'],0,10)." ~ ".substr($list[$i]['pEdate'],0,10);}?></td>
									<td class="center" ><?=substr($list[$i]['pRegdate'],0,10)?></td>
									<td class="center">
										<button class="btn btn-xs  btn-detail btn-default" seq="<?=$list[$i]['pseq']?>"><i class="fa fa-edit"></i> 수정하기</button>
										<button class="btn btn-xs  btn-answer btn-primary" seq="<?=$list[$i]['pseq']?>"><i class="fa fa-list"></i> 문항 관리</button>
										<button class="btn btn-xs  btn-delete btn-danger" seq="<?=$list[$i]['pseq']?>"><i class="fa fa-trash-o"></i> 설문 삭제</button>
									</td>
								</tr>
							<?
								$numbering--;
								}
							}else{?>
								<tr>
									<td colspan="6" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
								</tr>
							<?}?>
							</tbody>
						</table>

						<div class="col-md-12" style="text-align:right; margin-top: 1vw;">
							<button tabindex="-1" class="btn btn-primary " id="btn-new-poll" type="button"   ><i class="fa fa-edit"></i> 새로운 설문 생성하기</button>
						</div>
						
						<div class="col-sm-12 col-md-12">
							<div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
							<?=get_page_html_for_admin($page, $total_rows, $rows,10,$subquery)?>
							</div>
						</div>
								
					</div>
				</section>
				
			</div>

		</section>
				

	</div>


</section>


<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>

<script type="text/javascript">

var $subquery="<?=$subquery?>";
var page="<?=$page?>";

	$('.btn-detail').click(function(e){
		e.preventDefault();
		var seq = $(this).attr('seq');
		location.href="/cdxmanage/poll_detail?page="+page+"&seq="+seq+$subquery;
	});

	$('.btn-answer').click(function(e){
			e.preventDefault();
			var seq = $(this).attr('seq');
			location.href="/cdxmanage/poll_data?pseq="+seq;
	});

	$('#btn-new-poll').click(function(e){
		e.preventDefault();
		location.href="/cdxmanage/poll_detail?page="+page+$subquery;
	});

	$('.btn-delete').click(function(e){
		e.preventDefault();
		var seq = $(this).attr('seq');
		if(confirm("정말로 해당 설문을 삭제하시겠습니까?")){
			if(confirm("삭제된 설문은 복구되지 않습니다. 그래도 삭제하시겠습니까?")){
				$.ajax({
					url : "/cdxmanage/proc/pollDelete",
					dataType : "json",
					data : {
						pseq:  seq 
					},success : function(result){
						alert("삭제 되었습니다");
						location.reload();
					}
				});
			}
		}
	
	});
</script>