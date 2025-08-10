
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

$query = "select * from tbl_contract where tc_tqseq = {$tq_seq}";
$data = _MQ($query);

$pquery = "select * from tbl_partner where tp_seq = '{$qm_data['tq_pseq']}'";

$pdata = _MQ($pquery);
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
				<h2>맞춤 계약서</h2>

				<div class="right-wrapper pull-right">
					<ol class="breadcrumbs">
						<li>
							<a href="/cdxmanage/">
								<i class="fa fa-home"></i>
							</a>
						</li>
						<li><span>견적 관리</span></li>
						<li><span>맞춤 계약서</span></li>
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
						<h2 class="panel-title" style="font-size:24px;">맞춤 계약서</h2>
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
									<div id="container" class="container request custom" style="overFlow:auto;">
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
																			<h3 class="h3">파라솔 표준 도급 계약서</h3>

																		</div>
																		<div class="contract-form-wrap">
																			<div class="field-wrap">
																				<div class="field-line">
																					<div class="field">
																						<span class="label">공사명</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="tc_title" value="<?= $data['tc_title'] ?>" placeholder="">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">공사장소</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="tc_place" value="<?= $data['tc_place'] ?>" placeholder="">
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="field-wrap">
																				<div class="field-line">
																					<div class="field">
																						<span class="label">공사 착공일</span>
																						<div class="insert multi">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="tc_construction_date_year" value="<?= substr($data['tc_construction_date'], 0, 4) ?>" oninput="maxLengthCheck(this)" maxlength="4">
																								<span class="text">년</span>
																							</div>
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="tc_construction_date_month" value="<?= substr($data['tc_construction_date'], 5, 2) ?>" oninput="maxLengthCheck(this)" maxlength="2">
																								<span class="text">월</span>
																							</div>
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="tc_construction_date_day" value="<?= substr($data['tc_construction_date'], 8, 2) ?>" oninput="maxLengthCheck(this)" maxlength="2">
																								<span class="text">일</span>
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">공사 준공(예정)일</span>
																						<div class="insert multi">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="tc_due_date_year" value="<?= substr($data['tc_due_date'], 0, 4) ?>" oninput="maxLengthCheck(this)" maxlength="4">
																								<span class="text">년</span>
																							</div>
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="tc_due_date_month" value="<?= substr($data['tc_due_date'], 5, 2) ?>" oninput="maxLengthCheck(this)" maxlength="2">
																								<span class="text">월</span>
																							</div>
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="tc_due_date_day" value="<?= substr($data['tc_due_date'], 8, 2) ?>" oninput="maxLengthCheck(this)" maxlength="2">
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
																								<input readonly type="text" class="input-text small ta-r" name="tc_supply_price" value="<?=number_format($data['tc_supply_price'])?>">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">노무비</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="tc_labor_price" value="<?=number_format($data['tc_labor_price']) ?>">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">부가가치세</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="tc_vat" value="<?= number_format($data['tc_vat']) ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">총액</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="tc_total" value="<?= number_format($data['tc_total']) ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																				</div>
																				<p class="sub-info">정보통신공사법 제71조의 2에 의하여 노임부분은 압류할 수 없으므로 추후 공사대금이
																					압류될 경우 압류금지 부분에 대하여 명확하게 하기 위함.</p>
																			</div>
																			<div class="field-wrap">
																				<h3 class="h3">대금지급방법</h3>
																				<div class="field-line">
																					<div class="field">
																						<span class="label">선급금</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="tc_prepayment_per" value="<?= $data['tc_prepayment_per'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">%</span>
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="tc_prepayment" value="<?= number_format($data['tc_prepayment']) ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert">
																							<div class="input-wrap with-text large">
																								<span class="title">계약체결 후</span>
																								<input readonly type="number" class="input-text small ta-r" name="tc_perpayment_date" value="<?= $data['tc_perpayment_date'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">일 이내 지급</span>
																							</div>
																						</div>
																					</div>
																				</div>
																				<div class="field-line">
																					<div class="field">
																						<span class="label">기성부분금</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="tc_partprice_per" value="<?= $data['tc_partprice_per'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">%</span>
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="tc_partprice" value="<?= number_format($data['tc_partprice']) ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert multi text">
																							<div class="input-wrap with-text">
																								<span class="title">공사진행 중</span>
																								<input readonly type="number" class="input-text small ta-r" name="tc_partprice_date" value="<?= $data['tc_partprice_date'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																							<div class="input-wrap with-text">
																								<span class="title">일마다(</span>
																								<input readonly type="number" class="input-text small ta-r" name="tc_partprice_cnt" value="<?= $data['tc_partprice_cnt'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">회)</span>
																							</div>
																						</div>
																					</div>
																				</div>
																				<div class="field-line">
																					<div class="field">
																						<span class="label">잔금</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="tc_balance_per" value="<?= $data['tc_balance_per'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">%</span>
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="tc_balance" value="<?= number_format($data['tc_balance']) ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert">
																							<div class="input-wrap with-text large">
																								<span class="title">공사완료 또는 준공 후</span>
																								<input readonly type="number" class="input-text small ta-r" name="tc_balance_date" value="<?= $data['tc_balance_date'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">일 이내 지급</span>
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="field-wrap">
																				<div class="field-line">
																					<div class="field">
																						<span class="label">계약이행보증금</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="tc_fulfillment_price" value="<?= number_format($data['tc_fulfillment_price'] )?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">계약금액의</span>
																								<input readonly type="number" class="input-text small ta-r" name="tc_fulfillment_per" value="<?= $data['tc_fulfillment_per'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">%</span>
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="field-wrap">
																				<div class="field-line">
																					<div class="field">
																						<span class="label">하자보수보증금율</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">계약금액의</span>
																								<input readonly type="number" class="input-text small ta-r" name="tc_defect_repair_per" value="<?= $data['tc_defect_repair_per'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">%</span>
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">하자보수보증금</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">￦</span>
																								<input readonly type="text" class="input-text small ta-r" name="tc_defect_repair_price" value="<?= number_format($data['tc_defect_repair_price']) ?>" oninput="maxLengthCheck(this)" maxlength="10">
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="field-wrap">
																				<div class="field-line">
																					<div class="field">
																						<span class="label">하자담보책임기간</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">준공일로부터</span>
																								<input readonly type="number" class="input-text small ta-r" name="tc_defect_repair_security" value="<?= $data['tc_defect_repair_security'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">년</span>
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">지체상금율</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<span class="title">매 지체일수마다 계약금액의</span>
																								<input readonly type="number" class="input-text small ta-r" name="tc_retarded_prize_rate" value="<?= $data['tc_retarded_prize_rate'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">%</span>
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="field-wrap">
																				<div class="field-line">
																					<div class="field">
																						<span class="label">지급자재의 품목 및 수량</span>
																						<div class="insert">
																							<div class="input-wrap">
																								<input readonly type="text" class="input-text small" name="tc_payment_material_cnt" value="<?= $data['tc_payment_material_cnt'] ?>">
																							</div>
																						</div>
																					</div>
																					<div class="field">
																						<span class="label">대가지급 지연 이자율</span>
																						<div class="insert">
																							<div class="input-wrap with-text">
																								<input readonly type="number" class="input-text small ta-r" name="tc_provision_per" value="<?= $data['tc_provision_per'] ?>" oninput="maxLengthCheck(this)" maxlength="10">
																								<span class="text">%</span>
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
																							<input readonly type="text" class="input-text small" name="tc_special_agreement" value="<?= $data['tc_special_agreement'] ?>">
																						</div>
																					</div>
																				</div>
																			</div>
																			<p class="form-info">위 내용을 발주자와 수급인이 협의하여 계약을 체결하고 신의에 따라 성실히 계약상의 의무를 이행할 것을 확약하며,<br>이 계약의 증거로서 계약문서를 2통 작성하여 각 1통씩 보관한다.</p>
																			<div class="field-wrapper">
																				<div class="field-wrap right">
																					<div class="field">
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
																					<h3 class="h3">발주자</h3>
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
																					<h3 class="h3">수급인</h3>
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