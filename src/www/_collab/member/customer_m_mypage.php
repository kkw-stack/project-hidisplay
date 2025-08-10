<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?
    @$tm_seq = $_SESSION['tm_seq'];
    @$pageType = $_REQUEST['pageType'];
    if(empty($tm_seq)){
        page_move('/','로그인을 해주세요.');
    };
    if(empty($pageType)){
        $pageType = 1;
    };
    $query="SELECT * FROM tbl_member WHERE tm_seq = '{$tm_seq}' ";
    $ps = pdo_query($db,$query,array());
    $data = $ps->fetch(PDO::FETCH_ASSOC);
?>
<style>
    
</style>
<div id="container" class="container my-info-page">
    <div id="content">
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="my-info">
					 <!-- 220615 삭제 -->
                     <!-- <a href="javascript:void(0)" class="title">
					 <div class="thumb">
						<div class="img-wrap">
							<?if(empty($data['tm_profile'])){?>
								<img src="/@resource/images/@temp/defult_profile.png" alt="">
							<?}else{?>
								<img src="<?=$data['tm_profile']?>" alt="">
							<?}?>
						</div>
						<i class="ico notice"></i>
						<button class="btn edit" title="사진 수정"><i class="ico add"></i></button>
						<form id="formSubmit">
							<input type="file" name="tm_profile" accept="image/*" style="display: none;">
						</form>
					</div>
					</a> -->
					<!-- // 220615 삭제 -->
					<!-- 220615 추가 -->
					<div class="logo-company"><img src="/@resource/images/@temp/company_05.png" alt=""></div> <!-- [D] 파트너 로그인 시에만 노출 (클라이언트 로그인 시에는 비노출) -->
					<!-- // 220615 추가 -->
					<a href="javascript:void(0);" class="title">
						<div class="text"><span><?=$data['tm_name']?></span>님</div>
					</a>
					<div class="e-mail"><?=$enc->decrypt($data['tm_email'])?></div>
                    <ul class="data-list info">
                        <?if($data['tm_type']=="C"){?>
                            <li><a href="/collab/member/customer_mypage">MY PAGE</a></li>
							<li><a href="/collab/member/cusotmer_modify">내 정보 수정</a></li>
                            <li><a href="/collab/member/customer_message">알림 메시지</a></li>
                            <li><a href="/collab/member/cusotmer_modify?pageType=2">관심 분야 등록</a></li>
                        <?}else{?>
                            <li><a href="/collab/member/partner_mypage">MY PAGE</a></li>
                            <li><a href="/collab/member/customer_message">알림 메시지</a></li>
                            <li><a href="/collab/member/partner_modify">내 정보 수정</a></li>
                            <li><a href="/collab/member/partner_modify?pageType=2">관심 분야 등록</a></li>
                        <?}?>
                        <!-- <li><a href="javascript:void(0)">알림설정</a></li> -->
                        <!-- <li><a href="javascript:void(0)">간편 로그인</a></li> -->
                        <li><a href="/collab/member/customer_mypage?scroll=scrap">스크랩</a></li>
                        <li><a href="javascript:fn_logout(<?=$_data['tm_seq']?>)">로그아웃</a></li>
                    </ul>
                </div>
                <ul class="data-list control">
                    <?if($data['tm_type']=="C"){?>
                        <li><a href="/collab/member/customer_mypage">
                            <span class="text">MY PAGE</span>
                            <i class="ico more_02"></i>
                        </a></li>
						 <li><a href="/collab/member/cusotmer_modify">
                            <span class="text">내 정보 수정</span>
                            <i class="ico more_02"></i>
                        </a></li>
                        <li><a href="/collab/member/customer_message">
                            <span class="text">알림 메시지</span>
                            <i class="ico more_02"></i>
                        </a></li>
                        <li><a href="/collab/member/cusotmer_modify?pageType=2">
                            <span class="text">관심 분야 등록</span>
                            <i class="ico more_02"></i>
                        </a></li>
                    <?}else{?>
                        <li><a href="/collab/member/partner_mypage">
                            <span class="text">MY PAGE</span>
                            <i class="ico more_02"></i>
                        </a></li>
						<li><a href="/collab/member/partner_modify">
                            <span class="text">내 정보 수정</span>
                            <i class="ico more_02"></i>
                        </a></li>
                        <li><a href="/collab/member/customer_message">
                            <span class="text">알림 메시지</span>
                            <i class="ico more_02"></i>
                        </a></li>
                        <li><a href="/collab/member/partner_modify?pageType=2">
                            <span class="text">관심 분야 등록</span>
                            <i class="ico more_02"></i>
                        </a></li>
                    <?}?>  
                    <li><a href="/collab/quotation_request/quotation_request_main">
                        <span class="text">견적문의</span>
                        <i class="ico more_02"></i>
                    </a></li>
                    <li><a href="/collab/member/customer_mypage?scroll=scrap">
                        <span class="text">스크랩</span>
                        <i class="ico more_02"></i>
                    </a></li>
                    <li><a href="javascript:fn_logout(<?=$_data['tm_seq']?>)"">
                        <span class="text">로그아웃</span>
                        <i class="ico more_02"></i>
                    </a></li>
                </ul>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->

<script>
    $('.btn.edit').click(function(){
        $('input[name="tm_profile"]').click();
    });
    $('input[name="tm_profile"]').change(function(){
        var form = $('#formSubmit')[0];
        var data = new FormData(form);
        data.append('type',"이미지수정");
        data.append('seq',<?=$_SESSION['tm_seq']?>);
        fn_ajax("/collab/member/proc/proc_modify", data);
    });
    function fn_callBack(data){
        if(data.code){
            alert(data.msg);
            location.reload();
        }else {
            alert(data.msg);
        }
    }
</script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
