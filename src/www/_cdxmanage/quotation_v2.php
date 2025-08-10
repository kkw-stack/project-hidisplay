<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';

if(!admin_auth_check($config['site_auth']['quotation_v2'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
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
$query ="select count(*) as cnt from tbl_quotation_request tqm 
        join tbl_partner tp on tp.tp_seq = tqm.tq_pseq
        join tbl_member tm on tqm.tq_mseq = tm_seq {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select * from tbl_quotation_request tqm 
        join tbl_partner tp on tp.tp_seq = tqm.tq_pseq
        join tbl_member tm on tqm.tq_mseq = tm_seq {$where_query} order by tq_regdate desc limit {$from} , {$rows}";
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
											<th class="col-sm-2" style="text-align: center !important;">클라이언트</th>
                                            <th class="col-sm-2" style="text-align: center !important;">파트너</th>
											<th class="col-sm-3" style="text-align: center !important;">이메일</th>
											<th class="col-sm-2" style="text-align: center !important;">연락처</th>
                                            <th class="col-sm-2" style="text-align: center !important;">요청일자</th>
                                            <th class="col-sm-2" style="text-align: center !important;">완료일자</th>
											<th class="col-sm-2" style="text-align: center !important;">관리</th>
											<th class="col-sm-1" style="text-align: center !important;">상태</th>
                                        </tr>
                                    </thead>
										<tbody>
                                        <?if(!empty($list)){?>
                                            <?foreach ($list as $val){?>
                                                <tr>
                                                    <td style="text-align: center !important;width:50px;"><?=$numbering--?></td>
                                                    <td class="center" ><?=$val['tm_name']?></td>
                                                    <td class="center" ><?=$val['tp_name']?></td>
													<td class="center" ><?=$enc->decrypt($val['tm_email'])?></td>
													<td class="center" ><?=$enc->decrypt($val['tm_phone'])?></td>
                                                    <td class="center" ><?=substr($val['tq_regdate'],0,16)?></td>
                                                    <td class="center" ><?=substr($val['tq_regdate'],0,16)?></td>
                                                    <td class="center"><button type="button" class="btn btn-xs btn-default" onclick="location.href='/cdxmanage/quotation_v2_view?seq=<?=$val['tq_seq']?>'">상세보기</button></td>
                                                    <td class="center" style=" <?if($val['tq_status']=='N'){?>color:red<?}?>">
                                                        <?if($val['tq_status']=='Y'){?>
                                                            <?=$config['tq_step_c'][$val['tq_step']]?>
                                                        <?}else{?>
                                                            견적취소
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