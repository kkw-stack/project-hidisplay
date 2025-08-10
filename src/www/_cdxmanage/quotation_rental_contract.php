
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

$query = "select * from tbl_rental_contract where trc_tqseq = {$tq_seq}";
$data = _MQ($query);

$pquery = "select * from tbl_partner where tp_seq = '{$qm_data['tq_pseq']}'";
$pdata = _MQ($pquery);

?>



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
				<h2>렌탈 계약서</h2>

				<div class="right-wrapper pull-right">
					<ol class="breadcrumbs">
						<li>
							<a href="/cdxmanage/">
								<i class="fa fa-home"></i>
							</a>
						</li>
						<li><span>견적 관리</span></li>
						<li><span>렌탈 계약서</span></li>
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
						<h2 class="panel-title" style="font-size:24px;">렌탈 계약서</h2>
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
									<h2><?= date('Y년 m월 d일', strtotime($data['regdate'])); ?></h2>
								</td>
							</tr>
						</table>
						<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
							<tr>
								<th class="col-sm-10">
									<div id="container" class="container request rental" style="overFlow : auto;">
										<div id="content">
											<div class="content-primary">
												<div class="primary-wrap manage">
													<div class="contract-tab-wrap">

														<div id="tabCon1" class="tab-content active">
															<form class="form" id="view_form">
																<fieldset class="fieldset">
																	<div class="tab-inner">
																		<div class="aside">
																			<img src="/@resource/images/common/logo_parasol.svg" alt="ParaSol">
																		</div>
																		<div class="title-wrap">
																			<h3 class="h3">장비 임대 계약서(갑지)</h3>
																		</div>

																		<div class="contract-form-wrap">
																			<div class="field-wrap">
																				<div class="field-line">
																					<div class="field">
																						<span class="label">내용</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="trc_title" value="<?= $data['trc_title'] ?>" placeholder="">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">임대장소</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="trc_place" value="<?= $data['trc_place'] ?>" placeholder="">
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="field-wrap">
																				<div class="field-line">
																					<div class="field">
																						<span class="label">임대기간 설치일</span>
																						<div class="insert multi">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="trc_construction_date_year" value="<?= substr($data['trc_construction_date'], 0, 4) ?>" oninput="maxLengthCheck(this)" maxlength="4">
																								<span class="text">년</span>
																							</div>
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="trc_construction_date_month" value="<?= substr($data['trc_construction_date'], 5, 2) ?>" oninput="maxLengthCheck(this)" maxlength="2">
																								<span class="text">월</span>
																							</div>
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="trc_construction_date_day" value="<?= substr($data['trc_construction_date'], 8, 2) ?>" oninput="maxLengthCheck(this)" maxlength="2">
																								<span class="text">일</span>
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">임대기간 반납(예정)일</span>
																						<div class="insert multi">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="trc_due_date_year" value="<?= substr($data['trc_due_date'], 0, 4) ?>" oninput="maxLengthCheck(this)" maxlength="4">
																								<span class="text">년</span>
																							</div>
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="trc_due_date_month" value="<?= substr($data['trc_due_date'], 5, 2) ?>" oninput="maxLengthCheck(this)" maxlength="2">
																								<span class="text">월</span>
																							</div>
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="trc_due_date_day" value="<?= substr($data['trc_due_date'], 8, 2) ?>" oninput="maxLengthCheck(this)" maxlength="2">
																								<span class="text">일</span>
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="field-wrap">
																				<h3 class="h3">계약금액</h3>
																				<div class="field-line">
																					<div class="field">
																						<span class="label">공급가액</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="trc_supply_price" value="<?= number_format($data['trc_supply_price']) ?>">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">부가가치세</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="trc_vat" value="<?= number_format($data['trc_vat']) ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">총액</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="trc_total" value="<?= number_format($data['trc_total']) ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="field-wrap">
																				<h3 class="h3">대금지급방법</h3>
																				<div class="field-line">
																					<div class="field">
																						<span class="label">선불</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="trc_prepayment_per" value="<?= $data['trc_prepayment_per'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">%</span>
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="trc_prepayment" value="<?= number_format($data['trc_prepayment']) ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert">
																							<div class="input-wrap with-text large">
																								<span class="title">계약체결 후</span>
																								<input readonly type="number" class="input-text small ta-r" name="trc_perpayment_date" value="<?= $data['trc_perpayment_date'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">일 이내 지급</span>
																							</div>
																						</div>
																					</div>
																				</div>
																				<div class="field-line">
																					<div class="field">
																						<span class="label">후불</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="trc_balance_per" value="<?= $data['trc_balance_per'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">%</span>
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="trc_balance" value="<?= number_format($data['trc_balance']) ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert">
																							<div class="input-wrap with-text large">
																								<span class="title">대여완료 후</span>
																								<input readonly type="number" class="input-text small ta-r" name="trc_balance_date" value="<?= $data['trc_balance_date'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">일 이내 지급</span>
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="field-wrap">
																				<div class="field">
																					<span class="label">기타 특약사항</span>
																					<div class="insert">
																						<div class="input-wrap">
																							<input readonly type="text" class="input-text small" name="trc_special_agreement" value="<?= $data['trc_special_agreement'] ?>">
																						</div>
																					</div>
																				</div>
																			</div>
																			<p class="form-info">위 내용을 임차인과 임대인이 협의하여 계약을 체결하고 신의에 따라 성실히 계약상의 의무를 이행할 것을 확약하며,<br>이 계약의 증거로서 계약문서를 2통 작성하여 각 1통씩 보관한다.</p>
																			<div class="field-wrapper">
																				<div class="field-wrap right">
																					<div class="field">
																						<!-- <span class="label">공사 착공일</span> -->
																						<div class="insert multi">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" oninput="maxLengthCheck(this)" maxlength="4" name="contract_date_year" value="<?= substr($data['contract_date'], 0, 4) ?>">
																								<span class="text">년</span>
																							</div>
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" oninput="maxLengthCheck(this)" maxlength="2" name="contract_date_month" value="<?= substr($data['contract_date'], 5, 2) ?>">
																								<span class="text">월</span>
																							</div>
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" oninput="maxLengthCheck(this)" maxlength="2" name="contract_date_day" value="<?= substr($data['contract_date'], 8, 2) ?>">
																								<span class="text">일</span>
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="field-wrapper">
																				<div class="field-wrap left">
																					<h3 class="h3">임대인</h3>
																					<div class="field">
																						<span class="label">주소</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="order_address" value="<?= $data['order_address'] ?>">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">상호</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="order_reciprocal" value="<?= $data['order_reciprocal'] ?>">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">대표자</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="order_name" value="<?= $data['order_name'] ?>">
																							</div>
																						</div>
																					</div>
																				</div>
																				<div class="field-wrap right">
																					<h3 class="h3">임차인</h3>
																					<div class="field">
																						<span class="label">주소</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="supply_address" value="<?= $data['supply_address'] ?>">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">상호</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="supply_reciprocal" value="<?= $data['supply_reciprocal'] ?>">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">대표자</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="supply_name" value="<?= $data['supply_name'] ?>">
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																		</div><!-- 계약서 작성 폼 -->
																	</div>

																</fieldset>
															</form>
														</div>
														<div id="tabCon2" class="tab-content">

														</div>
													</div>
												</div>
											</div>
										</div><!-- // #content -->
									</div><!-- // #container -->
								</th>
							</tr>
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