<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; 

if(empty($_SESSION['tm_seq'])){
	page_move("/","잘못된 접근입니다");
	exit;
}

@$tq_seq =$_REQUEST['tq_seq'];

/*
if(!empty($tq_seq)){
    $query = "select * from tbl_quotation_master where tq_seq = {$tq_seq} and tq_mseq = {$_SESSION['tm_seq']}";
    $check_page = _MQ($query);
    if(empty($check_page)){
        page_back('잘못된 접근입니다.');
    }
}
*/

$query="select * from tbl_poll_data WHERE pdIsDel='FALSE' AND pdpseq=4  and pdseq<>28 and pdseq<>29  order by pdseq asc";
$ps = pdo_query($db,$query,array());
$list = array();
while($data = $ps ->fetch(PDO::FETCH_ASSOC)){
	array_push($list,$data);
}


function getPollType($type,$cnt){
   if($type=="R" && $cnt==1 ) return "객관식";
    if($type=="R" && $cnt>1 ) return "객관식 - 복수 선택 가능";
   if($type=="C" && $cnt==1 ) return "객관식";
    if($type=="C" && $cnt> 1 ) return "객관식 - 복수선택 가능";
   if($type=="Q") return "주관식";

}









?>


<div id="container" class="container request custom">
    <div id="content">
		<div class="content-header weight">
			<div class="header-wrap">
				<h2 class="h2 aside">사용성 개선 설문조사</h2>
				<div class="location">
					<?if($_SESSION['member_info']['tm_type']=='P'){?>
						<a href="/" class="home"><i class="ico home" title="HOME"></i></a>
						<a href="/collab/quotation_response/quotation_response_state_list">사용성 개선 설문조</a>
					<?}else{?>
						<a href="/" class="home"><i class="ico home" title="HOME"></i></a>
						<a href="/collab/quotation_request/quotation_request_main">사용성 개선 설문조사</a>
					<?}?>
					<span class="current">설문 응답</span>
				</div>
			</div>
			<ol class="tabs large line"> </ol>
		</div>
		<div class="content-primary" style="padding-top:2rem;">
            <div class="primary-wrap">
				<form name="pollForm" method="post" id="pollForm" action="/collab/contract/proc/pollProc">
				<input type="hidden" name="tq_seq" value="<?=$tq_seq?>">
				 <?if(sizeof($list)>0){?>
				 <ul class="item-list news">
				 	
					<?for($i=0;$i<sizeof($list);$i++){
						$pseq = $list[$i]['pdseq'];
						?>
						<li  id="poll_li_<?=$pseq?>"  <?if($pseq=="5" || $pseq=="6"  || $pseq=="8"  || $pseq=="9"   || $pseq=="14"  || $pseq=="15"   || $pseq=="23" || $pseq=="25"){?>style="display:none;"<?}?>  > 
							 <a href="javascript:void(0);" class="item" style="min-height:0px !important;cursor:default; padding-right: 2.5rem;">
							 <div class="text-wrap">
								<span class="category"><?=getPollType($list[$i]['pdType'],$list[$i]['pdAnswerCnt'])?></span>
								<h4 style="height: auto;"><?=$list[$i]['pdTitle']?></h4>
								<div style="margin-top:30px;">
									   <div class="insert">
									   <?if($list[$i]['pdAnswerCnt']>1 && $list[$i]['pdType']!="Q"){?>
											 <div class="select-group multiple">
												<?if(!empty($list[$i]['pdChoice1'])){?>
												 <input type="checkbox" value=1 id="poll_<?=$i?>_1" name="poll_request_<?=$i?>[]" >
												<label for="poll_<?=$i?>_1" class="btn medium light"><?=$list[$i]['pdChoice1']?></label>
												<?}?>
												
												<?if(!empty($list[$i]['pdChoice2'])){?>
												<input type="checkbox" value=2 id="poll_<?=$i?>_2" name="poll_request_<?=$i?>[]" >
												<label for="poll_<?=$i?>_2" class="btn medium light"><?=$list[$i]['pdChoice2']?></label>
												<?}?>

												<?if(!empty($list[$i]['pdChoice3'])){?>
												<input type="checkbox" value=3 id="poll_<?=$i?>_3" name="poll_request_<?=$i?>[]" >
												<label for="poll_<?=$i?>_3" class="btn medium light"><?=$list[$i]['pdChoice3']?></label>
												<?}?>

												<?if(!empty($list[$i]['pdChoice4'])){?>
												<input type="checkbox" value=4 id="poll_<?=$i?>_4" name="poll_request_<?=$i?>[]" >
												<label for="poll_<?=$i?>_4" class="btn medium light"><?=$list[$i]['pdChoice4']?></label>
												<?}?>

												<?if(!empty($list[$i]['pdChoice5'])){?>
												<input type="checkbox" value=5 id="poll_<?=$i?>_5" name="poll_request_<?=$i?>[]" >
												<label for="poll_<?=$i?>_5" class="btn medium light"><?=$list[$i]['pdChoice5']?></label>
												<?}?>

												<?if(!empty($list[$i]['pdChoice6'])){?>
												<input type="checkbox" value=6 id="poll_<?=$i?>_6" name="poll_request_<?=$i?>[]" >
												<label for="poll_<?=$i?>_6" class="btn medium light"><?=$list[$i]['pdChoice6']?></label>
												<?}?>

												<?if(!empty($list[$i]['pdChoice7'])){?>
												<input type="checkbox" value=7 id="poll_<?=$i?>_7" name="poll_request_<?=$i?>[]" >
												<label for="poll_<?=$i?>_7" class="btn medium light"><?=$list[$i]['pdChoice7']?></label>
												<?}?>

											 </div>
										<?}?>

										  <?if($list[$i]['pdAnswerCnt']==1 && $list[$i]['pdType']!="Q"){?>
											 <div class="select-group ">
												<?if(!empty($list[$i]['pdChoice1'])){?>
												 <input type="radio" value=1 id="poll_<?=$i?>_1" name="poll_request_<?=$i?>" >
												<label for="poll_<?=$i?>_1" class="btn medium light"><?=$list[$i]['pdChoice1']?></label>
												<?}?>
												
												<?if(!empty($list[$i]['pdChoice2'])){?>
												<input type="radio" value=2 id="poll_<?=$i?>_2" name="poll_request_<?=$i?>" >
												<label for="poll_<?=$i?>_2" class="btn medium light"><?=$list[$i]['pdChoice2']?></label>
												<?}?>

												<?if(!empty($list[$i]['pdChoice3'])){?>
												<input type="radio" value=3 id="poll_<?=$i?>_3" name="poll_request_<?=$i?>" >
												<label for="poll_<?=$i?>_3" class="btn medium light"><?=$list[$i]['pdChoice3']?></label>
												<?}?>

												<?if(!empty($list[$i]['pdChoice4'])){?>
												<input type="radio" value=4 id="poll_<?=$i?>_4" name="poll_request_<?=$i?>" >
												<label for="poll_<?=$i?>_4" class="btn medium light"><?=$list[$i]['pdChoice4']?></label>
												<?}?>

												<?if(!empty($list[$i]['pdChoice5'])){?>
												<input type="radio" value=5 id="poll_<?=$i?>_5" name="poll_request_<?=$i?>" >
												<label for="poll_<?=$i?>_5" class="btn medium light"><?=$list[$i]['pdChoice5']?></label>
												<?}?>

												<?if(!empty($list[$i]['pdChoice6'])){?>
												<input type="radio" value=6 id="poll_<?=$i?>_6" name="poll_request_<?=$i?>" >
												<label for="poll_<?=$i?>_6" class="btn medium light"><?=$list[$i]['pdChoice6']?></label>
												<?}?>

												<?if(!empty($list[$i]['pdChoice7'])){?>
												<input type="radio" value=7 id="poll_<?=$i?>_7" name="poll_request_<?=$i?>" >
												<label for="poll_<?=$i?>_7" class="btn medium light"><?=$list[$i]['pdChoice7']?></label>
												<?}?>

											 </div>
										<?}?>

										  <?if($list[$i]['pdType']=="Q"){?>
											<div>
												 <textarea class="textarea" name="poll_request_<?=$i?>" maxlength=500 placeholder="500자 이내로 입력해주세요."></textarea>
											</div>
										  <?}?>

										

										</div>
								</div>
							</div>
							</a>
						</li>
					<?}?>
				 </ul>
				<?}?>
				</form>
				   <div class="btn-area" style="text-align:center;margin-top:50px;">
						<button type="button"   id="btn-set-poll-request" class="btn normal large btn_modify" >설문조사 응답하기</button>
					</div>
			</div>
		</div>
	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
