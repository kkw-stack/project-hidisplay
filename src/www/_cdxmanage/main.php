<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; 



@$sDate = $_REQUEST['sDate'];
@$eDate = $_REQUEST['eDate'];


if(empty($eDate) && empty($sDate)){
	$eDate = date('Y-m-d');
	$sDate = date("Y-m-d", strtotime($eDate." -10 day"));
}

$where=" WHERE 1=1 ";
if(!empty($sDate)){
	$where.=" and date(regdate) >='".$sDate."'";
}
if(!empty($eDate)){
	$where.=" and date(regdate) <='".$eDate."'";
}


$query="SELECT date(regdate) as hh,count(HOUR(regdate)) as cnt 
				FROM tbl_member
				".$where."
				group by hh
				 order by hh desc ";
$ps = pdo_query($db, $query, array());
$list = array();
while($data = $ps->fetch(PDO::FETCH_ASSOC)){
	array_push($list, $data);
}



$log_title = '';
$where=" WHERE 1=1  and tq_regdate is not null ";
if(!empty($sDate)){
	$where.=" and date(tq_regdate) >='".$sDate."'";
    $log_title .= " $sDate ";
}
if(!empty($sDate) || !empty($edate)){
    $log_title .=  " ~ ";
}
if(!empty($eDate)){
	$where.=" and date(tq_regdate) <='".$eDate."'";
    $log_title .= " $eDate ";
}

$query="SELECT date(tq_regdate) as hh,count(HOUR(tq_regdate)) as cnt 
FROM tbl_quotation_request
".$where."
group by hh
order by hh desc ";
$list2 = array();
$ps = pdo_query($db,$query,array());
while($data = $ps->fetch(PDO::FETCH_ASSOC)){
	array_push($list2, $data);
}



$where=" WHERE 1=1  and tpc_regdate is not null ";
if(!empty($sDate)){
	$where.=" and date(tpc_regdate) >='".$sDate."'";
}
if(!empty($eDate)){
	$where.=" and date(tpc_regdate) <='".$eDate."'";
}

$query="SELECT date(tpc_regdate) as hh,count(HOUR(tpc_regdate)) as cnt 
FROM tbl_phone_certification
".$where."
group by hh
order by hh desc ";
$list3 = array();
$ps = pdo_query($db,$query,array());
while($data = $ps->fetch(PDO::FETCH_ASSOC)){
	array_push($list3, $data);
}





$where=" WHERE 1=1  and tq_regdate is not null ";
if(!empty($sDate)){
	$where.=" and date(tq_regdate) >='".$sDate."'";
}
if(!empty($eDate)){
	$where.=" and date(tq_regdate) <='".$eDate."'";
}

$query="SELECT date(tq_regdate) as hh,count(HOUR(tq_regdate)) as cnt 
FROM tbl_qna
".$where."
group by hh
order by hh desc ";
$list4 = array();
$ps = pdo_query($db,$query,array());
while($data = $ps->fetch(PDO::FETCH_ASSOC)){
	array_push($list4, $data);
}


$query="INSERT INTO tbl_manage_log SET
				ml_mm_seq=?,
				ml_act_Type='대시보드 조회 || 조회기간 : {$log_title} ',
				ml_act_ip=?,
				ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));



?>

