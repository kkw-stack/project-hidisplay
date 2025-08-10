<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if (!admin_auth_check($config['site_auth']['quotation_v2'], $_SESSION['admin_info']['mm_auth_num'], $_SESSION['admin_info']['mm_id'])) {
	page_back('접근 권한이 없습니다.');
	exit;
}
foreach ($_REQUEST as $key => $value) {
	${$key} = $value;
}



$query = "select * from  tbl_quotation_request as A 
                left join tbl_quotation_request_step1 as B on A.tq_seq = B.ts1_tqseq 
				join tbl_partner as C on A.tq_pseq=C.tp_seq
				join tbl_member as E on A.tq_mseq=E.tm_seq
				where tq_seq=?";
$ps = pdo_query($db, $query, array($seq));
$data = $ps->fetch(PDO::FETCH_ASSOC);

if(empty($data)){
    page_back('잘못된 접근입니다.');
}

function filter_date($date)
{
	return substr($date, 0, 4) . "년 " . substr($date, 5, 2) . "월 " . substr($date, 8, 2) . "일";
}

$tq_sel_pseq = $data['tq_sel_pseq'];

if (!empty($tq_sel_pseq)) {
	$query = "select * from tbl_partner where tp_seq in ({$data['tq_sel_pseq']})";
	$sel_list = _MQ_assoc($query);
}

if(!empty($data['tq_pfseq'])) {
    $query = "select * , tpf.tp_seq as tpf_seq , tp.tp_seq as part_seq , tpf.tp_thumbnail as tpf_thumbnail from tbl_portfolio tpf join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq   where tpf.tp_seq = '{$data['tq_pfseq']}' ";
    $po_data = _MQ($query);
}