$(function(){
	$('label').click(function(){  
		var forr=$(this).attr('for');
		
		if(forr=="poll_0_3"){
			$('#poll_li_5, #poll_li_6').slideDown();
		}

		if(forr=="poll_3_3"){
			$('#poll_li_8, #poll_li_9').slideDown();
		}

		if(forr=="poll_9_3"){
			$('#poll_li_14, #poll_li_15').slideDown();
		}

		if(forr=="poll_18_2"){
			$('#poll_li_23').slideDown();
		}

		if(forr=="poll_20_2"){
			$('#poll_li_25').slideDown();
		}
	});
	
	$('#btn-set-poll-request').click(function(e){
		e.preventDefault();
		var poll_request_0 = $('input[name=poll_request_0]:checked').val();
		var poll_request_3 = $('input[name=poll_request_3]:checked').val();
		var poll_request_6 = $('input[name=poll_request_6]:checked').val();
		var poll_request_7 = $('input[name=poll_request_7]:checked').val();
		var poll_request_9 = $('input[name=poll_request_9]:checked').val();
		var poll_request_14 = $('input[name=poll_request_14]:checked').val();
		var poll_request_15 = $('input[name=poll_request_15]:checked').val();
		var poll_request_16 = $('input[name=poll_request_16]:checked').val();
		var poll_request_17 = $('input[name=poll_request_17]:checked').val();
		var poll_request_18 = $('input[name=poll_request_18]:checked').val();
		var poll_request_20 = $('input[name=poll_request_20]:checked').val();
		var poll_request_22 = $('input[name=poll_request_22]:checked').val();
		var poll_request_23 = $('input[name=poll_request_23]:checked').val();

		
		if(poll_request_0==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_0_1').focus();
			return;
		}
		if(poll_request_3==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_3_1').focus();
			return;
		}
		if(poll_request_6==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_6_1').focus();
			return;
		}
		/*
		if(poll_request_7==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_7_1').focus();
			return;
		}
		*/
		if(poll_request_9==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_9_1').focus();
			return;
		}

		/*
		if(poll_request_14==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_14_1').focus();
			return;
		}
		if(poll_request_15==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_15_1').focus();
			return;
		}
		/
		if(poll_request_16==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_16_1').focus();
			return;
		}
	
		if(poll_request_17==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_17_1').focus();
			return;
		}
			*/
		if(poll_request_18==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_18_1').focus();
			return;
		}
		if(poll_request_20==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_20_1').focus();
			return;
		}
		/*
		if(poll_request_22==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_22_1').focus();
			return;
		}
		if(poll_request_23==undefined){
			alert("문항에 대한 답변을 해주세요");
			$('#poll_23_1').focus();
			return;
		}
		*/
		
		//$('#pollForm').submit();
		$.ajax({
			url : "/collab/contract/proc/pollProc",
			dataType : "json",
			method : "post",
			data : $('#pollForm').serialize(),
			success : function(result){
				if(result.code=='FALSE'){
					alert(result.msg);
					return;
				}else{
					alert("설문조사에 참여 되었습니다.감사합니다");
					location.href="/";
				}
			}
		})
	
	});
	
});
</script>

