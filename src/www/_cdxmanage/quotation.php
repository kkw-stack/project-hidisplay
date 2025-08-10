<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';

if(!admin_auth_check($config['site_auth']['quotation'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$where_query = ' where 1 = 1 and tq_step <> 0 ' ;
if(!empty($tm_name)){
    $where_query .= " and tm_name like '%{$tm_name}%' ";
}
$rows = 10;
if(empty($page)){
    $page=1;
}
$query ="select count(*) as cnt from tbl_quotation_master tqm join tbl_member tm on tqm.tq_mseq = tm_seq {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select * from tbl_quotation_master tqm join tbl_member tm on tqm.tq_mseq = tm_seq {$where_query} order by tq_regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);


$mem_arr=array();
for($i=0;$i<sizeof($list);$i++){
	array_push($mem_arr,$list[$i]['tq_seq']);
}
$mem_arr_txt = implode(",",$mem_arr);
	$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='견적정보 조회 || 조회견적 : ".$mem_arr_txt ." ',
					ml_act_ip=?,
					ml_act_date=now()";
	@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));




$subquery = "&tm_name=".$tm_name;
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

    .modal p{text-align: center}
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
                <h2> 📋 견적 관리</h2>
                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>
                        <li><span>견적 관리</span></li>
                    </ol>
                </div>
            </header>
		<!-- start: page -->
		    <div class="row ">
                <section class="panel panel-featured col-md-12 " style="border:none;">
                    <header class="panel-heading" >
                        <div class="panel-actions">
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
                        </div>
                        <h2 class="panel-title">검색</h2>
                    </header>
                    <div class="panel-body  col-md-12 " style="display: block;">
                            <form class="form-horizontal" id="form_proccess" action="<?= $_SERVER['PHP_SELF']?>" method="get">
                                <input type="hidden" name="page" value="<?=$page?>">
                            <div class="form-group col-md-12">
                                <label class="col-md-1 control-label " style="line-height: 30px;">제목</label>
                                <div class="col-md-3">
                                    <div class="input-daterange input-group col-md-12"  >
                                        <input type="text"  class="form-control mb-md" name="tm_name" value="<?=$tm_name?>">
                                    </div>
                                </div>
                                <div class="col-md-3" >
                                <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i> </button>
                                <button  type='button' class="btn" onclick="location.href='quotation'">검색 초기화 <i class="fa fa-refresh"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>
			</div>
		    <div class="row">
				<section class="panel">
							<div class="panel-heading">
								검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?=$data['cnt']?></span> 건
							</div>
							<div class="panel-body">
								<table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                                    <thead>
										<tr>
											<th style="text-align: center !important;width:50px;"></th>
											<th class="col-sm-2" style="text-align: center !important;">닉네임</th>
                                            <th class="col-sm-2" style="text-align: center !important;">타입</th>
											<th class="col-sm-3" style="text-align: center !important;">이메일</th>
											<th class="col-sm-2" style="text-align: center !important;">연락처</th>
                                            <th class="col-sm-2" style="text-align: center !important;">견적제출</th>
                                            <th class="col-sm-2" style="text-align: center !important;">입찰마감일정</th>
											<th class="col-sm-2" style="text-align: center !important;">진행상태</th>
											<th class="col-sm-5" style="text-align: center !important;">관리</th>
                                            <th class="col-sm-1" style="text-align: center !important;">고객상태</th>
											<th class="col-sm-1" style="text-align: center !important;">취소</th>
                                        </tr>
                                    </thead>
										<tbody>
                                        <?if(!empty($list)){?>
                                            <?foreach ($list as $val){?>
                                                <tr>
                                                    <td style="text-align: center !important;width:50px;"><?=$numbering--?></td>
                                                    <td class="center" ><?=$val['tm_name']?></td>
                                                    <td class="center" ><?=$config['quotation_type'][$val['tq_type']]?></td>
													<td class="center" ><?=$enc->decrypt($val['tm_email'])?></td>
													<td class="center" ><?=$enc->decrypt($val['tm_phone'])?></td>
                                                    <td class="center" ><?=substr($val['tq_regdate'],0,16)?></td>
                                                    <td class="center" >
                                                        <?if($val['tq_type']==1){?>
                                                            <?
                                                            $query = "SELECT * FROM tbl_receipt_step2 WHERE tr2_tqseq=?";
                                                            $ps5 = pdo_query($db, $query, array($val['tq_seq']));
                                                            $dead_date = $ps5->fetch(PDO::FETCH_ASSOC);
                                                            echo substr($dead_date['tr2_deaddate'],0,10);
                                                            ?>
                                                        <?}else{?>
                                                           -
                                                        <?}?>
                                                    </td>
                                                    <td class="center" >
                                                        <?if($val['tq_type']==1){?>
                                                            <?if($val['tq_cancel_yn']!='N'){?>
                                                                <?if($val['tq_step']==7){?>
                                                                    완료
                                                                    <?}else{?>
                                                                    <select class="tq_step" data-seq="<?=$val['tq_seq']?>">
                                                                        <option <?if($val['tq_step']==1){?>selected<?}?> value="1">1.견적제출</option>
                                                                        <option <?if($val['tq_step']==2){?>selected<?}?> value="2">2.견적</option>
                                                                        <option <?if($val['tq_step']==3){?>selected<?}?> value="3">3.실사요청</option>
                                                                        <option <?if($val['tq_step']==4){?>selected<?}?> value="4">4.실사</option>
                                                                        <option <?if($val['tq_step']==5){?>selected<?}?> value="5">5.계약요청</option>
                                                                        <option <?if($val['tq_step']==6){?>selected<?}?> value="6">6.계약</option>
                                                                        <option <?if($val['tq_step']==7){?>selected<?}?> value="7">7.완료</option>
                                                                        <!-- <option <?if($val['tq_step']==8){?>selected<?}?> value="8">8.취소</option> -->
                                                                    </select>
                                                                    <?}?>
                                                            <?}else{?>
                                                                취소
                                                            <?}?>
                                                        <?}else{?>
                                                            <?if($val['tq_cancel_yn']!='N'){?>
                                                                <?if($val['tq_step']==7){?>
                                                                    완료
                                                                <?}else{?>
                                                                <select class="tq_step" data-seq="<?=$val['tq_seq']?>">
                                                                    <option <?if($val['tq_step']==1){?>selected<?}?> value="1">1.견적제출</option>
                                                                    <option <?if($val['tq_step']==2){?>selected<?}?> value="2">2.견적</option>
                                                                    <option <?if($val['tq_step']==5){?>selected<?}?> value="5">3.계약요청</option>
                                                                    <option <?if($val['tq_step']==6){?>selected<?}?> value="6">4.계약</option>
                                                                    <option <?if($val['tq_step']==7){?>selected<?}?> value="7">5.완료</option>
                                                                    <!-- <option <?if($val['tq_step']==8){?>selected<?}?> value="8">8.취소</option> -->
                                                                </select>
                                                                <?}?>
                                                            <?}else{?>
                                                                취소
                                                            <?}?>
                                                        <?}?>
                                                    </td>
                                                    <td  class="left" style="padding:10px;">
                                                        <?if($val['tq_type']==1){?>
                                                        <?if($val['tq_step']>=1){?>
                                                            <button type="button" class="btn btn-xs btn-default btn-view-step1" seq=<?=$val['tq_seq']?>> <strong>1</strong>. 견적의뢰서 상세보기</button><br><br>
													   <?}?>
														<?if($val['tq_step']>=2){
														/******************/
														/*업체별 견적 상세  보기*/
														/******************/
                                                            $tq_quotation_pseq = $val['tq_quotation_pseq'];
                                                            if(!empty($tq_quotation_pseq)){
                                                                echo "2. 견적 : ";
                                                                $tq_quotation_pseq_arr = explode(",",$tq_quotation_pseq);
                                                                for($j=0;$j<sizeof($tq_quotation_pseq_arr);$j++){
                                                                    $query="SELECT tp_name FROM tbl_partner WHERE tp_seq=?";
                                                                    $ps2 = pdo_query($db,$query,array($tq_quotation_pseq_arr[$j]));
                                                                    $data2 = $ps2->fetch(PDO::FETCH_ASSOC);
                                                                    //견적을 냈는지 안냈는지
                                                                    $query = "select * from tbl_quotation_step4 where tp4_tqseq = {$val['tq_seq']} and tp4_pseq = {$tq_quotation_pseq_arr[$j]}";
                                                                    $check_quotaion = _MQ($query);
                                                                    ?>
                                                                    <?if(!empty($check_quotaion)){?>
                                                                        <button type="button" class="btn btn-xs btn-primary btn-view-step2" seq=<?=$val['tq_seq']?> pseq="<?=$tq_quotation_pseq_arr[$j]?>"> <strong><?=$data2['tp_name']?></strong> 견적 상세보기</button>
                                                                    <?}else{?>
                                                                        <button type="button" class="btn btn-xs " seq=<?=$val['tq_seq']?> pseq="<?=$tq_quotation_pseq_arr[$j]?>"> <strong><?=$data2['tp_name']?></strong> 견적 상세보기</button>
                                                                    <?}?>
                                                                    <?
                                                                }
                                                            }
                                                                $tq_cancel_quotation_pseq = $val['tq_cancel_quotation_pseq'];
                                                            if(!empty($tq_quotation_pseq)) {
                                                                echo "<br>2. 견적 취소 : ";
                                                                $tq_cancel_quotation_pseq_arr = explode(",", $tq_cancel_quotation_pseq);
                                                                for ($j = 0; $j < sizeof($tq_cancel_quotation_pseq_arr); $j++) {
                                                                    $query = "SELECT tp_name FROM tbl_partner WHERE tp_seq=?";
                                                                    $ps2 = pdo_query($db, $query, array($tq_cancel_quotation_pseq_arr[$j]));
                                                                    $data2 = $ps2->fetch(PDO::FETCH_ASSOC);

                                                                    echo "   <button class='btn btn-xs'  >" . $data2['tp_name'] . "</button>";
                                                                }
                                                            }
														}?>

                                                        <?if($val['tq_step']>=3){
														/******************/
														/*    실사 선정 업체        */
														/******************/
                                                            $tq_reality_pseq= $val['tq_reality_pseq'];
                                                            if(!empty($tq_reality_pseq)){
																echo "<br></br> 3. 실사 요청 업체 : ";
																$tq_reality_pseq_arr = explode(",",$tq_reality_pseq);
																for($j=0;$j<sizeof($tq_reality_pseq_arr);$j++){
																	$query="SELECT tp_name FROM tbl_partner WHERE tp_seq=?";
																	$ps2 = pdo_query($db,$query,array($tq_reality_pseq_arr[$j]));
																	$data2 = $ps2->fetch(PDO::FETCH_ASSOC);

																	// 해당 업체&해당 견적건의 상세 견적서 확인
																	echo "  <button class='btn btn-xs'  >".$data2['tp_name']."</button>";
																}
															}
														}?>

														<?if($val['tq_step']>=4){
														/******************/
														/*실사 후 견적 상세  보기*/
														/******************/
															$tq_reality_pseq= $val['tq_reality_pseq'];

															if(!empty($tq_reality_pseq)){
																echo "<br></br> 4. 실사 후 견적 : ";
																$tq_reality_pseq_arr = explode(",",$tq_reality_pseq);
																for($j=0;$j<sizeof($tq_reality_pseq_arr);$j++){
																	$query="SELECT tp_name FROM tbl_partner WHERE tp_seq=?";
																	$ps2 = pdo_query($db,$query,array($tq_reality_pseq_arr[$j]));
																	$data2 = $ps2->fetch(PDO::FETCH_ASSOC);
                                                                    //견적을 냈는지 안냈는지
                                                                    $query = "select * from tbl_quotation_real_step4 where tpr4_tqseq = {$val['tq_seq']} and tpr4_pseq = {$tq_reality_pseq_arr[$j]}";
                                                                    $check_quotaion = _MQ($query);?>
                                                                    <?if(!empty($check_quotaion)){?>
                                                                        <button class='btn btn-primary  btn-view-step4 btn-xs'  seq="<?=$val['tq_seq']?>" pseq="<?=$tq_reality_pseq_arr[$j]?>" ><b><?=$data2['tp_name']?></b> 견적 보기</button>
                                                                    <?}else{?>
                                                                        <button class='btn btn-xs'  seq="<?=$val['tq_seq']?>" pseq="<?=$tq_reality_pseq_arr[$j]?>" ><b><?=$data2['tp_name']?></b> 견적 보기</button>
                                                                    <?}?>
																<?}
															}
                                                                    $tq_cancel_reality_pseq = $val['tq_cancel_reality_pseq'];
                                                                    if(!empty($tq_reality_pseq)) {
                                                                        echo "<br>4. 실사 취소 : ";
                                                                        $tq_cancel_reality_pseq_arr = explode(",", $tq_cancel_reality_pseq);
                                                                        for ($j = 0; $j < sizeof($tq_cancel_reality_pseq_arr); $j++) {
                                                                            $query = "SELECT tp_name FROM tbl_partner WHERE tp_seq=?";
                                                                            $ps2 = pdo_query($db, $query, array($tq_cancel_reality_pseq_arr[$j]));
                                                                            $data2 = $ps2->fetch(PDO::FETCH_ASSOC);

                                                                            echo "   <button class='btn btn-xs'  >" . $data2['tp_name'] . "</button>";
                                                                        }
                                                                    }
														?>
													   <?}?>
														<?if($val['tq_step']>=5){
															$query="SELECT tp_name FROM tbl_partner WHERE tp_seq=?";
															$ps3 = pdo_query($db,$query,array($val['tq_pseq']));
															$data3 = $ps3->fetch(PDO::FETCH_ASSOC);
															echo "<br><br>5. 계약 요청 업체 : ".$data3['tp_name'];
														}?>
														<?if($val['tq_step']>=6){
														/******************/
														/*   계약서 상세  보기     */
														/******************/
														?>
                                                                    <br><br>6. 계약 파트너 : <button type="button" class="btn btn-xs <?if($val['tq_pcomplete']=='Y'){?>btn-primary <?}?>" > <?=$data3['tp_name']?></button><br>
                                                                    6. 계약자  : <button type="button" class="btn btn-xs <?if($val['tq_mcomplete']=='Y'){?>btn-primary <?}?>"> <?=$val['tm_name']?></button><br>

                                                                    <br/> <button type="button" class="btn btn-xs btn-default btn-view-step6" data-type="1" seq=<?=$val['tq_seq']?>> <strong>6</strong>. 계약서 상세보기(갑)</button>
                                                             <button type="button" class="btn btn-xs btn-default btn-view-step6" data-type="2" seq=<?=$val['tq_seq']?>> <strong>6</strong>. 계약서 상세보기(을)</button>
													   <?}?>
                                                                <?if($val['tq_step']>=7){?>
                                                                    <br>  <br>계약 업체 : <?=$data3['tp_name']?><br>
                                                                <?}?>
                                                        <?}else{?>
                                                            <?if($val['tq_step']>=1){?>
                                                                <button type="button" class="btn btn-xs btn-default btn-rental-view-step1" seq=<?=$val['tq_seq']?>> <strong>1</strong>. 견적의뢰서 상세보기</button><br><br>
                                                            <?}?>
                                                            <?if($val['tq_step']>=2){
                                                                /******************/
                                                                /*업체별 견적 상세  보기*/
                                                                /******************/
                                                                $tq_quotation_pseq = $val['tq_quotation_pseq'];
                                                                if(!empty($tq_quotation_pseq)){
                                                                    echo "2. 견적 : ";
                                                                    $tq_quotation_pseq_arr = explode(",",$tq_quotation_pseq);
                                                                    for($j=0;$j<sizeof($tq_quotation_pseq_arr);$j++){
                                                                        $query="SELECT tp_name FROM tbl_partner WHERE tp_seq=?";
                                                                        $ps2 = pdo_query($db,$query,array($tq_quotation_pseq_arr[$j]));
                                                                        $data2 = $ps2->fetch(PDO::FETCH_ASSOC);
                                                                        $query = "select * from tbl_real_rental where trr_tqseq = {$val['tq_seq']} and trr_partner_seq = {$tq_quotation_pseq_arr[$j]}";
                                                                        $check_quotaion = _MQ($query);
                                                                        ?>
                                                                        <?if(!empty($check_quotaion)){?>
                                                                            <button type="button" class="btn btn-xs btn-primary btn-rental-view-step2" seq=<?=$val['tq_seq']?> pseq="<?=$tq_quotation_pseq_arr[$j]?>"> <strong><?=$data2['tp_name']?></strong> 견적 상세보기</button>
                                                                        <?}else{?>
                                                                            <button type="button" class="btn btn-xs " seq=<?=$val['tq_seq']?> pseq="<?=$tq_quotation_pseq_arr[$j]?>"> <strong><?=$data2['tp_name']?></strong> 견적 상세보기</button>
                                                                        <?}?>
                                                                        <?
                                                                    }
                                                                }
                                                                    $tq_cancel_quotation_pseq = $val['tq_cancel_quotation_pseq'];
                                                                    if(!empty($tq_quotation_pseq)) {
                                                                        echo "<br>2. 견적 취소 : ";
                                                                        $tq_cancel_quotation_pseq_arr = explode(",", $tq_cancel_quotation_pseq);
                                                                        for ($j = 0; $j < sizeof($tq_cancel_quotation_pseq_arr); $j++) {
                                                                            $query = "SELECT tp_name FROM tbl_partner WHERE tp_seq=?";
                                                                            $ps2 = pdo_query($db, $query, array($tq_cancel_quotation_pseq_arr[$j]));
                                                                            $data2 = $ps2->fetch(PDO::FETCH_ASSOC);

                                                                            echo "   <button class='btn btn-xs'  >" . $data2['tp_name'] . "</button>";
                                                                        }
                                                                    }
                                                            }?>
                                                            <?if($val['tq_step']>=5){
                                                                $query="SELECT tp_name FROM tbl_partner WHERE tp_seq=?";
                                                                $ps3 = pdo_query($db,$query,array($val['tq_pseq']));
                                                                $data3 = $ps3->fetch(PDO::FETCH_ASSOC);
                                                                echo "<br><br>3. 계약 요청 업체 : ".$data3['tp_name'];
                                                            }?>
                                                            <?if($val['tq_step']>=6){

                                                                /******************/
                                                                /*   계약서 상세  보기     */
                                                                /******************/
                                                                ?>
                                                                    <br><br>4. 계약 파트너 : <button type="button" class="btn btn-xs <?if($val['tq_pcomplete']=='Y'){?>btn-primary <?}?>" > <?=$data3['tp_name']?></button><br>
                                                                   4. 계약자  : <button type="button" class="btn btn-xs <?if($val['tq_mcomplete']=='Y'){?>btn-primary <?}?>"> <?=$val['tm_name']?></button><br>
                                                                <br/> <button type="button" class="btn btn-xs btn-default btn-rental-view-step6" data-type="1" seq=<?=$val['tq_seq']?>> <strong>4</strong>. 계약서 상세보기(갑)</button>
                                                                <button type="button" class="btn btn-xs btn-default btn-rental-view-step6" data-type="2" seq=<?=$val['tq_seq']?>> <strong>4</strong>. 계약서 상세보기(을)</button>
                                                            <?}?>
                                                                <?if($val['tq_step']>=7){?>
                                                                    <br><br>5. 계약 업체 : <?=$data3['tp_name']?><br>
                                                                <?}?>
                                                        <?}?>
                                                            <br>
															<button type="button" class="btn btn-xs btn-default btn-relation" data-seq=<?=$val['tq_seq']?>><i class="fas fa fa-edit"></i> 파트너 매칭</button>

													</td>
                                                    <td class="center">
                                                        <?if($val['tq_m_status']=='Y' && $val['tq_cancel_yn']=='Y'){?>
                                                            진행중
                                                        <?}else{?>
                                                            취소
                                                        <?}?>
                                                    </td>
													<td class="center">
                                                        <?if($val['tq_cancel_yn']=='Y'){?>
														    <button class="btn btn-danger btn-xs btn-cancle" seq='<?=$val['tq_seq']?>'>취소하기</button>
												        <?}else{?>
                                                            취소됨
                                                        <?}?>
													</td>
                                                </tr>
                                            <?}?>
                                        <?}else{?>
											<tr>
												<td colspan="11" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
											</tr>
                                        <?}?>
										</tbody>
								</table>
								<div class="col-sm-12 col-md-12">
									<div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
									    <?=get_page_html_for_admin($page, $total_rows, $rows,10,$subquery)?>
									</div>
								</div>
							</div>
			</section>
		</div>
            <div id="myModal" class="modal">

            </div>
</section>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
<script>

let $page = "<?=$page?>";
let $subquery = "<?=$subquery?>";

$('.tq_step').change(function(){
   seq =  $(this).data('seq');
   step =  $(this).val();
    if(confirm('스탭을 변경하시겠습니까?')) {
        $.ajax({
            url: '/cdxmanage/proc/proc_quotation_state',
            data: {seq: seq, step: step},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                alert(data.msg);
                if (data.code) {
                    $('#form_proccess').submit();
                }
            }
        })
    }
})
$('.btn-cancle').click(function(){
   let seq =  $(this).attr('seq');
   if(confirm('정말 취소하시겠습니까?')){
        $.ajax({
            url : '/cdxmanage/proc/delete_quotation',
            data : {seq:seq},
            type : 'post',
            dataType : 'json',
            success : function(data){
                alert(data.msg);
                if(data.code){
                    location.reload();
                }
            }
        })
    }
})
var modal = document.getElementById('myModal');
jQuery.viewImage({
  'target': '.onHonverImg'
});


