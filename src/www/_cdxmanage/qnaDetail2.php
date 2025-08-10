<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?
if(!admin_auth_check($config['site_auth']['qna'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
@$seq = $_REQUEST['seq'];	// 공지사항 번호
@$page = $_REQUEST['page'];
@$searchTitle = $_REQUEST['searchTitle'];
@$bCatagory = $_REQUEST['bCatagory'];
@$tq_type = $_REQUEST['tq_type'];


if(empty($seq)){
    page_move("/cdxmanage/qna","잘못된 접근입니다.");exit;
}


$query="SELECT * FROM tbl_qna_2 where tq_seq='{$seq}' and tq_isDel = 'FALSE' ";
$ps = pdo_query($db,$query,array());
$data = $ps->fetch(PDO::FETCH_ASSOC);

if(empty($data)){
    page_back('잘못된 접근입니다.');
}


$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='제휴문의 상세조회 || 조회제휴문의 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$subquery="&bCatagory=".$bCatagory."&tq_type=".$tq_type."&searchTitle=".urlencode($searchTitle);
?>
<style>
.btn-detail {cursor: pointer;}
.red{color: red;}
.black{color: black;}
.blue{color: blue;}
.noresize {
  resize: none; /* 사용자 임의 변경 불가 */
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
				<h2>📝 견적 상담 상세페이지</h2>

				<div class="right-wrapper pull-right">
					<ol class="breadcrumbs">
						<li>
							<a href="index.html">
								<i class="fa fa-home"></i>
							</a>
						</li>
						<li><span>견적 상담 상세페이지</span></li>
					</ol>
				</div>
			</header>

			<!-- start: page -->
			<div class="row ">
				<section class="panel col-sm-12">
                    <div class="panel-heading">
                        <h2 class="panel-title"> 견적 상담 상세</h2>

                        <div class="panel-actions">
                            <button class="btn btn-go-list btn-default"><i class="fas fa fa-list"></i> 목록으로</button>
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
                        </div>
                    </div>
                    <div class="panel-body">
                    <form id="view_form" method="post" enctype="multipart/form-data">
                        <table class="table table-bordered table-hover mb-none" style="table-layout:fixed ">
                            <tr style="height: 50px;">
                                <th style="text-align: center !important;">기업명</th>
                                <td style="text-align: center !important;">
                                    <?=$data['tq_company']?>
                                </td>
                                <th style="text-align: center !important;">이름</th>
                                <td style="text-align: center !important;">
                                    <?=$enc->decrypt($data['tq_name'])?>
                                </td>
                                <th style="text-align: center !important;">핸드폰번호</th>
                                <td style="text-align: center !important;">
                                    <?=$enc->decrypt($data['tq_phone'])?>
                                </td>
                            </tr>
                            <tr style="height: 50px;">
                                <th style="text-align: center !important;">이메일</th>
                                <td style="text-align: center !important;">
                                    <?=$enc->decrypt($data['tq_email'])?>
                                </td>
                                <th style="text-align: center !important;">전화 상담 여부</th>
                                <td style="text-align: center !important;">
                                    <?=$get_tq_type2[$data['tq_type']]?>
                                </td>
                                <th style="text-align: center !important;">전화 상담 일정</th>
                                <td style="text-align: center !important;">
                                    <?=substr($data['tq_date'],0,16)?>
                                </td>
                            </tr>
                            <tr style="height: 50px;">
                                <th style="text-align: center !important;">개인정보 제3자 제공 동의</th>
                                <td style="text-align: center !important;">
                                    O
                                </td>
                                <th style="text-align: center !important;">문의일시</th>
                                <td style="text-align: center !important;">
                                    <?=substr($data['tq_regdate'],0,16)?>
                                </td>
                                <th style="text-align: center !important;">처리상태</th>
                                <td style="text-align: center !important;">
                                    <select name="tq_status" seq="<?=$data['tq_seq']?>" class="select-option <?=$getColor_tq_status[$data['tq_status']]?>" >
                                        <option class="<?=$getColor_tq_status['N']?>" value="N" <?=selected($data['tq_status'], 'N')?>>미완료</option>
                                        <option class="<?=$getColor_tq_status['I']?>" value="I" <?=selected($data['tq_status'], 'I')?>>처리중</option>
                                        <option class="<?=$getColor_tq_status['C']?>" value="C" <?=selected($data['tq_status'], 'C')?>>처리완료</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th style="text-align: center !important;">문의 내용</th>
                                <td style="text-align: center !important; height: 200px; max-height: 300px;" colspan=5>
                                    <?=nl2br($data['tq_content'])?>
                                </td>
                            </tr>

                            <tr>
                                <th style="text-align: center !important;">문의 내용</th>
                                <td style="" colspan=5>
                                    <a href="javascript:void(0)"  onclick="location.href='/collab/file_down?file=<?= $data['tq_file1'] ?>'" ><?=$data['tq_file1_name']?></a>
                                </td>
                            </tr>
                            <tr>
                                <th style="text-align: center !important;">답변 내용</th>
                                <td style="text-align: center !important; height: 200px; max-height: 300px;" colspan=5>
                                    <textarea class="noresize" name="tq_reContent" style="width: 100%; height: 100%;"><?=$data['tq_reContent']?></textarea>
                                </td>
                            </tr>
                        </table>
                    </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:40px;">
                                <button class="btn btn-go-list btn-default"><i class="fas fa fa-list"></i> 목록으로</button>
                                <button id="btn-save" class="btn btn-primary"><i class="fas fa fa-save"></i> 저장하기</button>
                                <button id="btn-mail" class="btn btn-default"><i class="fas fa fa-send"></i> SMS 및 메일 발송</button>
                            </div>
						</div>
                    </div>
                </section>
            </div>
			<!-- end: page -->
		</section>
		<!-- end: content-body -->

	</div>

</section>
<script>
    let $page = "<?=$page?>";
    let $subquery = "<?=$subquery?>";

    $('.btn-go-list').click(function(e){
        e.preventDefault();
        location.href="/cdxmanage/qna2?page="+$page+$subquery;
    });

    $('#btn-mail').click(function(){
        let $email = "<?=$enc->decrypt($data['tq_email'])?>";
        let $phone = "<?=$enc->decrypt($data['tq_phone'])?>";
        let $name = "<?=$enc->decrypt($data['tq_name'])?>";

        let $content = $('textarea[name="tq_reContent"]').val();
        let $tq_status = $('.select-option').val();
        $.ajax({
            url: "/cdxmanage/proc/proc_qna2",
            type: "post",
            data: {
                type: "메일전송",
                email: $email,
                name: $name,
                phone: $phone,
                tq_status: $tq_status,
                tq_seq : '<?=$_REQUEST['seq']?>',
                tq_reContent : $content
            },
            dataType: "json",
            contentType: "application/x-www-form-urlencoded; charset=UTF-8",
            success: function (result, textStatus, data) {
                alert(result.msg);
            },
            error: function (xhr, errorName, error) {
                alert("에러입니다." + xhr.statusText);
            },
        });
    });

    $('.select-option').change(function(){
        $(this).removeClass('red');
        $(this).removeClass('black')
        $(this).removeClass('blue')
        let $value = $(this).val();
        if($value=="N"){
            $(this).addClass('red');
        }else if($value=="I"){
            $(this).addClass('black');
        }else if($value=="C"){
            $(this).addClass('blue');
        }
    });

    $('#btn-save').click(function(e){
        e.preventDefault();
        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', <?=$_REQUEST['seq']?>);
        data.append('type', '저장하기');
        $.ajax({
            url: "/cdxmanage/proc/proc_qna2",
            type: "post",
            data: data,
            dataType: "json",
            contentType: false,
            processData: false,
            async: false,
            success: function (result, textStatus, data) {
                alert(result.msg);
                location.reload();
            },
            error: function (xhr, errorName, error) {
                alert("에러입니다." + xhr.statusText);
            },
        });
    })

</script>


<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
