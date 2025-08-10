<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$query ="select *,tpf.tp_content,tpf.tp_address as tp_address2  ,tpf.regdate as regdate2 , tpf.tp_seq as tpf_seq from tbl_portfolio_temp tpf 
            join tbl_partner tp on tpf.tp_partner_seq =  tp.tp_seq 
            join tbl_member as tm on tp.tp_seq=tm.tm_refPartner
            where tpf.status ='Y' and tp.status = 'Y' and tm_isDel ='FALSE'  and tpf.tp_seq = {$seq}";
$data = _MQ($query);
//print_x($data);
//print_x($data);
$img_array = json_decode($data['tp_image']);
$query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='L' and tc_tp_seq='{$data['tp_partner_seq']}' and tc_tm_seq='{$_SESSION['tm_seq']}' ";
$data_like = _MQ($query);

$query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='F' and tc_tpo_seq='{$seq}' and tc_tm_seq='{$_SESSION['tm_seq']}' ";
$data_favorite = _MQ($query);

$query ="SELECT count(tc_seq) as cnt from tbl_choice as A where tc_isDel <> 'TRUE' and tc_like = 'TRUE' and tc_type='F' and tc_tpo_seq='{$seq}' ";
$portfolio_cnt = _MQ($query);

$query ="select tpf.* from tbl_portfolio tpf 
join tbl_partner tp on tpf.tp_partner_seq =  tp.tp_seq 
join tbl_member as tm on tp.tp_seq=tm.tm_refPartner
where tpf.tp_show = 'Y' and tpf.status ='Y' and tp.status = 'Y' and tp.tp_show = 'Y' and tm_isDel ='FALSE' and tpf.tp_seq <> '{$data['tpf_seq']}' order by tp_business = '{$data['tp_business']}' desc , tpf.regdate desc limit 8 ";
$portfolio_list = _MQ_assoc($query);