$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='견적 상세조회 || 조회견적 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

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
						<h2 class="panel-title" style="font-size:24px;margin-top:15px;">
                            <?if($data['tq_status']=='Y'){?>
                                <?=$config['tq_step_c'][$data['tq_step']]?>
                            <?}else{?>
                                견적취소
                            <?}?>
						</h2>
						<div class="panel-actions">
							<button class="btn btn-go-list btn-default"><i class="fas fa fa-list"></i> 목록으로</button>
							<a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
						</div>
					</div>
                    <div class="panel-body">
                        <h4>실치 사례 </h4>
                        <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">타이틀</th>
                                <td class="col-sm-4" style="text-align: center !important;cursor: pointer" onclick="location.href='/cdxmanage/portfolio_view?seq=<?=$po_data['tpf_seq']?>'"><?=$po_data['tp_title']?></td>
                                <th class="col-sm-2" style="text-align: center !important;">업종</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$config['tp_business'][$po_data['tp_business']]?></td>
                            </tr>
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">기술</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$config['tp_skill'][$po_data['tp_skill']]?></td>
                                <th class="col-sm-2" style="text-align: center !important;">고객사</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$po_data['tp_client']?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="panel-body">
                        <h4>견적 요청 정보</h4>
                        <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">

                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">이름</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$data['tq_cl_name']?></td>
                                <th class="col-sm-2" style="text-align: center !important;">이메일</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$enc->decrypt($data['tq_cl_email'])?></td>
                            </tr>
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">휴대폰번호</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$enc->decrypt($data['tq_cl_phone'])?></td>
                                <th class="col-sm-2" style="text-align: center !important;">문의업종</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$data['tq_type']?></td>
                            </tr>
                            <?if($data['tq_request_type']==1){?>
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">기업명</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$data['tq_ptn_cname']?></td>
                                <th class="col-sm-2" style="text-align: center !important;">사업자 등록번호</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$data['tq_ptn_business_number']?></td>
                            </tr>
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">업종</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$data['tq_ptn_type1']?></td>
                                <th class="col-sm-2" style="text-align: center !important;">대표자명</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$data['tq_ptn_name']?></td>
                            </tr>
                            <?}else{?>
                                <tr>
                                    <th class="col-sm-2" style="text-align: center !important;">기업정보</th>
                                    <td class="col-sm-4"  colspan="6" style="text-align: center !important; color: blue">개인</td>
                                </tr>
                            <?}?>
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">예산</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$data['tq_price']?>만원</td>
                                <th class="col-sm-2" style="text-align: center !important;">설치주소</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$data['tq_address']?> <?if(!empty($data['tq_address_sub'])){?>/ <?=$data['tq_address_sub']?><?}?></td>
                            </tr>
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">형태</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?if($data['tq_order_type']==1){?>구매<?}else{?>렌탈<?}?></td>
                                <th class="col-sm-2" style="text-align: center !important;">견적 희망</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=substr($data['tq_cl_date'],0,10)?></td>
                            </tr>
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">설치 희망</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=substr($data['tq_date'],0,10)?></td>
                                <th class="col-sm-2" style="text-align: center !important;">요청일시</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=substr($data['tq_regdate'],0,10)?></td>
                            </tr>
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">추가문서</th>
                                <td class="col-sm-4" style="text-align: center !important;">
                                    <? if (!empty($data['tq_file1'])) { ?>
                                        <button onclick="location.href='/collab/file_down?file=<?= $data['tq_file1'] ?>'" class="btn medium btn-primary">추가문서 다운로드</button>
                                    <? } else { ?>
                                        <button class="btn medium light" disabled>추가문서 다운로드</button>
                                    <? } ?>
                                </td>

                                <th class="col-sm-2" style="text-align: center !important;">추가문서</th>
                                <td class="col-sm-4" style="text-align: center !important;">
                                    <? if (!empty($data['tq_file2'])) { ?>
                                        <button onclick="location.href='/collab/file_down?file=<?= $data['tq_file2'] ?>'" class="btn medium btn-primary">추가문서 다운로드</button>
                                    <? } else { ?>
                                        <button class="btn medium light" disabled>추가문서 다운로드</button>
                                    <? } ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-sm-6" colspan="4" style="text-align:left !important;padding-left:30px;">
                                    <textarea maxlength=500  id="inp_etc_text" style=" width: 100%;" rows="10" ><?=$data['tq_content'] ?></textarea>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <?if($data['tq_step']>1){?>
                    <div class="panel-body">
                        <h4>견적 회신 정보</h4>
                        <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">파트너</th>
                                <td class="col-sm-4" style="text-align: center !important;cursor: pointer" onclick="location.href='/cdxmanage/partner_view?seq=<?=$po_data['part_seq']?>'"><?=$data['tp_name']?></td>
                                <th class="col-sm-2" style="text-align: center !important;">로고</th>
                                <td class="col-sm-4" style="text-align: center !important;"><img width="50px;" src="<?=$data['tp_logo']?>"></td>
                            </tr>
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">견적일시</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=substr($data['ts1_regdate'],0,10)?></td>
                                <th class="col-sm-2" style="text-align: center !important;">총 견적 금액</th>
                                <td class="col-sm-4" style="text-align: center !important;"><?=$data['ts1_price']?></td>
                            </tr>
                            <tr>
                                <th class="col-sm-2" style="text-align: center !important;">부가세</th>
                                <td class="col-sm-4" style="text-align: center !important;">부가세 <?=$data['ts1_type']?'포함':'별도';?></td>
                                <th class="col-sm-2" style="text-align: center !important;">추가문서</th>
                                <td class="col-sm-4" style="text-align: center !important;">
                                    <? if (!empty($data['ts1_file'])) { ?>
                                        <button onclick="location.href='/collab/file_down?file=<?= $data['ts1_file'] ?>'" class="btn medium btn-primary">추가문서 다운로드</button>
                                    <? } else { ?>
                                        <button class="btn medium light" disabled>추가문서 다운로드</button>
                                    <? } ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-sm-6" colspan="4" style="text-align:left !important;padding-left:30px;">
                                    <textarea maxlength=500  id="inp_etc_text" style=" width: 100%;" rows="10" ><?=$data['ts1_content'] ?></textarea>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <?}?>
				</section>
			</div>

			<script>
				let $page = "<?= $page ?>";
				let $subquery = "<?= $subquery ?>";
                let seq = "<?=$seq?>";
                // textarea 줄바꿈 제한

				$('.btn-go-list').click(function() {
					location.href = "/cdxmanage/quotation_v2?page=" + $page + $subquery;
				});
			</script>

			<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>