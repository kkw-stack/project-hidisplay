<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?
    @$tm_seq = $_SESSION['tm_seq'];
    if(empty($tm_seq)){
        page_move('/');
    };
    $query="SELECT * FROM tbl_member WHERE tm_seq = '{$tm_seq}' ";
    $ps = pdo_query($db,$query,array());
    $data = $ps->fetch(PDO::FETCH_ASSOC);

    //스크랩 데이터
    $query ="select * from tbl_choice tc 
    join tbl_portfolio tpf on tpf.tp_seq = tc.tc_tpo_seq  
    join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq 
    join tbl_member tm on tp.tp_seq = tm.tm_refPartner
    where tc_type = 'F' and tc_like ='TRUE' and tc_tm_seq = '{$tm_seq}' and tc_isDel <> 'TRUE' 
    and tpf.tp_show = 'Y' and tpf.status ='Y' and tp.status = 'Y' and tp.tp_show = 'Y' and tm_isDel ='FALSE'
    order by tc_seq desc";
    $list_scrap = _MQ_assoc($query);

    $query ="select * from tbl_choice tc
    join tbl_partner tp on tc.tc_tp_seq = tp.tp_seq 
    join tbl_member tm on tp.tp_seq = tm.tm_refPartner
    where tc_type = 'L' and tc_like ='TRUE' and tc_tm_seq = '{$tm_seq}' 
    and tp.status = 'Y' and tp.tp_show = 'Y' and tm_isDel ='FALSE'
    and tc_isDel <> 'TRUE' order by tc_seq desc";
    $partner_list_scrap = _MQ_assoc($query);

    $query ="select count(*) as cnt from tbl_quotation_request where tq_mseq = '{$_SESSION['tm_seq']}'";
    $total_quotation_cnt = _MQ($query);

    $query ="select count(*) as cnt from tbl_quotation_request where tq_mseq = '{$_SESSION['tm_seq']}' and tq_step = 2 and tq_status='Y' ";
    $quotation_cnt = _MQ($query);

    $query ="select count(*) as cnt from tbl_qna where tq_mnum = '{$_SESSION['tm_seq']}' and tq_isDel ='FALSE'";
    $total_qna_cnt = _MQ($query);

    $query ="select count(*) as cnt from tbl_qna where tq_mnum = '{$_SESSION['tm_seq']}' and tq_status <> 'C' and tq_isDel ='FALSE'";
    $qna_cnt = _MQ($query);
?>
<div id="container" class="container my-page main">
    <div id="content">
    
        <div class="content-header">
            <div class="header-wrap">
				<div class="category blind">MY PAGE</div>
                <h2 class="h2 aside solid">환영합니다!<br class="for-mo">  <?=$data['tm_name']?>님</h2>
				<!--
                <div class="notification" style="max-width: 700px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <? if(!empty($data_mailling)){?>
                        <a href="/collab/member/customer_message">
                            <i class="ico notice_02"></i>
                            <strong class="fc-red"><?=$data_mailling['ml_content']?></strong>
                        </a>
                    <?}?>
                </div>
				-->
            </div>
        </div>
        <div class="content-primary">
            <section class="section my flex-between">
                <div class="item my-info">
                    <div class="title">
                       <!--  <div class="thumb">
                            <div class="img-wrap">
                                <?if(empty($data['tm_profile'])){?>
								<img src="/@resource/images/@temp/defult_profile.png" alt="">
							<img src="<?=$data['tm_profile']?>" alt="">
							<?}else{?>
								<img src="<?=$data['tm_profile']?>" alt="">
							<?}?>
                            </div>
                            <button class="btn edit" title="사진 수정"><i class="ico add"></i></button>
                            <form id="formSubmit">
                                <input type="file" name="tm_profile" accept="image/*" style="display: none;">
                            </form>
                        </div> -->
                        <div class="text"><span><?=$data['tm_name']?></span>님</div>
                    </div>
                    <div class="data-box info">
                        <div class="e-mail"><?=$enc->decrypt($data['tm_email'])?></div>
                        <a href="./customer_modify" class="btn small bdr">내 정보 수정하기</a>
                    </div>
                </div>
				<div class="item-wrap">
					<div class="item project">
						<div class="title-wrap">
							<h4>견적문의</h4>
