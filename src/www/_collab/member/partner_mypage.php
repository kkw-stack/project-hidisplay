<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?
    @$tm_seq = $_SESSION['tm_seq'];
    if(empty($tm_seq)){
        page_move('/');
    };
    $query="SELECT * FROM tbl_member as tm
    join tbl_partner as tp on tm.tm_refPartner = tp.tp_seq WHERE tm_seq = '{$tm_seq}' ";
    $ps = pdo_query($db,$query,array());
    $data = $ps->fetch(PDO::FETCH_ASSOC);

    $query ="select count(*) as cnt from tbl_quotation_request where tq_pseq = '{$_SESSION['member_info']['tm_refPartner']}'";
    $total_quotation_cnt = _MQ($query);

    $query ="select count(*) as cnt from tbl_quotation_request where tq_pseq = '{$_SESSION['member_info']['tm_refPartner']}' and (tq_step = 1 or tq_step = 3 ) and tq_status='Y'";
    $quotation_cnt = _MQ($query);

    $query ="select count(*) as cnt from tbl_portfolio where tp_partner_seq = '{$_SESSION['member_info']['tm_refPartner']}' and status ='Y'";
    $total_portpolio_cnt = _MQ($query);

    $query ="select count(*) as cnt from tbl_portfolio where tp_partner_seq = '{$_SESSION['member_info']['tm_refPartner']}' and tp_show = 'Y' and status ='Y'";
    $portpolio_cnt = _MQ($query);

    $query ="select * from tbl_quotation_request where tq_pseq = '{$_SESSION['member_info']['tm_refPartner']}' and (tq_step = 1 or tq_step = 3 ) and tq_status='Y' order by tq_regdate desc limit 1";
    $last_quotation = _MQ($query);

