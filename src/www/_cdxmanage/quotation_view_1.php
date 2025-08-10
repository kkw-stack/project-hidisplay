<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if (!admin_auth_check($config['site_auth']['partner'], $_SESSION['admin_info']['mm_auth_num'], $_SESSION['admin_info']['mm_id'])) {
	page_back('접근 권한이 없습니다.');
	exit;
}
foreach ($_REQUEST as $key => $value) {
	${$key} = $value;
}


$query = "select count(tq_seq) as cnt 
			from tbl_quotation_master as A join tbl_receipt_step1 as B on A.tq_seq = B.tr1_tqseq   
					join tbl_receipt_step2 as C on A.tq_seq = C.tr2_tqseq 
					join tbl_receipt_step3 as D on A.tq_seq = D.tr3_tqseq 
					join tbl_member as E on A.tq_mseq=E.tm_seq
			where tq_seq=?";
$ps = pdo_query($db, $query, array($seq));
$data = $ps->fetch(PDO::FETCH_ASSOC);

if ($data['cnt'] < 1) {
	page_back('잘못된 접근입니다.');
	exit;
}

$query = "select * from  tbl_quotation_master as A join tbl_receipt_step1 as B on A.tq_seq = B.tr1_tqseq 
				join tbl_receipt_step2 as C on A.tq_seq = C.tr2_tqseq 
				join tbl_receipt_step3 as D on A.tq_seq = D.tr3_tqseq 
				join tbl_member as E on A.tq_mseq=E.tm_seq
				where tq_seq=?";
$ps = pdo_query($db, $query, array($seq));
$data = $ps->fetch(PDO::FETCH_ASSOC);

function filter_date($date)
{
	return substr($date, 0, 4) . "년 " . substr($date, 5, 2) . "월 " . substr($date, 8, 2) . "일";
}

$tq_sel_pseq = $data['tq_sel_pseq'];

if (!empty($tq_sel_pseq)) {
	$query = "select * from tbl_partner where tp_seq in ({$data['tq_sel_pseq']})";
	$sel_list = _MQ_assoc($query);
}

?>