$('.rental-1').click(function(){
	location.href = 'client_rental_view';
});

$('.rental-2').click(function(){
	location.href = 'quotation_rental_view';
});
$('.rental-3').click(function(){
	location.href = 'quotation_rental_contract';
});
$('.rental-4').click(function(){
	location.href = 'quotation_custom_contract';
});




$('.btn-view-step1').click(function(){
	//견적 의뢰 상세
	var seq = $(this).attr('seq');
	location.href = 'quotation_view_1?seq='+seq+'&page='+$page+$subquery;
});

$('.btn-rental-view-step1').click(function(){
    //견적 의뢰 상세
    var seq = $(this).attr('seq');
    location.href = 'client_rental_view?seq='+seq+'&page='+$page+$subquery;
});


$('.btn-view-step2').click(function(){
    //견적서 상세
    var seq = $(this).attr('seq');
    var pseq = $(this).attr('pseq');
    location.href = 'quotation_view_2?seq='+seq+'&pseq='+pseq+'&page='+$page+$subquery;
});

$('.btn-rental-view-step2').click(function(){
    //견적서 상세
    var seq = $(this).attr('seq');
    var pseq = $(this).attr('pseq');
    location.href = 'quotation_rental_view?seq='+seq+'&pseq='+pseq+'&page='+$page+$subquery;
});

