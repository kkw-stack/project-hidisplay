<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?
@$page = $_REQUEST['page'];
@$searchTitle = $_REQUEST['searchTitle'];
@$pseq = $_REQUEST['pseq'];


$rows = 10;
if(empty($page)){
	$page=1;
}

/*필수 REQUEST 체크*/
if(empty($pseq)){
	page_move("/cdxmanage/poll.php",'잘못된 접근입니다.');
	exit;
}
if(!is_numeric($pseq)){
	page_move("/cdxmanage/poll.php",'잘못된 접근입니다.');
	exit;
}

$query="SELECT COUNT(A.pseq) as cnt,A.*  FROM tbl_poll as A
				WHERE pseq=? ";
$ps = pdo_query($db,$query,array($pseq));
$data = $ps->fetch(PDO::FETCH_ASSOC);
$pTitle = $data['pTitle'];

if($data['cnt']<1){
	page_move("/cdxmanage/poll.php",'삭제 되었거나 존재하지 않는 설문입니다.');
	exit;
}

/* LIST 생성*/
$where=" WHERE 1=1 and pdIsDel='FALSE'";
$where.=" and pdpseq=? ";
if(!empty($searchTitle)){
	$where.= " and instr( pdTitle,'".$searchTitle."') ";
}
$query="SELECT COUNT(pdseq) as cnt   FROM tbl_poll_data 
				 ".$where;
$ps = pdo_query($db,$query,array($pseq));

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
				 tbl_poll_data ";
$query.=$where;
$query.=" ORDER BY pdRegdate desc limit ".$from .",".$rows;
$ps = pdo_query($db, $query, array($pseq));
$list = array();
while($data = $ps->fetch(PDO::FETCH_ASSOC)){
	array_push($list, $data);
}





//Param set
$subquery="&pseq=".$pseq."&searchTitle=".urlencode($searchTitle);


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
				<h2>설문 문항 관리</h2>
			
				<div class="right-wrapper pull-right">
					<ol class="breadcrumbs">
						<li>
							<a href="/cdxmanage/main.php">
								<i class="fa fa-home"></i>
							</a>
						</li>
						
						<li><span>설문 문항 관리</span></li>
					</ol>
				</div>
			</header>
			<div class="row">
				<section class="panel panel-featured col-md-12 " style="border:none;">
					<header class="panel-heading">
						<div class="panel-actions">
							<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
						</div>

						<h2 class="panel-title"><strong><?=$pTitle?></strong> <span style="font-size:14px;">문항 검색</span></h2>
					</header>
					<div class="panel-body  col-md-12 " style="display: block;">
						<form class="form-horizontal" id="form_proccess" action="/cdxmanage/poll_data.php" method="get">
							<input type="hidden" name="pseq" value="<?=$pseq?>">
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
				</section>
				<div class="col-md-12" style="text-align:right; ">
							<button tabindex="-1" class="btn btn-default btn-go-list "  type="button"   ><i class="fa fa-list"></i> 설문 관리로 이동</button>
							<button tabindex="-1" class="btn btn-primary btn-new-poll " type="button"   ><i class="fa fa-edit"></i> 새로운 문항 생성하기</button>
						</div>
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
									<th class="col-sm-3" style="text-align: center !important;">제목</th>
									<th class="col-sm-2" style="text-align: center !important;">문항타입</th>
									<th class="col-sm-2" style="text-align: center !important;">등록일</th>
									<th class="col-sm-3" style="text-align: center !important;">처리</th>
								</tr>
							</thead>
							<tbody>
							<? if(isset($list) && count($list) > 0) { 
								for($i=0;$i<sizeof($list);$i++){?>
								<tr <?if($list[$i]['pShowYn']=='FALSE'){?>style="background-color:#ffe1e1;"<?}?> >
									<td class="center"><?=($page-1)*10+($i+1)?></td>
									<td class="center" ><?=$list[$i]['pdTitle']?></td>
									<td class="center" >
										<?if($list[$i]['pdType']=="C"){?> 다중선택 -CHECKBOX <?}?>
										<?if($list[$i]['pdType']=="S"){?> 단일선택 - SELECT <?}?>
										<?if($list[$i]['pdType']=="R"){?> 단일선택 - RADIO <?}?>
										<?if($list[$i]['pdType']=="T"){?> 주관식 답변 -TEXT<?}?>
										<?if($list[$i]['pdType']=="Q"){?> 주관식 답변 -TEXTAREA<?}?>


									</td>
									<td class="center" ><?=substr($list[$i]['pdRegdate'],0,10)?></td>
									<td class="center">
										<button class="btn btn-xs  btn-detail btn-default" seq="<?=$list[$i]['pdseq']?>"><i class="fa fa-edit"></i> 수정하기</button>
										<button class="btn btn-xs  btn-delete btn-danger" seq="<?=$list[$i]['pdseq']?>"><i class="fa fa-trash-o"></i> 문항 삭제</button>
									</td>
								</tr>
							<?
								$numbering--;
								}
							}else{?>
								<tr>
									<td colspan="5" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
								</tr>
							<?}?>
							</tbody>
						</table>

						<div class="col-md-12" style="text-align:right; margin-top: 1vw;">
							<button tabindex="-1" class="btn btn-default btn-go-list "  type="button"   ><i class="fa fa-list"></i> 설문 관리로 이동</button>
							<button tabindex="-1" class="btn btn-primary btn-new-poll " type="button"   ><i class="fa fa-edit"></i> 새로운 문항 생성하기</button>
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

<script>
var $subquery="<?=$subquery?>";
var page="<?=$page?>";


$('.btn-go-list').click(function(e){
	e.preventDefault();
	location.href="/cdxmanage/poll";
});


$('.btn-new-poll').click(function(e){
	e.preventDefault();
	location.href="/cdxmanage/poll_data_detail?page="+page+$subquery;
});

$('.btn-detail').click(function(e){
	e.preventDefault();
	var seq = $(this).attr('seq');
	location.href="/cdxmanage/poll_data_detail?seq="+seq+"&page="+page+$subquery;

});


$('.btn-delete').click(function(e){
	e.preventDefault();
	if(confirm("정말로 해당 문항을 삭제하시겠습니까?")){
		var seq = $(this).attr('seq');
		$.ajax({
					url : "/cdxmanage/proc/pollDataDelete",
					dataType : "json",
					data : {
						seq:  seq 
					},success : function(result){
						alert("삭제 되었습니다");
						location.reload();
					}
				});
	}
});


</script>
