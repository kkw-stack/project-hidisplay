<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?

@$page = $_REQUEST['page'];				//페이지
@$seq = $_REQUEST['seq'];
@$pseq = $_REQUEST['pseq'];
@$searchTitle = $_REQUEST['searchTitle'];


$query="SELECT COUNT(A.pseq) as cnt,A.*  FROM tbl_poll as A
				WHERE pseq=? ";
$ps = pdo_query($db,$query,array($pseq));
$data = $ps->fetch(PDO::FETCH_ASSOC);
$pTitle = $data['pTitle'];

$title="수정";
if(empty($seq)){
	$title="생성";
}else{
	if(!is_numeric($seq)){
		page_move('/cdxmanage/',"잘못된 접근입니다.");
		exit;
	}
		$query="SELECT COUNT(pdseq) as cnt, A.*  FROM 
					 tbl_poll_data as A";
	$query.=" WHERE pdseq=?  and pdIsDel='FALSE' ";
	$ps = pdo_query($db, $query, array($seq));
	$data = $ps->fetch(PDO::FETCH_ASSOC);

	
	if($data['cnt']<1){
			page_move('/cdxmanage/poll.php',"삭제되었거나 존재하지 않는 설문 입니다.");
		exit;
	}
	
}

$subquery="&pseq=".$pseq."&searchTitle=".urlencode($searchTitle);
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
						<h2> 문항 관리</h2>
					
						<div class="right-wrapper pull-right">
							<ol class="breadcrumbs">
								<li>
									<a href="/cdxmanage/main.php">
										<i class="fa fa-home"></i>
									</a>
								</li>
								
								<li><span>문항 관리</span></li>
							</ol>
						</div>
					</header>
			<!-- start: page -->
			<div class="row ">
				<section class="panel col-sm-12">
							<div class="panel-heading">
										<h2 class="panel-title"></h2>
											<div class="panel-actions">
										<button class="btn btn-xs btn-go-list btn-default"><i class="fas fa fa-list"></i> 목록으로</button>
										<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>

									</div>

									<h2 class="panel-title"><strong><?=$pTitle?></strong> 문항 <?=$title?></h2>
							</div>
						<div class="panel-body">
								<form name="channelForm" id="channelForm" method="post"  enctype="multipart/form-data" action="/cdxmanage/proc/pollDataProc">
									<input type="hidden" name="page" value="<?=$page?>">
									<input type="hidden" name="searchTitle" value="<?=$searchTitle?>">
									<input type="hidden" name="pseq" id="pseq" value="<?=$pseq?>">
									<input type="hidden" name="pdseq" id="pdseq" value="<?=$data['pdseq']?>">
											<table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
													<tr>
														<th class="col-sm-1" style="text-align: center !important;"> <span style="color:red">*</span> 질문</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pdTitle" name="pdTitle"  value="<?=$data['pdTitle']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													<tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;"> 질문 상세</th>
														<td class="col-sm-11"  style="text-align: center !important;">
															<textarea id="edit" name="edit" class="form-control" style="max-width:700px;height:150px;"><?=$data['pdContent']?></textarea>
															
														</td>
													</tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;"> <span style="color:red">*</span> 문항 타입</th>
														<td class="col-sm-11"  style="text-align: center !important;">
															<select class="form-control mb-md" name="pdType" id="pdType" style="max-width:300px;">
																<option <?if($data['pdType']=="C"){?>selected<?}?> value="C">다중선택 - CHECKBOX</option>
																<option <?if($data['pdType']=="S"){?>selected<?}?> value="S">단일선택  - SELECT </option>
																<option <?if($data['pdType']=="R"){?>selected<?}?> value="R">단일선택  - RADIO </option>
																<option <?if($data['pdType']=="T"){?>selected<?}?> value="T">주관식 답변 - TEXT </option>
																<option <?if($data['pdType']=="Q"){?>selected<?}?> value="Q">주관식 답변 - TEXTAREA </option>
															</select>
															
														</td>
													</tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;"> <span style="color:red">*</span> 답변갯수</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="number" id="pdAnswerCnt" name="pdAnswerCnt"  value="<?=$data['pdAnswerCnt']?>" class="form-control" style="max-width:100px;" > 
														</td>
													<tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;">  선택지 1</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pdChoice1" name="pdChoice1"  value="<?=$data['pdChoice1']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													<tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;">  선택지 2</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pdChoice2" name="pdChoice2"  value="<?=$data['pdChoice2']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													<tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;">  선택지 3</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pdChoice3" name="pdChoice3"  value="<?=$data['pdChoice3']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													<tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;">  선택지 4</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pdChoice4" name="pdChoice4"  value="<?=$data['pdChoice4']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													<tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;">  선택지 5</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pdChoice5" name="pdChoice5"  value="<?=$data['pdChoice5']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													<tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;">  선택지 6</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pdChoice6" name="pdChoice6"  value="<?=$data['pdChoice6']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													<tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;">  선택지 7</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pdChoice7" name="pdChoice7"  value="<?=$data['pdChoice7']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													<tr>
													<tr>
														<th class="col-sm-1" style="text-align: center !important;">  선택지 8</th>
														<td class="col-sm-11"  style="text-align: center !important;" >
															<input type="text" id="pdChoice8" name="pdChoice8"  value="<?=$data['pdChoice8']?>" class="form-control" style="max-width:700px;" maxlength="120"> 
														</td>
													<tr>

													<tr>
														<th class="col-sm-1" style="text-align: center !important;"> 등록일</th>
														<td class="col-sm-11">
															<input type="text" class="datepicker" name="pdRegdate" id="pdRegdate"  readonly  style="max-width:700px;" value="<?=substr($data['pdRegdate'],0,10)?>">
															<br><i class="fa fas fa-warning"></i> 노출되지 않으며 정렬순서로 사용 됩니다.<br><i class="fa fas fa-warning"></i> 입력하지 않으면 오늘날짜로 등록 됩니다.
														</td>
													</tr>
													
											</table>
								</form>
							<div class="col-sm-12 col-md-12">
								<div class="center" style="margin-top:20px;">
									<button class="btn btn-primary" id="btn-save"><i class="fas fa fa-save"></i> 문항 <?=$title?> 하기</button>
									<button class="btn btn-default btn-go-list "><i class="fas fa fa-list"></i> 목록으로 </button>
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
	location.href="/cdxmanage/poll_data.php?page="+page+$subquery ;
});

	
$('#btn-save').click(function(e){
	e.preventDefault();


	var pdTitle = $('#pdTitle').val();
	var pdAnswerCnt = $('#pdAnswerCnt').val();
	
	if(pdTitle==""){
		alert("제목은 필수 입력 사항입니다.");
		return;
	}

	if(pdAnswerCnt==""){
		alert("답변 갯수는 필수 입력 사항입니다.");
		return;
	}


	$('#channelForm').submit();
	
	
});



</script>