$('.btn-view-step4').click(function(){
	//실사 후 견적 상세
	var seq = $(this).attr('seq');
	var pseq = $(this).attr('pseq');
	location.href = 'quotation_view_4?seq='+seq+'&pseq='+pseq+'&page='+$page+$subquery;
});

$('.btn-view-step6').click(function(){
    var seq = $(this).attr('seq');
    var type = $(this).data('type');
    if(type==1){
        location.href = 'quotation_custom_contract?seq='+seq+'&page='+$page+$subquery;
    }else{
        location.href = 'quotation_contract_client?seq='+seq+'&page='+$page+$subquery;
    }
});

$('.btn-rental-view-step6').click(function(){
    var seq = $(this).attr('seq');
    var type = $(this).data('type');
    if(type==1){
        location.href = 'quotation_rental_contract?seq='+seq+'&page='+$page+$subquery;
    }else{
        location.href = 'quotation_contract_client?seq='+seq+'&page='+$page+$subquery;
    }
});




$('.btn-relation').click(function(){
    tq_seq = $(this).data('seq');
    $.ajax({
        url : '/cdxmanage/pop/quotation_relation',
        data : {tq_seq:tq_seq},
        type : 'post',
        dataType : 'html',
        success : function(data){
            $('#myModal').html(data);
        }
    })
    modal.style.display = "block";
})

$(document).on('click','.btn_close',function(){
    $('#myModal').empty();
    modal.style.display = "none";
})

$('.btn_delete').click(function(){
    if(confirm('정말로 삭제하시겠습니까?')){
        seq =$(this).data('seq');
        $.ajax({
            url : '/cdxmanage/proc/delete_event',
            data : {seq:seq},
            type : 'post',
            dataType : 'json',
            success : function(data){
            alert(data.msg);
            if(data.code){
                $('#form_proccess').submit();
            }
        }
    })
    }
})

</script>