<style>
.onHonverImg{cursor:pointer;}
/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 999999; /* Sit on top */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content/Box */
.modal-content {
    background-color: #fefefe;
    margin: 15% auto; /* 15% from the top and centered */
    padding: 20px;
    border: 1px solid #888;
    width: 50%; /* Could be more or less, depending on screen size */
}
/* The Close Button */
.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}
.close:hover,
.close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}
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
						<h2>대시보드</h2>
					<div class="panel-actions">
						<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
					</div>

				</header>
				<div class="panel-body  col-md-10 " style="display: block;">
					<form class="form-horizontal" id="form_proccess" action="<?= $_SERVER['PHP_SELF']?>" method="get">

							<div class="form-group col-md-12">
									<label class="col-md-1 control-label" style="line-height: 30px;">기간</label>
									
										<div class="input-daterange input-group "  data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:600px;">
											<span class="input-group-addon" style="border-width:1px;">
												<i class="fa fa-calendar"></i>
											</span>
											<input type="text" readonly="" class="form-control" name="sDate"   value="<?=$sDate?>" id="sDate" placeholder="시작일자" >
											<span class="input-group-addon"> ~ </span>
											<input type="text" readonly="" class="form-control" name="eDate"  value="<?=$eDate?>" id="eDate" placeholder="종료일자" >

									</div>
									<div style=" float:left;margin-top:10px;">
										<button tabindex="-1" class="btn btn-primary" type="submit">검색하기 <i class="fa fa-search"></i> </button>
										<button class="btn " id="btn-re-research">검색 초기화 <i class="fa fa-refresh"></i></button>
									</div>
							</div>
					</form>
				
				</div>
		<!-- start: page -->
		<div class="row ">
			<section class="panel">
				
				<div class="panel-body">
					<div class="panel-body  col-md-12 " style="display: block;">
							<div class="col-lg-3 main-chart">
								<h5><i class="fa fas fa-user-circle"></i> 회원 가입 수</h5>
								<table class="table table-hover table-response">
									<thead>
									
										<tr style="background-color:#929292;line-height:50px;color:#fff;">
											<th>날짜</th>
											<th>회원 가입</th>
										</tr>
									</thead>
									<tbody>
										<?
										$sum =0;				
										for($i=0;$i<sizeof($list);$i++){
												$sum = $sum + $list[$i]['cnt']*1;	
											?>
											<tr>
												<td><?=$list[$i]['hh']?></td>
												<td><?=number_format($list[$i]['cnt'])?></td>
											</tr>
										<?}?>
										<tr>
											<th>기간합계</th>
											<td><?=number_format($sum)?></td>
										</tr>
									</tbody>
								</table>
							</div>
				
							<div class="col-lg-3 main-chart">
								<h5><i class="fa fa-external-link-alt"></i>  견적 의뢰 수</h5>
								<table class="table table-hover table-response">
									<thead>
									
										<tr style="background-color:#929292;line-height:50px;color:#fff;">
											<th>날짜</th>
											<th>최초 의뢰</th>
										</tr>
									</thead>
									<tbody>
										<?
										$sum =0;				
										for($i=0;$i<sizeof($list2);$i++){
												$sum = $sum + $list2[$i]['cnt']*1;	
											?>
											<tr>
												<td><?=$list2[$i]['hh']?></td>
												<td><?=number_format($list2[$i]['cnt'])?></td>
											</tr>
										<?}?>
										<tr>
											<th>기간합계</th>
											<td><?=number_format($sum)?></td>
										</tr>
									</tbody>
								</table>
							</div>

							<div class="col-lg-3 main-chart">
								<h5><i class="fa fas fa-phone"></i> 휴대전화 인증</h5>
								<table class="table table-hover table-response">
									<thead>
									
										<tr style="background-color:#929292;line-height:50px;color:#fff;">
											<th>날짜</th>
											<th>인증</th>
										</tr>
									</thead>
									<tbody>
										<?
										$sum =0;				
										for($i=0;$i<sizeof($list3);$i++){
												$sum = $sum + $list3[$i]['cnt']*1;	
											?>
											<tr>
												<td><?=$list3[$i]['hh']?></td>
												<td><?=number_format($list3[$i]['cnt'])?></td>
											</tr>
										<?}?>
										<tr>
											<th>기간합계</th>
											<td><?=number_format($sum)?></td>
										</tr>
									</tbody>
								</table>
							</div>


							<div class="col-lg-3 main-chart">
								<h5><i class="fa fas fa-question-circle"></i> 문의 </h5>
								<table class="table table-hover table-response">
									<thead>
									
										<tr style="background-color:#929292;line-height:50px;color:#fff;">
											<th>날짜</th>
											<th>문의</th>
										</tr>
									</thead>
									<tbody>
										<?
										$sum =0;				
										for($i=0;$i<sizeof($list4);$i++){
												$sum = $sum + $list4[$i]['cnt']*1;	
											?>
											<tr>
												<td><?=$list4[$i]['hh']?></td>
												<td><?=number_format($list4[$i]['cnt'])?></td>
											</tr>
										<?}?>
										<tr>
											<th>기간합계</th>
											<td><?=number_format($sum)?></td>
										</tr>
									</tbody>
								</table>
							</div>

					</div>
				</div>
			</section>
			</div>
		<div class="row">
				<section class="panel">
							
			</section>
		</div>
    <div id="myModal" class="modal">

        <!-- Modal content -->
        <div class="modal-content">
            <span class="close">&times;</span>
            <p>팝업테스트</p>
        </div>

    </div>

</section>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
<script>
var page ="<?=$page?>";
var subquery = "<?=$subquery?>";


$('#btn-re-research').click(function(e){
	e.preventDefault();
	location.href="/cdxmanage/main";
});

jQuery.viewImage({
  'target': '.onHonverImg'
});
var modal = document.getElementById('myModal');

// Get the button that opens the modal
var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on the button, open the modal
btn.onclick = function() {
    modal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
    modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

</script>