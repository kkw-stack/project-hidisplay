<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?

@$page = $_REQUEST['page'];				//페이지
@$seq = $_REQUEST['seq'];
@$searchTitle = $_REQUEST['searchTitle'];


$title="수정";
if(empty($seq)){
	$title="생성";
}else{
	if(!is_numeric($seq)){
		page_move('/cdxmanage/',"잘못된 접근입니다.");
		exit;
	}
		$query="SELECT COUNT(pseq) as cnt, A.*  FROM 
					 tbl_poll as A";
	$query.=" WHERE pseq=?  and pIsDel='FALSE' ";
	$ps = pdo_query($db, $query, array($seq));
	$data = $ps->fetch(PDO::FETCH_ASSOC);

	
	if($data['cnt']<1){
			page_move('/cdxmanage/poll.php',"삭제되었거나 존재하지 않는 설문 입니다.");
		exit;
	}
	
}


 $subquery="&searchTitle=".urlencode($searchTitle);
 include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/editor_include.php';
?>

<style>
th{background:#eee;}
.itext{
	font-size: 14px;
    line-height: 1.42857143;
    color: #555;
    background-color: #fff;
    background-image: none;
    border: 1px solid #ccc;
	height: 34px;
    padding: 6px 12px;
    font-size: 14px;
    line-height: 1.42857143;
	border-radius: 4px;
}

input{
border: 1px solid #E5E7E9;
    border-radius: 6px;
    height: 40px;
    padding: 2px;
    outline: none;
}

input[type=checkbox]{
	vertical-align: middle;
}
label{vertical-align:sub;}
.fa-warning{color:#ff9900;}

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
						<h2> 설문 관리</h2>
					
						<div class="right-wrapper pull-right">
							<ol class="breadcrumbs">
								<li>
									<a href="/cdxmanage/main.php">
										<i class="fa fa-home"></i>
									</a>
								</li>
								
								<li><span>설문 관리</span></li>
							</ol>
						</div>
					</header>
			<!-- start: page -->
			<div class="row ">
				<section class="panel col-sm-12">
							<div class="panel-heading">
										<h2 class="panel-title"></h2>
											<div class="panel-actions">
										<button class="btn btn-xs btn-go-list btn-primary"><i class="fas fa fa-list"></i> 목록으로</button>
										<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>

									</div>

									<h2 class="panel-title">설문 <?=$title?></h2>
							</div>
							<div class="panel-body">
								<form name="channelForm" id="channelForm" method="post"  enctype="multipart/form-data" action="/cdxmanage/proc/pollProc">
									<input type="hidden" name="page" value="<?=$page?>">
									<input type="hidden" name="searchTitle" value="<?=$searchTitle?>">
									<input type="hidden" name="pseq" id="pseq" value="<?=$data['pseq']?>">
											<table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
												<tr>
														<th class="col-sm-1" style="text-align: center !important;"> <span style="color:red">*</span> 제목</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pTitle" name="pTitle"  value="<?=$data['pTitle']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													<tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;"> <span style="color:red">*</span> 기간 제한</th>
														<td class="col-sm-11"  style="text-align: center !important;">
															<select class="form-control mb-md" name="pDateLimit" id="pDateLimit" style="max-width:200px;">
																<option <?if($data['pDateLimit']=="FALSE"){?>selected<?}?> value="FALSE">기한 없음</option>
																<option <?if($data['pDateLimit']=="TRUE"){?>selected<?}?> value="TRUE">기간 제한</option>
															</select>
															
														</td>
													</tr>
													
													<tr>
														<th class="col-sm-1" style="text-align: center !important;"> <span style="color:red">*</span> 사용 여부</th>
														<td class="col-sm-11"  style="text-align: center !important;">
															<select class="form-control mb-md" name="pShowYn" id="pShowYn" style="max-width:200px;">
																<option <?if($data['pShowYn']=="TRUE"){?>selected<?}?> value="TRUE">사용</option>
																<option <?if($data['pShowYn']=="FALSE"){?>selected<?}?> value="FALSE">미사용</option>
															</select>
															<p style="float:left;padding-left:10px;"><span style="color:red;font-weight:bold;">*</span> <u>사용으로 설정시 다른 설문은 모두 미사용 처리 됩니다.<u></p>
														</td>
													</tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;">  설명</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pDesc" name="pDesc"  value="<?=$data['pDesc']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													</tr>
												
													<tr>
														<th class="col-sm-1" style="text-align: center !important;"> 등록일</th>
														<td class="col-sm-11">
															<input type="text" class="datepicker" name="pRegdate" id="pRegdate"  readonly  style="max-width:700px;" value="<?=substr($data['pRegdate'],0,10)?>">
															<br><i class="fa fas fa-warning"></i> 노출되지 않으며 정렬순서로 사용 됩니다.<br><i class="fa fas fa-warning"></i> 입력하지 않으면 오늘날짜로 등록 됩니다.
														</td>
													</tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;">  설문 기간</th>
														<td class="col-sm-11" >
															<input type="text" class="datepicker "  name="pSdate" id="pSdate" readonly  style="max-width:700px;" value="<?=substr($data['pSdate'],0,10)?>"> ~ 
															<input type="text" class="datepicker "  name="pEdate" id="pEdate" readonly  style="max-width:700px;" value="<?=substr($data['pEdate'],0,10)?>">
															<br><i class="fa fas fa-warning"></i> 기간 제한이 없는 경우 사용되지 않습니다.
														</td>
													</tr>
										</table>
								</form>
								
									<div class="col-sm-12 col-md-12">
								<div class="center" style="margin-top:20px;">
									<button class="btn btn-primary" id="btn-save"><i class="fas fa fa-save"></i> 설문 <?=$title?> 하기</button>
									<button class="btn btn-go-list "><i class="fas fa fa-list"></i> 목록으로 </button>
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
var page = "<?=$page?>";
var $subquery = "<?=$subquery?>";

	$('.datepicker').datepicker({
		"format"  : "yyyy-mm-dd"
	});



	$('.btn-go-list').click(function(e){
		e.preventDefault();
		location.href="/cdxmanage/poll?page="+page+$subquery ;
	});


	
$('#btn-save').click(function(e){
	e.preventDefault();


	var pTitle = $('#pTitle').val();
	
	if(pTitle==""){
		alert("제목은 필수 입력 사항입니다.");
		return;
	}


	$('#channelForm').submit();
	
	
});


</script>