<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';


@$page = $_REQUEST['page'];
@$rows = 10;

if(empty($page)){
    $page=1;
}



// 회원-계약별 카운트 - Rows수

$query = " select * 
from tbl_poll_response as A join tbl_member as B 
on A.prmseq = B.tm_seq
group by prpdseq, prmseq "; 
$ps = pdo_query($db,$query,array());
$list = array();
while($data = $ps ->fetch(PDO::FETCH_ASSOC)){
	array_push($list,$data);
}


$total_rows = sizeof($list);
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;


$query = " select * 
from tbl_poll_response as A join tbl_member as B 
on A.prmseq = B.tm_seq
group by prpdseq, prmseq 
 order by prpdseq desc limit {$from} , {$rows} "; 
$ps = pdo_query($db,$query,array());
$list = array();
while($data = $ps ->fetch(PDO::FETCH_ASSOC)){
	array_push($list,$data);
}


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
						<h2>설문 응답 관리</h2>
					<div class="panel-actions">
						<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
					</div>
				</header>
				
		<!-- start: page -->

		<div class="row">
            <section class="panel">
                <div class="panel-heading">
                    응답 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?=$total_rows?></span> 건
                </div>
                <div class="panel-body">
                    <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                            <thead>
                            <tr>

                                <th class="col-sm-1" style="text-align: center !important;">No.</th>
                                <th class="col-sm-2" style="text-align: center !important;">닉네임</th>
                                <th class="col-sm-4" style="text-align: center !important;">이메일 주소</th>
                                <th class="col-sm-2" style="text-align: center !important;">설문응답일</th>
                                <th class="col-sm-3" style="text-align: center !important;">관리</th>
                            </thead>
                            <tbody>
							<?for($i=0;$i<sizeof($list);$i++){?>
								<tr>
									<td class="center"><?=$numbering--?></td>
									<td class="center"><?=$list[$i]['tm_name']?></td>
									<td class="center"><?=$enc->decrypt($list[$i]['tm_email'])?></td>
									<td class="center"><?=$list[$i]['prRegdate']?></td>
									<td class="center"> <button class="btn-view-detail" prmseq="<?=$list[$i]['prmseq']?>" prpdseq="<?=$list[$i]['prpdseq']?>"  >설문 응답 상세 보기</button> </td>
								</tr>
							<?}?>
							</tbody>
						</table>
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
var  $page = "<?= $page?>";

$('.btn-view-detail').click(function(e){
	e.preventDefault();
	var prmseq = $(this).attr('prmseq');
	var prpdseq = $(this).attr('prpdseq');
	
	location.href="/cdxmanage/poll_response_detail?prmseq="+prmseq+"&prpdseq="+prpdseq+"&page="+$page;
	
	
});

</script>
