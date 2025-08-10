<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';


@$prmseq = $_REQUEST['prmseq'];
@$prpdseq = $_REQUEST['prpdseq'];
@$page = $_REQUEST['page'];


$query="select * from tbl_poll_response 
WHERE prpdseq=? and prmseq=?
group by qNum
order by qNum asc ";
$ps = pdo_query($db,$query,array($prpdseq,$prmseq  ));
$list = array();
while($data = $ps ->fetch(PDO::FETCH_ASSOC)){
	array_push($list,$data);
}

/****************************/
		
/****************************/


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
						<h2>설문 응답 관리</h2>
					<div class="panel-actions">
						<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
					</div>
				</header>
				

			<div class="row">
				<section class="panel">

				<div class="panel-heading">
					 응답 결과
					<a href="poll_response?page=<?=$page?>"><button style="float:right; position: relative; bottom: 5px;"><i class="fas fa fa-list"></i> 목록으로</button></a>
				</div>

				<div class="panel-body">
                    <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                            <thead>
                            <tr>

                                <th class="col-sm-1" style="text-align: center !important;">No.</th>
                                <th class="col-sm-6" style="text-align: center !important;">문항</th>
                                <th class="col-sm-4" style="text-align: center !important;">답변</th>
                            </thead>
                            <tbody>
							<?for($i=0;$i<sizeof($list);$i++){
								
								$qNum = $list[$i]['qNum'];
								$qq = $qNum+4;
								$query="select * from tbl_poll_data WHERE pdseq=?  ";
								$ps2 = pdo_query($db,$query,array($qq));
								$data2 = $ps2->fetch(PDO::FETCH_ASSOC);
								
								@$pdType = $data2['pdType'];
								@$pdChoice1 = $data2['pdChoice1'];
								@$pdChoice2 = $data2['pdChoice2'];
								@$pdChoice3 = $data2['pdChoice3'];
								@$pdChoice4 = $data2['pdChoice4'];
								@$pdChoice5 = $data2['pdChoice5'];
								@$pdChoice6 = $data2['pdChoice6'];
								@$pdChoice7 = $data2['pdChoice7'];
								
							?>
								<tr>
									<td class="center"><?=$qNum+1?></td>
									<td class="center">
										<Strong><?=$data2['pdTitle']?></strong>
										<br>
										<?if(!empty($pdChoice1)){?> &nbsp; 1.<?=$pdChoice1?>  <?}?>
										<?if(!empty($pdChoice2)){?> &nbsp; 2.<?=$pdChoice2?>  <?}?>
										<?if(!empty($pdChoice3)){?> &nbsp; 3.<?=$pdChoice3?>  <?}?>
										<?if(!empty($pdChoice4)){?> <br> &nbsp; 4.<?=$pdChoice4?>  <?}?>
										<?if(!empty($pdChoice5)){?> &nbsp; 5.<?=$pdChoice5?>  <?}?>
										<?if(!empty($pdChoice6)){?> &nbsp; 6.<?=$pdChoice6?>  <?}?>
										<?if(!empty($pdChoice7)){?> &nbsp; 7.<?=$pdChoice7?>  <?}?>
										<br>
									</td>
									<td class="center">
										<?=nl2br($list[$i]['prAnswer'])?>
									</td>
								</tr>
							<?}?>
							</tbody>
						</table>
				</div>
		</section>
	</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
			