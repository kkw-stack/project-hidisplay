<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['partner'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

// @$tm_seq = $_SESSION['tm_seq'];
// @$p_seq = $_REQUEST['p_seq'];
// $tq_seq = $_REQUEST['tq_seq']?$_REQUEST['tq_seq']:$_SESSION['tq_seq'];


$tq_seq = $_REQUEST['seq'];


$query = "select * from tbl_rental_receipt trr 
join tbl_quotation_master tqm on trr.trr_tqseq=tqm.tq_seq 
join tbl_member tm on tqm.tq_mseq=tm.tm_seq where trr_tqseq = {$tq_seq};";
$data = _MQ($query);


$tq_sel_pseq = $data['tq_sel_pseq'];

if(!empty($tq_sel_pseq)){
    $query = "select * from tbl_partner where tp_seq in ({$data['tq_sel_pseq']})";
    $sel_list = _MQ_assoc($query);
}
?>

<style>
    table tr td.active {border: 3px solid #000; font-weight: bold; font-size: large;}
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
				<h2>렌탈 의뢰하기 (클라이언트 로그인)</h2>

				<div class="right-wrapper pull-right">
					<ol class="breadcrumbs">
						<li>
							<a href="/cdxmanage/">
								<i class="fa fa-home"></i>
							</a>
						</li>
							<li><span>렌탈 관리</span></li>
						<li><span>렌탈 의뢰하기 (클라이언트 로그인)</span></li>
					</ol>
				</div>
			</header>

			<div class="row ">
				<section class="panel col-sm-12">
                    <div class="panel-heading">
						<?//print_x($data);?>
						<h2 class="panel-title" style="font-size:24px;">견적 의뢰 정보</h2>
                        <h2 class="panel-title" style="font-size:24px;margin-top:15px;"> 
                           <?=$enc->decrypt($data['tm_name'])?>
                            <span style="font-size:16px;">
                                <?=$enc->decrypt($data['tm_email'])?>
                                &nbsp;&nbsp;
                                <? if($data['tm_site']=="1"){?>파라솔<?}?> 
                                <? if($data['tm_site']=="2"){?><img src="/@resource/images/common/log_kakako_large.png" style="width:20px;"> 카카오<?}?> 
                                <? if($data['tm_site']=="3"){?><img src="/@resource/images/common/log_naver_large.png" style="width:20px;"> 네이버<?}?> 
                                <? if($data['tm_site']=="4"){?>구글<?}?> 
                                <? if($data['tm_site']=="5"){?><img src="/@resource/images/common/log_facebook_large.png" style="width:20px;"> 페이스북<?}?> 
                            </span>
                        </h2>
					    <div class="panel-actions">
                            <button class="btn btn-go-list btn-default"><i class="fas fa fa-list"></i> 목록으로</button>
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
                        </div>
                    </div>
					 <div class="panel-body">
					 		<h4>상품 확인</h4>
							<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                   
								<tr>
									<th class="col-sm-2" style="text-align: center !important;">상품 유형</th>
									<td class="col-sm-4" style="text-align: center !important;"><?if($data['trr_product_type']=="1"){?>연결형<?}else{?>독립형<?}?></td>
									<th class="col-sm-2" style="text-align: center !important;">상품 비율</th>
									<td class="col-sm-4" style="text-align: center !important;"><?if($data['trr_product_ratio']=="1"){?>가로<?}else{?>세로<?}?></td>
								</tr>
								<tr>
									<th class="col-sm-2" style="text-align: center !important;">상품 수량</th>
									<td class="col-sm-4" style="text-align: center !important;"><?=$data['trr_cnt']?></td>
									<th class="col-sm-2" style="text-align: center !important;">터치 유무</th>
									<td class="col-sm-4" style="text-align: center !important;"><?if($data['trr_touch_presence']=="1"){?>유<?}else{?>무<?}?></td>
								</tr>
							</table>
							
							<h4 style="margin-top:30px; ">제출 신청</h4>
							<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed;">
								<tr>
									<th class="col-sm-2" style="text-align: center !important;">렌탈 기간</th>
									<td class="col-sm-4" style="text-align: center !important;"><?=substr($data['trr_s_rental'],0,10)?>~<?=substr($data['trr_e_rental'],0,10)?></td>
									<th class="col-sm-2" style="text-align: center !important;">설치 지역 주소</th>
									<td class="col-sm-4" style="text-align: center !important;"><?=$enc->decrypt($data['trr_location'])." ".$enc->decrypt($data['trr_location_detail'])?></td>

								</tr>
							</table>

							<h4 style="margin-top:30px; ">파트너 업체</h4>
							<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed;">
                                <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed;">
                                </table>
								<tr>
									<th class="col-sm-2" style="text-align: center !important;">참여 했으면 하는 업체</th>
									<td class="col-sm-4" style="text-align: center !important;">
									<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed;">
                                  <?foreach($sel_list as $key => $val){?>
                                    <tr>
                                        <td class="col-sm-12" style="text-align: center !important;"><?=$val['tp_name']?></td>
                                    </tr>
                                  <?}?>
                                    </table>
                                    </td>
                                    <th class="col-sm-2" style="text-align: center !important;">기타 요구 사항</th>
									<td class="col-sm-4" style="text-align: center !important;">
                                        <textarea id="inp_etc_text" style=" width: 100%;" rows="10" maxlength=500 placeholder="&#13;&#10;500자 이내로 입력해주세요&#13;&#10;* 개인정보 (연락처,메일주소,휴대폰번호)는 입력하지 말아주세요."><?=$data['trr_opinion']?></textarea>
                                        <button type="button" id='btn_etc_save' style="float: right" class="btn btn-success">수정하기</button>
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
        
    let $page = "<?=$page?>";
    let $subquery = "<?=$subquery?>";
    let seq = "<?=$seq?>";

    $('#btn_etc_save').click(function(){
        text = $('#inp_etc_text').val();
        $.ajax({
            url: '/cdxmanage/proc/proc_etc_text',
            data: {'seq':seq,text:text,'type':2},
            type: 'post',
            dataType: 'json',
            success: function(data) {
                alert(data.msg);
                location.reload();
            }
        });
    })
    $('.btn-go-list').click(function(){
        location.href="/cdxmanage/quotation?page="+$page+$subquery;
    });

</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>