<!--							<a href="javascript:void(0);" class="btn text">견적문의 리스트 보기</a>  RE :  견적요청하기 버튼 추가 -->
						</div>
						<div class="flex-between state line">
							<div class="item">
                                <a href="/collab/quotation/quotation_list">
								<span href="/collab/quotation_request/quotation_request_custom_state_list"  class="number"><?=number_format($quotation_cnt['cnt'])?></span>
								<span class="label">신규 견적 회신</span>
                                </a>
							</div>
							<div class="item">
								<a href="/collab/quotation/quotation_list">
									<span href="/collab/quotation_request/quotation_request_custom_state_list_complete" class="number"><?=number_format($total_quotation_cnt['cnt'])?></span>
									<span class="label">총 견적문의</span>
								</a>
							</div>
						</div>
					</div>
					<div class="item project">
						<div class="title-wrap">
							<h4>일반문의</h4>
							<a href="/collab/member/my_qna_list" class="btn text">내 문의 리스트보기</a> <!-- RE :  내 문의 리스트보기 버튼 추가 -->
						</div>
						<div class="flex-between state line">
						<div class="item">
                            <a href="/collab/member/my_qna_list">
							<span href="/collab/quotation_request/quotation_request_rental_state_list" class="number"><?=number_format($qna_cnt['cnt'])?></span>
							<span class="label">신규 답변 회신</span>
                            </a>
							<!--<span class="label">답변 중</span>-->
						</div>
						<div class="item">
                            <a href="/collab/member/my_qna_list">
							<span href="/collab/quotation_request/quotation_request_rental_state_list_complete" class="number"><?=number_format($total_qna_cnt['cnt'])?></span>
							<span class="label">총 일반문의</span>
                            </a>
							<!--<a href="/collab/member/my_qna_list"> <span class="label">총 일반문의</span></a>-->
						</div>
						</div>
					</div>
				</div>
            </section>
            <?if(!empty($list_scrap)){?>
            <section class="section scrap">
                <div class="title-area">
                    <h3 class="h2">스크랩한 설치 사례</h3>
                    <a href="/collab/portfolio/portfolio_custom_list" class="btn aside">더 알아보기<i class="ico arrow"></i></a>
                </div>

				<!-- RE: .slider-wrap 마크업 추가 -->
				<div class="slider-wrap">
					<div class="slider" id="sliderPortfolio">
						<div class="swiper-container">
							<div class="swiper-wrapper item-list col portfolio"> <!-- RE : .scrap -> .portfolio 클래스 명 수정 -->
                                <? foreach($list_scrap as $index => $val){
                                $query ="select tpf.*, tp_client , tp_business , tp_skill , tp_logo , tp_rental_type from tbl_portfolio tpf 
join tbl_partner                    tp on tpf.tp_partner_seq = tp.tp_seq  where tpf.tp_seq ='{$val['tc_tpo_seq']}' ";
                                $data_parter = _MQ($query);
                                ?>
                                <div class="swiper-slide">
									<a href="/collab/portfolio/portfolio_view?seq=<?=$data_parter['tp_seq']?>" class="item">  <!-- RE : .item 마크업 수정 -->
										<div class="thumb">
											<img src="<?=$data_parter['tp_thumbnail']?>" alt="">
                                            <?if($data_parter['tp_rental_type']==1){?>
                                                <span class="badge">렌탈<br>가능</span> <!-- RE : .badge 마크업 추가 -->
                                            <?}?>
										</div>
										<div class="text-wrap">
											<p class="company"><?=$data_parter['tp_client']?></p>
											<h4 class="ellipsis"><?=$data_parter['tp_title']?></h4>
											<div class="tag-wrap">
                                                <span class="tag text"><?=$config['tp_business'][$data_parter['tp_business']]?> </span>
                                                <span class="tag text"><?=$config['tp_skill'][$data_parter['tp_skill']]?></span>
											</div>
											<div class="logo-wrap">
												<img src="<?=$data_parter['tp_logo']?>" alt="">
											</div>
										</div>
									</a>
								</div>
                                <?}?>
							</div>

							<div class="swiper-page-group">
								<div class="swiper-scrollbar"></div>
								<div class="swiper-buttons">
									<div class="swiper-button-prev"></div>
									<div class="swiper-button-next"></div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- // RE: .slider-wrap 마크업 추가 -->
            </section>
            <?}?>
            <?if(!empty($partner_list_scrap)){?>
            <section class="section scrap">
                <div class="title-area">
                    <h3 class="h2">스크랩한 파트너</h3>
                    <a href="/collab/partner/partner_list" class="btn aside">더 알아보기<i class="ico arrow"></i></a>
                </div>

				<!--  RE: .slider-wrap 마크업 추가 -->
				<div class="slider-wrap">
					<div class="slider" id="sliderPartner">
						<div class="swiper-container">
							<div class="swiper-wrapper item-list look">
                                <? foreach($partner_list_scrap as $index => $val){
                                $query ="select * from tbl_partner where tp_seq ='{$val['tc_tp_seq']}' ";
                                $data_parter = _MQ($query);
                                ?>
								<div class="swiper-slide">
									<a href="/collab/partner/partner_view?seq=<?=$data_parter['tp_seq']?>" class="item">
										<button class="btn like active" data-type="추천" title="북마크" tposeq='<?=$data_parter['tp_seq']?>' eq='<?=$index?>'><ico class="ico like"></ico></button>
										<div class="logo-wrap">
											<img src="<?=$data_parter['tp_logo']?>" alt="">
										</div>
										<div class="text-wrap">
											<h4 class="ellipsis"><?=$data_parter['tp_name']?></h4>
											<p class="text">
                                                <?=$data_parter['tp_short_content']?>
											</p>
										</div>
									</a>
								</div>
                                <?}?>
							</div>
							<div class="swiper-page-group">
								<div class="swiper-scrollbar"></div>
								<div class="swiper-buttons">
									<div class="swiper-button-prev"></div>
									<div class="swiper-button-next"></div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- // RE: .slider-wrap 마크업 추가 -->
            </section>
            <?}?>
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
            url : '/collab/member/proc/get_ajax_newsletter',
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

    $(document).ready(function(){
        if(window.location.search == "?scroll=scrap"){
            $(window).scrollTop($('.section.scrap').offset().top-100);
        }
    })

	// 스크랩한 설치 사례 swiper
	var swiper = new Swiper('#sliderPortfolio .swiper-container', {
		slidesPerView: 'auto',
		freeMode: false,
		scrollbar: {
			el: '#sliderPortfolio .swiper-scrollbar',
			draggable: true,
		},
		navigation: {
			nextEl: "#sliderPortfolio .swiper-button-next",
			prevEl: "#sliderPortfolio .swiper-button-prev",
		},
		on: {
			init: function () {
				if (this.slides.length <= 3) {
					this.el.classList.add('hide-navigation'); // 자료 3개 이하일 시 navigation 버튼 비노출 위해 클래스명 활성화됨
				}
			},
		},
	});
	
	// 스크랩한 파트너 swiper
	var swiper = new Swiper('#sliderPartner .swiper-container', {
		slidesPerView: 'auto',
		freeMode: false,
		scrollbar: {
			el: '#sliderPartner .swiper-scrollbar',
			draggable: true,
		},
		navigation: {
			nextEl: "#sliderPartner .swiper-button-next",
			prevEl: "#sliderPartner .swiper-button-prev",
		},
		on: {
			init: function () {
				if (this.slides.length <= 3) {
					this.el.classList.add('hide-navigation'); // 자료 3개 이하일 시 navigation 버튼 비노출 위해 클래스명 활성화됨
				}
			},
		},
	});

    // SCRAP SLIDER 210723 수정
    //var swiper = new Swiper('#sliderScrap .swiper-container', {
    //    slidesPerView: 'auto',
    //    freeMode: false,
    //    scrollbar: {
    //         el: '#sliderScrap .swiper-scrollbar',
    //        hide: false,
    //    },
    // });
    // SCRAP SCROLL 210723 삭제
    /*
    $(".scroll-x").mCustomScrollbar({
        axis: "x"
    });
    */
    $('.btn.edit').click(function(){
        $('input[name="tm_profile"]').click();
    });

    $('.btn.like').click(function(e){
        e.preventDefault();
        let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
        let $seq = $(this).attr('tposeq');
        let $type = $(this).data('type');
        let $eq = $(this).attr('eq');
        if($tc_tm_seq == ""){
            alert('로그인을 해주세요.');
            location.href="/collab/member/login";
        }else{
            let $flag="FALSE";
            $.ajax({
                url : '/collab/partner/proc/proc_partner',
                data : {
                    type: $type,
                    flag: $flag,
                    tc_tm_seq: $tc_tm_seq,
                    seq: $seq,
                },
                type : 'post',
                dataType : 'json',
                success : function(data){
                },
                complete: function(data){
                    // $('.btn.bookmark').eq($eq).parent().parent().parent().remove();
                    location.reload();
                }
            });
        }
    });
    $(document).on('click','.btn.bookmark',function(e){
        e.preventDefault();
        let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
        let $seq = $(this).attr('tposeq');
        let $type = $(this).data('type');
        let $eq = $(this).attr('eq');
        if($tc_tm_seq == ""){
            alert('로그인을 해주세요.');
            location.href="/collab/member/login";
        }else{
            let $flag="FALSE";
            $.ajax({
                url : '/collab/partner/proc/proc_partner',
                data : {
                    type: $type,
                    flag: $flag,
                    tc_tm_seq: $tc_tm_seq,
                    seq: $seq,
                },
                type : 'post',
                dataType : 'json',
                success : function(data){
                },
                complete: function(data){
                    // $('.btn.bookmark').eq($eq).parent().parent().parent().remove();
                    location.reload();
                }
            });
        }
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
    };


</script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
