
<link type="text/css" href="/@resource/css/parasol.css?t=202107261840" rel="stylesheet" />
<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if (!admin_auth_check($config['site_auth']['partner'], $_SESSION['admin_info']['mm_auth_num'], $_SESSION['admin_info']['mm_id'])) {
	page_back('접근 권한이 없습니다.');
	exit;
}
foreach ($_REQUEST as $key => $value) {
	${$key} = $value;
}

@$tq_seq = $_REQUEST['seq'];
$query =" select * from tbl_quotation_master where tq_seq = {$tq_seq}";
$qm_data = _MQ($query);

$query = "select * from tbl_special_agreement where tsa_tqseq = {$tq_seq}";
$list = _MQ_assoc($query);

$pquery = "select * from tbl_partner where tp_seq = '{$qm_data['tq_pseq']}'";

$pdata = _MQ($pquery);

if($qm_data['tq_type']==1){
    $query = "select * from tbl_contract where tc_tqseq = {$tq_seq}";
    $data_contract = _MQ($query);
}else{
    $query = "select * from tbl_rental_contract where trc_tqseq = {$tq_seq}";
    $data_contract = _MQ($query);
}

?>

<style>
	table tr td.active {
		border: 3px solid #000;
		font-weight: bold;
		font-size: large;
	}

	h4 {
		padding: 10px;
	}
</style>
<script type="text/javascript" src="/cdxmanage/ckeditorfolder/ckeditor.js"></script>

<section class="body">
	<!-- start: header -->
	<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_header.php'; ?>
	<!-- end: header -->

	<div class="inner-wrapper">
		<!-- start: sidebar -->
		<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_gnb_menu.php'; ?>
		<!-- end: sidebar -->


		<!-- start: content-body -->
		<section role="main" class="content-body">
			<header class="page-header">
				<h2>을지 계약서</h2>

				<div class="right-wrapper pull-right">
					<ol class="breadcrumbs">
						<li>
							<a href="/cdxmanage/">
								<i class="fa fa-home"></i>
							</a>
						</li>
						<li><span>견적 관리</span></li>
						<li><span>을지 계약서</span></li>
					</ol>
				</div>
			</header>

			<div class="row ">
				<section class="panel col-sm-10">
					<div class="panel-heading">
						<?
						// print_x($pdata);
						// print_x($data);
						?>
						<h2 class="panel-title" style="font-size:24px;">을지 계약서</h2>
						<div class="panel-actions">
							<button class="btn btn-go-list btn-default"><i class="fas fa fa-list"></i> 목록으로</button>
							<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
						</div>
					</div>
					<div class="panel-body">


						<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
							<tr>
								<th class="col-sm-2">
									<h4 class="title">업체명</h4>
								</th>
								<td class="col-sm-10" style="padding:10px;">
									<h2><?= $pdata['tp_name'] ?></h2>
								</td>
							</tr>
							<tr>
								<th class="col-sm-2">
									<h4 class="title">계약일자</h4>
								</th>
								<td class="col-sm-10" style="padding:10px;">
									<h2><?= date('Y년 m월 d일', strtotime($data_contract['regdate'])); ?></h2>
								</td>
							</tr>
						</table>
                        <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ; margin-top: 20px ">
                            <?foreach ($list as $key => $val){?>
                                <tr>
                                    <th class="col-sm-2 center" style=" vertical-align: middle;">
                                        <h4 class="title"><?=$key+1?></h4>
                                    </th>
                                    <td class="col-sm-5" style="padding:10px;">
                                    <textarea maxlength=500 style=" width: 100%;" rows="20" readonly><?=$val['tsa_content']?></textarea>
                                    </td>
                                    <td class="col-sm-5 center" style="padding:10px; vertical-align: middle;">
                                        <span><?=substr($val['tsa_regdate'],0,10)?></span>
                                    </td>
                                </tr>
                            <?}?>
                        </table>
					</div>
			</div>
		</section>
	</div>



	<script>
		let $page = "<?= $page ?>";
		let $subquery = "<?= $subquery ?>";

		$('.btn-go-list').click(function() {
			location.href = "/cdxmanage/quotation?page=" + $page + $subquery;
		});
	</script>

	<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>