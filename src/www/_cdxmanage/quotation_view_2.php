<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if (!admin_auth_check($config['site_auth']['partner'], $_SESSION['admin_info']['mm_auth_num'], $_SESSION['admin_info']['mm_id'])) {
	page_back('접근 권한이 없습니다.');
	exit;
}
foreach ($_REQUEST as $key => $value) {
	${$key} = $value;
}

@$seq = $_REQUEST['seq'];
@$pseq = $_REQUEST['pseq'];


$query = "select * from tbl_quotation_step1 tqs1 
join tbl_quotation_step2 tqs2 on tqs1.tp1_tqseq = tqs2.tp2_tqseq
join tbl_quotation_step3 tqs3 on tqs1.tp1_tqseq = tqs3.tp3_tqseq
join tbl_quotation_step4 tqs4 on tqs1.tp1_tqseq = tqs4.tp4_tqseq
where tqs1.tp1_tqseq = {$seq} 
and tp1_pseq = '{$pseq}'
and tp2_pseq = '{$pseq}'
and tp3_pseq = '{$pseq}'
and tp4_pseq = '{$pseq}'";

$data = _MQ($query);

$pquery = "select * from tbl_partner where tp_seq = '{$pseq}'";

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
				<h2>견적서 상세 보기</h2>

				<div class="right-wrapper pull-right">
					<ol class="breadcrumbs">
						<li>
							<a href="/cdxmanage/">
								<i class="fa fa-home"></i>
							</a>
						</li>
						<li><span>견적 관리</span></li>
						<li><span>견적서 상세 보기</span></li>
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
						<h2 class="panel-title" style="font-size:24px;">견적서 상세 정보</h2>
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
									<h4 class="title">견적일자</h4>
								</th>
								<td class="col-sm-10" style="padding:10px;">
									<h2><?= date('Y년 m월 d일', strtotime($data['tp1_creatdate'])); ?></h2>
								</td>
							</tr>

							<tr>
								<th class="col-sm-2">
									<h4 class="title">견적 금액</h4>
								</th>
								<td class="col-sm-10" style="padding:10px;">
									<h2><?= number_format(
											$data["tp2_hardware_amount"] +
												$data["tp2_manipulator_amount"] +
												$data["tp3_software_amount"] +
												$data["tp3_content_amount"] +
												$data["tp4_install_amount"] +
												$data["tp4_etc_amount"]

										) ?>원</h2>
								</td>
							</tr>

							<tr>
							<tr>
								<th class="col-sm-2">
									<h4>하드웨어</h4>
								</th>
								<td style="padding:10px;">
									<h3><?= number_format($data["tp2_hardware_amount"]) ?>원</h3>
									<ul class="data-list">
										<li>
											<span class="type">디스플레이 SET</span>
											<span class="price"><?= number_format($data["tp2_display_amount"]) ?>원</span>
										</li>
										<li>
											<span class="type">미디어 플레이어</span>
											<span class="price"><?= number_format($data["tp2_media_amount"]) ?>원</span>
										</li>
										<li>
											<span class="type">기타</span>
											<span class="price"><?= number_format($data["tp2_hetc_amount"]) ?>원</span>
										</li>
									</ul>
								</td>
							</tr>
							<tr>
								<th class="col-sm-2">
									<h4>기구부</h4>
								</th>
								<td style="padding:10px;">
									<h3><?= number_format($data["tp2_manipulator_amount"]) ?>원</h3>
									<ul class="data-list">
										<li>
											<span class="type">스탠드</span>
											<span class="price"><?= number_format($data["tp2_stand_amount"]) ?>원</span>
										</li>
										<li>
											<span class="type">브라켓</span>
											<span class="price"><?= number_format($data["tp2_bracket_amount"]) ?>원</span>
										</li>
										<li>
											<span class="type">기타</span>
											<span class="price"><?= number_format($data["tp2_betc_amount"]) ?>원</span>
										</li>
									</ul>
								</td>
							</tr>
							<tr>
								<th>
									<h4>소프트웨어</h4>​
								</th>
								<td style="padding:10px;">
									<h3><?= number_format($data["tp3_software_amount"]) ?>원</h3>

									<ul class="data-list">
										<li>
											<span class="type">콘텐츠 관리 프로그램</span>
											<span class="price"><?= number_format($data["tp3_cmanagement_amount"]) ?>원</span>
										</li>
										<li>
											<span class="type">기타</span>
											<span class="price"><?= number_format($data["tp3_setc_amount"]) ?>원</span>
										</li>
									</ul>
								</td>
							</tr>

							<tr>
								<th>
									<h4>콘텐츠</h4>
								</th>
								<td style="padding:10px;">
									<h3><?= number_format($data["tp3_content_amount"]) ?>원</h3>
									<ul class="data-list">
										<li>
											<span class="type">사진/이미지/영상</span>
											<span class="price"><?= number_format($data["tp3_photo_amount"]) ?>원</span>
										</li>
										<li>
											<span class="type">기타</span>
											<span class="price"><?= number_format($data["tp3_cetc_amount"]) ?>원</span>
										</li>
									</ul>
								</td>
							</tr>
							<tr>
								<th>
									<h4 class="title">설치</h4>
								</th>
								<td style="padding:10px;">
									<h3><?= number_format($data["tp4_install_amount"]) ?>원</h3>
									<ul class="data-list">
									<li>
										<span class="type">공사비</span>
										<span class="price"><?= number_format($data["tp4_construction_amount"]) ?>원</span>
									</li>
									<li>
										<span class="type">운송비</span>
										<span class="price"><?= number_format($data["tp4_transport_amount"]) ?>원</span>
									</li>
									<li>
										<span class="type">기타</span>
										<span class="price"><?= number_format($data["tp4_ietc_amount"]) ?>원</span>
									</li>
								</ul>
								</td>
								
								
							</tr>

							<tr>
								<th>
									<h4 class="title">기타</h4>
								</th>
								<td style="padding:10px;">
									<h3><?= number_format($data["tp4_etc_amount"]) ?>원</h3>

									<ul>

										<li>
											<span class="type"><?= $data["tp4_eetc_name"] ?></span>
											<span class="price"><?= number_format($data["tp4_eetc_amount"]) ?>원</span>
										</li>
									</ul>
								</td>
							</tr>


							<tr>
								<th>
									<h4 class="title">시공 일정(TTL)</h4>
								</th>
								<td style="padding:10px;">
									<h3><?= $data["tp1_TTL"] ?>일</h3>

									<div class="data-list-area sub">
										<dl>
											<dt>설계</dt>
											<dd><?= $data["tp1_construction_design"] ?>일</dd>
										</dl>
										<dl>
											<dt>제작</dt>
											<dd><?= $data["tp1_construction_production"] ?>일</dd>
										</dl>
										<dl>
											<dt>설치</dt>
											<dd><?= $data["tp1_construction_install"] ?>일</dd>
										</dl>
									</div>
								</td>
							</tr>
							<tr>
								<th>
									<h4 class="title">실사 견적</h4>
								</th>
								<td style="padding:10px;">
									<div>
										<dl>
											<dt>가능 여부</dt>
											<dd><?= $data["tp1_real_whether"] == 'Y' ? 'YES' : 'NO' ?></dd>
										</dl>
										<dl>
											<dt>가능 일정</dt>
											<dd><?= $data["tp1_real_whether"] == 'Y' ? date('Y년 m월 d일', strtotime($data['tp1_regdate'])) : '-' ?></dd>
										</dl>
									</div>
								</td>
							</tr>
                            <? if(!empty($data['tp1_thumbnail'])){?>
                            <tr>
								<th>
									<h4 class="title">썸네일</h4>
								</th>
								<td style="padding:10px;">
									<div>
                                        <button onclick="location.href='/collab/file_down?file=<?=$data['tp1_thumbnail']?>&file_name=견적썸네일'" class="btn medium btn-primary">썸네일 다운로드</button>
									</div>
								</td>
							</tr>
                            <?}?>
							<tr>
								<th>
									<h4 class="title">보증 </h4>
								</th>
								<td>
									<div class="data-list-area sub">
										<dl>
											<dt>보증 가능 기간</dt>
											<dd><?= $data['tp1_warranty'] ?>개월</dd>
										</dl>
									</div>

                                    <div class="data-list-wrap">
                                        <div class="data-list-title">
                                            <h4 class="title">기타 요구사항에 대한 의견</h4>
                                        </div>
                                        <div class="data-list-area">
                                            <textarea id="inp_etc_text" maxlength=500 placeholder="&#13;&#10;500자 이내로 입력해주세요&#13;&#10;* 개인정보 (연락처,메일주소,휴대폰번호)는 입력하지 말아주세요."style=" width: 100%;" rows="10" ><?=$data['tp1_opinion']?></textarea>
                                            <button type="button" id='btn_etc_save' style="float: right" class="btn btn-success">수정하기</button>
                                        </div>
                                    </div>
                                    <div class="btn-wrap">
                                        <?if (!empty($data['tp1_draft'])){?>
                                        <button onclick="location.href='/collab/file_down?file=<?=$data['tp1_draft']?>'" class="btn medium btn-primary">상세 시안 다운로드</button>
                                        <?}else{?>
                                        <button class="btn medium light" disabled>상세 시안 다운로드</button>
                                        <!-- [D]: 버튼 비활성화일 경우 dark -> light 클래스 변경 -->
                                        <?}?>
                                    </div>
                                </td>
                            </tr>

					</table>
			</div>
		</section>
	</div>



	<script>
        // textarea 줄바꿈 제한
        $('#inp_etc_text').keydown(function(){
            var rows = $('#inp_etc_text').val().split('\n').length;
            var maxRows = 8;
            if( rows > maxRows){
                modifiedText = $('#inp_etc_text').val().split("\n").slice(0, maxRows);
                $('#inp_etc_text').val(modifiedText.join("\n"));
            }
        });
		let $page = "<?= $page ?>";
		let $subquery = "<?= $subquery ?>";
        let seq = "<?=$seq?>";
        let pseq = "<?=$pseq?>";

        $('#btn_etc_save').click(function(){
            text = $('#inp_etc_text').val();
            $.ajax({
                url: '/cdxmanage/proc/proc_etc_text',
                data: {'seq':seq,text:text,'type':3,pseq:pseq},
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