<style>
	table tr td.active {
		border: 3px solid #000;
		font-weight: bold;
		font-size: large;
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
				<h2>견적 의뢰서 상세 보기</h2>

				<div class="right-wrapper pull-right">
					<ol class="breadcrumbs">
						<li>
							<a href="/cdxmanage/">
								<i class="fa fa-home"></i>
							</a>
						</li>
						<li><span>견적 관리</span></li>
						<li><span>견적 의뢰서 상세 보기</span></li>
					</ol>
				</div>
			</header>

			<div class="row ">
				<section class="panel col-sm-12">
					<div class="panel-heading">
						<h2 class="panel-title" style="font-size:24px;">견적 의뢰 정보</h2>
						<h2 class="panel-title" style="font-size:24px;margin-top:15px;">
							<?= $enc->decrypt($data['tm_name']) ?>
							<span style="font-size:16px;">
								<?= $enc->decrypt($data['tm_email']) ?>
								&nbsp;&nbsp;
								<? if ($data['tm_site'] == "1") { ?>파라솔<? } ?>
								<? if ($data['tm_site'] == "2") { ?><img src="/@resource/images/common/log_kakako_large.png" style="width:20px;"> 카카오<? } ?>
									<? if ($data['tm_site'] == "3") { ?><img src="/@resource/images/common/log_naver_large.png" style="width:20px;"> 네이버<? } ?>
										<? if ($data['tm_site'] == "4") { ?>구글<? } ?>
										<? if ($data['tm_site'] == "5") { ?><img src="/@resource/images/common/log_facebook_large.png" style="width:20px;"> 페이스북<? } ?>
							</span>
						</h2>
						<div class="panel-actions">
							<button class="btn btn-go-list btn-default"><i class="fas fa fa-list"></i> 목록으로</button>
							<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
						</div>
					</div>
					<div class="panel-body">
						<h4>기본 견적 의뢰 사항</h4>
						<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">

							<tr>
								<th class="col-sm-2" style="text-align: center !important;">유형</th>
								<td class="col-sm-4" style="text-align: center !important;"><? if ($data['tq_type'] == "1") { ?>맞춤형<? } else { ?>표준형<? } ?></td>
								<th class="col-sm-2" style="text-align: center !important;">견적의뢰일시</th>
								<td class="col-sm-4" style="text-align: center !important;"><?= $data['tq_regdate'] ?></td>
							</tr>
							<tr>
								<th class="col-sm-2" style="text-align: center !important;">용도</th>
								<td class="col-sm-4" style="text-align: center !important;"><?= $data['tr1_use'] == 'etc' ? $data['tr1_use_etc'] : $data['tr1_use'] ?></td>
								<th class="col-sm-2" style="text-align: center !important;">용처</th>
								<td class="col-sm-4" style="text-align: center !important;"><?= $data['tr1_place'] == 'etc' ? $data['tr1_place_etc'] : $data['tr1_place'] ?></td>
							</tr>
							<tr>

								<th class="col-sm-2" style="text-align: center !important;">공간 치수</th>
								<td class="col-sm-4" style="text-align: center !important;"><?= $data['tr1_space1'] ?>m2 / <?= $data['tr1_space2'] ?>평</td>
								<th class="col-sm-2" style="text-align: center !important;">주소</th>
								<td class="col-sm-4" style="text-align: center !important;"><?= $enc->decrypt($data['tr1_address'])." ".$enc->decrypt($data['tr1_address_detail']) ?></td>
							</tr>
							<tr>
								<th class="col-sm-2" style="text-align: center !important;">층수 / 화물 E/V</th>
								<td class="col-sm-4" style="text-align: center !important;"><?= $data['tr1_level'] ?> / <? if ($data['tr1_cargo'] == "Y") { ?>유<? } else { ?>무<? } ?></td>

								<th class="col-sm-2" style="text-align: center !important;">가용 예산</th>
								<td class="col-sm-4" style="text-align: center !important;"><?= $data['tr2_sprice'] ?>만원 ~ <?= $data['tr2_eprice'] ?>만원</td>
							</tr>
							<tr>
								<th class="col-sm-2" style="text-align: center !important;">현장사진</th>
								<td class="col-sm-4" style="text-align: center !important;"> <img width="100" src="<?= $data['tr1_image'] ?>" alt="">
									<div class="btn-wrap" style="margin-top:10px;";>
										<? if (!empty($data['tr1_image'])) { ?>
											<button onclick="location.href='/collab/file_down?file=<?= $data['tr1_image'] ?>'" class="btn medium btn-primary">현장사진 다운로드</button>
										<? } else { ?>
											<button class="btn medium light" disabled>현장사진 다운로드</button>
											<!-- [D]: 버튼 비활성화일 경우 dark -> light 클래스 변경 -->
										<? } ?>
									</div>
								</td>

								<th class="col-sm-2" style="text-align: center !important;">추가문서</th>
								<td class="col-sm-4" style="text-align: center !important;"> <img width="100" src="<?= $data['tr1_etc_file'] ?>" alt="">
                                    <? if (!empty($data['tr1_etc_file'])) { ?>
                                        <button onclick="location.href='/collab/file_down?file=<?= $data['tr1_etc_file'] ?>'" class="btn medium btn-primary">추가문서 다운로드</button>
                                    <? } else { ?>
                                        <button class="btn medium light" disabled>추가문서 다운로드</button>
                                    <? } ?>
                                </td>
							</tr>
							<tr>
								<th class="col-sm-2" style="text-align: center !important;">입찰 마감 일정</th>
								<td class="col-sm-4" style="text-align: center !important;"><?= filter_date($data['tr2_deaddate']) ?></td>

								<th class="col-sm-2" style="text-align: center !important;">시공 완료 희망일정</th>
								<td class="col-sm-4" style="text-align: center !important;"><?= filter_date($data['tr2_confirmdate']) ?></td>

							</tr>
							<tr>
								<th class="col-sm-2" style="text-align: center !important;">실사 희망 여부</th>
								<td class="col-sm-4" style="text-align: center !important;"><? if ($data['tr2_hope'] == 'N') {
																								echo "불필요";
																							} else {
																								echo '필요';
																							} ?></td>

								<th class="col-sm-2" style="text-align: center !important;">실사 희망 일정</th>
								<td class="col-sm-4" style="text-align: center !important;"><? if ($data['tr2_hope'] == 'N') {
																								echo "-";
																							} else {
																								echo filter_date($data['tr2_hopedate']);
																							} ?></td>
							</tr>
						</table>

						<h4 style="margin-top:30px; ">상세 요구 사항</h4>
						<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed;">
							<tr>
								<th class="col-sm-1" style="text-align: center !important;">설치 대수</th>
								<td class="col-sm-2" style="text-align: center !important;"><?= $data['tr3_install_cnt'] ?></td>
								<th class="col-sm-1" style="text-align: center !important;">설치 형태</th>
								<td class="col-sm-2" style="text-align: center !important;"><?= $data['tr3_division'] ?></td>
								<th class="col-sm-1" style="text-align: center !important;">운영 형태</th>
								<td class="col-sm-2" style="text-align: center !important;"><? if ($data['tr3_operate'] == 'N') {
																								echo "독립 구동";
																							} else {
																								echo '원격 통제';
																							} ?></td>
								<th class="col-sm-1" style="text-align: center !important;"></th>
								<td class="col-sm-2" style="text-align: center !important;"></td>
							</tr>
						</table>

						<h4 style="margin-top:30px; ">컨텐츠 요구 사항</h4>
						<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed;">
							<tr>
								<th class="col-sm-1" style="text-align: center !important;">컨텐츠 관리 프로그램</th>
								<td class="col-sm-2" style="text-align: center !important;"><? if ($data['tr3_admin'] == 'N') {
																								echo "불필요";
																							} else {
																								echo '필요';
																							} ?></td>
								<th class="col-sm-1" style="text-align: center !important;">컨텐츠</th>
								<td class="col-sm-2" style="text-align: center !important;"><? if ($data['tr3_content_yn'] == 'N') {
																								echo "불필요";
																							} else {
																								echo '필요';
																							} ?></td>

							</tr>
							<tr>
								<th class="col-sm-1" style="text-align: center !important;">해상도</th>
								<td class="col-sm-2" style="text-align: center !important;"><? if ($data['tr3_content_yn'] == 'N') {
																								echo "-";
																							} else {
																								echo $config['quotation_resolution'][$data['tr3_resolution']];
																							} ?></td>
								<th class="col-sm-1" style="text-align: center !important;">시간</th>
								<td class="col-sm-2" style="text-align: center !important;"><? if ($data['tr3_content_yn'] == 'N') {
																								echo "-";
																							} else {
																								echo $config['quotation_time'][$data['tr3_time']];
																							} ?></td>
								<th class="col-sm-1" style="text-align: center !important;">형식</th>
								<td class="col-sm-2" style="text-align: center !important;"><? if ($data['tr3_content_yn'] == 'N') {
																								echo "-";
																							} else {
																								echo $config['quotation_informal'][$data['tr3_informal']];
																							} ?></td>
								<th class="col-sm-1" style="text-align: center !important;">그래픽 종류</th>
								<td class="col-sm-2" style="text-align: center !important;"><? if ($data['tr3_content_yn'] == 'N') {
																								echo "-";
																							} else {
																								echo $config['quotation_graphics'][$data['tr3_graphics']];
																							} ?></td>
							</tr>
						</table>
                        
                        <h4 style="margin-top:30px; ">기타 요구사항</h4>
						<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed;">
                            <th class="col-sm-1" style="text-align: center !important;">내용</th>
								<tr>
									<td class="col-sm-12" style="text-align:left !important;padding-left:30px;">
                                        <textarea maxlength=500 placeholder="&#13;&#10;500자 이내로 입력해주세요&#13;&#10;* 개인정보 (연락처,메일주소,휴대폰번호)는 입력하지 말아주세요." id="inp_etc_text" style=" width: 100%;" rows="10" ><?=$data['tr3_etc'] ?></textarea>
                                        <button type="button" id='btn_etc_save' style="float: right" class="btn btn-success">수정하기</button>
                                    </td>
								</tr>
						</table>


						<h4 style="margin-top:30px; ">참여 했으면 하는 업체</h4>
						<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed;">
							<? foreach ($sel_list as $key => $val) { ?>
								<tr>
									<td class="col-sm-12" style="text-align: center !important;"><?= $val['tp_name'] ?></td>
								</tr>
							<? } ?>

						</table>


					</div>
				</section>
			</div>

			<script>
				let $page = "<?= $page ?>";
				let $subquery = "<?= $subquery ?>";
                let seq = "<?=$seq?>";
                // textarea 줄바꿈 제한
        $('#inp_etc_text').keydown(function(){
            var rows = $('#inp_etc_text').val().split('\n').length;
            var maxRows = 8;
            if( rows > maxRows){
                modifiedText = $('#inp_etc_text').val().split("\n").slice(0, maxRows);
                $('#inp_etc_text').val(modifiedText.join("\n"));
            }
        });

				$('#btn_etc_save').click(function(){
                    text = $('#inp_etc_text').val();
                    $.ajax({
                        url: '/cdxmanage/proc/proc_etc_text',
                        data: {'seq':seq,text:text,'type':1},
                        type: 'post',
                        dataType: 'json',
                        success: function(data) {
                            alert(data.msg);
                            location.reload();
                        }
                    });
                })
				$('.btn-go-list').click(function() {
					location.href = "/cdxmanage/quotation?page=" + $page + $subquery;
				});
			</script>

			<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>