?>
<div id="container" class="container my-page main">
    <div id="content">
		
		<!-- RE: .main-banner-wrap 추가 -->
		<div class="section main-banner-wrap">
			<picture class="img-area">
				<source srcset="/@resource/images/@temp/temp_510x306.jpg" media="(max-width: 768px)" />
				<img src="/@resource/images/@temp/temp_1200x480_2.jpg" alt="">
			</picture>
		</div>
		<!-- // RE: .main-banner-wrap 추가 -->

        <div class="content-header">
            <div class="header-wrap row">
				<div class="category blind">MY PAGE</div>
                <h2 class="h2 aside solid">환영합니다!<br class="for-mo">  <?=$data['tm_name']?>님</h2>
                <?if(!empty($last_quotation)){?>
				<div class="notification"> <!-- RE: 텍스트 마크업 수정 -->
					<i class="ico notice_02"></i>
					<strong class="fc-red"><?=$last_quotation['tq_cl_name']?>고객님</strong> 으로부터 <strong class="fc-red"><?if($last_quotation==1){?>견적 요청<?}else{?>계약 요청<?}?></strong>이 접수되었습니다.<br class="for-mo"> <strong class="fc-red">[<?=$last_quotation['tq_ptn_type1']?>/<?=$last_quotation['tq_ptn_type2']?>_<?if($last_quotation['tq_order_type']==1){?>구매<?}else{?>렌탈<?}?>_<?=$last_quotation['tq_price']?>만원] </strong>
				</div>
                <?}?>
                <!-- <div class="notification"  style="max-width: 700px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <? if(!empty($data_mailling)){?>
                        <a href="/collab/member/customer_message">
                            <i class="ico notice_02"></i>
                            <strong class="fc-red"><?=$data_mailling['ml_content']?></strong> 프로젝트의  <strong class="fc-red"><?=$data_mailling['ml_type']?></strong> 알림이 도착 했습니다.
                        </a>
                    <?}?>
                </div> -->
            </div>
        </div>
        <div class="content-primary">
            <section class="section my flex-between">
                <div class="item my-info">
                    <div class="title">
                        <div class="thumb">
                            <div class="img-wrap">
                               <?if(empty($data['tm_profile'])){?>
										<img src="/@resource/images/@temp/defult_profile.png" alt="">
									<img src="<?=$data['tm_profile']?>" alt="">
									<?}else{?>
										<img src="<?=$data['tm_profile']?>" alt="">
									<?}?>
                            </div>
                           <!-- <button class="btn edit" title="사진 수정"><i class="ico add"></i></button> -->
                            <form id="formSubmit">
                                <input type="file" name="tm_profile" accept="image/*" style="display: none;">
                            </form>
                        </div>
                        <div class="text"><span><?=$data['tm_name']?></span>님</div>
                        <div class="e-mail"><?=$enc->decrypt($data['tm_email'])?></div>
                    </div>
                   
					<div class="data-box info">
                        <div class="rating-star star4_8"  style="display:none;"></div> <!-- // [D] 별점 star0_0 ~ star5_0 -->
                        <div class="rating-text"  style="display:none;"><strong>4.8</strong><span>평가 23개</span></div>
                        <a href="./partner_modify" class="btn small light">내 정보 수정하기</a>
						<!--  <button id="btn-partner" class="btn small light" style="margin-top: 0.813rem;">파트너 정보 수정하기</button>-->
						<!--  <a href="./partner_otp?pageType=<?=$data['tm_otp_type']?>" class="btn small light" style="margin-top: 0.813rem;">otp관리</a> -->
                    </div>

					<div class="btn-area"> <!-- RE : .btn-area 추가-->
						<a href="./partner_modify?pageType=2" class="btn text">파트너 정보 수정하기</a>
						 <a href="./partner_otp?pageType=<?=$data['tm_otp_type']?>" class="btn text">로그인 방식 관리</a>
					</div>
                </div>
                <div class="item-wrap">
                    <div class="item project">
						<div class="title-wrap">
							<h4>견적문의</h4>
							<a href="/collab/quotation/quotation_list" class="btn text">견적문의 관리하기</a>
						</div>
                        <div class="flex-between state line">
                            <!-- <div class="item">
                                <span class="label" style="cursor: pointer" onclick="location.href='/collab/quotation/quotation_list'">견적문의</span>
                            </div> -->
                            <div class="item">
                                <a href="/collab/quotation/quotation_list" class="number"><?=number_format($quotation_cnt['cnt'])?></a>
                                <span class="label">신규<br class="for-mo"> 견적 문의</span>
                            </div>
                            <div class="item">
                                <a href="/collab/quotation/quotation_list" class="number"><?=number_format($total_quotation_cnt['cnt'])?></a>
                                <span class="label">총 견적문의</span>
                            </div>
                        </div>
                    </div>
                    <div class="item project">
						<div class="title-wrap">
							<h4>설치 사례</h4>
							<a href="/collab/member/partner_portfolio_list" class="btn text">설치 사례 관리하기</a>
						</div>
                        <div class="flex-between state line">
                          <!--   <div class="item">
                                <span class="label" style="cursor: pointer" onclick="location.href='/collab/member/partner_portfolio_list'">설치 사례-></span>
                            </div> -->
                            <div class="item">
                                <a href="/collab/member/partner_portfolio_list?show=Y" class="number"><?=number_format($portpolio_cnt['cnt'])?></a>
                                <span class="label">공개 <br class="for-mo">설치 사례</span>
                            </div>
                            <div class="item">
                                <a href="/collab/member/partner_portfolio_list" class="number"><?=number_format($total_portpolio_cnt['cnt'])?></a>
                                <span class="label">총 설치 사례</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
			<div class="section go-link">
				<ul class="item-list">
					<li>
						<a href="https://plus.wedisplay.solutions/plus/views/index" target="_blank" class="item">
							<div class="title-wrap">
								<h4 class="title">LG디스플레이 제품 구매하기</h4>
								<span class="sub-title">하이디플 PLUS</span>
							</div>
							<div class="ico-wrap ta-r">
								<i class="ico arrow"></i>
							</div>
						</a>
					</li>
					<li>
						<a href="/collab/parts/parts_list" class="item">
							<div class="title-wrap">
								<h4 class="title">부품업체 살펴보기</h4>
								<span class="sub-title">Component Supplier</span>
							</div>
							<div class="ico-wrap ta-r">
								<i class="ico arrow"></i>
							</div>
						</a>
					</li> 
				</ul>
			</div>
           <!--  <div style="text-align: center">
                <div ><span class="h2">디스플레이 패널 구매하기<br> 하이디플 Store-></span></div><br>
                <div  style="cursor: pointer" onclick="location.href='/collab/parts/parts_list'"><span class="h2">부품업체 살펴보기 <br> Component supplier-></span></div>
            </div> -->
            <section class="section newsletter">

            </section>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<script>

    get_newsletter(1);
    function get_newsletter(page){
        seq = $(this).data('seq');
        $.ajax({
            url : '/collab/member/proc/get_ajax_newsletter_partner',
            data : {page:page},
            type : 'post',
            dataType : 'html',
            success : function(data){
                $('.newsletter').html(data);
            }
        })
    }
    $(document).on('click','.btn_ajax_page',function(e){
        e.preventDefault();
        page = $(this).attr('page');
        get_newsletter(page);
    });

    $('#btn-partner').click(function(){
        // "/collab/partner_manage/partner"
        var filter = "win16|win32|win64|macintel|mac|";
        var uAgent = navigator.userAgent.toLowerCase(); // 아래는 모바일 장치들의 모바일 페이지 접속을위한 스크립트 
        var mobilePhones = new Array('iphone', 'ipod', 'ipad', 'android', 'blackberry', 'windows ce','nokia', 'webos', 'opera mini', 'sonyericsson', 'opera mobi', 'iemobile'); 
        for (var i = 0; i < mobilePhones.length; i++){ 
            if (uAgent.indexOf(mobilePhones[i]) != -1){ 
                return alert("해당페이지는 PC에서 접근 바랍니다.");
            }else{
                var _width = '1200';
                var _height = '1000';
            
                // 팝업을 가운데 위치시키기 위해 아래와 같이 값 구하기
                var _left = Math.ceil(( window.screen.width - _width )/2);
                var _top = Math.ceil(( window.screen.height - _height )/2); 
            
                window.open('/collab/partner_manage/partner', 'popup-test', 'width='+ _width +', height='+ _height +', left=' + _left + ', top='+ _top );
            } 
        };


    })
// PORTFOLIO SLIDER 210723 수정
    var swiper = new Swiper('#sliderPortfolio .swiper-container', {
        slidesPerView: 'auto',
        freeMode: false,
        scrollbar: {
            el: '#sliderPortfolio .swiper-scrollbar',
            hide: false,
        },
    });
    // SCRAP SCROLL 210723 삭제
    /*
    $(".scroll-x").mCustomScrollbar({
        axis: "x"
    });
    */
    $('.btn.edit').click(function(){
        $('input[name="tm_profile"]').click();
    });
    $('input[name="tm_profile"]').change(function(){
        var form = $('#formSubmit')[0];
        var data = new FormData(form);
        data.append('type',"이미지수정");
        data.append('seq',<?=$tm_seq?>);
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