?>
<style>
    .active.hide .ico.like {
        background: url("/@resource/images/common/ico_like.svg") 0 0 no-repeat;
    }

    .active.hide .ico.bookmark {
        background: url("/@resource/images/common/ico_bookmark.svg") 0 0 no-repeat;
    }

    .data-list.weight li .text{color: #a2a2a2}
    .data-list.weight li.active .text{color: #111}

    .company-info-wrap.portfolio .company-detail .title-wrap .title .add {font-size: 1.875rem;}

    @media (max-width: 768px) {
        .company-info-wrap.portfolio .company-detail .title-wrap .title .add { font-size: 1.225rem;}
        .active.hide .ico.like {
            background-size: contain;
        }
        .active.hide .ico.bookmark {
            -webkit-background-size: contain;
            background-size: contain;
        }
    }
</style>
<div id="container" class="container portfolio detail">
    <div id="content">
        <div class="content-header weight">
            <div class="header-wrap">
                <div class="category blind">설치 사례</div>
                <h2 class="h2 aside">설치 사례</h2>
                <div class="location">
                    <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                    <a href="/collab/portfolio/portfolio_custom_list">설치 사례</a>
                    <span class="current"><?=$data['tp_title']?></span>
                </div>
            </div>
        </div>
        <div class="content-primary">
            <div class="portfolio-slider-section">
                <div class="swiper-container portfolio-main-slider">
                    <div class="swiper-wrapper">
                        <?foreach ($img_array as $key => $val){?>
                            <? $img_1200 = explode('.',$val)?>
                            <?if($img_1200[1]=='jpg'){$img_1200[1]= 'jpeg';}?>
                            <div class="swiper-slide">
                                <picture class="img-area">
                                    <source srcset="<?=$img_1200[0]."_375.".$img_1200[1]?>" media="(max-width: 768px)" />
                                    <img src="<?=$img_1200[0]."_1200.".$img_1200[1]?>" alt="">
                                </picture>
                            </div>
                        <?}?>
                    </div>
                    <!-- 220614 수정 -->
                    <!-- <div class="swiper-pagination"></div> -->
                    <div class="swiper-share">
                        <div class="swiper-pagination"></div>
                        <ul class="sns-share-wrap">
                            <li class="btn-share" type="kakao" url="https://wedisplay.solutions/<?=$_SERVER['REQUEST_URI']?>">
                                <a href="javascript:void(0)"><i class="ico kakao"><span>카카오</span></i></a>
                            </li>
                            <!-- 네이버 확인 필요 -->
                            <li onclick="share()">
                                <a href="javascript:void(0)"><i class="ico naver"><span>네이버</span>
                                    </i></a>
                            </li>

                            <li class="btn-share" type="facebook" url="https://wedisplay.solutions/<?=$_SERVER['REQUEST_URI']?>">
                                <a href="javascript:void(0)"><i class="ico facebook"><span>페이스북</span></i></a>
                            </li>
                            <li class="clipboard" data-clipboard-text="https://wedisplay.solutions/<?=$_SERVER['REQUEST_URI']?>" onclick="fn_clipboard()">
                                <a href="javascript:void(0)"><i class="ico url"><span>url</span></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="primary-wrap">
                <!-- 220614 -->
                <!-- <ul class="sns-share-wrap">
                    <li class="btn-share" type="kakao"
                        url="https://parasol.business<?=$_SERVER['REQUEST_URI']?>"><a
                            href="javascript:void(0)"><i class="ico kakao"><span>카카오</span></i></a></li>
                    <li class="btn-share" type="facebook"
                        url="https://parasol.business<?=$_SERVER['REQUEST_URI']?>"><a
                            href="javascript:void(0)"><i class="ico facebook"><span>페이스북</span></i></a></li>
                    <li class="clipboard"
                        data-clipboard-text="https://parasol.business<?=$_SERVER['REQUEST_URI']?>"
                        onclick="fn_clipboard()"><a href="javascript:void(0)"><i
                                class="ico url"><span>url</span></i></a></li>

                </ul> --> <!-- 20210716 네이버 삭제 -->
                <!-- // 220614 -->
                <div class="company-info-wrap portfolio">

                    <div class="company-info">
                        <div class="logo">
                            <img src="<?=$data['tp_logo']?>" alt="<?=$data['tp_name']?>">
                        </div>
                        <div class="company">
                            <?=$data['tp_name']?>
                            <?if($_SESSION['member_info']['tm_type']!="P"){?>
                                <button tcseq='<?=$data_like['tc_seq']?>'
                                        class="btn like <?if($data_like['cnt']>0 && $data_like['tc_like']=="TRUE"){
                                            echo "active" ;};?>" title="좋아요">
                                    <ico class="ico like"></ico>
                                </button>
                            <?}?>
                        </div>
                        <!-- 220614 변경 -->
                        <!-- <div>
							<a href="/collab/partner/partner_view?seq=<?=$data['tp_seq']?>" class="btn  detail">자세히 알아보기<i class="ico arrow"></i></a>
                        </div> -->
                        <a href="/collab/partner/partner_view?seq=<?=$data['tp_seq']?>" class="btn normal medium">자세히 알아보기</a>
                        <!-- // 220614 변경 -->
                        <div class="state-wrap">
                            <span class="state view"><?=$data['tp_views']?></span>
                            <span class="state time"><?=str_replace('-','.',substr($data['regdate2'],0,10))?></span>
                            <!-- 220614 변경 -->
                            <span class="state bookmark"><!-- <//?=$data['']?> --> <?=$portfolio_cnt['cnt']?><!-- 임시 텍스트 --> </span>
                            <!-- <span class="state"><ico class="ico like"></ico><?=$portfolio_cnt['cnt']?></span> -->
                            <!-- // 220614 변경 -->
                        </div>

                        <div class="data-list-wrap">
                            <div class="data-list-area">
                                <dl>
                                    <dt>업종</dt>
                                    <dd><?=$config['tp_business'][$data['tp_business']]?></dd>
                                </dl>
                                <dl>
                                    <dt>기술</dt>
                                    <dd><?=$config['tp_skill'][$data['tp_skill']]?></dd>
                                </dl>
                                <!-- 220622 추가 -->
                                <dl>
                                    <dt>설치 지역</dt>
                                    <dd><?=$data['tp_address2']?></dd>
                                </dl>
                                <!-- // 220622 추가 -->
                            </div>
                        </div>

                        <a href="/collab/quotation/quotation_request?portfolio_seq=<?=$data['tpf_seq']?>&partner_seq=<?=$data['tp_seq']?>" class="btn detail">이 설치 사례로 견적 문의하기<i class="ico arrow"></i></a>
                    </div>

                    <!-- 220614 기존 마크업 -->
                    <!-- <div class="company-detail">
                        <div class="title-wrap">
                            <h4 class="title">
                                <span class="add"><?=$data['tp_client']?></span>
                                <br><?=$data['tp_title']?>
                            </h4>
                            <button tcseq='<?=$data_favorite['tc_seq']?>'
                                class="btn bookmark <?if($data_favorite['cnt']>0 && $data_favorite['tc_like']=="TRUE"){
                        echo "active" ;};?>" title="북마크">
                                <ico class="ico bookmark"></ico>
                            </button>
                        </div>
                        <p class="description">
                            <?=$data['tp_content']?>
                        </p>
                    </div> -->
                    <!-- // 220614 기존 마크업 -->
                    <!-- 220614 마크업 변경 -->
                    <div class="company-detail">
                        <p class="company-title"><?=$data['tp_client']?></p>
                        <div class="title-wrap">
                            <h4 class="title"><?=$data['tp_title']?>
                                <?if($_SESSION['member_info']['tm_type']!="P"){?>
                                    <button tcseq='<?=$data_favorite['tc_seq']?>'
                                            class="btn bookmark <?if($data_favorite['cnt']>0 && $data_favorite['tc_like']=="TRUE"){
                                                echo "active" ;};?>" title="북마크">
                                        <ico class="ico bookmark"></ico>
                                    </button>
                                <?}?>
                            </h4>
                        </div>
                        <div class="text-wrap"> <!-- 데이터 어떻게 들어가는 지 확인이 필요 할거 같다. -->
                            <?if(!empty($data['tp_content'])){?>
                                <div class="description">
                                    <p class="desc">고객의 의뢰 배경과 요청 사항</p>
                                    <?=nl2br($data['tp_content'])?>
                                </div>
                            <?}?>
                            <?if(!empty($data['tp_content2'])){?>
                                <div class="description">
                                    <p class="desc">파트너사가 프로젝트에 담은 전문성</p>
                                    <?=nl2br($data['tp_content2'])?>
                                </div>
                            <?}?>
                        </div>
                    </div>
                    <!-- // 220614 마크업 변경 -->
                </div>
            </div>
            <div class="primary-wrap portfolio-wrap">
                <div class="swiper-container portfolio-value-slider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <dl>
                                <!-- 220614 변경 -->
                                <!-- <dt><i class="ico price"></i><span>렌트 가능여부</span></dt>
								<dd><?=$config['tp_rental_type'][$data['tp_rental_type']]?></dd> -->
                                <dt><i class="ico cart"></i><span>렌트</span></dt>
                                <dd>
                                    <strong><?=$config['tp_rental_type'][$data['tp_rental_type']]?></strong>
                                </dd>
                                <!-- // 220614 변경 -->
                            </dl>
                        </div>
                        <div class="swiper-slide">
                            <dl>
                                <dt><i class="ico date"></i><span>완성일</span></dt>
                                <dd><strong><?=substr(date("Y", strtotime($data["tp_complete_date"])),2,2)?></strong>년
                                    <strong><?=date("m", strtotime($data["tp_complete_date"]))?></strong>월
                                </dd>
                            </dl>
                        </div>
                        <div class="swiper-slide">
                            <dl>
                                <dt><i class="ico time"></i><span><?if($data['tp_type']=='1'){?>공사기간<?}else{?>대여기간<?}?></span></dt>
                                <dd><strong><?=$data['tp_rental_date']?></strong>일</dd>
                                <!-- <dd><strong><?=sprintf('%d',(strtotime($data['tp_complete_date'])-strtotime($data['tp_rental_date']))/3600/24)?></strong>일</dd> -->
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="portfolio-section">
                <div class="primary-wrap">
                    <div class="title-wrap">
                        <!-- 220614 문구변경, 업체 포트폴리오 > 관련 업종 포트폴리오 -->
                        <h3 class="title">관련 업종 설치 사례</h3>
                    </div>
                    <!-- 220614 기존 마크업 -->
                    <!-- <ul class="item-list col-3 portfolio">
                        <?foreach ($portfolio_list as $key => $f_val){?>
                            <li>
                                <a href="/collab/portfolio/portfolio_view?seq=<?=$f_val['tp_seq']?>" class="item">
                                    <div class="thumb"><img src="<?=json_decode($f_val["tp_image"])[0]?>" alt=""></div>
                                    <div class="text-wrap">
                                        <h4 class="ellipsis sub"><?=$f_val['tp_client']?></h4>
                                        <h4 class="ellipsis"><?=$f_val["tp_title"]?></h4>
                                        <div class="tag-wrap">
                                            <span class="tag text"><?=$config['tp_business'][$f_val['tp_business']]?></span>
                                            <span class="tag text"><?=$config['tp_skill'][$f_val['tp_skill']]?></span>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        <?}?>
                    </ul> -->
                    <!-- // 220614 기존 마크업 -->
                    <!-- 220614 마크업 변경 -->
                    <div class="slider-partner" id="sliderpartner">
                        <div class="swiper-container portfolio-detail">
                            <div class="item-list portfolio swiper-wrapper">
                                <?foreach ($portfolio_list as $key => $f_val){?>
                                    <div class="swiper-slide">
                                        <a href="/collab/portfolio/portfolio_view?seq=<?=$f_val['tp_seq']?>" class="item">
                                            <div class="thumb"><img src="<?=json_decode($f_val["tp_image"])[0]?>" alt=""></div>
                                            <div class="text-wrap">
                                                <p class="company"><?=$f_val['tp_client']?></p>
                                                <h4 class="ellipsis"><?=$f_val["tp_title"]?></h4>
                                            </div>
                                        </a>
                                    </div>
                                <?}?>
                            </div>
                            <!-- 220614 스크롤 바, next/prev 추가 -->
                            <div class="swiper-page-group">
                                <div class="swiper-scrollbar"></div>
                                <div class="swiper-buttons">
                                    <div class="swiper-button-prev"></div>
                                    <div class="swiper-button-next"></div>
                                </div>
                            </div>
                            <!-- // 220614 스크롤 바, next/prev 추가 -->
                        </div>
                    </div>
                    <!-- // 220614 마크업 변경 -->

                    <!-- 220614 버튼 위치 변경 수정 -->
                    <?if($_SESSION['member_info']['tm_type']!="P"){?>
                        <div class="btn-wrap ta-c">
                            <a class="btn normal large" href="/collab/portfolio/portfolio_custom_list">목록으로 돌아가기</a>
                        </div>
                    <?}?>
                    <!-- // 220614 버튼 위치 변경 수정 -->

                </div>
            </div>

            <!-- 220614 버튼 위치 변경 수정 -->
            <!-- <div class="primary-wrap">
                <div class="btn-wrap">
                    <a class="btn normal large btn-back" >목록으로 돌아가기</a>
                    <a class="btn dark large" href="/collab/quotation_request/quotation_request_main">견적 의뢰하기</a> //견적의뢰하기는 기존에도 주석 처리
                </div>
            </div> -->
            <!-- // 220614 버튼 위치 변경 수정 -->

        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
    function share() {
        var url = encodeURI(encodeURIComponent("https://wedisplay.solutions/<?=$_SERVER['REQUEST_URI']?>"));
        var title = encodeURI('<?=$data['tp_title']?>');
        var shareURL = "https://share.naver.com/web/shareView?url=" + url + "&title=" + title;
        document.location = shareURL;
    }


    $('.btn-back').click(function(e) {
        e.preventDefault();
        let $prevUrl = document.referrer;
        // alert($prevUrl);
        if (1) {
            location.href = "/collab/portfolio/portfolio_custom_list";
        } else {
            location.href = $prevUrl;
        }
    });
    Kakao.init('3b810f98234772f6c8bbab02dca544a7');
    Kakao.isInitialized();
    var oriText = `<?=$data['tp_content']?>`;
    var newText = oriText.replace(/(<([^>]+)>)/ig, "");
    $(document).on("click", ".btn-share", function(e) {
        let $type = $(this).attr("type");
        let $url = $(this).attr("url");
        if ($type == "kakao") {
            Kakao.Link.sendDefault({
                objectType: 'feed',
                content: {
                    title: '<?=$data['tp_name']?> ',
                    description: newText,
                    imageUrl: 'https://parasol.business<?=$data['tp_thumbnail']?>',
                    imageWidth: 600,
                    imageHeight: 600,
                    link: {
                        mobileWebUrl: $url,
                        webUrl: $url
                    }
                }
            });
        } else if ($type == "facebook") {
            window.open(
                'http://www.facebook.com/sharer/sharer.php?u=https://parasol.business<?=$_SERVER['REQUEST_URI']?>'
            );
        }
    });

    function fn_clipboard() {
        var clipboard = new Clipboard('.clipboard');
        clipboard.on('success', function(e) {
            alert("클립보드에 복사 되었습니다");
        });
        clipboard.on('error', function(e) {
            console.log(e);
        });
    }
    $('.btn.bookmark').click(function() {
        let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
        let $tc_tpo_seq = '<?=$seq?>';
        if ($tc_tm_seq == "") {
            alert('로그인을 해주세요.');
            location.href = "/collab/member/login";
            $('.btn.bookmark').addClass('hide');
        } else {
            let $tc_seq = $(this).attr('tcseq');
            let $flag = "FALSE";
            if (!$(this).hasClass('active')) {
                $flag = "TRUE";
            }
            $.ajax({
                url: '/collab/partner/proc/proc_partner',
                data: {
                    type: "즐찾",
                    tc_seq: $tc_seq,
                    flag: $flag,
                    tc_tm_seq: $tc_tm_seq,
                    tc_tpo_seq: $tc_tpo_seq,
                },
                type: 'post',
                dataType: 'json',
                success: function(data) {

                }
            });
        }
    });

    $('.btn.like').click(function() {
        let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
        let $tc_tp_seq = '<?=$data['tp_partner_seq']?>';
        if ($tc_tm_seq == "") {
            alert('로그인을 해주세요.');
            location.href = "/collab/member/login";
            $('.btn.like').addClass('hide');
        } else {
            let $tc_seq = $(this).attr('tcseq');
            let $flag = "FALSE";
            if (!$(this).hasClass('active')) {
                $flag = "TRUE";
            }
            $.ajax({
                url: '/collab/partner/proc/proc_partner',
                data: {
                    type: "추천",
                    tc_seq: $tc_seq,
                    flag: $flag,
                    tc_tm_seq: $tc_tm_seq,
                    tc_tp_seq: $tc_tp_seq,
                },
                type: 'post',
                dataType: 'json',
                success: function(data) {

                }
            });
        }
    });

    // 메인 비주얼 슬라이드
    var portfolioMainSlider = new Swiper('.portfolio-main-slider', {
        slidesPerView: 1,
        centeredSlides: true,
        loop: true,
        pagination: {
            el: '.swiper-pagination',
            type: 'bullets',
            clickable: true,
        },
        // autoplay: {
        //     delay: 2000,
        //     disableOnInteraction: false,
        // },
        effect: 'fade',
        fadeEffect: {
            crossFade: true,
        },
        parallax: true,
        speed: 1000,
    });

    /* 220614 추가 */
    // NEWSLETTER SLIDER
    var partnerSlider = new Swiper('#sliderpartner .swiper-container', {
        slidesPerView: 'auto',
        freeMode: false,
        scrollbar: {
            el: '#sliderpartner .swiper-scrollbar',
            hide: false,
            draggable: true,
        },
        navigation: {
            nextEl: "#sliderpartner .swiper-button-next",
            prevEl: "#sliderpartner .swiper-button-prev",
        },
        on: {
            init: function () {
                if (this.slides.length <= 3) {
                    this.el.classList.add('hide-navigation'); // 자료 3개 이하일 시 navigation 버튼 비노출 위해 클래스명 활성화됨
                }
            },
        },
    });

    swiperNav();
    $(window).on('resize', function(){
        swiperNav();
    });
    /* // 220614 추가 */

    // 포트폴리오 값 슬라이드 220701 삭제
    /*
    var ww;
    var portfolioValueSlider = undefined;

    $(window).on('resize', function() {
        initPortfolioValueSlider();
    });

    initPortfolioValueSlider();

    function initPortfolioValueSlider() {
        ww = $(window).width();
        if (ww <= 950 && portfolioValueSlider == undefined) {
            var portfolioValueSlider = new Swiper('.portfolio-value-slider', {
                slidesPerView: 'auto',
                spaceBetween: 20,
            });
        } else if (ww >= 951 && portfolioValueSlider != undefined) {
            portfolioValueSlider.destroy();
            portfolioValueSlider = undefined;
        }
    }
    */

    // nav
    nav.current(1,0);
</script>