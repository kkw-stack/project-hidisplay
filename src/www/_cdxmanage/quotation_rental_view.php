<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if (!admin_auth_check($config['site_auth']['partner'], $_SESSION['admin_info']['mm_auth_num'], $_SESSION['admin_info']['mm_id'])) {
	page_back('접근 권한이 없습니다.');
	exit;
}
foreach ($_REQUEST as $key => $value) {
	${$key} = $value;
}

@$tq_seq = $_REQUEST['seq'];
@$pseq = $_REQUEST['pseq'];


$query = "select * from tbl_real_rental 
where trr_tqseq = {$tq_seq} 
and trr_partner_seq = '{$pseq}'";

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
				<h2>렌탈 견적 (파트너로그인)</h2>

				<div class="right-wrapper pull-right">
					<ol class="breadcrumbs">
						<li>
							<a href="/cdxmanage/">
								<i class="fa fa-home"></i>
							</a>
						</li>
						<li><span>견적 관리</span></li>
						<li><span>렌탈 견적 (파트너로그인)</span></li>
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
						<h2 class="panel-title" style="font-size:24px;">렌탈 견적 (파트너로그인)</h2>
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
									<h2><?= date('Y년 m월 d일', strtotime($data['regdate'])); ?></h2>
								</td>
							</tr>


							<tr>

							<tr>
								<th class="col-sm-2">
									<h4>견적금액</h4>
								</th>
								<td style="padding:10px;">
									<h3><?= number_format($data['trr_amount'] * $data['trr_cnt'] + $data['trr_recall_amount']) ?>원</h3>
									<ul class="data-list">
										<li>
											<span class="type">대당 금액</span>
											<span class="price">: <?= number_format($data["trr_amount"]) ?>원</span>
										</li>
										<li>
											<span class="type">대여 기간</span>
											<span class="price">: <?= $data["trr_period"] ?>일</span>
										</li>
										<li>
											<span class="type">수량</span>
											<span class="price">: <?= number_format($data["trr_cnt"]) ?>대</span>
										</li>
										<li>
											<span class="type">설치/회수</span>
											<span class="price">: <?= number_format($data["trr_recall_amount"]) ?>원</span>
										</li>
									</ul>
								</td>
							</tr>

							<tr>
								<th class="col-sm-2">
									<h4 class="title">지불 조건 여부</h4>
								</th>
								<td class="col-sm-10" style="padding:10px;">
									<h2><?= $config['payment'][$data['trr_payment']] ?></h2>
								</td>
							</tr>

							<tr>
								<th class="col-sm-2">
									<h4>기간</h4>
								</th>
								<td style="padding:10px;">
									<ul class="data-list">
										<li>
											<span class="type">렌탈</span>
											<span class="price">: <?= substr($data["trr_s_rental"], 0, 10) ?>~<?= substr($data["trr_e_rental"], 0, 10) ?></span>
										</li>
										<li>
											<span class="type">설치</span>
											<span class="price">: <?= $data["trr_install"] ?>일</span>
										</li>
										<li>
											<span class="type">회수</span>
											<span class="price">: <?= $data["trr_recall"] ?>일</span>
										</li>

									</ul>
								</td>
							</tr>


							<tr>
								<th class="col-sm-2">
									<h4 class="title">설치 후 문제 발생 시</h4>
								</th>
								<td class="col-sm-10" style="padding:10px;">
									<h2><?= $config['whether'][$data['trr_support']] ?></h2>
								</td>
							</tr>



							<tr>
								<th class="col-sm-2">
									<h4>상품 정보</h4>
								</th>
								<td style="padding:10px;">
									<ul class="data-list">
										<li>
											<span class="type">상품 유형</span>
											<span class="price">: <?= $config['rental_product_type'][$data['trr_product_type']] ?></span>
										</li>
										<li>
											<span class="type">상품 비율</span>
											<span class="price">: <?= $config['product_ratio'][$data['trr_product_ratio']] ?></span>
										</li>

										<li>
											<span class="type">디스플레이 Size/해상도</span>
											<span class="price">: <?= $data['trr_display_size'] ?>/<?= $config['display_resolution'][$data['trr_display_resolution']] ?></span>
										</li>
										<li>
											<span class="type">디스플레이 Touch 유무</span>
											<span class="price">: <?= $config['whether'][$data['trr_touch_presence']] ?></span>
										</li>
										<li>
											<span class="type">디스플레이 보호유리</span>
											<span class="price">: <?= $config['whether'][$data['trr_protective_glass']] ?></span>
										</li>
										<li>
											<span class="type">소프트웨어 OS</span>
											<span class="price">: <?= $data['trr_os'] ?></span>
										</li>
										<li>
											<span class="type">소프트웨어 CMS</span>
											<span class="price">: <?= $config['whether'][$data['trr_cms']] ?></span>
										</li>
										<li>
											<span class="type">컨텐츠</span>
											<span class="price">: <?= $config['whether'][$data['trr_content']] ?></span>
										</li>
										<li>
											<span class="type">소비전력</span>
											<span class="price">: <?= $data["trr_power_consumption"] ?>Kw/h</span>
										</li>
										<li>
											<span class="type">무게</span>
											<span class="price">: <?= $data["trr_weight"] ?>kg</span>
										</li>
										<li>
											<span class="type">외관(HxVxD, mm)</span>
											<span class="price">: <?= $data["trr_appearance"] ?></span>
										</li>
										<li>
											<span class="type">입력 단자 USB</span>
											<span class="price">: <?= $data["trr_usb"] ?>개</span>
										</li>
										<li>
											<span class="type">입력 단자 HDMI</span>
											<span class="price">: <?= $data["trr_hdmi"] ?>개</span>
										</li>
										<li>
											<span class="type">입력 단자 DP</span>
											<span class="price">: <?= $data["trr_dp"] ?>개</span>
										</li>
										<li>
											<span class="type">입력 단자 VGA</span>
											<span class="price">: <?= $data["trr_vga"] ?>개</span>
										</li>
										<li>
											<span class="type">스피커</span>
											<span class="price">: <?= $config['whether'][$data['trr_speaker']] ?></span>
										</li>
										<li>
											<span class="type">리모컨</span>
											<span class="price">: <?= $config['whether'][$data['trr_remote_control']] ?></span>
										</li>

									</ul>
								</td>
							</tr>

							<tr>
								<th class="col-sm-2">
									<h4 class="title">제품 이미지</h4>
								</th>
								<td class="col-sm-10" style="padding:10px;">
									<img src="<?= $data['trr_thumbnail'] ?>" alt="">
								</td>
							</tr>

							<tr>
								<th class="col-sm-2">
									<h4 class="title">상세 시안</h4>
								</th>
								<td class="col-sm-10" style="padding:10px;">

									<div class="btn-wrap">
										<? if (!empty($data['trr_draft'])) { ?>
											<button onclick="location.href='/collab/file_down?file=<?= $data['trr_draft'] ?>'" class="btn medium btn-primary">상세 시안 다운로드</button>
										<? } else { ?>
											<button class="btn medium light" disabled>상세 시안 다운로드</button>
											<!-- [D]: 버튼 비활성화일 경우 dark -> light 클래스 변경 -->
										<? } ?>
									</div>
								</td>
							</tr>

                            <tr>
                                <th>
                                    <h4 class="title">기타 요구사항에 대한 의견 </h4>
                                </th>
                                <td>
                                    <div class="data-list-wrap">
                                        <div class="data-list-area">
                                            <textarea id="inp_etc_text" maxlength=500 placeholder="&#13;&#10;500자 이내로 입력해주세요&#13;&#10;* 개인정보 (연락처,메일주소,휴대폰번호)는 입력하지 말아주세요." style=" width: 100%;" rows="10" ><?=$data['trr_opinion']?></textarea>
                                            <button type="button" id='btn_etc_save' style="float: right" class="btn btn-success">수정하기</button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
					</div>
					</table>
                </section>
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
                data: {'seq':seq,text:text,'type':4,pseq:pseq},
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